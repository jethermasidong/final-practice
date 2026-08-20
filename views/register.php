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
            <form method="POST">
                <label for="product_name">Product Name*</label><br>
                <input type="text" id="product_name" name="product_name" required><br>
                <label for="price">Price*</label><br>
                <input type="number" id="price" name="price" required><br>
                <label for="description">Description*</label><br>
                <input type="text" id="description" name="description" required rows="4"><br>
                <button type="submit">Submit</button><br>
                <p><?php echo $message ?? ""; ?></p>
            </form>
        </div>
    </section>

</body>
</html>