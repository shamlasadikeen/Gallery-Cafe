<?php
session_start();
require_once 'connection.php';

if(isset($_SESSION['user_id'])){
   $user_id = $_SESSION['user_id'];
}else{
   $user_id = '';
};

?>

<!DOCTYPE html>
<html lang="en">
    <head>
        <meta charset="utf-8">
        <title>The Gallery Cafe - Food Website Template</title>
        <meta content="width=device-width, initial-scale=1.0" name="viewport">
        <meta content="Free Website Template" name="keywords">
        <meta content="Free Website Template" name="description">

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
                        <a href="menu.php" class="nav-item nav-link">Menu</a>
                        <a href="booking.php" class="nav-item nav-link active">Booking</a>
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
                        <h2>Book A Table</h2>
                    </div>
                    <div class="col-12">
                        <a href="">Home</a>
                        <a href="">Booking</a>
                    </div>
                </div>
            </div>
        </div>
        <!-- Page Header End -->
        

        <!-- Booking Start -->
        <div class="booking">
            <div class="container">
                <div class="row align-items-center">
                    <div class="col-lg-7">
                        <div class="booking-content">
                            <div class="section-header">
                                <p>Book A Table</p>
                                <h2>Book Your Table For Private Dinners & Happy Hours</h2>
                            </div>
                            <div class="about-text">
                                <p>
                                    "Book your table for a private dinner and happy hours to enjoy an exclusive dining experience tailored to your preferences. Our serene ambiance, delectable menu, and personalized service ensure a memorable evening, whether you're celebrating a special occasion or just looking to unwind with friends. Reserve now to secure your spot for a night of culinary delight and exceptional hospitality."
                                </p>
                            </div>
                        </div>
                    </div>
                    <div class="col-lg-5">
                        <div class="booking-form">
                            <form>
                                <div class="control-group">
                                    <div class="input-group">
                                        <input type="text" class="form-control" placeholder="Name" required="required" />
                                        <div class="input-group-append">
                                            <div class="input-group-text"><i class="far fa-user"></i></div>
                                        </div>
                                    </div>
                                </div>
                                <div class="control-group">
                                    <div class="input-group">
                                        <input type="email" class="form-control" placeholder="Email" required="required" />
                                        <div class="input-group-append">
                                            <div class="input-group-text"><i class="far fa-envelope"></i></div>
                                        </div>
                                    </div>
                                </div>
                                <div class="control-group">
                                    <div class="input-group">
                                        <input type="text" class="form-control" placeholder="Mobile" required="required" />
                                        <div class="input-group-append">
                                            <div class="input-group-text"><i class="fa fa-mobile-alt"></i></div>
                                        </div>
                                    </div>
                                </div>
                                <div class="control-group">
                                    <div class="input-group date" id="date-picker" data-target-input="nearest">
                                        <input type="text" class="form-control datetimepicker-input" placeholder="Date" data-target="#date-picker" data-toggle="datetimepicker"/>
                                        <div class="input-group-append" data-target="#date-picker" data-toggle="datetimepicker">
                                            <div class="input-group-text"><i class="far fa-calendar-alt"></i></div>
                                        </div>
                                    </div>
                                </div>
                                <div class="control-group">
                                    <div class="input-group time" id="time-picker" data-target-input="nearest">
                                        <input type="text" class="form-control datetimepicker-input" placeholder="Time" data-target="#time-picker" data-toggle="datetimepicker"/>
                                        <div class="input-group-append" data-target="#time-picker" data-toggle="datetimepicker">
                                            <div class="input-group-text"><i class="far fa-clock"></i></div>
                                        </div>
                                    </div>
                                 <div class="control-group">
                                    <div class="input-group">
                                        <select class="custom-select form-control">
                                            <option selected>Guest</option>
                                            <option value="1">1 Guest</option>
                                            <option value="2">2 Guest</option>
                                            <option value="3">3 Guest</option>
                                            <option value="4">4 Guest</option>
                                            <option value="5">5 Guest</option>
                                            <option value="6">6 Guest</option>
                                            <option value="7">7 Guest</option>
                                            <option value="8">8 Guest</option>
                                            <option value="9">9 Guest</option>
                                            <option value="10">10 Guest</option>
                                        </select>
                                        <div class="input-group-append">
                                            <div class="input-group-text"><i class="fa fa-chevron-down"></i></div>
                                        </div>
                                    </div>
                                </div>
                                <div>
                                    <button id="book-now-btn" class="btn custom-btn" type="submit">Book Now</button>

                                </div>
                            </form>
                        </div>
                    </div>
                </div>
            </div>
        </div>
        <!-- Booking End -->
        
       <!-- Menu Start --> 
       <div class="menu">
        <div class="container">
            <div class="section-header text-center">
                <p>Food Menu</p>
                <h2>Delicious Food Menu</h2>
            </div>
            <div class="menu-tab">
                <?php
                require_once 'connection.php'; // Ensure this file sets up the PDO connection

                // Fetch distinct categories from the products table
                $query = "SELECT DISTINCT category FROM products";
                $stmt = $conn->prepare($query);
                $stmt->execute();

                $categories = $stmt->fetchAll(PDO::FETCH_COLUMN);

                // Generate navigation items
                ?>
                <ul class="nav nav-pills justify-content-center">
                    <?php
                    foreach ($categories as $index => $category) {
                        // Create a slug for the category
                        $slug = strtolower(str_replace(' ', '-', $category));
                        // Add 'active' class to the first category, if needed
                        $activeClass = ($index === 0) ? ' active' : '';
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

                <?php
                // Fetch categories and items
                $query = "SELECT category, name, price, image FROM products";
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
                                                <button class="btn add-to-cart-btn" onclick="addToCart('<?php echo htmlspecialchars($item['name']); ?>', <?php echo (int)$item['price']; ?>)">Add to Cart</button>
                                            </div>
                                        </div>
                                    <?php } ?>
                                </div>
                                <div class="col-lg-5 d-none d-lg-block">
                                    <!-- Optionally add a featured image or other content -->
                                    <img src="img/feature-1.jpg" alt="Image">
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
                        <div class="footer-newsletter">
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
                    <p>Copyright &copy; <a href="#">Your Site Name</a>, All Right Reserved.</p>
                    <p>Designed By <a href="https://htmlcodex.com">HTML Codex</a></p>
                </div>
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
        <script src="mail/main.js"></script>

        <!-- Template Javascript -->
        <script src="js/main.js"></script>
        <script>
            $(function () {
                $('#date-picker').datetimepicker({
                    format: 'L' // Date format
                });
                $('#time-picker').datetimepicker({
                    format: 'LT' // Time format
                });
            });
        </script>
    </body>
</html>
