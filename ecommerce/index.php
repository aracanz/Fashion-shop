<?php
include 'db.php';
$result = mysqli_query($conn, "SELECT * FROM products");
?>
<!DOCTYPE html>
<html lang="id">
<head>
  <meta charset="UTF-8">
  <title>Toko E-Commerce</title>
  <link rel="stylesheet" href="style.css">
</head>
<body>
  <h1>Daftar Produk</h1>
  <a href="cart.php" class="cart-link">Lihat Keranjang</a>
  <div class="products">
    <?php while($row = mysqli_fetch_assoc($result)) { ?>
      <div class="card">
        <img src="uploads/<?php echo $row['image_url']; ?>" alt="<?php echo $row['name']; ?>">
        <h2><?php echo $row['brand']; ?> - <?php echo $row['name']; ?></h2>
        <p><b>Kategori:</b> <?php echo $row['category']; ?></p>
        <p><b>Ukuran:</b> <?php echo $row['size']; ?></p>
        <p><b>Warna:</b> <?php echo $row['colors']; ?></p>
        <p><b>Harga:</b> Rp <?php echo number_format($row['price_min']); ?> - Rp <?php echo number_format($row['price_max']); ?></p>
        <p><?php echo $row['description']; ?></p>
        <form method="post" action="cart.php">
          <input type="hidden" name="product_id" value="<?php echo $row['id']; ?>">
          <button type="submit" name="add_to_cart">Beli</button>
        </form>
      </div>
    <?php } ?>
  </div>
</body>
</html>
