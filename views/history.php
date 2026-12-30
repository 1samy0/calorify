<?php 
if (session_status() === PHP_SESSION_NONE) {
    session_start();
}

// Vérifier si l'utilisateur est connecté
if (!isset($_SESSION['user'])) {
    header('Location: index.php?action=login');
    exit();
}

// Vérification si l'historique contient des repas
if (!empty($history)) {
    // Récupération du total calorique journalier (valeur présente sur n'importe quelle ligne)
    $totalCaloriesDay = $history[0]['total_calories_day'] ?? 0;
?>
    <div class="total-calories-day" style="background: #e74c3c; color: white; padding: 15px; text-align: center; border-radius: 5px; font-size: 20px; margin-bottom: 20px;">
        <strong>Total des calories consommées aujourd'hui : <?= htmlspecialchars($totalCaloriesDay) ?> kcal</strong>
    </div>
<?php } 

// Récupérer la date sélectionnée
$selectedDate = $_GET['date'] ?? date('Y-m-d');
?>

<!DOCTYPE html>
<html lang="fr">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>Historique des repas</title>
    <style>
        body {
            font-family: Arial, sans-serif;
            margin: 20px;
        }

        h1 {
            color: #2c3e50;
        }

        .calendar-form {
            margin-bottom: 20px;
        }

        .meal-container {
            background: #ecf0f1;
            padding: 15px;
            border-radius: 10px;
            margin-bottom: 20px;
        }

        .meal-container h2 {
            color: #2980b9;
            margin: 0;
        }

        .product-list {
            display: flex;
            flex-wrap: wrap;
            gap: 15px;
            margin-top: 10px;
            justify-content: flex-start;
        }

        .product-item {
            background: white;
            padding: 10px;
            border-radius: 8px;
            display: flex;
            flex-direction: column;
            align-items: center;
            text-align: center;
            width: 160px;
            box-shadow: 2px 2px 5px rgba(0, 0, 0, 0.1);
        }

        .product-item img {
            width: 100px;
            height: 100px;
            object-fit: cover;
            border-radius: 5px;
            margin-bottom: 5px;
        }

        .total-calories {
            background: #2ecc71;
            color: white;
            padding: 10px;
            border-radius: 5px;
            font-weight: bold;
            text-align: center;
            margin-top: 10px;
        }

        a {
            text-decoration: none;
            color: white;
            background-color: #3498db;
            padding: 10px 15px;
            border-radius: 5px;
            display: inline-block;
            margin-top: 20px;
        }
    </style>
</head>
<body>
    <h1>Historique des repas</h1>

    <!-- Formulaire de sélection de date -->
    <form method="GET" action="index.php" class="calendar-form">
        <input type="hidden" name="action" value="showHistory">
        <label for="date">Sélectionnez une date :</label>
        <input type="date" name="date" id="date" value="<?= htmlspecialchars($selectedDate) ?>">
        <button type="submit" style="background-color: #8e44ad; color: white; padding: 5px 10px; border: none; border-radius: 5px; cursor: pointer;">
            Afficher
        </button>
    </form>

    <!-- Affichage des repas enregistrés -->
    <?php if (!empty($history)) : ?>
        <?php foreach ($history as $meal) : ?>
            <div class="meal-container">
                <h2><?= htmlspecialchars($meal['meal_name']) ?> - <?= htmlspecialchars($meal['meal_time']) ?></h2>

                <!-- Total des calories du repas -->
                <div class="total-calories">
                    Total des calories consommées pour ce repas : <?= htmlspecialchars($meal['total_calories'] ?? 0) ?> kcal
                </div>

                <!-- Liste des aliments du repas -->
                <div class="product-list">
                    <?php 
                    if (!empty($meal['products'])) :
                        // Décomposer les données stockées sous forme de chaînes séparées par '|'
                        $products = explode('|', $meal['products']);
                        $images = explode('|', $meal['images']);
                        $quantities = explode('|', $meal['quantities']);
                        $calories = explode('|', $meal['calories']);
                        $carbohydrates = explode('|', $meal['carbohydrates']);
                        $fats = explode('|', $meal['fats']);
                        $proteins = explode('|', $meal['proteins']);
                        $nutriscores = explode('|', $meal['nutriscores']);

                        for ($i = 0; $i < count($products); $i++) :
                            // Vérification que les index existent pour éviter les erreurs
                            $image = isset($images[$i]) ? htmlspecialchars($images[$i]) : 'default.jpg';
                            $quantity = isset($quantities[$i]) ? htmlspecialchars($quantities[$i]) : 'N/A';
                            $calorie = isset($calories[$i]) ? htmlspecialchars($calories[$i]) : 'N/A';
                            $carb = isset($carbohydrates[$i]) ? htmlspecialchars($carbohydrates[$i]) : 'N/A';
                            $fat = isset($fats[$i]) ? htmlspecialchars($fats[$i]) : 'N/A';
                            $protein = isset($proteins[$i]) ? htmlspecialchars($proteins[$i]) : 'N/A';
                            $nutriscore = isset($nutriscores[$i]) ? strtoupper(htmlspecialchars($nutriscores[$i])) : 'N/A';
                    ?>
                            <div class="product-item">
                                <img src="<?= $image ?>" alt="<?= htmlspecialchars($products[$i]) ?>">
                                <strong><?= htmlspecialchars($products[$i]) ?></strong>
                                <p>Quantité : <?= $quantity ?> g</p>
                                <p>Calories : <?= $calorie ?> kcal</p>
                                <p>Glucides : <?= $carb ?> g</p>
                                <p>Lipides : <?= $fat ?> g</p>
                                <p>Protéines : <?= $protein ?> g</p>
                                <p>Nutri-Score : <?= $nutriscore ?></p>
                            </div>
                    <?php 
                        endfor;
                    else :
                        echo "<p>Aucun aliment assigné à ce repas.</p>";
                    endif;
                    ?>
                </div>
            </div>
        <?php endforeach; ?>
    <?php else : ?>
        <p>Aucun repas enregistré pour cette date.</p>
    <?php endif; ?>

    <a href="index.php?action=journal">Retour au journal</a>
</body>
</html>
