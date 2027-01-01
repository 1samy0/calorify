<?php
ini_set('display_errors', 1);
error_reporting(E_ALL);

require 'models/ProductModel.php';
require 'models/UserModel.php';
require 'controllers/ProductController.php';
require 'controllers/AuthController.php';

// Connexion à la base de données
try {
    // Adresse et identifiants de la base : donnés par Docker, sinon ceux de XAMPP par défaut
    $host = getenv('DB_HOST') ?: 'localhost';
    $user = getenv('DB_USER') ?: 'root';
    $password = getenv('DB_PASSWORD') ?: '';
    $db = new PDO("mysql:host=$host;dbname=calorify;charset=utf8mb4", $user, $password);
    $db->setAttribute(PDO::ATTR_ERRMODE, PDO::ERRMODE_EXCEPTION);
} catch (Exception $e) {
    error_log($e->getMessage());   // le détail va dans les journaux, pas sur la page
    die('Erreur : la base de données ne répond pas.');
}

// Initialisation
$productModel = new ProductModel($db);
$userModel = new UserModel($db);
$productController = new ProductController($productModel, $userModel);
$authController = new AuthController($userModel);

// Démarrer la session
if (session_status() === PHP_SESSION_NONE) {
    session_start();
}

// Vérification de session pour les actions nécessitant une connexion
function ensureAuthenticated() {
    if (!isset($_SESSION['user'])) {
        header('Location: index.php?action=login');
        exit;
    }
}

// Routing
$action = $_GET['action'] ?? 'search';

try {
    switch ($action) {
        case 'register':
            // Gestion de l'inscription
            $authController->register();
            break;

        case 'login':
            // Gestion de la connexion
            $authController->login();
            break;

        case 'logout':
            // Gestion de la déconnexion
            $authController->logout();
            break;

        case 'search':
            // Recherche de produits par nom
            if ($_SERVER['REQUEST_METHOD'] === 'POST') {
                $query = $_POST['query'] ?? '';
                $productController->search($query);
            } else {
                include('views/searchForm.php');
            }
            break;

            case 'searchWithCode':
                ensureAuthenticated();
                if ($_SERVER['REQUEST_METHOD'] === 'POST') {
                    $query = $_POST['query'] ?? '';
                    $code = $_POST['code'] ?? null;
                    
                    if (!empty($code)) {
                        $productController->searchWithCode($query, $code); // Recherche par code-barres
                    } else {
                        $productController->search($query); // Recherche par nom si pas de code-barres
                    }
                } else {
                    include('views/searchForm.php');
                }
                break;
            
            
                

        case 'imc':
            // Affichage de la page de calcul de l'IMC
            $productController->showIMC();
            break;
            case 'updateCalorieGoal':
                // Mise à jour de l'objectif calorique journalier
                ensureAuthenticated();
                $productController->updateCalorieGoal();
                break;
                case "convertUnit":
                    $productController->convertUnit();
                    break;
                

        case 'addToJournal':
        case 'journal':
        case 'removeFromJournal':
        case 'showHistory':
        case 'meals':
        case 'createMeal':
        case 'assignToMeal':
        case 'mealsToday':
        case 'viewMealsByDate':
        case 'removeMeal':
        case 'journalByDate':
            // Vérification si l'utilisateur est connecté
            ensureAuthenticated();

            switch ($action) {
                case 'addToJournal':
                    $productController->addToJournal();
                    break;
                case 'journal':
                    $productController->showJournal();
                    break;
                case 'removeFromJournal':
                    $productController->removeFromJournal();
                    break;
                case 'showHistory':
                    $productController->showHistory();
                    break;
                case 'meals':
                    $productController->showMeals();
                    break;
                case 'createMeal':
                    $productController->createMeal();
                    break;
                case 'assignToMeal':
                    $productController->assignToMeal();
                    break;
                case 'mealsToday':
                    $productController->showMealsForToday();
                    break;
                case 'viewMealsByDate':
                    $date = $_GET['date'] ?? null;
                    if ($date) {
                        $productController->viewMealsByDate($date);
                    } else {
                        echo "Aucune date fournie.";
                    }
                    break;
                case 'removeMeal':
                    $productController->removeMeal();
                    break;
                case 'journalByDate':
                    $date = $_GET['date'] ?? null;
                    if ($date) {
                        $productController->showJournalByDate($date);
                    } else {
                        echo "Veuillez sélectionner une date.";
                    }
                    break;
            }
            break;

        default:
            echo "Action non valide.";
    }
} catch (Exception $e) {
    // Gérer les erreurs globales
    echo "Une erreur est survenue : " . htmlspecialchars($e->getMessage());
}
