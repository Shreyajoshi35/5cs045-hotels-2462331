<?php
require __DIR__ . '/connect.php';

$id = $_GET['id'] ?? null;
if (!$id) {
    header('Location: index.php');
    exit;
}

if ($_SERVER['REQUEST_METHOD'] === 'POST') {
    $stmt = $pdo->prepare('UPDATE exam_hotels SET hotel_name = ?, price = ?, city_id = ? WHERE hotel_id = ?');
    $stmt->execute([
        trim($_POST['hotel_name']),
        $_POST['price'],
        $_POST['city_id'],
        $id
    ]);
    header('Location: index.php');
    exit;
}

$stmt = $pdo->prepare('SELECT * FROM exam_hotels WHERE hotel_id = ?');
$stmt->execute([$id]);
$item = $stmt->fetch();

if (!$item) {
    header('Location: index.php');
    exit;
}
?>
<!DOCTYPE html>
<html lang="en">
<head>
    <meta charset="UTF-8">
    <title>Edit Hotel</title>
    <link rel="stylesheet" href="style.css">
</head>
<body>
    <div class="container">
        <h1>Edit Hotel #<?= htmlspecialchars($item['hotel_id']) ?></h1>

        <form method="post" class="form-box">
            <label>Hotel Name:
                <input type="text" name="hotel_name" value="<?= htmlspecialchars($item['hotel_name']) ?>" required>
            </label>
            <label>Price:
                <input type="number" step="any" name="price" value="<?= htmlspecialchars($item['price']) ?>" required>
            </label>
            <label>City ID:
                <input type="number" name="city_id" value="<?= htmlspecialchars($item['city_id']) ?>" required>
            </label>
            <div class="form-actions">
                <button type="submit" class="btn btn-primary">Save Changes</button>
                <a href="index.php" class="btn btn-secondary">Cancel</a>
            </div>
        </form>
    </div>
</body>
</html>
