<!DOCTYPE html>
<html lang="en">
    <head>
        <link rel="shortcut icon" href="../assets/images/logo.png" type="image/x-icon">
        <meta charset="UTF-8">
        <meta name="viewport" content="width=device-width, initial-scale=1.0">
        <link rel="stylesheet" href="../assets/css/main.css">
        <link rel="stylesheet" href="https://cdnjs.cloudflare.com/ajax/libs/font-awesome/4.7.0/css/font-awesome.min.css">
        <title>Sakura Restaurant | Login</title>
    </head>
    <body>
        
        <!-- Header -->
        <nav>
            <div class="header">
                <img src="../assets/images/logo.png" alt="logo">
                <div class="nav-desktop">
                    <div class="icon-cart">
                        <a href="../preorder.php">
                            <img src="../assets/svg/pre-order.svg" alt="cart">
                            <span id="cart-count">0</span>
                        </a>
                    </div>
                    <div class="listProduct"></div>
                    <div class="listCart"></div>
                    <div class="links">
                        <ul>
                            <li>
                                <a href="../index.php">Home</a>
                            </li>
                            <li>
                                <a href="../about.php">About</a>
                            </li>
                            <li>
                                <a href="../menu.php">Menu</a>
                            </li>
                            <li>
                                <a href="../reservation.php">Reservation</a>
                            </li>
                            <li>
                                <a href="../index.php">Contact Us</a>
                            </li>
                            <li>
                                <a href="#">Staff</a>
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
                                <a href="#">Home</a>
                            </li>
                            <li>
                                <a href="../about.php">About</a>
                            </li>
                            <li>
                                <a href="../menu.php">Menu</a>
                            </li>
                            <li>
                                <a href="../reservation.php">Reservation</a>
                            </li>
                            <li>
                                <a href="#footer">Contact Us</a>
                            </li>
                            <li>
                                <a href="#">Staff</a>
                            </li>
                            <li>
                                <a href="../preorder.php">
                                    <img src="../assets/svg/pre-order.svg" alt="cart">
                                </a>
                            </li>
                        </ul>
                    </div>
                </div>
            </div>
        </nav>
        <!-- Landing Page -->
        <div class="container">
            <div class="form-container">
                <div class="form">
                    <h1>Log In</h1>
                    <div class="note">
                        <p>This log in form is intended for staffs only. Customers don't need to create an account for reservation.</p>
                    </div>
                    <form class="input" action="login.php" method="post">
                        <input
                            type="email"
                            id="email"
                            name="email"
                            placeholder="Email"
                        >
                        <span class="error emailerror"></span>
                        <div class="pass">
                            <input
                                type="password"
                                id="password"
                                name="password"
                                placeholder="Password"
                            >
                        </div>
                        <span class="error passworderror"></span>
                        <button type="submit">Log In</button>
                        <div class="info">
                            <p>Need an Account?</p>
                            <a class="signup" href="./signup1.php">Sign Up Here</a>
                        </div>
                    </form>
                </div>
            </div>
        </div>
        <div class="copyright">
            Copyright © Sakura Restaurant | All Rights Reserved | Designed by QWERTY
        </div>
        <script src="../assets/js/main.js"></script>
    </body>
</html>