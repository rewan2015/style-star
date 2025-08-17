<!-- ✅ product.php -->

<!DOCTYPE html>
<html lang="ar">
<head>
  <meta charset="UTF-8">
  <title>المنتجات | Style Star</title>
  <link rel="stylesheet" href="style.css"> <!-- لو عندك ملف CSS -->
</head>
<body>

<?php include 'navbar.php'; ?>

<main>
  <h1>المنتجات المتاحة</h1>

  <section class="products">
    <!-- مثال على منتج -->
    <div class="product-card">
      <img src="https://i.pinimg.com/originals/48/a3/ea/48a3ea0c1ff6bdb8a211fd39db9d9d55.jpg" alt="قميص أنيق">
      <h3>قميص أنيق</h3>
      <p>السعر: 250 جنيه</p>
      <button>أضف إلى السلة</button>
    </div>

    <!-- يمكنك تكرار البلوك أعلاه لكل منتج -->
  </section>
</main>

</body>
</html>
