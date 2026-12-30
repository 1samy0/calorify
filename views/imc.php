<?php
if (session_status() === PHP_SESSION_NONE) {
    session_start();
}

// Vérifier si l'utilisateur est connecté
$loggedIn = isset($_SESSION['user']) && isset($_SESSION['user']['user_id']);
$calorieGoal = $loggedIn && isset($_SESSION['user']['daily_calorie_goal']) ? $_SESSION['user']['daily_calorie_goal'] : 0;
?>

<div class="imc-calculator">
    <h2>Calculateur d'IMC</h2>

    <form method="POST" action="">
        <label for="weight">Poids (en kg) :</label>
        <input type="number" name="weight" id="weight" placeholder="Entrez votre poids" required>

        <label for="height">Taille (en cm) :</label>
        <input type="number" name="height" id="height" placeholder="Entrez votre taille" required>

        <button type="submit">Calculer</button>
    </form>

    <?php if (!empty($result)): ?>
        <?php if (isset($result['error'])): ?>
            <div class="error"><?= htmlspecialchars($result['error']) ?></div>
        <?php else: ?>
            <div class="result">
                Votre IMC est de <strong><?= htmlspecialchars($result['imc']) ?></strong>.
                Interprétation : <strong><?= htmlspecialchars($result['interpretation']) ?></strong>.
            </div>
        <?php endif; ?>
    <?php endif; ?>
</div>
<!-- Formulaire pour définir l'objectif calorique -->
<h2>Définir un Objectif Calorique</h2>
<p>Objectif calorique : <?= htmlspecialchars((string) $calorieGoal) ?> kcal</p>


<form action="index.php?action=updateCalorieGoal" method="POST">
    <label for="calorie_goal">Objectif calorique journalier (kcal) :</label>
    <input type="number" name="calorie_goal" id="calorie_goal" required>
    <button type="submit">Enregistrer</button>
</form>
<p>
    <a href="index.php?action=search" style="display:inline-block; margin-top: 20px; background-color: #2ecc71; color: white; text-decoration: none; padding: 10px 15px; border-radius: 5px;">
        Retour à la recherche de produit
    </a>
</p>
