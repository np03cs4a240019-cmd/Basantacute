<?php
require 'connect.php';

if ($_SERVER['REQUEST_METHOD'] === 'POST') {
    $stmt = $pdo->prepare('DELETE FROM Terios WHERE employeeID = ?');
    $stmt->execute([$_POST['id']]);
}

header('Location: index.php');
exit;