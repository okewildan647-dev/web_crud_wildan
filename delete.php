<?php
include 'config.php';

$id = isset($_GET['id']) ? intval($_GET['id']) : 0;

$result = $conn->query("SELECT * FROM menu_items WHERE id = $id");
if ($result->num_rows == 0) {
    header('Location: index.php?msg=Menu tidak ditemukan');
    exit;
}

$menu = $result->fetch_assoc();

if (isset($_GET['confirm']) && $_GET['confirm'] == 'yes') {
    if ($menu['photo'] && file_exists($menu['photo'])) {
        unlink($menu['photo']);
    }

    $conn->query("DELETE FROM menu_items WHERE id = $id");
    header('Location: index.php?msg=Menu berhasil dihapus!');
    exit;
}
?>
<!DOCTYPE html>
<html lang="id">

<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>Hapus Menu - Digital Menu Restoran</title>
    <link rel="preconnect" href="https://fonts.googleapis.com">
    <link rel="preconnect" href="https://fonts.gstatic.com" crossorigin>
    <link href="https://fonts.googleapis.com/css2?family=Poppins:wght@300;400;500;600;700;800&display=swap" rel="stylesheet">
    <link rel="stylesheet" href="style.css">
</head>

<body>

    <div class="header">
        <h1>Digital Menu Restoran</h1>
        <p>Hapus Menu</p>
    </div>

    <div class="container">
        <div class="confirm-container">
            <h2>Hapus Menu</h2>
            <p>Apakah Anda yakin ingin menghapus menu <strong><?= htmlspecialchars($menu['name']) ?></strong>?<br>
                Tindakan ini tidak dapat dibatalkan.</p>

            <?php if ($menu['photo']): ?>
                <div>
                    <img src="<?= $menu['photo'] ?>" alt="<?= htmlspecialchars($menu['name']) ?>" class="confirm-img">
                </div>
            <?php endif; ?>

            <div class="confirm-actions">
                <a href="delete.php?id=<?= $id ?>&confirm=yes" class="btn btn-danger">Ya, Hapus</a>
                <a href="index.php" class="btn btn-secondary">Batal</a>
            </div>
        </div>
    </div>

    <div class="footer">
        &copy; <?= date('Y') ?> <strong>Digital Menu Restoran</strong>
    </div>

</body>

</html>
