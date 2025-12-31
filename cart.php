<!DOCTYPE html>
<html lang="en">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>Shopping Cart</title>
    <link rel="stylesheet" href="https://stackpath.bootstrapcdn.com/bootstrap/4.5.2/css/bootstrap.min.css">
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
</head>

<body>
    <!-- Nav Bar Start -->
    <div class="navbar navbar-expand-lg bg-light navbar-light">
        <div class="container-fluid">
            <a href="index.html" class="navbar-brand">The Gallery <span>Cafe</span></a>
            <button type="button" class="navbar-toggler" data-toggle="collapse" data-target="#navbarCollapse">
                <span class="navbar-toggler-icon"></span>
            </button>

            <div class="collapse navbar-collapse justify-content-between" id="navbarCollapse">
                <div class="navbar-nav ml-auto">
                    <a href="index.html" class="nav-item nav-link">Home</a>
                    <a href="about.html" class="nav-item nav-link">About</a>
                    <a href="feature.html" class="nav-item nav-link">Feature</a>
                    <a href="menu.html" class="nav-item nav-link active">Menu</a>
                    <a href="booking.html" class="nav-item nav-link">Booking</a>
                    <a href="blog.html" class="nav-item nav-link"> Blog</a>
                    <a href="contact.html" class="nav-item nav-link">Contact</a>
                    <a href="cart.html" class="nav-item nav-link">Cart</a>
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
                        <h2>Cart</h2>
                    </div>
                    <div class="col-12">
                        <a href="">Home</a>
                        <a href="">Cart</a>
                    </div>
                </div>
            </div>
        </div>
        <!-- Page Header End -->
         
    
    <!-- Shopping Cart Section -->
    <div class="cart-section">
        <div class="cart-container">
            <div class="cart-header">
                <h2>Shopping Cart</h2>
                <div class="cart-summary">
                    Total Items: <span id="total-items">3</span>
                </div>
            </div>
            <div class="cart-items">
                <div class="cart-item">
                    <img src="img/sl-kottu.jpg" alt="Product Image">
                    <div class="cart-item-details">
                        <h3>Product Name 1</h3>
                        <p>Rs.1000.00</p>
                    </div>
                    <div class="cart-item-actions">
                        <div class="cart-item-quantity">
                            <button>-</button>
                            <input type="number" value="1">
                            <button>+</button>
                        </div>
                        <button class="cart-item-remove">Remove</button>
                    </div>
                </div>
                <div class="cart-item">
                    <img src="path/to/image2.jpg" alt="Product Image">
                    <div class="cart-item-details">
                        <h3>Product Name 2</h3>
                        <p>$20.00</p>
                    </div>
                    <div class="cart-item-actions">
                        <div class="cart-item-quantity">
                            <button>-</button>
                            <input type="number" value="2">
                            <button>+</button>
                        </div>
                        <button class="cart-item-remove">Remove</button>
                    </div>
                </div>
                <div class="cart-item">
                    <img src="path/to/image3.jpg" alt="Product Image">
                    <div class="cart-item-details">
                        <h3>Product Name 3</h3>
                        <p>$30.00</p>
                    </div>
                    <div class="cart-item-actions">
                        <div class="cart-item-quantity">
                            <button>-</button>
                            <input type="number" value="1">
                            <button>+</button>
                        </div>
                        <button class="cart-item-remove">Remove</button>
                    </div>
                </div>
            </div>
            <div class="cart-checkout">
                <div class="total">
                    Total Price: $60.00
                
        </div>
    </div>
                <div class="text-center">
                    <h4>Total: <span id="cart-total">0.00</span></h4>
                    <button class="btn btn-primary mt-3" onclick="checkout()">Checkout</button>
                </div>
            </div>
        </div>
    </div>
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
    </div>
    <!-- Footer End -->

    <script src="https://code.jquery.com/jquery-3.5.1.slim.min.js"></script>
    <script src="https://cdn.jsdelivr.net/npm/@popperjs/core@2.5.4/dist/umd/popper.min.js"></script>
    <script src="https://stackpath.bootstrapcdn.com/bootstrap/4.5.2/js/bootstrap.min.js"></script>
    <script src="js/cart.js"></script> <!-- JavaScript file for cart logic -->

</body>
</html>
