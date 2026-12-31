<?php 
require __DIR__ . '/connect.php';

if ($_SERVER['REQUEST_METHOD'] === 'POST') {
    $stmt = $pdo->prepare('INSERT INTO exam_hotels (hotel_name,price,city_id) VALUES (?, ?, ?)');
    $stmt->execute([$_POST['hotel_name'], $_POST['price'], $_POST['city_id']]);
    header('Location: index.php');
    exit;
}

$items = $pdo->query('SELECT * FROM exam_hotels')->fetchAll();
$pageTitle = 'Hotels';
$idCol = 'hotel_id';
$field1Label = 'Hotel Name';  $field1Col = 'hotel_name';  $field1Type = 'text';
$field2Label = 'Price';   $field2Col = 'prices';   $field2Type = 'number';
$field3Label = 'City';   $field3Col = 'city_name';   $field3Type = 'text';
?>

<!DOCTYPE html>
<html lang="en">
<head>
    <meta charset="UTF-8">
    <title><?= htmlspecialchars($pageTitle) ?></title>
    <link rel="stylesheet" href="style.css">
</head>
<body>
    <h1><?= htmlspecialchars($pageTitle) ?></h1>

    <form method="post" class="add-form">
        <label><?= $field1Label ?>: <input type="<?= $field1Type ?>" name="<?= $field1Col ?>" required></label>
        <label><?= $field2Label ?>: <input type="<?= $field2Type ?>" step="any" name="<?= $field2Col ?>" required></label>
        <label><?= $field3Label ?>: <input type="<?= $field3Type ?>" step="any" name="<?= $field3Col ?>" required></label>
        <button type="submit">Add</button>
        <button type=""></button>
    </form>

    <div class="cards">
            <div class="card">
            	<?php foreach ($items as $item): ?>
                <p>ID: <?= htmlspecialchars($item[$idCol]) ?></p>
                <p><?= $field1Label ?>: <?= htmlspecialchars($item[$field1Col]) ?></p>
                <p><?= $field2Label ?>: <?= htmlspecialchars($item[$field2Col]) ?></p>
                <p><?= $field3Label ?>: <?= htmlspecialchars($item[$field3Col]) ?></p>
               
                <p>City <?= htmlspecialchars($item['city_name']) ?></p>

                <a href="edit.php?id=<?= htmlspecialchars($item[$idCol]) ?>">Edit</a>
                <form method="post" action="delete.php">
                    <input type="hidden" name="id" value="<?= htmlspecialchars($item[$idCol]) ?>">
                    <button type="submit">Delete</button>
                </form>
            </div>
            <?php endforeach; ?>
    </div>
</body>
</html>