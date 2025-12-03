
<?php
require_once 'config.php';
require_once 'functions.php';
$products = getProducts($conn);
?>
<!DOCTYPE html>
<html lang="ru">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>Мини Магазин</title>
    <link rel="stylesheet" href="css/style.css">
</head>
<body>
<header>
    <h1>Мини Магазин</h1>
    <nav>
        <a href="index.php">Главная</a>
        <a href="cart.php">Корзина (<?php echo count($_SESSION['cart']); ?>)</a>
    </nav>
</header>

<main class="products">
    <h2>Наши товары</h2>
    <div class="product-grid">
        <?php foreach ($products as $product): ?>
            <div class="product-card">
                <?php if ($product['image']): ?>
                    <img src="images/<?php echo $product['image']; ?>" alt="<?php echo $product['name']; ?>">
                <?php endif; ?>
                <h3><?php echo $product['name']; ?></h3>
                <p class="price"><?php echo $product['price']; ?> руб.</p>
                <p><?php echo substr($product['description'], 0, 100); ?>...</p>
                <p>В наличии: <?php echo $product['stock']; ?> шт.</p>
                <a href="product.php?id=<?php echo $product['id']; ?>" class="btn">Подробнее</a>
                <form method="post" action="cart.php?action=add">
                    <input type="hidden" name="product_id" value="<?php echo $product['id']; ?>">
                    <input type="number" name="quantity" value="1" min="1" max="<?php echo $product['stock']; ?>">
                    <button type="submit" class="btn">В корзину</button>
                </form>
            </div>
        <?php endforeach; ?>
    </div>
</main>
</body>
</html>