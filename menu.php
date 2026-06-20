<!DOCTYPE html>
<html lang="en">
    <head>
        <link rel="shortcut icon" href="assets/images/logo.png" type="image/x-icon">
        <meta charset="UTF-8">
        <meta name="viewport" content="width=device-width, initial-scale=1.0">
        <link rel="stylesheet" href="assets/css/main.css">
        <title>Sakura Restaurant | Menu</title>
    </head>
    <body class="menu-body">
        <!-- Header -->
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
        <!-- Menu Page -->
        <div class="menu" id="menu-main">
            <div class="main-header">
                <h1>Menu</h1>
                <div class="line"></div>
                <p>At Sakura Restaurant, we invite you to savor the essence of Japanese cuisine in every bite, as we strive to deliver an unforgettable dining experience that celebrates tradition with a modern twist. Join us for lunch or dinner and discover the true taste of Japan.</p>
            </div>
            <div class="sub-header">
                <div>
                    <img src="assets/svg/calendar.svg" alt="calendar">
                    <p>Sakura Restaurant offers Japan's essence at lunch (11:30 am - 2:30 pm) and dinner (6 pm - 10 pm).</p>
                </div>
                <div>
                    <img src="assets/svg/soup.svg" alt="soup">
                    <p>Unlimited rice and soup are available during dinner, with slightly higher prices than lunch due to enhanced offerings.</p>
                </div>
            </div>
            <!-- Filter -->
            <div class="filter" id="categoryButtonsContainer">
                <span id="filterLabel">Filter |</span>
                <div id="categoryButtons">
                    <button data-category="all">All</button>
                    <button data-category="lunch">Lunch</button>
                    <button data-category="dinner">Dinner</button>
                    <button data-category="appetizer">Appetizers</button>
                    <button data-category="drink">Drink</button>
                </div>
            </div>
            <div id="menu-items">
                <div class="menu-items" id="filtered-data"></div>
            </div>
            <div id="cartItems"></div>
        </div>
        <!-- Footer -->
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
        <!-- Scripts -->
        <script src="assets/js/main.js"></script>
    </body>
</html>