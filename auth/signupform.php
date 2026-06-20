signupform.php
<!DOCTYPE html>
<html lang="en">
    <head>
        <link rel="shortcut icon" href="./header/logo.png" type="image/x-icon">
        <meta charset="UTF-8">
        <meta name="viewport" content="width=device-width, initial-scale=1.0">
        <link rel="stylesheet" href="../assets/css/main.css">
        <link rel="stylesheet" href="https://cdnjs.cloudflare.com/ajax/libs/font-awesome/4.7.0/css/font-awesome.min.css">
        <title>Sakura Restaurant | Sign Up</title>
    </head>
    <body>
        <!-- Header -->
        <nav>
            <div class="header">
                <img src="./header/logo.png" alt="logo">
                <div class="nav-desktop">
                    <div class="icon-cart">
                        <a href="/preorder.html">
                            <img src="./menusvg/pre-order.svg" alt="cart">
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
                                <a href="/menu.php">Menu</a>
                            </li>
                            <li>
                                <a href="/reservation.html">Reservation</a>
                            </li>
                            <li>
                                <a href="/index.html">Contact Us</a>
                            </li>
                            <li>
                                <a href="/login.html">Staff</a>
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
                                <a href="/">Home</a>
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
                                <a href="loginform.php">Staff</a>
                            </li>
                            <li>
                                <a href="./preorder.php">
                                    <img src="./menusvg/pre-order.svg" alt="preorder">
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
                    <div class="note">
                        <p>This sign up form is intended for staffs only. Customers do not need to create an account for reservation.</p>
                    </div>
                    <form class="input" id="signupForm" action="signup.php" method="post">
                        <div class="signupname">
                            <div>
                                <input
                                    type="text"
                                    id="first-name"
                                    name="first-name"
                                    placeholder="First Name"
                                    required
                                >
                                <span class="error fnerror" id="fnError"></span>
                            </div>
                            <div>
                                <input
                                    type="text"
                                    id="last-name"
                                    name="last-name"
                                    placeholder="Last Name"
                                    required
                                >
                                <span class="error lnerror" id="lnError"></span>
                            </div>
                        </div>
                        <input
                            type="email"
                            id="email"
                            name="email"
                            placeholder="Email"
                            required
                        >
                        <span class="error emailerror" id="emailError"></span>
                        <input
                            type="email"
                            id="retype-email"
                            name="retype-email"
                            placeholder="Retype Email"
                            required
                        >
                        <span class="error retypeemailerror" id="retypeEmailError"></span>
                        <div class="pass">
                            <input
                                type="password"
                                id="password"
                                name="password"
                                placeholder="Password"
                                required
                            >
                            <div class="show-password">
                                <i class="fa fa-eye-slash"></i>
                            </div>
                        </div>
                        <span class="error passerror" id="passError"></span>
                        <div class="pass">
                            <input
                                type="password"
                                id="retype-password"
                                name="retype-password"
                                placeholder="Retype Password"
                                required
                            >
                            <div class="show-password">
                                <i class="fa fa-eye-slash"></i>
                            </div>
                        </div>
                        <span class="error retypepasserror" id="retypePassError"></span>
                        <label class="terms" for="terms-condition">
                            <input type="checkbox" id="terms-condition" name="terms-condition" required>
                            I Agree to the Terms &amp; Conditions
                        </label>
                        <span class="error termserror" id="termsError"></span>
                        <button type="submit">Sign Up</button>
                        <div class="info">
                            <p>Already have an account?</p>
                            <a class="signup" href="loginform.php">Login Here</a>
                        </div>
                    </form>
                </div>
            </div>
        </div>
        <div class="copyright">
            Copyright © Sakura Restaurant | All Rights Reserved | Designed by QWERTY
        </div>
        <script>
            document.getElementById('signupForm').addEventListener('submit', function(event) {
                event.preventDefault();

                
                document.getElementById('fnError').innerText = '';
                document.getElementById('lnError').innerText = '';
                document.getElementById('emailError').innerText = '';
                document.getElementById('retypeEmailError').innerText = '';
                document.getElementById('passError').innerText = '';
                document.getElementById('retypePassError').innerText = '';
                document.getElementById('termsError').innerText = '';

                
                const firstName = document.getElementById('first-name').value;
                const lastName = document.getElementById('last-name').value;
                const email = document.getElementById('email').value;
                const retypeEmail = document.getElementById('retype-email').value;
                const password = document.getElementById('password').value;
                const retypePassword = document.getElementById('retype-password').value;
                const terms = document.getElementById('terms-condition').checked;

                let valid = true;

                
                if (/[^a-zA-Z]/.test(firstName)) {
                    document.getElementById('fnError').innerText = 'First name should not contain symbols or numbers.';
                    valid = false;
                }

                
                if (/[^a-zA-Z]/.test(lastName)) {
                    document.getElementById('lnError').innerText = 'Last name should not contain symbols or numbers.';
                    valid = false;
                }

                
                const emailPattern = /^[a-zA-Z0-9._%+-]+@[a-zA-Z0-9.-]+\.[a-zA-Z]{2,}$/;
                if (!emailPattern.test(email)) {
                    document.getElementById('emailError').innerText = 'Invalid email format.';
                    valid = false;
                }

                
                if (email !== retypeEmail) {
                    document.getElementById('retypeEmailError').innerText = 'Emails do not match.';
                    valid = false;
                }

                
                const passwordPattern = /^(?=.*[A-Z])(?=.*\d)(?=.*[!@#$%^&*()_+\-=\[\]{};':"\\|,.<>\/?]).{6,}$/;
                if (!passwordPattern.test(password)) {
                    document.getElementById('passError').innerText = 'Password must be at least 6 characters long, contain one uppercase letter, one number, and one special character.';
                    valid = false;
                }

                
                if (password !== retypePassword) {
                    document.getElementById('retypePassError').innerText = 'Passwords do not match.';
                    valid = false;
                }

                
                if (!terms) {
                    document.getElementById('termsError').innerText = 'You must agree to the terms and conditions.';
                    valid = false;
                }

                if (valid) {
                    
                    const xhr = new XMLHttpRequest();
                    xhr.open('POST', 'signup.php', true);
                    xhr.setRequestHeader('Content-Type', 'application/x-www-form-urlencoded');

                    
                    xhr.onreadystatechange = function() {
                        if (xhr.readyState == 4 && xhr.status == 200) {
                            const response = JSON.parse(xhr.responseText);
                            if (response.success) {
                                window.location.href = '/welcome.html';
                            } else {
                                
                                if (response.error === 'email_registered') {
                                    document.getElementById('emailError').innerText = 'Email is already registered.';
                                }
                            }
                        }
                    };

                    
                    xhr.send(`first-name=${encodeURIComponent(firstName)}&last-name=${encodeURIComponent(lastName)}&email=${encodeURIComponent(email)}&password=${encodeURIComponent(password)}`);
                }
            });

            
            document.querySelectorAll('.show-password').forEach(item => {
                item.addEventListener('click', function() {
                    const passwordField = this.previousElementSibling;
                    if (passwordField.type === 'password') {
                        passwordField.type = 'text';
                        this.firstElementChild.classList.remove('fa-eye-slash');
                        this.firstElementChild.classList.add('fa-eye');
                    } else {
                        passwordField.type = 'password';
                        this.firstElementChild.classList.remove('fa-eye');
                        this.firstElementChild.classList.add('fa-eye-slash');
                    }
                });
            });
        </script>
    </body>
</html>