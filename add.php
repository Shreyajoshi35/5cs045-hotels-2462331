<?php
require __DIR__ . '/connect.php';

if ($_SERVER['REQUEST_METHOD'] === 'POST') {
    $stmt = $pdo->prepare('INSERT INTO exam_hotels (hotel_name,price,city_id) VALUES (?, ?, ?)');
    $stmt->execute([$_POST['name'], $_POST['prices'], $_POST['number']]);
    header('Location: index.php');
    exit;
}
?>
<!DOCTYPE html>
<html lang="en">
<head>
    <meta charset="UTF-8">
    <title>Add Hotels</title>
    <link rel="stylesheet" href="style.css">
</head>
<body>
    <h1>Add Hotels</h1>

    <form method="post">
        <label>Name: <input type="text" name="title" required></label>
        <label>Prices: <input type="number" name="prices" required></label>
        <lable>City: <input type="number" name="city" required></lable>
        <button type="submit">Add</button>
    </form>

    <p><a href="index.php">Back</a></p>
</body>
</html>
