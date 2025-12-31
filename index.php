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
    <link rel="icon" href="img/b.png">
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
            <a href="index.php" class="navbar-brand">The Gallery <span>Cafe</span><img src="img/b.png" alt="" width = "50px" height = "50px"></a>
            <button type="button" class="navbar-toggler" data-toggle="collapse" data-target="#navbarCollapse">
                <span class="navbar-toggler-icon"></span>
            </button>

            <div class="collapse navbar-collapse justify-content-between" id="navbarCollapse">
                <div class="navbar-nav ml-auto">
                    <a href="index.php" class="nav-item nav-link active">Home</a>
                    <a href="about.php" class="nav-item nav-link">About</a>
                    <a href="feature.php" class="nav-item nav-link">Feature</a>
                    <a href="menu.php" class="nav-item nav-link">Menu</a>
                    <a href="booking.php" class="nav-item nav-link">Booking</a>
                    <a href="blog.php" class="nav-item nav-link"> Blog</a>
                    <a href="contact.php" class="nav-item nav-link">Contact</a>
                    <a href="login.php" class="nav-item nav-link">Login</a>

                </div>
            </div>

            
            <div class="icons">

                <button id="user-btn" class="fas fa-user"></button>


            <div class="profile">
         <?php
            $select_profile = $conn->prepare("SELECT * FROM `users` WHERE id = ?");
            $select_profile->execute([$user_id]);
            if($select_profile->rowCount() > 0){
               $fetch_profile = $select_profile->fetch(PDO::FETCH_ASSOC);
         ?>
         <p class="name"><?= $fetch_profile['name']; ?></p>
         <div class="flex">
            <a href="profile.php" class="btn">profile</a>
            <a href="user_logout.php" onclick="return confirm('logout from this website?');" class="delete-btn">logout</a>
         </div>
         <p class="account">
            <a href="login.php">login</a> or
            <a href="register.php">register</a>
         </p> 
         <?php
            }else{
         ?>
            <p class="name">please login first!</p>
            
         <?php
          }
         ?>
      </div>

      </div>
        </div>
    </div>
    <!-- Nav Bar End -->


    <!-- Carousel Start -->
    <div class="carousel">
        <div class="container-fluid">
            <div class="owl-carousel">
                <div class="carousel-item">
                    <div class="carousel-img">
                        <img src="img/carousel-4.jpg" alt="Image">
                    </div>
                   
                    <div class="carousel-text">
                        <h1>Best <span>Quality</span> Ingredients</h1>
                        <p>
                            At The Gallery Café, we blend passion for fine coffee and culinary delights with an inviting ambiance.
                        </p>
                        <div class="carousel-btn">
                            <a class="btn custom-btn" href="Login.php">Log In</a>
                            <a class="btn custom-btn" href="menu.php">Menu</a>
                        </div>
                    </div>
                </div>

                <div class="carousel-item">
                    <div class="carousel-img">
                        <img src="img/home1.jpg" alt="Image">
                    </div>

                </div>
            </div>
        </div>
    </div>
    </div>
    <!-- Carousel End -->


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
                                    <input type="text" class="form-control datetimepicker-input" placeholder="Date" data-target="#date-picker" data-toggle="datetimepicker" />
                                    <div class="input-group-append" data-target="#date-picker" data-toggle="datetimepicker">
                                        <div class="input-group-text"><i class="far fa-calendar-alt"></i></div>
                                    </div>
                                </div>
                            </div>
                            <div class="control-group">
                                <div class="input-group time" id="time-picker" data-target-input="nearest">
                                    <input type="text" class="form-control datetimepicker-input" placeholder="Time" data-target="#time-picker" data-toggle="datetimepicker" />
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
                                    <button class="btn custom-btn" type="submit">Book Now</button>
                                </div>
                        </form>
                    </div>
                </div>
            </div>
        </div>
    </div>
    <!-- Booking End -->


    <!-- About Start -->
    <div class="about">
        <div class="container">
            <div class="row align-items-center">
                <div class="col-lg-6">
                    <div class="about-img">
                        <img src="img/about1.jpg" alt="Image">

                    </div>
                </div>
                <div class="col-lg-6">
                    <div class="about-content">
                        <div class="section-header">
                            <p>About Us</p>
                            <h2>Cooking Since 2000</h2>
                        </div>
                        <div class="about-text">
                            <p>

                                Welcome to The Gallery Cafe, your neighborhood coffee shop! At The Gallery Cafe , we are passionate about crafting the perfect cup of coffee. We source our beans from the finest growers worldwide and roast them to perfection in-house.
                            </p>
                            <p>
                                Our cozy atmosphere and friendly staff make it the perfect spot to relax, catch up with friends, or get some work done. Whether you’re a coffee connoisseur or just looking for a warm place to unwind, The Gallery Cafe is here for you. Come in and experience the best brew in town!
                            </p>
                            <a class="btn custom-btn" href="booking.php">Book A Table</a>
                        </div>
                    </div>
                </div>
            </div>
        </div>
    </div>
    <!-- About End -->

    <!-- Feature Start -->
    <div class="feature">
        <div class="container">
            <div class="row">
                <div class="col-lg-5">
                    <div class="section-header">
                        <p>Why Choose Us</p>
                        <h2>Our Key Features</h2>
                    </div>
                    <div class="feature-text">
                        <div class="feature-img">
                            <div class="row">
                                <div class="col-6">
                                    <img src="img/feature-1.jpg" alt="Image">
                                </div>
                                <div class="col-6">
                                    <img src="img/feature-2.jpg" alt="Image">
                                </div>
                                <div class="col-6">
                                    <img src="img/feature-3.jpg" alt="Image">
                                </div>
                                <div class="col-6">
                                    <img src="img/feature-4.jpg" alt="Image">
                                </div>
                            </div>
                        </div>
                    </div>
                </div>
                <div class="col-lg-7">
                    <div class="row">
                        <div class="col-sm-6">
                            <div class="feature-item">
                                <i class="flaticon-medal"></i>
                                <h3>Friendly Service</h3>
                                <p>Knowledgeable and welcoming staff dedicated to providing a great customer experience.
                                </p>
                                </p>

                            </div>
                        </div>
                        <div class="col-sm-6">
                            <div class="feature-item">
                                <i class="flaticon-medal"></i>
                                <h3>Comfortable Atmosphere</h3>
                                <p>Cozy seating arrangements with a relaxed ambiance, perfect for catching up with friends or working remotely.
                                </p>

                            </div>
                        </div>
                    </div>
                    <div class="row">
                        <div class="col-sm-6">
                            <div class="feature-item">
                                <i class="flaticon-medal"></i>
                                <h3>Artisan Roasts</h3>
                                <p>A variety of single-origin and blended coffee beans roasted to perfection, offering diverse flavor profiles.

                                </p>

                            </div>
                        </div>
                        <div class="col-sm-6">
                            <div class="feature-item">
                                <i class="flaticon-meat"></i>
                                <h3>Community Events</h3>
                                <p> Hosting local events, such as coffee tastings, art exhibits, or live music, to engage with the community.
                                </p>

                            </div>
                        </div>
                    </div>
                    <div class="row">
                        <div class="col-sm-6">
                            <div class="feature-item">
                                <i class="flaticon-courier"></i>
                                <h3>Unique Blends and Flavors</h3>
                                <p>Signature coffee blends and unique flavor additions like syrups and spices for a distinctive experience.</p>

                            </div>
                        </div>
                        <div class="col-sm-6">
                            <div class="feature-item">
                                <i class="flaticon-fruits-and-vegetables"></i>
                                <h3>Locally Sourced Ingredients</h3>
                                <p> High-quality, locally sourced beans and ingredients that support local farmers and artisans.
                                </p>

                            </div>
                        </div>
                    </div>
                </div>
            </div>
        </div>
    </div>
    <!-- Feature End -->


    <!-- Food Start -->
    <div class="food">
        <div class="container">
            <div class="row align-items-center">
                <div class="col-md-4">
                    <div class="food-item">

                        <h2>Sri lankan</h2>
                        <p>
                            Our cafe offers a unique culinary experience with Sri Lankan cuisine, featuring a blend of spices, herbs, and tropical ingredients, showcasing the island's rich heritage and vibrant flavors.
                        </p>
                    </div>
                </div>
                <div class="col-md-4">
                    <div class="food-item">

                        <h2>Italian</h2>
                        <p>
                            Our cafe offers a distinctive Italian dining experience, featuring fresh ingredients, traditional recipes, and vibrant flavors. Enjoy hand-tossed pizzas, authentic pasta dishes, and antipasti, showcasing the Mediterranean spirit.
                        </p>
                    </div>
                </div>
                <div class="col-md-4">
                    <div class="food-item">

                        <h2>Chinese</h2>
                        <p>
                            Our cafe offers a diverse menu of Chinese cuisine, featuring traditional dishes like dim sum, stir-fries, and soups, showcasing taste and authenticity, capturing the essence of Chinese culinary tradition.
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

    <!-- Contact Start -->
    <div class="contact">
        <div class="container">
            <div class="section-header text-center">
                <p>Contact Us</p>
                <h2>Contact For Any Query</h2>
            </div>
            <div class="row align-items-center contact-information">
                <div class="col-md-6 col-lg-3">
                    <div class="contact-info">
                        <div class="contact-icon">
                            <i class="fa fa-map-marker-alt"></i>
                        </div>
                        <div class="contact-text">
                            <h3>Address</h3>
                            <p>123 Street, Colombo, Sri Lanka</p>
                        </div>
                    </div>
                </div>
                <div class="col-md-6 col-lg-3">
                    <div class="contact-info">
                        <div class="contact-icon">
                            <i class="fa fa-phone-alt"></i>
                        </div>
                        <div class="contact-text">
                            <h3>Call Us</h3>
                            <p>++94 112643118</p>
                        </div>
                    </div>
                </div>
                <div class="col-md-6 col-lg-3">
                    <div class="contact-info">
                        <div class="contact-icon">
                            <i class="fa fa-envelope"></i>
                        </div>
                        <div class="contact-text">
                            <h3>Email Us</h3>
                            <p>thegallery@cafe.com</p>
                        </div>
                    </div>
                </div>
                <div class="col-md-6 col-lg-3">
                    <div class="contact-info">
                        <div class="contact-icon">
                            <i class="fa fa-share"></i>
                        </div>
                        <div class="contact-text">
                            <h3>Follow Us</h3>
                            <div class="contact-social">
                                <a href=""><i class="fab fa-twitter"></i></a>
                                <a href=""><i class="fab fa-facebook-f"></i></a>
                                <a href=""><i class="fab fa-youtube"></i></a>
                                <a href=""><i class="fab fa-instagram"></i></a>
                                <a href=""><i class="fab fa-linkedin-in"></i></a>
                            </div>
                        </div>
                    </div>
                </div>
            </div>
            <div class="row contact-form">
                <div class="col-md-6">
                </div>
                <div class="col-md-6">
                    <div id="success"></div>
                    <form name="sentMessage" id="contactForm" novalidate="novalidate">
                        <div class="control-group">
                            <input type="text" class="form-control" id="name" placeholder="Your Name" required="required" data-validation-required-message="Please enter your name" />
                            <p class="help-block text-danger"></p>
                        </div>
                        <div class="control-group">
                            <input type="email" class="form-control" id="email" placeholder="Your Email" required="required" data-validation-required-message="Please enter your email" />
                            <p class="help-block text-danger"></p>
                        </div>
                        <div class="control-group">
                            <input type="text" class="form-control" id="subject" placeholder="Subject" required="required" data-validation-required-message="Please enter a subject" />
                            <p class="help-block text-danger"></p>
                        </div>
                        <div class="control-group">
                            <textarea class="form-control" id="message" placeholder="Message" required="required" data-validation-required-message="Please enter your message"></textarea>
                            <p class="help-block text-danger"></p>
                        </div>
                        <div>
                            <button class="btn custom-btn" type="submit" id="sendMessageButton">Send Message</button>
                        </div>
                    </form>
                </div>
            </div>
        </div>
    </div>
    <!-- Contact End -->


    <!-- Blog Start -->
    <div class="blog">
        <div class="container">
            <div class="section-header text-center">
                <p>Food Blog</p>
                <h2>Latest From Food Blog</h2>
            </div>
            <div class="row">
                <div class="col-md-6">
                    <div class="blog-item">
                        <div class="blog-img">
                            <img src="img/blog-1.jpg" alt="Blog">
                        </div>
                        <div class="blog-content">
                            <h2 class="blog-title">Customer Spotlight</h2>
                            <div class="blog-meta">
                                <p><i class="far fa-user"></i>Admin</p>
                                <p><i class="far fa-list-alt"></i>Food</p>
                                <p><i class="far fa-calendar-alt"></i>01-Jan-2024</p>
                                <p><i class="far fa-comments"></i>10</p>
                            </div>
                            <div class="blog-text">
                                <p>
                                    "Discover the stories behind our valued patrons in our Customer Spotlight series. Each month, we feature a loyal customer, sharing their unique experiences, favorite dishes or drinks, and personal connections to our restaurant or cafe. Join us as we celebrate the people who make our community special and learn more about what keeps them coming back."
                                </p>
                            </div>
                        </div>
                    </div>
                </div>
                <div class="col-md-6">
                    <div class="blog-img">
                        <img src="img/blog-2.jpg" alt="Blog">
                    </div>
                    <div class="blog-content">
                        <h2 class="blog-title">Cafe Culture</h2>
                        <div class="blog-meta">
                            <p><i class="far fa-user"></i>Admin</p>
                            <p><i class="far fa-list-alt"></i>Food</p>
                            <p><i class="far fa-calendar-alt"></i>02-feb-2024</p>
                            <p><i class="far fa-comments"></i>10</p>
                        </div>
                        <div class="blog-text">
                            <p>
                                In many parts of the world, cafes are more than just places to grab a quick coffee—they are vibrant community hubs where people gather, relax, and connect. Our cafe embodies this spirit by offering a cozy, welcoming atmosphere where customers can unwind with a book, catch up with friends, or simply enjoy a moment of solitude.
                            </p>
                        </div>
                    </div>
                </div>
            </div>
            <div class="col-md-6">
                <div class="blog-item">
                    <div class="blog-img">
                        <img src="img/blog-3.jpg" alt="Blog">
                    </div>
                    <div class="blog-content">
                        <h2 class="blog-title">Customer stories
                        </h2>
                        <div class="blog-meta">
                            <p><i class="far fa-user"></i>Admin</p>
                            <p><i class="far fa-list-alt"></i>Food</p>
                            <p><i class="far fa-calendar-alt"></i>09-nov-2023</p>
                            <p><i class="far fa-comments"></i>10</p>
                        </div>
                        <div class="blog-text">
                            <p>
                                " Discover the heartwarming and inspiring stories of our cherished customers in our 'Customer Stories' blog series. Each post highlights unique experiences, memorable moments, and personal connections shared at our restaurant. From celebratory gatherings to quiet dinners, these stories showcase the special role our establishment plays in the lives of our patrons. Join us as we celebrate the diverse and vibrant community that makes our restaurant a beloved destination."
                            </p>
                        </div>
                    </div>
                </div>
            </div>
            <div class="row">
                <div class="col-12">
                </div>
            </div>
        </div>
    </div>
    <!-- Blog End -->


    <!-- Footer Start -->
    <div class="footer">
        <div class="container">
            <div class="row">
                <div class="col-lg-7">
                    <div class="row">
                        <div class="col-md-6">
                            <div class="footer-contact">
                                <h2>Our Address</h2>
                                <p><i class="fa fa-map-marker-alt"></i>123 Street, New York, USA</p>
                                <p><i class="fa fa-phone-alt"></i>+012 345 67890</p>
                                <p><i class="fa fa-envelope"></i>info@example.com</p>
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
                <p>Copyright &copy; <a href="#">The Gallery Cafe</a>, All Right Reserved.</p>
                <p>Designed By <a href="#">Raashida</a></p>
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
    <script src="mail/contact.js"></script>

    <!-- Template Javascript -->
    <script src="js/main.js"></script>


    <a href="#" class="back-to-top"><i class="fa fa-chevron-up"></i></a>

    <!-- JavaScript Libraries -->
    <script src="https://code.jquery.com/jquery-3.4.1.min.js"></script>
    <script src="https://stackpath.bootstrapcdn.com/bootstrap/4.4.1/js/bootstrap.bundle.min.js"></script>
    <script src="lib/easing/easing.min.js"></script>
    <script src="lib/owlcarousel/owl.carousel.min.js"></script>
    <script src="lib/tempusdominus/js/moment.min.js"></script>
    <script src="lib/tempusdominus/js/moment-timezone.min.js"></script>
    <script src="lib/tempusdominus/js/tempusdominus-bootstrap-4.min.js"></script>

    <!-- Contact Javascript File 
        <script src="mail/jqBootstrapValidation.min.js"></script>
        <script src="mail/contact.js"></script>-->

    <!-- Template Javascript -->
    <script src="js/main.js"></script>
    <script>
        $(function() {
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