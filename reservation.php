<!DOCTYPE html>
<html lang="en">
    <head>
        <link rel="shortcut icon" href="assets/images/logo.png" type="image/x-icon">
        <meta charset="UTF-8">
        <meta name="viewport" content="width=device-width, initial-scale=1.0">
        <link rel="stylesheet" href="assets/css/reservation.css">
        <title>Sakura Restaurant | Reservation</title>
    </head>
    <body>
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
        <!-- back -->
    <div class="container">
            <div class="go-back-container">
                <a href="preorder.php" id="gobackbutton">
                    <img class="back-image" src="assets/svg/back.svg">
                    Go Back
                </a>
            </div>

        <!-- AI Booking Assistant -->
        <div style="margin: 0 auto 24px auto; max-width: 600px; background: #fff8f0; border: 1px solid #e8c99a; border-radius: 10px; padding: 18px 22px;">
            <p style="margin: 0 0 10px 0; font-weight: 600; color: #7a3b1e; font-size: 0.95rem;">AI Booking Assistant ✨</p>
            <div style="display: flex; gap: 10px; align-items: center;">
                <input
                    type="text"
                    id="ai-booking-input"
                    maxlength="300"
                    placeholder="Describe your booking in plain English... e.g. 'Table for 2 this Friday at 7pm'"
                    style="flex: 1; padding: 10px 14px; border: 1px solid #d4a96a; border-radius: 6px; font-size: 0.9rem; outline: none; font-family: inherit;"
                >
                <button
                    id="ai-booking-btn"
                    type="button"
                    style="padding: 10px 16px; background: #7a3b1e; color: #fff; border: none; border-radius: 6px; cursor: pointer; font-size: 0.9rem; white-space: nowrap; font-family: inherit;"
                >Fill Form with AI ✨</button>
            </div>
            <p id="ai-booking-msg" style="margin: 8px 0 0 0; font-size: 0.85rem; color: #2d7a2d; display: none;">Form filled! Please review and edit if needed.</p>
            <p id="ai-booking-err" style="margin: 8px 0 0 0; font-size: 0.85rem; color: #c0392b; display: none;"></p>
        </div>

        <!-- Form -->
        <div class="form-container">
            <form action="includes/mailer.php" id="reservation_form" method="post">
                <label for="reservation_name">Reservation Name:</label>
                    <input 
                        type="text" 
                        id="reservation_name" 
                        name="reservation_name" 
                        placeholder="Enter Your Name" 
                        required
                    >
                <label for="reservation_email">Reservation Email:</label>
                    <input 
                        type="email" 
                        id="reservation_email" 
                        name="reservation_email" 
                        placeholder="Enter Your Email" 
                        required
                    >
                <div class="input-grp">
                    <div class="input-row">
                        <label for="phone_number">Phone Number:</label>
                            <input 
                                type="tel" 
                                id="phone_number" 
                                name="phone_number" 
                                maxlength="11" 
                                placeholder="Enter Your Phone Number" 
                                required
                            >
                            <p 
                                id="error-message-number" 
                                style="color: red; display: none;">
                                Please enter only numeric values.
                            </p>
                        </div>
                        <div class="input-row">
                            <label for="number_of_guests">Number of Persons:</label>
                            <input 
                                type="number" 
                                id="number_of_guests" 
                                name="number_of_guests" 
                                min="1" max="10" required>
                        </div>
                </div>
                <div class="input-grp">
                    <div class="input-row">
                        <label for="reservation_date">Enter Date:</label>
                            <input 
                                type="date" 
                                id="reservation_date" 
                                name="reservation_date" 
                                min="2022-01-01" max="2023-12-31" 
                                required
                            >
                            <p 
                                id="error-message-date" 
                                style="color: red; display: none;">
                                Please enter a date within the next year and not before today.
                            </p>
                    </div>
                    <div class="input-row">
                        <label for="reservation_time">Enter Time (11:30am - 2:00pm & 6pm - 9pm):</label>
                            <input 
                                type="time" 
                                id="reservation_time" 
                                name="reservation_time" 
                                required
                            >
                            <p 
                                class="error-message-time" 
                                style="color: red; display: none; ">
                                Please enter a valid time (11:30 AM - 2:00 PM or 6:00 PM - 9:00 PM).
                            </p>
                    </div>
                </div>
                <label for="message">Enter notes for the staff:</label>
                    <textarea id="message" row="5" style="resize: none;" name="message" placeholder="Enter notes for the staff"></textarea>
                <div>
                        <label for="items">Order/s:</label>
                        <div class="reserved-items" id="reserved-items"></div>
                </div>
                <button class="proceed" id="Proceedbutton" type="submit" name="submit">Proceed</button>
                <button class="cancel" id="Cancelbutton" type="reset">Cancel</button>
            </form>
        </div>
    </div>
        <div class="copyright">
            Copyright © Sakura Restaurant | All Rights Reserved | Designed by QWERTY
        </div>
        <script src="assets/js/main.js"></script>
    </body>
    <!-- can refill after alert -->
    <script>
        document.addEventListener('DOMContentLoaded', function() {
            const reservationForm = document.getElementById('reservationForm');
            const submitButton = reservationForm.querySelector('button[type="submit"]');
            
            reservationForm.addEventListener('submit', function(event) {
                event.preventDefault();
                submitButton.disabled = true;
                
                const formData = new FormData(this);

                fetch('reservation.php', {
                    method: 'POST',
                    body: formData
                })
                .then(response => response.json())
                .then(data => {
                    if (data.status === 'error') {
                        alert(data.message); 
                    } else if (data.status === 'success') {
                        alert(data.message); 

                        reservationForm.reset();
                    }
                    submitButton.disabled = false; 
                })
                .catch(error => {
                    console.error('Error:', error);
                    submitButton.disabled = false; 
                });
            });
        });
    </script>
    <!-- phone number-->
    <script>
        document.addEventListener('DOMContentLoaded', function() {
            const phoneNumberInput = document.getElementById('phone_number');
            const errorMessage = document.getElementById('error-message-number');

            phoneNumberInput.addEventListener('input', function() {
                const phoneNumber = phoneNumberInput.value;
                const regex = /^\d{10,11}$/;

                if (!regex.test(phoneNumber)) {
                errorMessage.textContent = 'Please input a valid number.';
                errorMessage.style.display = 'block';
            } else {
                errorMessage.style.display = 'none';
            }
            });
        });
    </script>
    <!-- time -->
    <script>
    document.addEventListener('DOMContentLoaded', function() {
        const timeInput = document.getElementById('reservation_time');
        const errorMessage = document.querySelector('.error-message-time');

        timeInput.addEventListener('input', function() {
            const selectedTime = timeInput.value;
            const [hours, minutes] = selectedTime.split(':').map(Number);
            
            const isValidTime = ((hours === 11 && minutes >= 30) || (hours > 11 && hours < 14) || (hours === 14 && minutes === 0)) ||
                                ((hours === 18 && minutes >= 0) || (hours > 18 && hours < 21) || (hours === 21 && minutes === 0));

            if (isValidTime) {
                errorMessage.style.display = 'none';
            } else {
                errorMessage.style.display = 'block';
            }
        });
    });
</script>
    <!-- date -->
    <script>
    document.addEventListener('DOMContentLoaded', function() {
        const dateInput = document.getElementById('reservation_date');
        const errorMessage = document.getElementById('error-message-date');

        const today = new Date();
        today.setHours(0, 0, 0, 0); 
        const todayStr = today.toISOString().split('T')[0];
        dateInput.setAttribute('min', todayStr);

        const nextYear = new Date(today.getFullYear() + 1, 0, 1);
        const maxAllowedDate = nextYear.toISOString().split('T')[0];
        dateInput.setAttribute('max', maxAllowedDate);

        dateInput.addEventListener('input', function() {
            const selectedDate = new Date(dateInput.value);
            selectedDate.setHours(0, 0, 0, 0); 

            if (selectedDate < today) {
                errorMessage.textContent = 'Please do not enter dates before today.';
                errorMessage.style.display = 'block';
                dateInput.value = ''; 
            } else if (selectedDate >= nextYear) {
                errorMessage.textContent = 'Please enter a date within the next year.';
                errorMessage.style.display = 'block';
                dateInput.value = ''; 
            } else {
                errorMessage.style.display = 'none';
            }
        });
    });
</script>

    <!-- AI Booking Assistant -->
    <script>
    document.addEventListener('DOMContentLoaded', function() {
        const btn   = document.getElementById('ai-booking-btn');
        const input = document.getElementById('ai-booking-input');
        const msg   = document.getElementById('ai-booking-msg');
        const err   = document.getElementById('ai-booking-err');

        btn.addEventListener('click', async function() {
            const text = input.value.trim();
            if (!text) return;

            btn.disabled   = true;
            btn.textContent = 'Filling...';
            msg.style.display = 'none';
            err.style.display = 'none';

            try {
                const res  = await fetch('/api/parse-booking.php', {
                    method:  'POST',
                    headers: { 'Content-Type': 'application/json' },
                    body:    JSON.stringify({ text }),
                });
                const data = await res.json();

                if (data.error) {
                    err.textContent   = data.error;
                    err.style.display = 'block';
                } else {
                    if (data.date)    document.getElementById('reservation_date').value    = data.date;
                    if (data.time)    document.getElementById('reservation_time').value    = data.time;
                    if (data.guests)  document.getElementById('number_of_guests').value   = data.guests;
                    if (data.message) document.getElementById('message').value             = data.message;
                    msg.style.display = 'block';
                }
            } catch (e) {
                err.textContent   = 'Could not reach the server. Please try again.';
                err.style.display = 'block';
            } finally {
                btn.disabled    = false;
                btn.textContent = 'Fill Form with AI ✨';
            }
        });
    });
    </script>
    <?php require_once 'includes/chatbot.php'; ?>
    </html>