<?php
include 'config.php';

$id = isset($_GET['id']) ? intval($_GET['id']) : 0;

if ($_SERVER['REQUEST_METHOD'] == 'POST') {
    $id = intval($_POST['id']);
    $name = $conn->real_escape_string($_POST['name']);
    $category = $conn->real_escape_string($_POST['category']);
    $price = str_replace(',', '', $_POST['price']);
    $price = floatval($price);
    $description = $conn->real_escape_string($_POST['description']);
    $is_available = isset($_POST['is_available']) ? 1 : 0;

    $sql = "UPDATE menu_items SET
            name = '$name',
            category = '$category',
            price = $price,
            description = '$description',
            is_available = $is_available
            WHERE id = $id";

    if (isset($_FILES['photo']) && $_FILES['photo']['error'] == 0) {
        $allowed = ['jpg', 'jpeg', 'png', 'gif', 'webp'];
        $filename = $_FILES['photo']['name'];
        $ext = strtolower(pathinfo($filename, PATHINFO_EXTENSION));
        if (in_array($ext, $allowed)) {
            $result = $conn->query("SELECT photo FROM menu_items WHERE id = $id");
            $old = $result->fetch_assoc();
            if ($old['photo'] && file_exists($old['photo'])) {
                unlink($old['photo']);
            }

            $new_name = time() . '_' . preg_replace('/[^a-zA-Z0-9\-\.]/', '_', $filename);
            $upload_path = 'uploads/' . $new_name;
            if (move_uploaded_file($_FILES['photo']['tmp_name'], $upload_path)) {
                $sql = "UPDATE menu_items SET photo = '$upload_path' WHERE id = $id";
                $conn->query($sql);
            }
        }
    }

    if ($conn->query($sql)) {
        header('Location: index.php?msg=Menu berhasil diupdate!');
        exit;
    } else {
        $error = 'Gagal mengupdate menu: ' . $conn->error;
    }
}

$result = $conn->query("SELECT * FROM menu_items WHERE id = $id");
if ($result->num_rows == 0) {
    header('Location: index.php?msg=Menu tidak ditemukan');
    exit;
}
$menu = $result->fetch_assoc();
?>
<!DOCTYPE html>
<html lang="id">

<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>Edit Menu - Digital Menu Restoran</title>
    <link rel="preconnect" href="https://fonts.googleapis.com">
    <link rel="preconnect" href="https://fonts.gstatic.com" crossorigin>
    <link href="https://fonts.googleapis.com/css2?family=Poppins:wght@300;400;500;600;700;800&display=swap" rel="stylesheet">
    <link rel="stylesheet" href="style.css">
</head>

<body>

    <div class="header">
        <h1>Digital Menu Restoran</h1>
        <p>Edit Menu</p>
    </div>

    <div class="container">
        <div class="form-container">
            <h2>Edit Menu</h2>

            <?php if (isset($error)): ?>
                <div class="alert alert-error"><?= $error ?></div>
            <?php endif; ?>

            <form action="" method="POST" enctype="multipart/form-data">
                <input type="hidden" name="id" value="<?= $menu['id'] ?>">

                <div class="form-group">
                    <label for="name">Nama Menu</label>
                    <input type="text" name="name" id="name" required value="<?= htmlspecialchars($menu['name']) ?>">
                </div>

                <div class="form-group">
                    <label for="category">Kategori</label>
                    <select name="category" id="category" required>
                        <option value="Makanan" <?= $menu['category'] == 'Makanan' ? 'selected' : '' ?>>Makanan</option>
                        <option value="Minuman" <?= $menu['category'] == 'Minuman' ? 'selected' : '' ?>>Minuman</option>
                        <option value="Cemilan" <?= $menu['category'] == 'Cemilan' ? 'selected' : '' ?>>Cemilan</option>
                    </select>
                </div>

                <div class="form-group">
                    <label for="price">Harga (Rp)</label>
                    <input type="text" name="price" id="price" required value="<?= $menu['price'] ?>">
                </div>

                <div class="form-group">
                    <label for="description">Deskripsi</label>
                    <textarea name="description" id="description"><?= htmlspecialchars($menu['description']) ?></textarea>
                </div>

                <div class="form-group">
                    <label for="photo">Foto Menu</label>
                    <?php if ($menu['photo']): ?>
                        <div class="current-photo">
                            <img src="<?= $menu['photo'] ?>" alt="Current photo">
                            <p>Foto saat ini. Upload untuk mengganti.</p>
                        </div>
                    <?php endif; ?>
                    <input type="file" name="photo" id="photo" accept="image/*">
                </div>

                <div class="form-group">
                    <label class="checkbox-label">
                        <input type="checkbox" name="is_available" <?= $menu['is_available'] ? 'checked' : '' ?>>
                        Menu tersedia
                    </label>
                </div>

                <div class="form-actions">
                    <button type="submit" class="btn btn-success">Update Menu</button>
                    <a href="index.php" class="btn btn-secondary">Batal</a>
                </div>
            </form>
        </div>
    </div>

    <div class="footer">
        &copy; <?= date('Y') ?> <strong>Digital Menu Restoran</strong> &mdash; Dibuat dengan 
    </div>

</body>

</html>
