<?php
require 'connect.php';
$books = $pdo->query('SELECT * FROM Terios')->fetchAll();
?>
<!DOCTYPE html>
<html>
<head>
    <meta charset="UTF-8">
    <title>My Employee</title>
    <link rel="stylesheet" href="style.css">
</head>
<body>
    <h1>My Employee</h1>
    <a href="add.php">Add a Employee</a>

    <div class="cards">
        <?php foreach ($books as $book): ?>
            <div class="card">
                <p>employeeID: <?= htmlspecialchars($book['employeeID']) ?></p>
                <p>employeeName: <?= htmlspecialchars($book['employeeName']) ?></p>
                <p>employeeAge: <?= htmlspecialchars($book['employeeAge']) ?></p>

                <a href="edit.php?id=<?= htmlspecialchars($book['employeeID']) ?>">Edit</a>

                <form method="post" action="delete.php">
                    <input type="hidden" name="id" value="<?= htmlspecialchars($book['employeeID']) ?>">
                    <button type="submit">Delete</button>
                </form>
            </div>
        <?php endforeach; ?>
    </div>
</body>
</html>