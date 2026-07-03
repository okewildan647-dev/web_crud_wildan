<?php
include 'config.php';

$category_filter = isset($_GET['category']) ? $_GET['category'] : '';

$sql = "SELECT * FROM menu_items";
if ($category_filter && in_array($category_filter, ['Makanan', 'Minuman', 'Cemilan'])) {
    $sql .= " WHERE category = '$category_filter'";
}
$sql .= " ORDER BY category, name";
$result = $conn->query($sql);

function formatPrice($price)
{
    return 'Rp ' . number_format($price, 0, ',', '.');
}
?>
<!DOCTYPE html>
<html lang="id">

<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>Digital Menu Restoran</title>
    <link rel="preconnect" href="https://fonts.googleapis.com">
    <link rel="preconnect" href="https://fonts.gstatic.com" crossorigin>
    <link href="https://fonts.googleapis.com/css2?family=Poppins:wght@300;400;500;600;700;800&display=swap" rel="stylesheet">
    <link rel="stylesheet" href="style.css">
</head>

<body>

    <div class="header">
        <h1>Digital Menu Restoran</h1>
        <p>Kelola menu restoran Anda dengan mudah</p>
    </div>

    <div class="nav-bar">
        <div class="container">
            <div class="nav-brand"><span>Manajemen</span> Menu</div>
            <a href="create.php" class="btn btn-primary">+ Tambah Menu</a>
        </div>
    </div>

    <div class="container">

        <?php if (isset($_GET['msg'])): ?>
            <div class="alert alert-success"><?= htmlspecialchars($_GET['msg']) ?></div>
        <?php endif; ?>

        <div class="filter-bar">
            <a href="index.php" class="btn-filter <?= !$category_filter ? 'active' : '' ?>">Semua</a>
            <a href="index.php?category=Makanan" class="btn-filter <?= $category_filter == 'Makanan' ? 'active' : '' ?>">Makanan</a>
            <a href="index.php?category=Minuman" class="btn-filter <?= $category_filter == 'Minuman' ? 'active' : '' ?>">Minuman</a>
            <a href="index.php?category=Cemilan" class="btn-filter <?= $category_filter == 'Cemilan' ? 'active' : '' ?>">Cemilan</a>
        </div>

        <?php if ($result->num_rows > 0): ?>
            <div class="menu-grid">
                <?php while ($row = $result->fetch_assoc()): ?>
                    <div class="menu-card">
                        <div class="card-image-wrapper">
                            <?php if ($row['photo'] && file_exists($row['photo'])): ?>
                                <img src="<?= $row['photo'] ?>" alt="<?= htmlspecialchars($row['name']) ?>" class="card-image">
                            <?php else: ?>
                                <div class="card-image-placeholder">
                                    <?= $row['category'] == 'Makanan' ? 'M' : ($row['category'] == 'Minuman' ? 'D' : 'C') ?>
                                </div>
                            <?php endif; ?>
                            <div class="card-overlay">
                                <span class="card-category category-<?= strtolower($row['category']) ?>">
                                    <?= $row['category'] ?>
                                </span>
                                <span class="card-status <?= $row['is_available'] ? 'status-available' : 'status-unavailable' ?>">
                                    <?= $row['is_available'] ? 'Tersedia' : 'Habis' ?>
                                </span>
                            </div>
                        </div>
                        <div class="card-body">
                            <h3 class="card-title"><?= htmlspecialchars($row['name']) ?></h3>
                            <div class="card-price">
                                <span class="rp">Rp</span>
                                <?= number_format($row['price'], 0, ',', '.') ?>
                            </div>
                            <?php if ($row['description']): ?>
                                <p class="card-description"><?= htmlspecialchars($row['description']) ?></p>
                            <?php endif; ?>
                            <div class="card-actions">
                                <a href="edit.php?id=<?= $row['id'] ?>" class="btn btn-warning btn-sm">Edit</a>
                                <a href="delete.php?id=<?= $row['id'] ?>" class="btn btn-danger btn-sm" onclick="return confirm('Yakin ingin menghapus <?= htmlspecialchars($row['name']) ?>?')">Hapus</a>
                            </div>
                        </div>
                    </div>
                <?php endwhile; ?>
            </div>
        <?php else: ?>
            <div class="empty-state">
                <div class="empty-icon">📝</div>
                <h3>Belum ada menu</h3>
                <p>Klik "Tambah Menu" untuk menambahkan menu pertama Anda</p>
            </div>
        <?php endif; ?>

    </div>

    <div class="footer">
        &copy; <?= date('Y') ?> <strong>Digital Menu Restoran</strong>
    </div>

</body>

</html>
