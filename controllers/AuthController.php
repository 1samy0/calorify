<?php

class AuthController {
    private $userModel;

    public function __construct($userModel) {
        $this->userModel = $userModel;
    }

    public function register() {
        if ($_SERVER['REQUEST_METHOD'] === 'POST') {
            $username = $_POST['username'];
            $email = $_POST['email'];
            $password = $_POST['password'];

            if ($this->userModel->createUser($username, $email, $password)) {
                header('Location: index.php?action=login');
                exit();
            } else {
                echo "Erreur lors de l'inscription.";
            }
        } else {
            include 'views/register.php';
        }
    }

    public function login()
    {
        if ($_SERVER['REQUEST_METHOD'] === 'POST') {
            $email = $_POST['email'] ?? '';
            $password = $_POST['password'] ?? '';
    
            // Récupérer l'utilisateur par e-mail
            $user = $this->userModel->getUserByEmail($email);
    
            if ($user && password_verify($password, $user['password'])) {
                // Assure que l'ID est bien stocké sous le bon nom
                $_SESSION['user'] = [
                    'user_id' => $user['user_id'] ?? $user['id'],  // Supporte les deux cas
                    'username' => $user['username'],
                    'email' => $user['email'],
                    'created_at' => $user['created_at'] ?? null,
                    'updated_at' => $user['updated_at'] ?? null
                ];
    
                header('Location: index.php?action=search');
                exit;
            } else {
                $message = 'Email ou mot de passe incorrect.';
            }
        }
        include('views/login.php');
    }
    


    public function logout() {
        if (session_status() === PHP_SESSION_NONE) {
            session_start();
        }
        session_destroy();
        header('Location: index.php?action=login');
    }
}
