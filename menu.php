<?php
session_start();
require_once 'connection.php';

if(isset($_SESSION['user_id'])){
   $user_id = $_SESSION['user_id'];
}else{
   $user_id = '';
};

// Initialize the cart in the session if not already set
if (!isset($_SESSION['cart'])) {
    $_SESSION['cart'] = [];
}

// Function to add item to the cart
function addToCart($productId, $productName, $productPrice, $productImage, $conn)
{
    // Insert the cart item into the database
    $userId = 1; // Example user ID; replace this with actual session user ID if applicable

    // Check if the item already exists in the cart
    $query = "SELECT * FROM cart WHERE user_id = :user_id AND pid = :pid";
    $stmt = $conn->prepare($query);
    $stmt->bindParam(':user_id', $userId);
    $stmt->bindParam(':pid', $productId);
    $stmt->execute();

    if ($stmt->rowCount() > 0) {
        // Item exists, update quantity
        $updateQuery = "UPDATE cart SET quantity = quantity + 1 WHERE user_id = :user_id AND pid = :pid";
        $updateStmt = $conn->prepare($updateQuery);
        $updateStmt->bindParam(':user_id', $userId);
        $updateStmt->bindParam(':pid', $productId);
        $updateStmt->execute();
    } else {
        // Insert new item
        $insertQuery = "INSERT INTO cart (user_id, pid, name, price, quantity, image) VALUES (:user_id, :pid, :name, :price, 1, :image)";
        $insertStmt = $conn->prepare($insertQuery);
        $insertStmt->bindParam(':user_id', $userId);
        $insertStmt->bindParam(':pid', $productId);
        $insertStmt->bindParam(':name', $productName);
        $insertStmt->bindParam(':price', $productPrice);
        $insertStmt->bindParam(':image', $productImage);
        $insertStmt->execute();
    }

    // Also add to the session
    $found = false;
    foreach ($_SESSION['cart'] as &$item) {
        if ($item['pid'] == $productId) {
            $item['quantity'] += 1; // Increase quantity if found
            $found = true;
            break;
        }
    }

    if (!$found) {
        $_SESSION['cart'][] = [
            'pid' => $productId,
            'name' => $productName,
            'price' => $productPrice,
            'quantity' => 1,
            'image' => $productImage
        ];
    }
}

// Function to remove item from the cart
function removeFromCart($productId, $conn)
{
    $userId = 1; // Example user ID; replace this with actual session user ID if applicable

    // Remove the item from the database
    $deleteQuery = "DELETE FROM cart WHERE user_id = :user_id AND pid = :pid";
    $deleteStmt = $conn->prepare($deleteQuery);
    $deleteStmt->bindParam(':user_id', $userId);
    $deleteStmt->bindParam(':pid', $productId);
    $deleteStmt->execute();

    // Remove the item from the session cart
    foreach ($_SESSION['cart'] as $key => $item) {
        if ($item['pid'] == $productId) {
            unset($_SESSION['cart'][$key]);
            break;
        }
    }

    // Reindex the array
    $_SESSION['cart'] = array_values($_SESSION['cart']);
}

// Function to place an order
function placeOrder($name, $number, $email, $method, $address, $conn)
{
    $userId = 1; // Example user ID; replace this with actual session user ID if applicable
    $totalPrice = array_sum(array_map(function ($item) {
        return $item['price'] * $item['quantity'];
    }, $_SESSION['cart']));

    $totalProducts = implode(', ', array_map(function ($item) {
        return $item['name'] . ' (Qty: ' . $item['quantity'] . ')';
    }, $_SESSION['cart']));

    // Insert the order into the database
    $orderQuery = "INSERT INTO orders (user_id, name, number, email, method, address, total_products, total_price, placed_on, payment_status)
                   VALUES (:user_id, :name, :number, :email, :method, :address, :total_products, :total_price, NOW(), 'pending')";
    $orderStmt = $conn->prepare($orderQuery);
    $orderStmt->bindParam(':user_id', $userId);
    $orderStmt->bindParam(':name', $name);
    $orderStmt->bindParam(':number', $number);
    $orderStmt->bindParam(':email', $email);
    $orderStmt->bindParam(':method', $method);
    $orderStmt->bindParam(':address', $address);
    $orderStmt->bindParam(':total_products', $totalProducts);
    $orderStmt->bindParam(':total_price', $totalPrice);
    $orderStmt->execute();

    // Clear the cart in the session and database
    $_SESSION['cart'] = [];
    $clearCartQuery = "DELETE FROM cart WHERE user_id = :user_id";
    $clearCartStmt = $conn->prepare($clearCartQuery);
    $clearCartStmt->bindParam(':user_id', $userId);
    $clearCartStmt->execute();
}

// Handle form submissions
if ($_SERVER['REQUEST_METHOD'] == 'POST') {
    if (isset($_POST['add_to_cart'])) {
        $productId = $_POST['product_id'];
        $productName = $_POST['product_name'];
        $productPrice = $_POST['product_price'];
        $productImage = $_POST['product_image'];

        addToCart($productId, $productName, $productPrice, $productImage, $conn);
        header('Location: menu.php'); // Redirect to the same page to avoid resubmission
        exit();
    } elseif (isset($_POST['remove_from_cart'])) {
        $productId = $_POST['product_id'];
        removeFromCart($productId, $conn);
        header('Location: menu.php'); // Redirect to the same page to avoid resubmission
        exit();
    } elseif (isset($_POST['place_order'])) {
        $name = $_POST['name'];
        $number = $_POST['number'];
        $email = $_POST['email'];
        $method = $_POST['method'];
        $address = $_POST['address'];

        placeOrder($name, $number, $email, $method, $address, $conn);
        header('Location: menu.php'); // Redirect to the same page to show the cleared cart
        exit();
    }
}
?>




<!DOCTYPE html>
<html lang="en">

<head>
    <meta charset="utf-8">
    <title>The Gallery Cafe - Food Website</title>
    <meta content="width=device-width, initial-scale=1.0" name="viewport">
    <meta content="Food Website " name="keywords">
    <meta content="Food Website " name="description">

    <!-- Favicon -->
    <link href="img/favicon.ico" rel="icon">

    <!-- Google Font -->
    <link href="https://fonts.googleapis.com/css?family=Open+Sans:300,400|Nunito:600,700" rel="stylesheet">

    <!-- CSS Libraries -->
    <link href="https://stackpath.bootstrapcdn.com/bootstrap/4.4.1/css/bootstrap.min.css" rel="stylesheet">
    <link href="https://cdnjs.cloudflare.com/ajax/libs/font-awesome/5.10.0/css/all.min.css" rel="stylesheet">
    <link href="lib/animate/animate.min.css" rel="stylesheet">
    <link href="lib/owlcarousel/assets/owl.carousel.min.css" rel="stylesheet">
    <link href="lib/flaticon/font/flaticon.css" rel="stylesheet">
    <link href="lib/tempusdominus/css/tempusdominus-bootstrap-4.min.css" rel="stylesheet" />

    <!-- Template Stylesheet -->
    <link href="css/style.css" rel="stylesheet">
</head>

<body>
    <!-- Nav Bar Start -->
    <div class="navbar navbar-expand-lg bg-light navbar-light">
        <div class="container-fluid">
            <a href="index.php" class="navbar-brand">The Gallery <span>Cafe</span></a>
            <button type="button" class="navbar-toggler" data-toggle="collapse" data-target="#navbarCollapse">
                <span class="navbar-toggler-icon"></span>
            </button>

            <div class="collapse navbar-collapse justify-content-between" id="navbarCollapse">
                <div class="navbar-nav ml-auto">
                    <a href="index.php" class="nav-item nav-link">Home</a>
                    <a href="about.php" class="nav-item nav-link">About</a>
                    <a href="feature.php" class="nav-item nav-link">Feature</a>
                    <a href="menu.php" class="nav-item nav-link active">Menu</a>
                    <a href="booking.php" class="nav-item nav-link">Booking</a>
                    <a href="blog.php" class="nav-item nav-link"> Blog</a>
                    <a href="contact.php" class="nav-item nav-link">Contact</a>
                    <a href="login.php" class="nav-item nav-link">Login</a>
                </div>
            </div>
        </div>
    </div>
    <!-- Nav Bar End -->

    <!-- Page Header Start -->
    <div class="page-header mb-0">
        <div class="container">
            <div class="row">
                <div class="col-12">
                    <h2>Food Menu</h2>
                </div>
                <div class="col-12">
                    <a href="">Home</a>
                    <a href="">Menu</a>
                </div>
            </div>
        </div>
    </div>
    <!-- Page Header End -->

    <!-- Food Start -->
    <div class="food mt-0">
        <div class="container">
            <div class="row align-items-center">
                <div class="col-md-4">
                    <div class="food-item">
                        <h2>Sri Lankan</h2>
                        <p>
                            Our cafe offers a unique culinary experience with Sri Lankan cuisine, featuring a blend of spices, herbs, and tropical ingredients, showcasing the island's rich heritage and vibrant flavors.
                        </p>
                    </div>
                </div>
                <div class="col-md-4">
                    <div class="food-item">
                        <h2>Italian</h2>
                        <p>
                            Our cafe offers a distinctive Italian dining experience, featuring fresh ingredients, traditional recipes, and vibrant flavors. Enjoy hand-tossed pizzas, authentic pasta dishes, and antipasti, showcasing the Mediterranean spirit.
                        </p>
                    </div>
                </div>
                <div class="col-md-4">
                    <div class="food-item">
                        <h2>Chinese</h2>
                        <p>
                            Our cafe offers a diverse menu of Chinese cuisine, featuring traditional dishes like dim sum, stir-fries, and soups, showcasing taste and authenticity, capturing the essence of Chinese culinary tradition.
                        </p>
                    </div>
                </div>
            </div>
        </div>
    </div>
    <!-- Food End -->

    <!-- Menu Start -->
    <div class="menu">
    <div class="container">
        <div class="section-header text-center">
            <p>Food Menu</p>
            <h2>Delicious Food Menu</h2>
        </div>
        <div class="menu-tab">
            <?php
            // Fetch categories and items
            $query = "SELECT category, id, name, price, image FROM products";
            $stmt = $conn->prepare($query);
            $stmt->execute();
            $products = $stmt->fetchAll(PDO::FETCH_ASSOC);

            // Group products by category
            $categories = [];
            foreach ($products as $product) {
                $categories[$product['category']][] = $product;
            }

            // Get the first category for setting active class
            $firstCategory = array_key_first($categories);
            ?>

            <ul class="nav nav-pills justify-content-center">
                <?php
                foreach ($categories as $category => $items) {
                    // Create a slug for the category
                    $slug = strtolower(str_replace(' ', '-', $category));
                    // Add 'active' class to the first category
                    $activeClass = ($category === $firstCategory) ? ' active' : '';
                ?>
                    <li class="nav-item">
                        <a class="nav-link<?php echo $activeClass; ?>" data-toggle="pill" href="#<?php echo htmlspecialchars($slug); ?>">
                            <?php echo htmlspecialchars($category); ?>
                        </a>
                    </li>
                <?php
                }
                ?>
            </ul>

            <div class="tab-content">
                <?php
                foreach ($categories as $category => $items) {
                    // Create a slug for the category
                    $slug = strtolower(str_replace(' ', '-', $category));
                    // Determine if this is the first category
                    $activeClass = ($category === $firstCategory) ? ' active show' : '';
                ?>
                    <div id="<?php echo htmlspecialchars($slug); ?>" class="container tab-pane fade<?php echo $activeClass; ?>">
                        <div class="row">
                            <div class="col-lg-7 col-md-12">
                                <?php foreach ($items as $item) { ?>
                                    <div class="menu-item list">
                                        <div class="menu-img">
                                            <img src="menu_img/<?php echo htmlspecialchars($item['image']); ?>" alt="Image">
                                        </div>
                                        <div class="menu-text">
                                            <h3><?php echo htmlspecialchars($item['name']); ?> <strong>Rs.<?php echo number_format($item['price'], 2); ?></strong></h3>
                                            <form method="post" action="menu.php">
                                                <input type="hidden" name="product_id" value="<?php echo htmlspecialchars($item['id']); ?>">
                                                <input type="hidden" name="product_name" value="<?php echo htmlspecialchars($item['name']); ?>">
                                                <input type="hidden" name="product_price" value="<?php echo htmlspecialchars($item['price']); ?>">
                                                <input type="hidden" name="product_image" value="<?php echo htmlspecialchars($item['image']); ?>">
                                                <button type="submit" name="add_to_cart" class="btn add-to-cart-btn">Add to Cart</button>
                                            </form>
                                        </div>
                                    </div>
                                <?php } ?>
                            </div>
                            <div class="col-lg-5 d-none d-lg-block">
                                <!-- Optionally add a featured image or other content -->
                                <img src="img/about1.jpg" alt="Image">
                            </div>
                        </div>
                    </div>
                <?php
                }
                ?>
            </div>
        </div>
    </div>
</div>

    <!-- Menu End -->

    <!-- Cart Section Start -->
    <div id="cart">
    <div class="container">
        <div class="section-header text-center">
            <h2>Your Cart</h2>
        </div>
        <div>
            <?php if (!empty($_SESSION['cart'])): ?>
                <table class="table">
                    <thead>
                        <tr>
                            <th>Item</th>
                            <th>Price</th>
                            <th>Quantity</th>
                            <th>Total</th>
                            <th>Action</th>
                        </tr>
                    </thead>
                    <tbody>
                        <?php foreach ($_SESSION['cart'] as $cartItem): ?>
                            <tr>
                                <td><?php echo htmlspecialchars($cartItem['name']); ?></td>
                                <td>Rs.<?php echo number_format($cartItem['price'], 2); ?></td>
                                <td><?php echo $cartItem['quantity']; ?></td>
                                <td>Rs.<?php echo number_format($cartItem['price'] * $cartItem['quantity'], 2); ?></td>
                                <td>
                                    <form method="post" action="menu.php">
                                        <input type="hidden" name="product_id" value="<?php echo htmlspecialchars($cartItem['pid']); ?>">
                                        <button type="submit" name="remove_from_cart" class="btn btn-danger btn-sm">Remove</button>
                                    </form>
                                </td>
                            </tr>
                        <?php endforeach; ?>
                    </tbody>
                </table>
                <div class="text-right">
                    <strong>Total: Rs.<?php echo number_format(array_sum(array_map(function($item) {
                        return $item['price'] * $item['quantity'];
                    }, $_SESSION['cart'])), 2); ?></strong>
                </div>
            <?php else: ?>
                <p>Your cart is empty!</p>
            <?php endif; ?>

</div>

    <!-- Cart Section End -->




<!-- checkout Section start -->

    <div id="checkout">
    <div class="container">
        <div class="section-header text-center">
            <h2>Checkout</h2>
        </div>
        <form method="post" action="menu.php">
            <div class="form-group">
                <label for="name">Full Name:</label>
                <input type="text" name="name" id="name" class="form-control" required>
            </div>
            <div class="form-group">
                <label for="number">Phone Number:</label>
                <input type="text" name="number" id="number" class="form-control" required>
            </div>
            <div class="form-group">
                <label for="email">Email:</label>
                <input type="email" name="email" id="email" class="form-control" required>
            </div>
            <div class="form-group">
                <label for="method">Payment Method:</label>
                <select name="method" id="method" class="form-control" required>
                    <option value="Credit Card">Credit Card</option>
                    <option value="Debit Card">Debit Card</option>
                    <option value="PayPal">PayPal</option>
                </select>
            </div>
            <div class="form-group">
                <label for="address">Delivery Address:</label>
                <textarea name="address" id="address" class="form-control" rows="3" required></textarea>
            </div>
            <button type="submit" name="place_order" class="btn btn-primary">Order Now</button>
        </form>
    </div>
</div>

<!-- checkout Section End -->







    <!-- Footer Start -->
    <div class="footer">
        <div class="container">
            <div class="row">
                <div class="col-lg-7">
                    <div class="row">
                        <div class="col-md-6">
                            <div class="footer-contact">
                                <h2>Our Address</h2>
                                <p><i class="fa fa-map-marker-alt"></i>123 Street, Colombo, Sri Lanka</p>
                                <p><i class="fa fa-phone-alt"></i>+94 112643118</p>
                                <p><i class="fa fa-envelope"></i>thegallery@cafe.com</p>
                                <div class="footer-social">
                                    <a href=""><i class="fab fa-twitter"></i></a>
                                    <a href=""><i class="fab fa-facebook-f"></i></a>
                                    <a href=""><i class="fab fa-youtube"></i></a>
                                    <a href=""><i class="fab fa-instagram"></i></a>
                                    <a href=""><i class="fab fa-linkedin-in"></i></a>
                                </div>
                            </div>
                        </div>
                        <div class="col-md-6">
                            <div class="footer-link">
                                <h2>Quick Links</h2>
                                <a href="">Terms of use</a>
                                <a href="">Privacy policy</a>
                                <a href="">Cookies</a>
                                <a href="">Help</a>
                                <a href="">FQAs</a>
                            </div>
                        </div>
                    </div>
                </div>
                <div class="col-lg-5">
                    <div class="form">
                        <input class="form-control" placeholder="Email goes here">
                        <button class="btn custom-btn">Submit</button>
                    </div>
                </div>
            </div>
        </div>
    </div>
    <div class="copyright">
        <div class="container">
            <p>Copyright &copy; <a href="#">The Gallery Cafe</a>, All Right Reserved.
                Designed By <a href="#">Raashida</a></p>
        </div>
    </div>
    <!-- Footer End -->

    <a href="#" class="back-to-top"><i class="fa fa-chevron-up"></i></a>

    <!-- JavaScript Libraries -->
    <script src="https://code.jquery.com/jquery-3.4.1.min.js"></script>
    <script src="https://stackpath.bootstrapcdn.com/bootstrap/4.4.1/js/bootstrap.bundle.min.js"></script>
    <script src="lib/easing/easing.min.js"></script>
    <script src="lib/owlcarousel/owl.carousel.min.js"></script>
    <script src="lib/tempusdominus/js/moment.min.js"></script>
    <script src="lib/tempusdominus/js/moment-timezone.min.js"></script>
    <script src="lib/tempusdominus/js/tempusdominus-bootstrap-4.min.js"></script>

    <!-- Contact Javascript File -->
    <script src="mail/jqBootstrapValidation.min.js"></script>
    <script src="mail/contact.js"></script>

    <!-- Template Javascript -->
    <script src="js/main.js"></script>
</body>

</html>
