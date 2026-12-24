
<?php

// 1. Connect to database
$pdo = new PDO(
    "mysql:host=127.0.0.1;port=3306;dbname=YOUSHOP;charset=utf8mb4",
    "root",
    "root"
);

// 2. Get products from database
$sql = "SELECT Product.*, Category.Nom AS category_name
        FROM Product
        INNER JOIN Category
        ON Product.id_Category = Category.id_Category";

$stmt = $pdo->query($sql);

// 3. Get all products
$products = $stmt->fetchAll();

?>

<!DOCTYPE html>
<html lang="en">

<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>YouShop</title>
    <script src="https://cdn.tailwindcss.com"></script>
</head>

<body class="bg-gray-50">

    <header class="bg-white border-b">
        <div class="max-w-7xl mx-auto px-6 py-5 flex justify-between">
            <h1 class="text-2xl font-bold">YouShop</h1>

            <nav class="flex gap-6">
                <a href="index.php">Home</a>
                <a href="#">Products</a>
                <a href="cart.php">Cart</a>
            </nav>
        </div>
    </header>

    <section class="bg-white">
        <div class="max-w-7xl mx-auto px-6 py-16">
            <h2 class="text-4xl font-bold">Discover Our Products</h2>
            <p class="text-gray-500 mt-4">
                Explore our collection and find the products you need.
            </p>
        </div>
    </section>

    <main class="max-w-7xl mx-auto px-6 py-12">

        <h3 class="text-2xl font-bold mb-8">Our Products</h3>

        <section class="grid grid-cols-1 sm:grid-cols-2 lg:grid-cols-3 gap-6">

            <?php if (count($products) > 0): ?>

                <?php foreach ($products as $product): ?>

                    <article class="bg-white border rounded-xl overflow-hidden">

                        <div class="h-52 bg-gray-100 flex items-center justify-center">
                            <span class="text-gray-400">Product Image</span>
                        </div>

                        <div class="p-5">

                            <span class="text-xs bg-gray-100 px-3 py-1 rounded-full">
                                <?= $product['category_name'] ?>
                            </span>

                            <h4 class="text-lg font-semibold mt-4">
                                <?= $product['nom'] ?>
                            </h4>

                            <p class="text-sm text-gray-500 mt-2">
                                <?= $product['Description'] ?>
                            </p>

                            <p class="text-xl font-bold mt-5">
                                <?= $product['Prix'] ?> DH
                            </p>

                            <form action="cart.php" method="POST" class="mt-5">

                                <input
                                    type="hidden"
                                    name="product_id"
                                    value="<?= $product['id_Product'] ?>"
                                >

                                <button class="w-full bg-black text-white py-3 rounded-lg">
                                    Add to Cart
                                </button>

                            </form>

                        </div>

                    </article>

                <?php endforeach; ?>

            <?php else: ?>

                <p>No products found.</p>

            <?php endif; ?>

        </section>

    </main>

    <footer class="bg-white border-t mt-12 p-8 text-center">
        <p class="text-gray-500">
            YouShop - All rights reserved.
        </p>
    </footer>

</body>
</html>