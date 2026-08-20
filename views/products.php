<!DOCTYPE html>
<html lang="en">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>Document</title>
</head>
<body>
    <header>
        <img src="logo.png" alt="logo">
        <nav>
            <ul>
                <li><a href=""></a></li>
                <li><a href=""></a></li>
                <li><a href=""></a></li>
                <li><a href=""></a></li>
            </ul>
        </nav>
    </header>

    <section class="container">
        <div class="sub-container">
            <?php foreach ($products as $product): ?>
                <h3><?php echo $product['product_name']; ?></h3>
                <h3><?php echo $product['price']; ?></h3>
                <h3><?php echo $product['description']; ?></h3>
                <a href="/final-practice/routes/web.php?page=update&id=<?php echo $product['id']; ?>">Edit</a>
                <a href="/final-practice/routes/web.php?page=delete&id=<?php echo $product['id']; ?>" 
                    onclick="return confirm('Are you sure you want to delete this product?');">
                    Delete
                </a>
            <?php endforeach; ?>
        </div>
    </section>

</body>
</html>