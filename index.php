<?php
require __DIR__ . '/connect.php';

$items = $pdo->query('SELECT * FROM exam_hotels ORDER BY hotel_id DESC')->fetchAll();

$pageTitle   = 'Hotels';
$idCol       = 'hotel_id';
$field1Label = 'Hotel Name';
$field1Col   = 'hotel_name';
$field2Label = 'Price';
$field2Col   = 'price';
$field3Label = 'City ID';
$field3Col   = 'city_id';
?>
<!DOCTYPE html>
<html lang="en">
<head>
    <meta charset="UTF-8">
    <title><?= htmlspecialchars($pageTitle) ?></title>
    <link rel="stylesheet" href="style.css">
</head>
<body>
    <div class="container">
        <h1><?= htmlspecialchars($pageTitle) ?></h1>

        <form method="post" action="add.php" class="form-box">
            <label><?= $field1Label ?>:
                <input type="text" name="<?= $field1Col ?>" required>
            </label>
            <label><?= $field2Label ?>:
                <input type="number" step="any" name="<?= $field2Col ?>" required>
            </label>
            <label><?= $field3Label ?>:
                <input type="number" name="<?= $field3Col ?>" required>
            </label>
            <button type="submit" class="btn btn-primary">Add Hotel</button>
        </form>

        <div class="cards">
            <?php foreach ($items as $item): ?>
                <div class="card">
                    <p><strong>ID:</strong> <?= htmlspecialchars($item[$idCol]) ?></p>
                    <p><strong><?= $field1Label ?>:</strong> <?= htmlspecialchars($item[$field1Col]) ?></p>
                    <p><strong><?= $field2Label ?>:</strong> <?= htmlspecialchars($item[$field2Col]) ?></p>
                    <p><strong><?= $field3Label ?>:</strong> <?= htmlspecialchars($item[$field3Col]) ?></p>

                    <div class="card-actions">
                        <a href="edit.php?id=<?= htmlspecialchars($item[$idCol]) ?>" class="btn btn-edit">Edit</a>
                        <form method="post" action="delete.php" onsubmit="return confirm('Delete this hotel?');">
                            <input type="hidden" name="id" value="<?= htmlspecialchars($item[$idCol]) ?>">
                            <button type="submit" class="btn btn-delete">Delete</button>
                        </form>
                    </div>
                </div>
            <?php endforeach; ?>
        </div>
    </div>
</body>
</html>
