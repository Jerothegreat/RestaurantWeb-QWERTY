<?php
// Database
define('DB_HOST', 'localhost');
define('DB_NAME', 'signuptrial');
define('DB_USER', 'root');
define('DB_PASS', '');

// Restaurant info
define('RESTAURANT_NAME', 'Sakura Restaurant');
define('RESTAURANT_TAGLINE', 'Authentic Japanese Dining Experience');
define('RESTAURANT_ADDRESS', '123 Cherry Blossom Ave, Makati City, Metro Manila');
define('RESTAURANT_PHONE', '+63 2 8888 0000');
define('RESTAURANT_EMAIL', 'hello@sakurarestaurant.com');
define('RESTAURANT_HOURS', 'Mon–Sun: 11:00 AM – 10:00 PM');

// Email (SMTP via Gmail)
define('SMTP_HOST', 'smtp.gmail.com');
define('SMTP_PORT', 465);
define('SMTP_USER', 'hello@sakurarestaurant.com');
define('SMTP_PASS', 'your-app-password-here');

// AI (Groq)
define('GROQ_API_KEY', 'your-groq-api-key-here');
define('GROQ_MODEL', 'llama-3.3-70b-versatile');

// A2A (Agent-to-Agent protocol)
// Change A2A_BASE_URL to your deployed URL, e.g. https://sakura.onrender.com
define('A2A_BASE_URL', 'http://localhost');
define('A2A_AGENT_NAME', 'Sakura Restaurant Agent');
