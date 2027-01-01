<?php
// Démarrer la session AVANT toute sortie HTML
if (session_status() === PHP_SESSION_NONE) {
    session_start();
}

// DEBUG : Affichage des données de session (décommente si besoin pour voir les valeurs stockées)
// echo '<pre>';
// var_dump($_SESSION);
// echo '</pre>';

// Vérification de connexion
$loggedIn = isset($_SESSION['user']) && (isset($_SESSION['user']['user_id']) || isset($_SESSION['user']['id']));
$user = $loggedIn ? $_SESSION['user'] : null;
?>

<!DOCTYPE html>
<html lang="fr">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>Recherche d'Aliments</title>
    <script src="https://cdnjs.cloudflare.com/ajax/libs/quagga/0.12.1/quagga.min.js"
            integrity="sha512-bCsBoYoW6zE0aja5xcIyoCDPfT27+cGr7AOCqelttLVRGay6EKGQbR6wm6SUcUGOMGXJpj+jrIpMS6i80+kZPw=="
            crossorigin="anonymous"></script>
    <style>
        body {
            font-family: Arial, sans-serif;
            margin: 20px;
        }

        h1 {
            color: #2c3e50;
        }

        button, a {
            background-color: #3498db;
            color: white;
            text-decoration: none;
            padding: 10px 15px;
            border-radius: 5px;
            border: none;
            display: inline-block;
            margin-top: 10px;
            cursor: pointer;
        }

        button:hover, a:hover {
            background-color: #2980b9;
        }

        #scanner {
            width: 100%;
            max-width: 600px;
            margin: 20px auto;
            border: 2px solid #3498db;
            display: none;
        }

        #result {
            margin-top: 20px;
            font-size: 1.2rem;
            color: #2c3e50;
        }

        .auth-container {
            display: flex;
            justify-content: space-between;
            align-items: center;
            margin-bottom: 20px;
        }

        .auth-container a {
            margin-left: 10px;
            background-color: #e74c3c;
        }

        .auth-container a:hover {
            background-color: #c0392b;
        }
    </style>
</head>
<body>

<div class="auth-container">
    <?php if ($loggedIn): ?>
        <span>Bienvenue, <?= htmlspecialchars($user['username']) ?> !</span>
        <a href="index.php?action=logout">Se déconnecter</a>
    <?php else: ?>
        <a href="index.php?action=login">Se connecter</a>
    <?php endif; ?>
</div>

<h1>Rechercher un aliment</h1>

<!-- Formulaire de recherche classique -->
<form action="index.php?action=searchWithCode" method="POST">
    <label for="searchQuery">Nom ou code-barres</label>
    <input type="text" name="query" id="searchQuery" placeholder="Rechercher par nom ou code-barres...">
    <button type="submit">Rechercher</button>
</form>



<!-- Formulaire de recherche par code-barres -->
<h2>Ou scannez un code-barres</h2>
<button id="startScan">Activer le scanner</button>
<div id="scanner"></div>
<p id="result"></p>

<!-- Boutons de navigation (disponibles uniquement si connecté) -->
<?php if ($loggedIn): ?>
    <p>
        <a href="index.php?action=meals">Ajouter un repas</a>
    </p>
    <p>
        <a href="index.php?action=mealsToday">Voir les repas d'aujourd'hui</a>
    </p>
    <p>
        <a href="index.php?action=journal">Aller au journal</a>
    </p>
    
<a href="index.php?action=imc" style="background-color: #8e44ad; color: white; padding: 10px 15px; border-radius: 5px; text-decoration: none;">
    Accéder au calculateur d'IMC
</a>



<?php else: ?>
    <p><strong>Connectez-vous pour accéder aux fonctionnalités !</strong></p>
<?php endif; ?>

<script>
    const scannerElement = document.getElementById('scanner');
    const resultElement = document.getElementById('result');
    const startScanButton = document.getElementById('startScan');
    const searchQueryInput = document.getElementById('searchQuery'); // Champ texte pour la recherche
    const scannedCodeInput = document.createElement('input'); // Champ caché pour stocker le code scanné

    let scannerActive = false;

    // Ajouter un champ caché pour stocker le code scanné dans le formulaire existant
    scannedCodeInput.type = 'hidden';
    scannedCodeInput.name = 'code';
    document.forms[0].appendChild(scannedCodeInput);

    startScanButton.addEventListener('click', () => {
        if (scannerActive) {
            stopScanner();
        } else {
            startScanner();
        }
    });

    function startScanner() {
        scannerElement.style.display = 'block';
        resultElement.innerHTML = '';
        startScanButton.textContent = 'Arrêter le scanner';
        scannerActive = true;

        Quagga.init({
            inputStream: {
                name: "Live",
                type: "LiveStream",
                target: scannerElement
            },
            decoder: {
                readers: ["ean_reader"] // Lecture des codes-barres type EAN (standards alimentaires)
            }
        }, function (err) {
            if (err) {
                console.error(err);
                resultElement.innerHTML = "❌ Erreur lors de l'initialisation du scanner.";
                stopScanner();
                return;
            }
            Quagga.start();
        });

        Quagga.onDetected((data) => {
            const code = data.codeResult.code;
            resultElement.innerHTML = `✅ Code-barres détecté : <strong>${code}</strong>`;
            stopScanner();

            // Remplir à la fois le champ de recherche et le champ caché avec le code détecté
            searchQueryInput.value = code;
            scannedCodeInput.value = code;

            // Envoyer automatiquement le formulaire après le scan
            document.forms[0].submit();
        });
    }

    function stopScanner() {
        Quagga.stop();
        scannerElement.style.display = 'none';
        startScanButton.textContent = 'Activer le scanner';
        scannerActive = false;
    }
</script>

</body>
</html>
