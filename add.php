<?php
require 'connect.php';

if ($_SERVER['REQUEST_METHOD'] === 'POST') {
    $stmt = $pdo->prepare('INSERT INTO Terios (employeeName, employeeAge) VALUES (?, ?)');
    $stmt->execute([$_POST['employeeName'], $_POST['employeeAge']]);
    header('Location: index.php');
    exit;
}
?>
<form method="post">
    <input type="text" name="employeeName" placeholder="employeeName" required>
    <input type="number" name="employeeAge" placeholder="employeeAge" required>
    <button type="submit">Add</button>
</form>