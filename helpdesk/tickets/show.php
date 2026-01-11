<?php
require_once __DIR__ . '/../config/db.php';

function showAllTickets()
{
    $db = DATABASE::getConnexion();

    $stmt = $db->prepare('SELECT * FROM tickets');
    $stmt->execute();

    $result = $stmt->fetchAll(PDO::FETCH_ASSOC);

    return $result;
}
