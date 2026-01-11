<?php
session_start();
require_once __DIR__ . '/../config/db.php';

if ($_SERVER['REQUEST_METHOD'] === 'POST' && isset($_POST['login'])) {

    $username = trim($_POST['username'] ?? '');
    $password = $_POST['password'] ?? '';

    $db = DATABASE::getConnexion();

    $stmt = $db->prepare('SELECT * FROM users WHERE username = :username');
    $stmt->execute(['username' => $username]);
    $user = $stmt->fetch();

    if ($user && password_verify($password, $user['password_hash'])) {
        $_SESSION['user'] = [
            'id' => (int)$user['Id_users'],
            'username' => $user['username'],
            'role' => (int)$user['role'],
            'created_at' => (int)$user['created_at']

        ];
        header('Location: ../tickets/index.php');
        exit;
    } else {
        header('Location: ../public/connexion.php');
        exit;
    }
}
