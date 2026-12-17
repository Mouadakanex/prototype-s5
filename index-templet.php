<!DOCTYPE html>
<html lang="en">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>Document</title>
</head>
<body>
    <div class="maybe">
        <?php foreach ($projects as $cra) : ?>

            <h1><?= htmlspecialchars($cra["description"]) ?></h1>

        <?php endforeach; ?>
    </div>
</body>
</html>