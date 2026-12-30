<?php

class ProductController
{
    private $productModel;
    private $userModel;

    public function __construct($productModel, $userModel)
    {
        $this->productModel = $productModel;
        $this->userModel = $userModel;

        // Démarrer la session si elle n'est pas encore active
        if (session_status() === PHP_SESSION_NONE) {
            session_start();
        }
    } 

    // Vérification de l'authentification de l'utilisateur
    private function ensureAuthenticated()
{
    if (session_status() == PHP_SESSION_NONE) {
        session_start();
    }

    // Accepte `user_id` ou `id` pour éviter les problèmes
    if (!isset($_SESSION['user']) || (!isset($_SESSION['user']['user_id']) && !isset($_SESSION['user']['id']))) {
        header('Location: index.php?action=login');
        exit;
    }
}



    public function search($query, $code = null)
    {
        $this->ensureAuthenticated(); 

        $products = $this->productModel->search($query, $code);
        include('views/searchResults.php');
    }

    public function addToJournal()
{
    $this->ensureAuthenticated(); // Vérification de l'authentification

    if ($_SERVER['REQUEST_METHOD'] === 'POST') {
        $productCode = $_POST['code'] ?? null; // Code du produit
        $productName = $_POST['product_name'] ?? null; // Nom du produit
        $userId = $_SESSION['user']['user_id']; // ID utilisateur connecté

        if ($productCode && $productName) {
            $this->productModel->addProductToJournal($productCode, $productName, $userId);
        } else {
            echo "Erreur : Code produit ou nom produit manquant.";
        }
    }

    header('Location: index.php?action=journal');
    exit;
}


    public function showJournal()
    {
        $this->ensureAuthenticated();

        $userId = $_SESSION['user']['user_id'];
        $date = $_GET['date'] ?? date('Y-m-d');

        $products = $this->productModel->getJournalBySpecificDate($userId, $date);
        $meals = $this->productModel->getAllMeals();

        include('views/journal.php');
    }

    public function removeFromJournal()
    {
        $this->ensureAuthenticated();
    
        if ($_SERVER['REQUEST_METHOD'] === 'POST') {
            $productId = $_POST['product_id'];
            $mealId = $_POST['meal_id'] ?? null;
            $userId = $_SESSION['user']['user_id'];
    
            // Vérification que le produit appartient bien à l'utilisateur
            $journalEntry = $this->productModel->getJournalEntryById($productId, $userId);
    
            if ($journalEntry) {
                $this->productModel->removeProductFromJournal($productId, $userId);
                header("Location: index.php?action=journal");
            } else {
                echo "Erreur : Vous ne pouvez pas supprimer un aliment qui ne vous appartient pas.";
            }
        }
        exit();
    }
    

    public function showHistory()
{
    $this->ensureAuthenticated();
    $userId = $_SESSION['user']['user_id']; // Récupération de l'utilisateur connecté
    $selectedDate = $_GET['date'] ?? date('Y-m-d'); // Date sélectionnée ou date du jour

    // Récupération des repas et aliments associés
    $history = $this->productModel->getHistoryByDate($userId, $selectedDate);

    include 'views/history.php';
}



public function createMeal()
{
    // Vérifie si l'utilisateur est bien authentifié
    $this->ensureAuthenticated();

    // Vérifie si la requête a été envoyée en POST (formulaire soumis)
    if ($_SERVER['REQUEST_METHOD'] === 'POST') {
        // Récupération des données du formulaire
        $mealName = $_POST['meal_name']; // Nom du repas
        $mealTime = $_POST['meal_time']; // Heure du repas
        $userId = $_SESSION['user']['user_id']; // ID de l'utilisateur connecté
        
        // Enregistre le repas dans la base de données
        $this->productModel->createMeal($mealName, $mealTime, $userId);
    }

    // Redirige l'utilisateur vers la page des repas après la création
    header('Location: index.php?action=meals');
    exit; // Arrête l'exécution du script après la redirection
}



public function showMeals()
{
    $this->ensureAuthenticated();
    $userId = $_SESSION['user']['user_id'];
    $meals = $this->productModel->getMeals($userId);
    include('views/meals.php');
}


public function assignToMeal()
{
    $this->ensureAuthenticated();

    if ($_SERVER['REQUEST_METHOD'] === 'POST') {
        $productId = $_POST['product_id'];
        $mealId = $_POST['meal_id'];
        $date = $_POST['date'] ?? date('Y-m-d');
        $userId = $_SESSION['user']['user_id'];
        $quantity = isset($_POST['quantity']) ? intval($_POST['quantity']) : 100; // Valeur par défaut : 100g

        // Vérifier que le repas appartient bien à l'utilisateur avant de l'assigner
        $meals = $this->productModel->getMeals($userId);
        $mealExists = false;

        foreach ($meals as $meal) {
            if ($meal['meal_id'] == $mealId) {
                $mealExists = true;
                break;
            }
        }

        if ($mealExists) {
            // Assigner le produit au repas avec la quantité définie
            $this->productModel->assignProductToMeal($productId, $mealId, $userId, $quantity);
            header("Location: index.php?action=mealsToday"); // Redirection vers la page des repas du jour
        } else {
            echo "Erreur : Vous ne pouvez pas assigner un produit à un repas que vous n'avez pas créé.";
        }
        exit();
        
    }
}







    
public function showMealsForToday()
{
    $this->ensureAuthenticated();
    $userId = $_SESSION['user']['user_id'];
    $mealsWithProducts = $this->productModel->getMealsWithProductsForToday($userId);
    include('views/mealsForToday.php');
}


public function viewMealsByDate()
{
    $this->ensureAuthenticated();

    $date = $_GET['date'] ?? date('Y-m-d');
    $userId = $_SESSION['user']['user_id'];

    // Récupérer les repas avec les aliments pour la date sélectionnée
    $mealsWithProducts = $this->productModel->getMealsWithProductsForDate($date, $userId);

    // Inclure la vue
    include 'views/meals_by_date.php';
}


    public function removeMeal()
    {
        $this->ensureAuthenticated();

        if ($_SERVER['REQUEST_METHOD'] === 'POST') {
            $mealId = $_POST['meal_id'];
            $this->productModel->removeMeal($mealId);
        }

        header('Location: index.php?action=meals');
        exit;
    }

    public function searchWithCode()
{
    if ($_SERVER['REQUEST_METHOD'] === 'POST') {
        $query = $_POST['query'] ?? '';
        $code = $_POST['code'] ?? '';

        // Vérifier si l'utilisateur a entré un code-barres ou un nom
        if (!empty($code)) {
            // Recherche par code-barres
            $products = $this->productModel->searchByCode($code);
        } elseif (!empty($query)) {
            // Vérifier si l'utilisateur a entré un code-barres dans la barre de recherche
            if (preg_match('/^\d{8,13}$/', $query)) {
                $products = $this->productModel->searchByCode($query);
            } else {
                $products = $this->productModel->search($query);
            }
        } else {
            echo "Veuillez entrer un nom ou un code-barres.";
            return;
        }

        // Vérifier si on a trouvé des produits
        if (!empty($products)) {
            include 'views/searchResults.php';
        } else {
            echo "Aucun produit trouvé. Essayez avec un autre code ou une autre recherche.";
        }
    } else {
        include 'views/searchForm.php';
    }
}




    public function showJournalByDate()
    {
        $this->ensureAuthenticated();

        $date = $_GET['date'] ?? date('Y-m-d'); 
        $userId = $_SESSION['user']['user_id']; 

        $products = $this->productModel->getJournalBySpecificDate($userId, $date);

        include('views/journal.php');
    }

    public function showTodayJournal()
    {
        $this->ensureAuthenticated();

        $userId = $_SESSION['user']['user_id']; 
        $today = date('Y-m-d'); 

        $products = $this->productModel->getJournalBySpecificDate($userId, $today);

        include('views/journal.php');
    } 
    public function showIMC()
    {
        $result = null;
    
        if ($_SERVER['REQUEST_METHOD'] === 'POST') {
            $weight = $_POST['weight'] ?? null;
            $height = $_POST['height'] ?? null;
    
            if ($weight && $height) {
                $result = $this->productModel->calculateIMC($weight, $height);
            } else {
                $result = ['error' => 'Veuillez entrer des valeurs valides.'];
            }
        }
    
        include 'views/imc.php';
    }
    public function updateCalorieGoal() {
        if ($_SERVER['REQUEST_METHOD'] === 'POST' && isset($_SESSION['user']['user_id'])) {
            $userId = $_SESSION['user']['user_id'];
            $calorieGoal = $_POST['calorie_goal'] ?? 0;
    
            if ($calorieGoal > 0) {
                $this->userModel->setDailyCalorieGoal($userId, $calorieGoal);
                header("Location: index.php?action=imc");
                exit();
            } else {
                echo "Veuillez entrer un objectif calorique valide.";
            }
        } else {
            echo "Accès non autorisé.";
        }
    }
    public function convertUnit()
    {
        if ($_SERVER["REQUEST_METHOD"] === "POST") {
            $value = $_POST["value"] ?? null;
            $fromUnit = $_POST["fromUnit"] ?? null;
            $toUnit = $_POST["toUnit"] ?? null;
    
            if ($value === null || $fromUnit === null || $toUnit === null) {
                $result = ["error" => "Veuillez remplir tous les champs."];
            } else {
                $result = $this->productModel->convertUnit(floatval($value), $fromUnit, $toUnit);
            }
    
            echo json_encode($result);
            exit();
        }
    }
    




}   
