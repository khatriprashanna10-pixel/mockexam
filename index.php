<?php
require 'connect.php';

if ($_SERVER["REQUEST_METHOD"] == "POST") {
    $snackName = $_POST['snackName'];
    $price = $_POST['price'];
    $sql = "INSERT INTO exam_snacks (snackName, price)
            VALUES (:snackName, :price)";
    $stmt = $pdo->prepare($sql);
    $stmt->execute([
        ':snackName' => $snackName,
        ':price' => $price
    ]);
    header("Location: index.php");
    exit();
}

$sql = "SELECT * FROM exam_snacks";
$stmt = $pdo->query($sql);

$snacks = $stmt->fetchAll(PDO::FETCH_ASSOC);
?>

<!DOCTYPE html>
<html lang="en">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>Exam Snacks</title>
    <link rel="stylesheet" href="style.css">
</head>
<body>
    <h1>Exam Snacks</h1>
    <form method="POST" action="index.php">
        <label for="snackName">Snack Name:</label>
        <input type="text" name="snackName" id="snackName" required>

        <label for="price">Price:</label>
        <input type="number" name="price" id="price"
               step="0.01" required>
        <button type="submit">Add Snack</button>
    </form>
    <div class="container">
        <?php foreach ($snacks as $snack): ?>
            <div class="card">
                <?php foreach ($snack as $column => $value): ?>
                    <p>
                        <strong>
                            <?= htmlspecialchars($column) ?>:
                        </strong>
                        <?= htmlspecialchars((string)$value) ?>
                    </p>
                <?php endforeach; ?>
            </div>
        <?php endforeach; ?>
    </div>
</body>
</html>
