<?php
// Démarrer la session AVANT toute sortie HTML
if (session_status() === PHP_SESSION_NONE) {
    session_start();
}

// Vérification de connexion
$loggedIn = isset($_SESSION['user']) && (isset($_SESSION['user']['user_id']) || isset($_SESSION['user']['id']));
$user = $loggedIn ? $_SESSION['user'] : null;
?>

<!DOCTYPE html>
<html lang="fr">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>Connexion | Calorify</title>
    <style>
        /* 🌿 Style général */
        body {
            font-family: -apple-system, BlinkMacSystemFont, "Segoe UI", Roboto, "Helvetica Neue", Arial, sans-serif;
            margin: 0;
            padding: 0;
            background: linear-gradient(160deg, #e3e3e3, #f7f7f7);
            color: #333;
            text-align: center;
        }

        /* 📦 Conteneur principal */
        .container {
            max-width: 400px;
            margin: 50px auto;
            padding: 30px;
            background: white;
            border-radius: 10px;
            box-shadow: 0px 8px 20px rgba(0, 0, 0, 0.1);
            transition: transform 0.3s ease, box-shadow 0.3s ease;
        }

        /* Effet léger d'animation */
        .container:hover {
            transform: translateY(-3px);
            box-shadow: 0px 12px 25px rgba(0, 0, 0, 0.15);
        }

        h1 {
            font-size: 1.8rem;
            font-weight: 600;
            margin-bottom: 20px;
            color: #2c3e50;
        }

        /* 🏷️ Labels */
        label {
            font-size: 0.9rem;
            font-weight: bold;
            display: block;
            margin-bottom: 5px;
            text-align: left;
            color: #444;
        }

        /* 🔲 Champs de saisie */
        input[type="email"], input[type="password"] {
            width: 100%;
            padding: 12px;
            margin-bottom: 15px;
            border-radius: 8px;
            border: 1px solid #ccc;
            font-size: 1rem;
            text-align: left;
            outline: none;
            background: #f9f9f9;
            color: #333;
            transition: border 0.3s ease, box-shadow 0.3s ease;
        }

        /* Effet d'interaction */
        input[type="email"]:focus, input[type="password"]:focus {
            border-color: #3498db;
            box-shadow: 0 0 8px rgba(52, 152, 219, 0.3);
        }

        /* 🔥 Bouton de connexion */
        button {
            width: 100%;
            padding: 12px;
            border-radius: 8px;
            border: none;
            font-size: 1rem;
            font-weight: bold;
            cursor: pointer;
            background: #3498db;
            color: white;
            transition: all 0.3s ease;
            box-shadow: 0px 4px 10px rgba(52, 152, 219, 0.3);
        }

        button:hover {
            background: #2980b9;
            box-shadow: 0px 6px 15px rgba(41, 128, 185, 0.4);
        }

        /* 🔗 Liens */
        .links {
            margin-top: 20px;
            font-size: 0.9rem;
        }

        a {
            color: #3498db;
            font-weight: bold;
            text-decoration: none;
            transition: color 0.3s ease;
        }

        a:hover {
            color: #1d6fa5;
            text-decoration: underline;
        }

        /* Icônes */
        .icon {
            width: 18px;
            height: 18px;
            vertical-align: middle;
            margin-right: 5px;
        }

    </style>
</head>
<body>

    <div class="container">
        <h1>Se connecter</h1>

        <!-- Vérification de connexion -->
        <?php if ($loggedIn): ?>
            <p>👤 Déjà connecté en tant que <strong><?= htmlspecialchars($user['username']) ?></strong></p>
            <a href="index.php?action=logout" class="logout-button">🚪 Déconnexion</a>
        <?php else: ?>

        <form action="index.php?action=login" method="POST">
            <label for="email">📧 Email</label>
            <input type="email" name="email" id="email" required>

            <label for="password">🔒 Mot de passe</label>
            <input type="password" name="password" id="password" required>

            <button type="submit">🚀 Connexion</button>
        </form>

        <div class="links">
            <p>👤 Pas encore inscrit ? <a href="index.php?action=register">Créer un compte</a></p>
            <p>🔍 <a href="index.php?action=search">Retour à la recherche</a></p>
        </div>

        <?php endif; ?>
    </div>

</body>
</html>
