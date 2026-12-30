<?php
// Démarrer la session AVANT toute sortie HTML
if (session_status() === PHP_SESSION_NONE) {
    session_start();
}

// Vérification que l'utilisateur est connecté
if (!isset($_SESSION['user']) || !isset($_SESSION['user']['user_id'])) {
    header('Location: index.php?action=login');
    exit();
}

// Récupération de l'ID utilisateur connecté
$userId = $_SESSION['user']['user_id'];
?>

<h2>Journal des produits</h2>

<!-- Formulaire pour sélectionner une date spécifique -->
<form method="GET" action="index.php" style="margin-bottom: 20px;">
    <input type="hidden" name="action" value="journal">
    <label for="date">Afficher les produits pour une date spécifique :</label>
    <input type="date" name="date" id="date" value="<?= htmlspecialchars($_GET['date'] ?? date('Y-m-d')) ?>">
    <button type="submit" style="background-color: #8e44ad; color: white; padding: 5px 10px; border: none; border-radius: 5px; cursor: pointer;">
        Afficher
    </button>
</form>

<!-- Affichage des produits dans le journal -->
<?php if (!empty($products)) : ?>
    <ul>
        <?php foreach ($products as $product) : ?>
            <li>
                <strong><?= htmlspecialchars($product['product_name']) ?></strong>
                <p>Date ajoutée : <?= htmlspecialchars($product['timestamp']) ?></p>

                <!-- Formulaire pour assigner un aliment à un repas -->
                <form action="index.php?action=assignToMeal" method="POST" style="display:inline;">
                    <input type="hidden" name="product_id" value="<?= htmlspecialchars($product['id']) ?>">
                    <input type="hidden" name="date" value="<?= htmlspecialchars($_GET['date'] ?? date('Y-m-d')) ?>">

                    <label for="meal_id_<?= htmlspecialchars($product['id']) ?>">Choisir un repas :</label>
                    <select name="meal_id" id="meal_id_<?= htmlspecialchars($product['id']) ?>">
                        <?php if (!empty($meals)) : ?>
                            <?php foreach ($meals as $meal) : ?>
                                <!-- ✅ Vérification que seul l'utilisateur peut voir SES repas -->
                                <?php if ($meal['user_id'] == $userId) : ?>
                                    <option value="<?= htmlspecialchars($meal['meal_id']) ?>" 
                                        <?= isset($product['meal_id']) && $product['meal_id'] == $meal['meal_id'] ? 'selected' : '' ?>>
                                        <?= htmlspecialchars($meal['meal_name']) ?> (<?= htmlspecialchars($meal['meal_time']) ?>)
                                    </option>
                                <?php endif; ?>
                            <?php endforeach; ?>
                        <?php else : ?>
                            <option disabled>Aucun repas disponible</option>
                        <?php endif; ?>
                    </select>

                    <!-- ✅ Champ pour la quantité en grammes -->
                    <label for="quantity_<?= htmlspecialchars($product['id']) ?>">Quantité (g) :</label>
                    <input type="number" name="quantity" id="quantity_<?= htmlspecialchars($product['id']) ?>" value="100" min="1" required>

                    <button type="submit" style="background-color: #3498db; color: white; padding: 5px 10px; border: none; border-radius: 5px; cursor: pointer;">
                        Assigner
                    </button>
                </form>

               <!-- Formulaire pour retirer l'aliment -->
<form action="index.php?action=removeFromJournal" method="POST" style="display:inline;">
    <input type="hidden" name="product_id" value="<?= htmlspecialchars($product['id']) ?>">
    <input type="hidden" name="meal_id" value="<?= htmlspecialchars($product['meal_id'] ?? '') ?>">
    <button type="submit" style="background-color: #e74c3c; color: white; padding: 5px 10px; border: none; border-radius: 5px; cursor: pointer;">
        Retirer
    </button>
</form>

            </li>
        <?php endforeach; ?>
    </ul>
<?php else : ?>
    <p>Aucun produit dans le journal pour la période sélectionnée.</p>
<?php endif; ?>
<h2>Convertisseur d'Unités</h2>

<form id="convertForm">
    <label for="convertValue">Valeur :</label>
    <input type="number" id="convertValue" name="value" required>

    <label for="fromUnit">De :</label>
    <select id="fromUnit" name="fromUnit">
        <option value="g">Grammes (g)</option>
        <option value="kg">Kilogrammes (kg)</option>
        <option value="lb">Livres (lb)</option>
        <option value="oz">Onces (oz)</option>
        <option value="ml">Millilitres (ml)</option>
        <option value="l">Litres (l)</option>
        <option value="verre">Verre (200ml)</option>
        <option value="bol">Bol (400ml)</option>
        <option value="tasse">Tasse (240ml)</option>
        <option value="tbsp">Cuillères à soupe (15ml)</option>
        <option value="tsp">Cuillères à café (5ml)</option>
    </select>

    <label for="toUnit">Vers :</label>
    <select id="toUnit" name="toUnit">
        <option value="g">Grammes (g)</option>
        <option value="kg">Kilogrammes (kg)</option>
        <option value="lb">Livres (lb)</option>
        <option value="oz">Onces (oz)</option>
        <option value="ml">Millilitres (ml)</option>
        <option value="l">Litres (l)</option>
        <option value="verre">Verre (200ml)</option>
        <option value="bol">Bol (400ml)</option>
        <option value="tasse">Tasses (240ml)</option>
        <option value="tbsp">Cuillères à soupe (15ml)</option>
        <option value="tsp">Cuillères à café (5ml)</option>
    </select>

    <button type="submit">Convertir</button>
</form>

<h3>Résultat :</h3>
<p id="conversionResult">---</p>

<script>
document.getElementById("convertForm").addEventListener("submit", function(event) {
    event.preventDefault();
    
    let formData = new FormData(this);

    fetch("index.php?action=convertUnit", {
        method: "POST",
        body: formData
    })
    .then(response => response.json())
    .then(data => {
        let resultElement = document.getElementById("conversionResult");
        if (data.error) {
            resultElement.innerHTML = "<span style='color: red;'>" + data.error + "</span>";
        } else {
            resultElement.innerHTML = formData.get("value") + " " + formData.get("fromUnit") +
                " = <strong>" + data.convertedValue + " " + data.unit + "</strong>";
        }
    })
    .catch(error => console.error("Erreur:", error));
});
</script>


<!-- Lien pour revenir à la page de recherche -->
<p>
    <a href="index.php?action=search" style="display:inline-block; margin-top: 20px; background-color: #2ecc71; color: white; text-decoration: none; padding: 10px 15px; border-radius: 5px;">
        Retour à la recherche de produit
    </a>
</p>

<!-- Lien pour accéder à l'historique -->
<p>
    <a href="index.php?action=showHistory" style="display:inline-block; margin-top: 10px; background-color: #9b59b6; color: white; text-decoration: none; padding: 10px 15px; border-radius: 5px;">
        Voir l'historique
    </a>
</p>

<!-- Lien vers la page des repas de la journée -->
<p>
    <a href="index.php?action=mealsToday" style="display:inline-block; margin-top: 10px; background-color: #3498db; color: white; text-decoration: none; padding: 10px 15px; border-radius: 5px;">
        Voir les repas d'aujourd'hui
    </a>
</p>
