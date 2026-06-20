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

        <!-- Smart Recommendations Toast -->
        <style>
            #rec-toast {
                display: none;
                position: fixed;
                bottom: 24px;
                right: 24px;
                background: #fff;
                border: 1px solid #D06D44;
                border-radius: 10px;
                padding: 14px 18px;
                max-width: 300px;
                box-shadow: 0 4px 16px rgba(0,0,0,0.15);
                z-index: 9999;
                font-family: inherit;
            }
            #rec-toast h4 {
                margin: 0 0 8px;
                color: #D06D44;
                font-size: 0.9rem;
            }
            #rec-toast ul {
                margin: 0;
                padding: 0 0 0 16px;
                font-size: 0.83rem;
                color: #333;
            }
            #rec-toast ul li { margin-bottom: 4px; }
        </style>
        <div id="rec-toast">
            <h4>Pairs well with...</h4>
            <ul id="rec-list"></ul>
        </div>
        <script>
            (function () {
                var toast = document.getElementById('rec-toast');
                var recList = document.getElementById('rec-list');
                var dismissTimer = null;

                function showRecs(recs) {
                    clearTimeout(dismissTimer);
                    recList.innerHTML = '';
                    recs.forEach(function (r) {
                        var li = document.createElement('li');
                        li.textContent = r.name + ' — ' + r.reason;
                        recList.appendChild(li);
                    });
                    toast.style.display = 'block';
                    dismissTimer = setTimeout(function () {
                        toast.style.display = 'none';
                    }, 8000);
                }

                var _origAddToCart = window.addToCart;
                window.addToCart = function (button) {
                    _origAddToCart(button);
                    var productId = parseInt(button.getAttribute('data-itemId'), 10);
                    toast.style.display = 'none';
                    fetch('/api/recommend.php', {
                        method: 'POST',
                        headers: { 'Content-Type': 'application/json' },
                        body: JSON.stringify({ product_id: productId })
                    })
                    .then(function (res) { return res.json(); })
                    .then(function (data) {
                        if (Array.isArray(data) && data.length > 0) {
                            showRecs(data);
                        }
                    })
                    .catch(function () {});
                };
            })();
        </script>
    <?php require_once 'includes/chatbot.php'; ?>
    </body>
</html>