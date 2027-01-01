<?php
// Tests des calculs de Calorify. Usage : php tests/tests.php

require __DIR__ . '/../models/ProductModel.php';

$erreurs = 0;

function verifier($description, $obtenu, $attendu)
{
    global $erreurs;
    if ($obtenu === $attendu) {
        echo "[OK]     $description\n";
    } else {
        echo "[ERREUR] $description : obtenu " . var_export($obtenu, true) . ", attendu " . var_export($attendu, true) . "\n";
        $erreurs++;
    }
}

$calorify = new ProductModel(null);   // pas besoin de base de données pour ces calculs

// IMC : 70 kg pour 1,75 m = 22,86
$resultat = $calorify->calculateIMC(70, 175);
verifier("IMC de 70 kg pour 175 cm", $resultat['imc'], 22.86);
verifier("IMC de 22,86 = corpulence normale", $resultat['interpretation'], 'Corpulence normale');
verifier("Une taille de 0 est refusée", isset($calorify->calculateIMC(70, 0)['error']), true);

// Conversions
verifier("2 kg = 2000 g", $calorify->convertUnit(2, 'kg', 'g')['convertedValue'], 2000.0);
verifier("1 verre = 200 ml", $calorify->convertUnit(1, 'verre', 'ml')['convertedValue'], 200.0);
verifier("Une unité inconnue est refusée", isset($calorify->convertUnit(1, 'pelle', 'g')['error']), true);

exit($erreurs > 0 ? 1 : 0);
