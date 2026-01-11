<?php

if ($_SERVER['REQUEST_METHOD'] === 'POST' && isset($_POST['logout'])) {

    session_destroy();
    header('Location: ../public/connexion.php');
    exit;
}