<?php

class UserModel {
    private $db;

    public function __construct($db) {
        $this->db = $db;
    }

    public function createUser($username, $email, $password) {
        $query = $this->db->prepare("INSERT INTO users (username, email, password) VALUES (:username, :email, :password)");
        return $query->execute([
            'username' => $username,
            'email' => $email,
            'password' => password_hash($password, PASSWORD_BCRYPT),
        ]);
    }

    public function getUserByEmail($email) {
        $query = $this->db->prepare("SELECT * FROM users WHERE email = :email");
        $query->execute(['email' => $email]);
        return $query->fetch(PDO::FETCH_ASSOC);
    }public function getUserByUsername($username)
    {
        $query = "SELECT * FROM users WHERE username = :username";
        $stmt = $this->db->prepare($query);
        $stmt->bindParam(':username', $username, PDO::PARAM_STR);
        $stmt->execute();

        // Vérifie si un utilisateur est trouvé et retourne le résultat
        return $stmt->fetch(PDO::FETCH_ASSOC);
    }public function setDailyCalorieGoal($userId, $calorieGoal) {
        $stmt = $this->db->prepare("UPDATE users SET daily_calorie_goal = :calorie_goal WHERE user_id = :user_id");
        $stmt->execute([
            ':calorie_goal' => $calorieGoal,
            ':user_id' => $userId
        ]);
    
        // Mettre à jour la session pour refléter le nouvel objectif
        $_SESSION['user']['daily_calorie_goal'] = $calorieGoal;
    }
    
    
    public function getDailyCalorieGoal($userId)
    {
        $stmt = $this->db->prepare("SELECT daily_calorie_goal FROM users WHERE user_id = ?");
        $stmt->execute([$userId]);
        return $stmt->fetchColumn();
    }
    


}
