<h2>Gestion des repas</h2>

<!-- Formulaire pour créer un nouveau repas -->
<form action="index.php?action=createMeal" method="POST">
    <label for="meal_name">Nom du repas :</label>
    <input type="text" name="meal_name" id="meal_name" required>
    
    <label for="meal_time">Heure du repas :</label>
    <input type="time" name="meal_time" id="meal_time" required>
    
    <button type="submit">Ajouter un repas</button>
</form>

<!-- Liste des repas existants -->
<?php 
if (session_status() === PHP_SESSION_NONE) {
    session_start();
}
if (!empty($meals)) : ?> <!--Vérifie si la variable $meals contient des repas.-->
    <ul>
        <?php foreach ($meals as $meal) : ?> <!--Stocke chaque élément dans $meal.-->
            <li>
                <?= htmlspecialchars($meal['meal_name']) ?> à <?= htmlspecialchars($meal['meal_time']) ?> <!--Affiche le nom du repas et l'heure du repas.-->
                
                <!-- Formulaire pour retirer un repas -->
                <form action="index.php?action=removeMeal" method="POST" style="display:inline;">
                    <input type="hidden" name="meal_id" value="<?= htmlspecialchars($meal['meal_id']) ?>">
                    <button type="submit" style="background-color: #e74c3c; color: white; padding: 5px 10px; border: none; border-radius: 5px; cursor: pointer;">
                        Retirer
                    </button>
                </form>
            </li>
        <?php endforeach; ?>
    </ul>
<?php else : ?>
    <p>Aucun repas défini.</p>
<?php endif; ?>

<!-- Lien pour revenir à la recherche -->
<p>
    <a href="index.php?action=search" style="display:inline-block; margin-top: 20px; background-color: #2ecc71; color: white; text-decoration: none; padding: 10px 15px; border-radius: 5px;">
        Retour à la recherche de produit
    </a>
</p>
