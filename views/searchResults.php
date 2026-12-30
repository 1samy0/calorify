<!DOCTYPE html>
<html lang="en">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>Résultats de recherche</title>
    <style>   
        body {
            font-family: Arial, sans-serif;
            margin: 20px;
        }
        h1 {
            color: #2c3e50;
        }
        ul {
            list-style: none;
            padding: 0;
        }
        li {
            margin-bottom: 15px;
            background: #ecf0f1;
            padding: 10px;
            border-radius: 5px;
        }
        a, button {
            background-color: #3498db;
            color: white;
            text-decoration: none;
            padding: 5px 10px;
            border-radius: 5px;
            border: none;
            cursor: pointer;
        }
        a:hover, button:hover {
            background-color: #2980b9;
        }
    </style>
</head>
<body>
    <h1>Résultats de recherche</h1>
    <a href="index.php">Retour</a>

    <?php if (!empty($products)): ?>
        <ul>
            <?php 
            foreach ($products as $product): ?>
                <li>
                    <h2>Nom du produit : <?= htmlspecialchars($product['product_name']) ?></h2>
                    <p><strong>Code-barres : </strong><?= htmlspecialchars($product['code']) ?></p>
                    <p><strong>Nutri-Score : </strong><?= htmlspecialchars($product['nutriscore_grade']) ?></p>
                    <p><strong>Calories : </strong><?= htmlspecialchars($product['energy_100g']) ?> kcal</p>
                    <p><strong>Graisses : </strong><?= htmlspecialchars($product['fat_100g']) ?> g</p>
                    <p><strong>Protéines : </strong><?= htmlspecialchars($product['proteins_100g']) ?> g</p>
                    <p><strong>Glucides : </strong><?= htmlspecialchars($product['carbohydrates_100g']) ?> g</p>

                    <!-- Afficher l'image du produit si elle existe -->
                    <?php if (!empty($product['image_url'])): ?>
                        <img src="<?= htmlspecialchars($product['image_url']) ?>" alt="Image du produit" style="max-width: 300px; max-height: 300px; margin-top: 10px;">
                    <?php else: ?>
                        <p>Aucune image disponible pour ce produit.</p>
                    <?php endif; ?>

                    <!-- Formulaire pour ajouter au journal -->
                    <form action="index.php?action=addToJournal" method="POST">
                        <input type="hidden" name="product_name" value="<?= htmlspecialchars($product['product_name']) ?>">
                        <input type="hidden" name="code" value="<?= htmlspecialchars($product['code']) ?>">
                        <button type="submit">Ajouter au journal</button>
                    </form>
                </li>
            <?php endforeach; ?>
        </ul>
    <?php else : ?>
        <p>Aucun produit trouvé. Essayez avec un autre code ou une autre recherche.</p>
    <?php endif; ?>

</body>
</html>
