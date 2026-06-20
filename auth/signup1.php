<!DOCTYPE html>
<html lang="en">
    <head>
        <meta charset="UTF-8">
        <meta name="viewport" content="width=device-width, initial-scale=1.0">
        <link rel="stylesheet" href="../assets/css/main.css">
        <title>Sakura Restaurant</title>
    </head>
    <body>
        <!-- Header -->
        <nav>
            <div class="header">
                <img src="../header/logo.png" alt="logo">
                <div class="nav-desktop">
                    <div class="icon-cart">
                        <a href="/preorder.html">
                            <img src="../menusvg/pre-order.svg" alt="cart">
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
                                <a href="./loginform.php">Staff</a>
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
                                <a href="./loginform.php">Staff</a>
                            </li>
                            <li>
                                <a href="../preorder.php">
                                    <img src="./menusvg/pre-order.svg" alt="cart">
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
                    <h1>Sign Up</h1>
                    <form class="input" action="signup.php" method="post">
                        <div class="signupname">
                            <input
                                type="text"
                                id="first-name" 
                                name="fname" 
                                placeholder="First Name" 
                                required
                            >
                            <input
                                type="text"
                                id="last-name"
                                name="lname"
                                placeholder="Last Name"
                                required
                            >
                        </div>
                        <input
                            type="email"
                            id="email"
                            name="email"
                            placeholder="Email"
                            required
                        >
                        
                        <input
                            type="password"
                            id="password"
                            name="password"
                            placeholder="Password"
                            required
                        >
                    
                        <label class="terms" for="terms-condition">
                            <input
                                type="checkbox"
                                id="terms-condition"
                                name="terms-condition"
                                required
                            >
                            I Agree to the Terms &amp; Conditions
                        </label>
                        <button type="submit">Sign Up</button>
                    </form>
                </div>
            </div>
        </div>
        <div class="copyright">
            Copyright © Sakura Restaurant | All Rights Reserved | Designed by QWERTY
        </div>
    </body>
</html>
