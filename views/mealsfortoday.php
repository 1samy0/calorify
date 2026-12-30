<?php 
if (session_status() === PHP_SESSION_NONE) {
    session_start();
}
?>

<h2>Repas de la journée</h2>

<?php if (!empty($mealsWithProducts)) : ?>
    <div>
        <?php
            $currentMealId = null;
            $mealProducts = [];
        ?>
        
        <?php foreach ($mealsWithProducts as $meal) : ?>
            <?php
                // Si on change de repas, on affiche les produits de l'ancien repas
                if ($meal['meal_id'] !== $currentMealId) :
                    if ($currentMealId !== null) :
            ?>
                        <ul>
                            <?php if (!empty($mealProducts)) : ?>
                                <?php foreach ($mealProducts as $product) : ?>
                                    <li><?= htmlspecialchars($product) ?></li>
                                <?php endforeach; ?>
                            <?php else : ?>
                                <li>Aucun produit associé</li>
                            <?php endif; ?>
                        </ul>
                    <?php endif; ?>

                    <!-- Affichage du nouveau repas -->
                    <h3><?= htmlspecialchars($meal['meal_name']) ?> (<?= htmlspecialchars($meal['meal_time']) ?>)</h3>

                    <?php
                    // Réinitialisation des produits pour le nouveau repas
                    $mealProducts = [];
                    $currentMealId = $meal['meal_id'];
                endif;

                // Ajoute le produit à la liste du repas
                if (!empty($meal['product_name'])) {
                    $mealProducts[] = $meal['product_name'];
                }
            ?>
        <?php endforeach; ?>

        <!-- Affichage des produits du dernier repas -->
        <ul>
            <?php if (!empty($mealProducts)) : ?>
                <?php foreach ($mealProducts as $product) : ?>
                    <li><?= htmlspecialchars($product) ?></li>
                <?php endforeach; ?>
            <?php else : ?>
                <li>Aucun produit associé</li>
            <?php endif; ?>
        </ul>
    </div>
<?php else : ?>
    <p>Aucun repas ajouté aujourd'hui.</p>
<?php endif; ?>

<!-- Lien pour revenir à la page principale -->
<p>
    <a href="index.php?action=journal" style="display:inline-block; margin-top: 20px; background-color: #2ecc71; color: white; text-decoration: none; padding: 10px 15px; border-radius: 5px;">
        Retour au journal
    </a>
</p>
