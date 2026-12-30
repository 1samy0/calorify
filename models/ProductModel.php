<?php

class ProductModel
{
    private $db;

    public function __construct($db)
    {
        $this->db = $db;
    }

    // Recherche de produits dans la table openfood
    public function search($query, $code = null)
    {
        if ($code) {
            $stmt = $this->db->prepare("SELECT * FROM openfood WHERE code = ?");
            $stmt->execute([$code]);
        } else {
            $stmt = $this->db->prepare("SELECT * FROM openfood WHERE product_name LIKE ?");
            $stmt->execute(["%$query%"]);
        }

        return $stmt->fetchAll(PDO::FETCH_ASSOC);
    }

   // Ajout d'un produit au journal pour un utilisateur avec la quantité
   public function addProductToJournal($productCode, $productName, $userId, $quantity = 100)
   {
       // Vérifier si l'utilisateur est bien connecté
       if (!isset($_SESSION['user']['user_id'])) {
           throw new Exception("Utilisateur non authentifié.");
       }
   
       try {
           // Toujours insérer une nouvelle entrée, même si l'aliment existe déjà pour aujourd'hui
           $stmtInsert = $this->db->prepare("
               INSERT INTO journal (product_code, product_name, user_id, quantity, date) 
               VALUES (:product_code, :product_name, :user_id, :quantity, CURDATE())
           ");
           $stmtInsert->execute([
               ':product_code' => $productCode,
               ':product_name' => $productName,
               ':user_id' => $userId,
               ':quantity' => $quantity
           ]);
   
       } catch (PDOException $e) {
           die("Erreur lors de l'ajout du produit au journal : " . $e->getMessage());
       }
   }
   



    // Récupération des produits dans le journal d'un utilisateur
    public function getJournalProducts($userId)
    {
        if (isset($_SESSION['user']['id'])) {
            $stmt = $this->db->prepare("SELECT * FROM journal WHERE user_id = ? ORDER BY timestamp DESC");
            $stmt->execute([$_SESSION['user']['id']]);
            return $stmt->fetchAll(PDO::FETCH_ASSOC);
        }
        return [];
    }

    

    // Récupération des produits du journal par date pour un utilisateur
    public function getJournalByDate($userId, $date)
    {
        $stmt = $this->db->prepare("
            SELECT 
                j.date AS date_group, 
                m.meal_name, 
                m.meal_time, 
                GROUP_CONCAT(o.product_name SEPARATOR ', ') AS product_names,
                GROUP_CONCAT(o.image_url SEPARATOR ', ') AS image_urls,
                GROUP_CONCAT(o.energy_100g SEPARATOR ', ') AS energy_100g,
                GROUP_CONCAT(o.carbohydrates_100g SEPARATOR ', ') AS carbohydrates_100g,
                GROUP_CONCAT(o.fat_100g SEPARATOR ', ') AS fat_100g,
                GROUP_CONCAT(o.proteins_100g SEPARATOR ', ') AS proteins_100g,
                GROUP_CONCAT(o.nutriscore_grade SEPARATOR ', ') AS nutriscore_grade
            FROM journal j
            JOIN meals m ON j.meal_id = m.meal_id
            JOIN openfood o ON j.product_code = o.code
            WHERE j.user_id = :user_id AND j.date = :date
            GROUP BY j.date, m.meal_id
            ORDER BY j.date DESC, m.meal_time ASC
        ");
    
        $stmt->execute(['user_id' => $userId, 'date' => $date]);
        return $stmt->fetchAll(PDO::FETCH_ASSOC);
    }
    


    // Création d'un repas
    public function createMeal($mealName, $mealTime, $userId)
{
    // Vérifier si un repas avec le même nom et heure existe déjà pour cet utilisateur
    $checkStmt = $this->db->prepare("
        SELECT COUNT(*) FROM meals 
        WHERE meal_name = :meal_name 
        AND meal_time = :meal_time 
        AND user_id = :user_id
    ");
    
    $checkStmt->bindParam(':meal_name', $mealName, PDO::PARAM_STR); //indique que la valeur attendue est une chaîne de caractères (string).
    $checkStmt->bindParam(':meal_time', $mealTime, PDO::PARAM_STR);
    $checkStmt->bindParam(':user_id', $userId, PDO::PARAM_INT);
    $checkStmt->execute();

    if ($checkStmt->fetchColumn() > 0)  //Exécute la requête pour voir s'il existe un repas correspondant.fetchColumn() récupère le nombre de résultats :
    {
        return false; // Le repas existe déjà pour cet utilisateur
    }

    // Insérer le nouveau repas
    $stmt = $this->db->prepare("
        INSERT INTO meals (meal_name, meal_time, user_id) 
        VALUES (:meal_name, :meal_time, :user_id)
    ");

    $stmt->bindParam(':meal_name', $mealName, PDO::PARAM_STR); //remplace chaque :nom_du_paramètre par sa valeur sécurisée.
    $stmt->bindParam(':meal_time', $mealTime, PDO::PARAM_STR);
    $stmt->bindParam(':user_id', $userId, PDO::PARAM_INT);

    return $stmt->execute();
}

    


    // Récupération des repas disponibles
    public function getMeals($userId)
{
    try {
        $stmt = $this->db->prepare("
            SELECT * FROM meals 
            WHERE user_id = :user_id
            ORDER BY meal_time
        ");
        $stmt->bindParam(':user_id', $userId, PDO::PARAM_INT);
        $stmt->execute();
        
        $meals = $stmt->fetchAll(PDO::FETCH_ASSOC);
        
        return $meals ?: []; // Retourne un tableau vide si aucun repas n'est trouvé
    } catch (PDOException $e) {
        die("Erreur lors de la récupération des repas : " . $e->getMessage());
    }
}

    


    // Récupération des produits du journal par repas
    public function getJournalByMeal($userId)
    {
        if (isset($_SESSION['user']['id'])) {
            $stmt = $this->db->prepare("
                SELECT j.*, m.meal_name, m.meal_time 
                FROM journal j 
                LEFT JOIN meals m ON j.meal_id = m.id 
                WHERE j.user_id = ?
                ORDER BY m.meal_time, j.timestamp
            ");
            $stmt->execute([$_SESSION['user']['id']]);
            return $stmt->fetchAll(PDO::FETCH_ASSOC);
        }
        return [];
    }

    // Récupération de tous les repas
    public function getAllMeals()
    {
        $stmt = $this->db->query("SELECT * FROM meals");
        return $stmt->fetchAll(PDO::FETCH_ASSOC);
    }

    // Récupération des repas avec leurs produits pour aujourd'hui pour un utilisateur
    public function getMealsWithProductsForToday($userId)
    {
        $stmt = $this->db->prepare("
            SELECT m.meal_id, m.meal_name, m.meal_time, j.product_name 
            FROM meals m
            JOIN journal j ON j.meal_id = m.meal_id
            WHERE j.user_id = :user_id 
            AND j.date = CURDATE() 
            ORDER BY m.meal_time
        ");
        
        $stmt->bindParam(':user_id', $userId, PDO::PARAM_INT);
        $stmt->execute();
        
        return $stmt->fetchAll(PDO::FETCH_ASSOC);
    }
    
    



    // Récupérer les repas avec leurs aliments et quantités pour une date donnée
    public function getMealsWithProductsForDate($date, $userId)
    {
        $stmt = $this->db->prepare("
            SELECT 
                m.meal_id, 
                m.meal_name, 
                m.meal_time, 
                j.quantity,
                GROUP_CONCAT(DISTINCT o.product_name ORDER BY j.id ASC SEPARATOR '|') AS products,
                GROUP_CONCAT(DISTINCT o.image_url ORDER BY j.id ASC SEPARATOR '|') AS images,
                GROUP_CONCAT(DISTINCT j.quantity ORDER BY j.id ASC SEPARATOR '|') AS quantities,
                GROUP_CONCAT(DISTINCT ROUND(o.energy_100g * (j.quantity / 100), 2) ORDER BY j.id ASC SEPARATOR '|') AS calories,
                GROUP_CONCAT(DISTINCT ROUND(o.carbohydrates_100g * (j.quantity / 100), 2) ORDER BY j.id ASC SEPARATOR '|') AS carbohydrates,
                GROUP_CONCAT(DISTINCT ROUND(o.fat_100g * (j.quantity / 100), 2) ORDER BY j.id ASC SEPARATOR '|') AS fats,
                GROUP_CONCAT(DISTINCT ROUND(o.proteins_100g * (j.quantity / 100), 2) ORDER BY j.id ASC SEPARATOR '|') AS proteins,
                GROUP_CONCAT(DISTINCT o.nutriscore_grade ORDER BY j.id ASC SEPARATOR '|') AS nutriscores,
                SUM(ROUND(o.energy_100g * (j.quantity / 100), 2)) AS total_calories
            FROM meals m
            LEFT JOIN journal j ON j.meal_id = m.meal_id
            LEFT JOIN openfood o ON j.product_code = o.code
            WHERE DATE(j.date) = :date
            AND j.user_id = :user_id
            GROUP BY m.meal_id, m.meal_name, m.meal_time
            ORDER BY m.meal_time
        ");
    
        $stmt->bindParam(':date', $date, PDO::PARAM_STR);
        $stmt->bindParam(':user_id', $userId, PDO::PARAM_INT);
        $stmt->execute();
    
        return $stmt->fetchAll(PDO::FETCH_ASSOC);
    } 
    
    
    
    


    // Suppression d'un repas
    public function removeMeal($mealId)
    {
        $stmt = $this->db->prepare("DELETE FROM meals WHERE meal_id = ?");
        $stmt->execute([$mealId]);
    }

    // Recherche par code-barres
    public function searchByCode($code)
    {
        $stmt = $this->db->prepare("SELECT * FROM openfood WHERE code = ?");
        $stmt->execute([$code]);
    
        return $stmt->fetchAll(PDO::FETCH_ASSOC);
    }
    
    




    // Récupérer les produits d'une date spécifique pour un utilisateur
    public function getProductsByDate($userId, $date)
    {
        $stmt = $this->db->prepare("
            SELECT j.*, o.product_name, o.calories, o.image_url
            FROM journal j
            JOIN openfood o ON j.product_name = o.product_name
            WHERE j.user_id = ? AND DATE(j.timestamp) = ?
            ORDER BY j.timestamp DESC
        ");
        $stmt->execute([$userId, $date]);
        return $stmt->fetchAll(PDO::FETCH_ASSOC);
    }

    // Récupérer toutes les dates du journal d'un utilisateur
    public function getAllJournalDates($userId)
    {
        $stmt = $this->db->prepare("
            SELECT DISTINCT DATE(timestamp) AS date
            FROM journal
            WHERE user_id = ?
            ORDER BY date DESC
        ");
        $stmt->execute([$userId]);
        return $stmt->fetchAll(PDO::FETCH_ASSOC);
    }

    // Récupérer les produits du jour pour un utilisateur
    public function getTodayProducts($userId)
    {
        $stmt = $this->db->prepare("
            SELECT j.*, o.product_name, o.calories, o.image_url
            FROM journal j
            JOIN openfood o ON j.product_name = o.product_name
            WHERE j.user_id = ? AND DATE(j.timestamp) = CURDATE()
            ORDER BY j.timestamp DESC
        ");
        $stmt->execute([$userId]);
        return $stmt->fetchAll(PDO::FETCH_ASSOC);
    }
    public function getJournalBySpecificDate($userId, $date)
    {
        $query = "SELECT * FROM journal WHERE user_id = :user_id AND DATE(timestamp) = :timestamp";
        $statement = $this->db->prepare($query);
        $statement->bindParam(':user_id', $userId, PDO::PARAM_INT);
        $statement->bindParam(':timestamp', $date, PDO::PARAM_STR); // Correction ici
        $statement->execute();
    
        return $statement->fetchAll(PDO::FETCH_ASSOC);
    }public function getMealsByDate($date)
    {
        $sql = "SELECT * FROM meals WHERE DATE(meal_date) = :date";
        $stmt = $this->db->prepare($sql);
        $stmt->bindValue(':date', $date, PDO::PARAM_STR);
        $stmt->execute();
        return $stmt->fetchAll(PDO::FETCH_ASSOC);
    } 
    
    // Assigner un produit à un repas avec la quantité
    public function assignProductToMeal($productId, $mealId, $userId, $quantity)
    {
        $stmt = $this->db->prepare("
            UPDATE journal 
            SET meal_id = :meal_id, quantity = :quantity
            WHERE id = :product_id AND user_id = :user_id
        ");
        $stmt->bindParam(':meal_id', $mealId, PDO::PARAM_INT);
        $stmt->bindParam(':product_id', $productId, PDO::PARAM_INT);
        $stmt->bindParam(':user_id', $userId, PDO::PARAM_INT);
        $stmt->bindParam(':quantity', $quantity, PDO::PARAM_INT);
    
        return $stmt->execute();
    }
    
    


    

// Récupérer l'historique des repas avec quantités
public function getHistoryByDate($userId, $selectedDate)
{
    $stmt = $this->db->prepare("
        SELECT 
            m.meal_id, 
            m.meal_name, 
            m.meal_time, 
            GROUP_CONCAT(o.product_name ORDER BY j.id SEPARATOR '|') AS products,
            GROUP_CONCAT(o.image_url ORDER BY j.id SEPARATOR '|') AS images,
            GROUP_CONCAT(j.quantity ORDER BY j.id SEPARATOR '|') AS quantities,
            GROUP_CONCAT(ROUND(o.energy_100g * (j.quantity / 100), 2) ORDER BY j.id SEPARATOR '|') AS calories,
            GROUP_CONCAT(ROUND(o.carbohydrates_100g * (j.quantity / 100), 2) ORDER BY j.id SEPARATOR '|') AS carbohydrates,
            GROUP_CONCAT(ROUND(o.fat_100g * (j.quantity / 100), 2) ORDER BY j.id SEPARATOR '|') AS fats,
            GROUP_CONCAT(ROUND(o.proteins_100g * (j.quantity / 100), 2) ORDER BY j.id SEPARATOR '|') AS proteins,
            GROUP_CONCAT(o.nutriscore_grade ORDER BY j.id SEPARATOR '|') AS nutriscores,
            SUM(ROUND(o.energy_100g * (j.quantity / 100), 2)) AS total_calories,
            (SELECT SUM(ROUND(o2.energy_100g * (j2.quantity / 100), 2))
             FROM journal j2
             INNER JOIN openfood o2 ON j2.product_code = o2.code
             WHERE j2.user_id = :user_id AND j2.date = :date
            ) AS total_calories_day
        FROM journal j
        INNER JOIN meals m ON j.meal_id = m.meal_id
        INNER JOIN openfood o ON j.product_code = o.code
        WHERE j.user_id = :user_id AND j.date = :date
        GROUP BY m.meal_id, m.meal_name, m.meal_time
        ORDER BY m.meal_time
    ");

    $stmt->execute([
        ':user_id' => $userId,
        ':date' => $selectedDate
    ]);

    return $stmt->fetchAll(PDO::FETCH_ASSOC);
}


public function calculateIMC($weight, $height)
{
    if ($weight > 0 && $height > 0) {
        $heightInMeters = $height / 100; // Conversion cm -> m
        $imc = $weight / ($heightInMeters * $heightInMeters);

        $interpretation = '';
        if ($imc < 18.5) {
            $interpretation = 'Insuffisance pondérale';
        } elseif ($imc >= 18.5 && $imc < 25) {
            $interpretation = 'Corpulence normale';
        } elseif ($imc >= 25 && $imc < 30) {
            $interpretation = 'Surpoids';
        } else {
            $interpretation = 'Obésité';
        }

        return [
            'imc' => round($imc, 2),
            'interpretation' => $interpretation,
        ];
    }

    return ['error' => 'Les valeurs de poids et de taille doivent être supérieures à zéro.'];
}
// Vérifier si un produit existe bien dans le journal pour cet utilisateur
public function getJournalEntryById($productId, $userId)
{
    $stmt = $this->db->prepare("SELECT * FROM journal WHERE id = :product_id AND user_id = :user_id");
    $stmt->bindParam(':product_id', $productId, PDO::PARAM_INT);
    $stmt->bindParam(':user_id', $userId, PDO::PARAM_INT);
    $stmt->execute();
    
    return $stmt->fetch(PDO::FETCH_ASSOC);
}

// Supprimer un produit du journal
public function removeProductFromJournal($productId, $userId)
{
    $stmt = $this->db->prepare("DELETE FROM journal WHERE id = :product_id AND user_id = :user_id");
    $stmt->bindParam(':product_id', $productId, PDO::PARAM_INT);
    $stmt->bindParam(':user_id', $userId, PDO::PARAM_INT);
    return $stmt->execute();
}
public function createChallenge($userId, $type, $targetValue)
{
    $stmt = $this->db->prepare("
        INSERT INTO challenges (user_id, type, target_value, start_date, end_date) 
        VALUES (:user_id, :type, :target_value, CURDATE(), DATE_ADD(CURDATE(), INTERVAL 7 DAY))
    ");
    $stmt->execute([
        ':user_id' => $userId,
        ':type' => $type,
        ':target_value' => $targetValue
    ]);
}public function convertUnit($value, $fromUnit, $toUnit)
{
    // Tableaux des facteurs de conversion
    $conversionRates = [
        "g" => 1,            // 1g = 1g
        "kg" => 1000,        // 1kg = 1000g
        "lb" => 453.592,     // 1lb = 453.592g
        "oz" => 28.3495,     // 1oz = 28.3495g
        "ml" => 1,           // 1ml = 1ml
        "l" => 1000,         // 1l = 1000ml
        'verre' => 200,      // 1 verre ≈ 200 ml
        'bol' => 400,        // 1 bol ≈ 400 ml
        "tasse" => 240,        // 1 cup = 240ml
        "tbsp" => 15,        // 1 tbsp = 15ml
        "tsp" => 5,          // 1 tsp = 5ml
    ];

    // Relation poids / volume pour **l'eau** et les liquides similaires (approximation)
    $densityFactor = 1; // On considère 1g = 1ml pour simplifier

    // Vérification des unités
    if (!isset($conversionRates[$fromUnit]) || !isset($conversionRates[$toUnit])) {
        return ["error" => "Unité inconnue : " . htmlspecialchars($fromUnit) . " ou " . htmlspecialchars($toUnit)];
    }
    

    // Conversion en unité de base (grammes ou millilitres)
    $baseValue = $value * $conversionRates[$fromUnit];

    // Si on convertit entre poids et volume, on applique le facteur de densité
    if (($fromUnit === "g" || $fromUnit === "kg" || $fromUnit === "lb" || $fromUnit === "oz") &&
        ($toUnit === "ml" || $toUnit === "l" || $toUnit === "tasse" || $toUnit === "tbsp" || $toUnit === "tsp")) {
        $baseValue = $baseValue * $densityFactor;
    } elseif (($toUnit === "g" || $toUnit === "kg" || $toUnit === "lb" || $toUnit === "oz") &&
              ($fromUnit === "ml" || $fromUnit === "l" || $fromUnit === "tasse" || $fromUnit === "tbsp" || $fromUnit === "tsp")) {
        $baseValue = $baseValue / $densityFactor;
    }

    // Conversion vers l'unité cible
    $convertedValue = $baseValue / $conversionRates[$toUnit];

    return ["convertedValue" => round($convertedValue, 2), "unit" => $toUnit];
}







  }
