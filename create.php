<?php
include 'config.php';

if ($_SERVER['REQUEST_METHOD'] == 'POST') {
    $name = $conn->real_escape_string($_POST['name']);
    $category = $conn->real_escape_string($_POST['category']);
    $price = str_replace(',', '', $_POST['price']);
    $price = floatval($price);
    $description = $conn->real_escape_string($_POST['description']);
    $is_available = isset($_POST['is_available']) ? 1 : 0;

    $photo_path = '';
    if (isset($_FILES['photo']) && $_FILES['photo']['error'] == 0) {
        $allowed = ['jpg', 'jpeg', 'png', 'gif', 'webp'];
        $filename = $_FILES['photo']['name'];
        $ext = strtolower(pathinfo($filename, PATHINFO_EXTENSION));
        if (in_array($ext, $allowed)) {
            $new_name = time() . '_' . preg_replace('/[^a-zA-Z0-9\-\.]/', '_', $filename);
            $upload_path = 'uploads/' . $new_name;
            if (move_uploaded_file($_FILES['photo']['tmp_name'], $upload_path)) {
                $photo_path = $upload_path;
            }
        }
    }

    $sql = "INSERT INTO menu_items (name, category, price, description, photo, is_available)
            VALUES ('$name', '$category', $price, '$description', '$photo_path', $is_available)";

    if ($conn->query($sql)) {
        header('Location: index.php?msg=Menu berhasil ditambahkan!');
        exit;
    } else {
        $error = 'Gagal menambahkan menu: ' . $conn->error;
    }
}
?>
<!DOCTYPE html>
<html lang="id">

<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>Tambah Menu - Digital Menu Restoran</title>
    <link rel="preconnect" href="https://fonts.googleapis.com">
    <link rel="preconnect" href="https://fonts.gstatic.com" crossorigin>
    <link href="https://fonts.googleapis.com/css2?family=Poppins:wght@300;400;500;600;700;800&display=swap" rel="stylesheet">
    <link rel="stylesheet" href="style.css">
</head>

<body>

    <div class="header">
        <h1>Digital Menu Restoran</h1>
        <p>Tambah Menu Baru</p>
    </div>

    <div class="container">
        <div class="form-container">
            <h2>Tambah Menu Baru</h2>

            <?php if (isset($error)): ?>
                <div class="alert alert-error"><?= $error ?></div>
            <?php endif; ?>

            <form action="" method="POST" enctype="multipart/form-data">
                <div class="form-group">
                    <label for="name">Nama Menu</label>
                    <input type="text" name="name" id="name" required placeholder="Masukkan nama menu">
                </div>

                <div class="form-group">
                    <label for="category">Kategori</label>
                    <select name="category" id="category" required>
                        <option value="">Pilih kategori</option>
                        <option value="Makanan">Makanan</option>
                        <option value="Minuman">Minuman</option>
                        <option value="Cemilan">Cemilan</option>
                    </select>
                </div>

                <div class="form-group">
                    <label for="price">Harga (Rp)</label>
                    <input type="text" name="price" id="price" required placeholder="Contoh: 25000">
                </div>

                <div class="form-group">
                    <label for="description">Deskripsi</label>
                    <textarea name="description" id="description" placeholder="Deskripsi menu (opsional)"></textarea>
                </div>

                <div class="form-group">
                    <label for="photo">Foto Menu (opsional)</label>
                    <input type="file" name="photo" id="photo" accept="image/*">
                </div>

                <div class="form-group">
                    <label class="checkbox-label">
                        <input type="checkbox" name="is_available" checked>
                        Menu tersedia
                    </label>
                </div>

                <div class="form-actions">
                    <button type="submit" class="btn btn-success">Simpan Menu</button>
                    <a href="index.php" class="btn btn-secondary">Batal</a>
                </div>
            </form>
        </div>
    </div>

    <div class="footer">
        &copy; <?= date('Y') ?> <strong>Digital Menu Restoran</strong>
    </div>

</body>

</html>
