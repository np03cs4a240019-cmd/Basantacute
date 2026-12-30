<?php
require 'connect.php';

if ($_SERVER['REQUEST_METHOD'] === 'POST') {
    $stmt = $pdo->prepare('UPDATE Terios SET employeeName = ?, employeeAge = ? WHERE employeeID = ?');
    $stmt->execute([$_POST['employeeName'], $_POST['employeeAge'], $_GET['id']]);
    header('Location: index.php');
    exit;
}

$stmt = $pdo->prepare('SELECT * FROM Terios WHERE employeeID = ?');
$stmt->execute([$_GET['id']]);
$book = $stmt->fetch();
?>
<form method="post">
    <input type="text" name="employeeName" value="<?= htmlspecialchars($book['employeeName']) ?>" required>
    <input type="number" name="employeeAge" value="<?= htmlspecialchars($book['employeeAge']) ?>" required>
    <button type="submit">Save</button>
</form>