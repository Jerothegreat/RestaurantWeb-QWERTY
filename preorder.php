<!DOCTYPE html>
<html lang="en">
    <head>
        <link rel="shortcut icon" href="assets/images/logo.png" type="image/x-icon">
        <meta charset="UTF-8">
        <meta name="viewport" content="width=device-width, initial-scale=1.0">
        <link rel="stylesheet" href="assets/css/preorder.css">
    </head>
    <body>
        <!--Header-->
        <nav>
            <div class="header">
                <img src="assets/images/logo.png" alt="logo">
                <div class="nav-desktop">
                    <div class="icon-cart">
                        <a href="preorder.php">
                            <img src="assets/svg/pre-order.svg" alt="cart">
                            <span id="cart-count">0</span>
                        </a>
                    </div>
                    <div class="listProduct"></div>
                    <div class="listCart"></div>
                    <div class="links">
                    <ul>
                            <li>
                                <a href="index.php">Home</a>
                            </li>
                            <li>
                                <a href="about.php">About</a>
                            </li>
                            <li>
                                <a href="menu.php">Menu</a>
                            </li>
                            <li>
                                <a href="reservation.php">Reservation</a>
                            </li>
                            <li>
                                <a href="#footer">Contact Us</a>
                            </li>
                            <li>
                                <a href="auth/loginform.php">Staff</a>
                            </li>
                        </ul>
                    </div>
                </div>
                <div class="burger">
                    <div class="line1"></div>
                    <div class="line2"></div>
                    <div class="line3"></div>
                </div>
                <div class="nav-mobile">
                    <div class="links">
                        <ul>
                            <li>
                                <a href="index.php">Home</a>
                            </li>
                            <li>
                                <a href="about.php">About</a>
                            </li>
                            <li>
                                <a href="menu.php">Menu</a>
                            </li>
                            <li>
                                <a href="reservation.php">Reservation</a>
                            </li>
                            <li>
                                <a href="#footer">Contact Us</a>
                            </li>
                            <li>
                                <a href="auth/loginform.php">Staff</a>
                            </li>
                                <a href="preorder.php">
                                    <img src="assets/svg/pre-order.svg" alt="preorder">
                                </a>
                            </li>
                        </ul>
                    </div>
                </div>
            </div>
        </nav>
        <br>
        <br>
        <br>
        <!-- Content -->
        <div class="container">
            <div class="go-back-container">
                <a href="menu.php" id="gobackbutton">
                    <img class="back-image" src="assets/svg/back.svg">
                    Go Back
                </a>
            </div>
            <!--Pre-order-->
            <div class="subcontent">
                <div class="order-items" id="display-data-cart"></div>
                <!-- Total price panel -->
                <div class="total-price-panel">
                    <div class="panel-format">
                        <h3 class="total-tag">Total Price</h3>
                        <p class="totalprice">PHP 0.00</p>
                        <button onclick="reservation()" class="confirm-order">Make Reservation</button>
                        <button class="remove-all" onclick="clearCart()">Remove All</button>
                    </div>
                </div>
            </div>
        </div>
        <!--Footer-->
        <div class="footer" id="footer">
            <div class="main">
                <img class="logo" src="assets/images/logo.png" alt="logo">
                <div class="one">
                    <h1>Sakura Restaurant</h1>
                    <p> A restaurant that offers a comfortable atmosphere and diverse selection of delectable Japanese dishes that people can enjoy.</p>
                </div>
                <div class="two">
                    <h1>Contact Us</h1>
                    <p>Contact Number:  +63 2 8888 0000</p>
                    <p>Opening Hours: Mon–Sun: 11:00 AM – 10:00 PM</p>
                    <p>Address: 123 Cherry Blossom Ave, Makati City, Metro Manila</p>
                </div>
                <div class="three">
                    <a href="#">
                        <img src="assets/images/social/fb.png" alt="fb">
                    </a>
                    <a href="#">
                        <img src="assets/images/social/ig.png" alt="ig">
                    </a>
                    <a href="#">
                        <img src="assets/images/social/tt.png" alt="tt">
                    </a>
                    <p> A Restaurant that offers a welcoming atmosphere and Traditional Japanese Cusines</p>
                </div>
            </div>
        </div>
        <div class="copyright">
            Copyright © Sakura Restaurant | All Rights Reserved | Designed by QWERTY
        </div>
        <script src="assets/js/main.js"></script>
    <?php require_once 'includes/chatbot.php'; ?>
    </body>
</html>