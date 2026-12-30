<?php
// Démarrer la session si elle n'est pas encore active
if (session_status() === PHP_SESSION_NONE) {
    session_start();
}

// Vérification de connexion
$loggedIn = isset($_SESSION['user']) && isset($_SESSION['user']['user_id']);
?>

<!DOCTYPE html>
<html lang="fr">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>Repas du <?= htmlspecialchars($date) ?></title>
    <style>
        body {
            font-family: Arial, sans-serif;
            margin: 20px;
        }

        h1 {
            color: #2c3e50;
        }

        a {
            text-decoration: none;
            color: white;
            background-color: #3498db;
            padding: 10px 15px;
            border-radius: 5px;
            display: inline-block;
            margin-bottom: 20px;
        }

        .meal {
            margin-bottom: 30px;
            padding: 20px;
            background: #ecf0f1;
            border-radius: 10px;
        }

        .meal h2 {
            margin: 0;
            color: #2980b9;
        }

        .meal ul {
            list-style-type: none;
            padding: 0;
            margin-top: 10px;
        }

        .meal ul li {
            background: white;
            padding: 10px;
            margin-bottom: 5px;
            border-radius: 5px;
            border: 1px solid #bdc3c7;
        }

        .no-meals {
            background: #f5f5f5;
            padding: 20px;
            border-radius: 10px;
            color: #7f8c8d;
            text-align: center;
        }
    </style>
</head>
<body>

    <h1>Repas du <?= htmlspecialchars($date) ?></h1>

    <a href="index.php?action=showHistory">Voir l'historique</a>

    <?php if ($loggedIn): ?>
        <a href="index.php?action=journal">Retour au journal</a>
    <?php endif; ?>

    <?php if (!empty($mealsWithProducts)) : ?>
        <?php
        $currentMealId = null;
        $mealProducts = [];
        ?>
        <div>
            <?php foreach ($mealsWithProducts as $meal) : ?>
                <?php
                // Si c'est un nouveau repas, on affiche l'ancien et on réinitialise la liste des aliments
                if ($meal['meal_id'] !== $currentMealId) :
                    if (!empty($mealProducts)) :
                ?>
                        <ul>
                            <?php foreach ($mealProducts as $product) : ?>
                                <li><?= htmlspecialchars($product) ?></li>
                            <?php endforeach; ?>
                        </ul>
                    <?php endif; ?>

                    <!-- Nouveau repas -->
                    <div class="meal">
                        <h2><?= htmlspecialchars($meal['meal_name']) ?> (<?= htmlspecialchars($meal['meal_time']) ?>)</h2>
                    </div>

                    <?php
                    // Réinitialisation des aliments du repas
                    $mealProducts = [];
                    $currentMealId = $meal['meal_id'];
                endif;

                // Ajout des aliments associés au repas
                if (!empty($meal['product_name'])) {
                    $mealProducts[] = $meal['product_name'];
                }
                ?>
            <?php endforeach; ?>

            <!-- Affichage des derniers aliments du dernier repas -->
            <?php if (!empty($mealProducts)) : ?>
                <ul>
                    <?php foreach ($mealProducts as $product) : ?>
                        <li><?= htmlspecialchars($product) ?></li>
                    <?php endforeach; ?>
                </ul>
            <?php endif; ?>
        </div>
    <?php else : ?>
        <div class="no-meals">
            <p>Aucun repas enregistré pour cette date.</p>
        </div>
    <?php endif; ?>

</body>
</html>
