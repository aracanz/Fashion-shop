<?php
include 'db.php';

// Tambah ke keranjang
if (isset($_POST['add_to_cart'])) {
    $id = $_POST['product_id'];
    if (!isset($_SESSION['cart'])) {
        $_SESSION['cart'] = [];
    }
    if (!isset($_SESSION['cart'][$id])) {
        $_SESSION['cart'][$id] = 1;
    } else {
        $_SESSION['cart'][$id]++;
    }
    header("Location: cart.php");
    exit;
}

// Hapus produk dari keranjang
if (isset($_GET['remove'])) {
    $id = $_GET['remove'];
    unset($_SESSION['cart'][$id]);
    header("Location: cart.php");
    exit;
}

?>
<!DOCTYPE html>
<html lang="id">
<head>
  <meta charset="UTF-8">
  <title>Keranjang Belanja</title>
  <link rel="stylesheet" href="style.css">
</head>
<body>
  <h1>Keranjang Belanja</h1>
  <a href="index.php" class="cart-link">Kembali ke Produk</a>
  <div class="products">
    <?php
    if (!empty($_SESSION['cart'])) {
        foreach ($_SESSION['cart'] as $id => $qty) {
            $res = mysqli_query($conn, "SELECT * FROM products WHERE id=$id");
            $row = mysqli_fetch_assoc($res);
            ?>
            <div class="card">
              <img src="uploads/<?php echo $row['image_url']; ?>" alt="<?php echo $row['name']; ?>">
              <h2><?php echo $row['brand']; ?> - <?php echo $row['name']; ?></h2>
              <p>Jumlah: <?php echo $qty; ?></p>
              <p>Harga: Rp <?php echo number_format($row['price_min']); ?> - Rp <?php echo number_format($row['price_max']); ?></p>
              <a href="cart.php?remove=<?php echo $row['id']; ?>">Hapus</a>
            </div>
            <?php
        }
    } else {
        echo "<p>Keranjang kosong.</p>";
    }
    ?>
  </div>
</body>
</html>
