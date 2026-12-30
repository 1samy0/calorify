<?php
class UserController {
    private $userModel;

    public function __construct($userModel) {
        $this->userModel = $userModel;
    }

    // Fonction d'inscription
    public function register()
    {
        if ($_SERVER['REQUEST_METHOD'] === 'POST') {
            // Récupérer le nom d'utilisateur et mot de passe
            $username = $_POST['username'] ?? '';
            $password = $_POST['password'] ?? '';
    
            // Hachage du mot de passe
            $hashedPassword = password_hash($password, PASSWORD_DEFAULT);
    
            // Insérer l'utilisateur dans la base de données
            $this->userModel->createUser($username, $hashedPassword);
    
            // Redirection vers la page de connexion
            header('Location: index.php?action=login');
            exit;
        } else {
            include 'views/register.php'; // Formulaire d'inscription
        }
    }
    

    // Fonction de connexion
    public function login()
    {
        if ($_SERVER['REQUEST_METHOD'] === 'POST') {
            $email = $_POST['email'] ?? '';
            $password = $_POST['password'] ?? '';
    
            // Récupérer l'utilisateur par e-mail
            $user = $this->userModel->getUserByEmail($email);
    
            if ($user && password_verify($password, $user['password'])) {
                // Authentification réussie
                $_SESSION['user'] = $user;
                header('Location: index.php?action=meals');
                exit;
            } else {
                // Authentification échouée
                $message = 'Nom d\'utilisateur ou mot de passe incorrect.';
            }
        }
    
        include('views/login.php');
    }
    


    // Fonction de déconnexion
    public function logout() {
        session_start();
        session_destroy();
        header('Location: index.php?action=login');
        exit;
    }
}
