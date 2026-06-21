<?php
/**
 * Central config.
 *
 * Values are read from environment variables when present (production / Render),
 * and fall back to local-dev defaults otherwise (XAMPP / Laragon). This means
 * secrets live in the Render dashboard, never in git — but local dev still works
 * with no setup.
 */

function env_or(string $key, string $default): string {
    $v = getenv($key);
    return ($v !== false && $v !== '') ? $v : $default;
}

// Database
define('DB_HOST', env_or('DB_HOST', 'localhost'));
define('DB_PORT', env_or('DB_PORT', '3306'));
define('DB_NAME', env_or('DB_NAME', 'signuptrial'));
define('DB_USER', env_or('DB_USER', 'root'));
define('DB_PASS', env_or('DB_PASS', ''));
// Path to a TLS CA cert (required by managed hosts like Aiven). Empty = no TLS (local).
define('DB_SSL_CA', env_or('DB_SSL_CA', ''));

// Restaurant info (not secret — safe as defaults)
define('RESTAURANT_NAME', 'Sakura Restaurant');
define('RESTAURANT_TAGLINE', 'Authentic Japanese Dining Experience');
define('RESTAURANT_ADDRESS', '123 Cherry Blossom Ave, Makati City, Metro Manila');
define('RESTAURANT_PHONE', '+63 2 8888 0000');
define('RESTAURANT_EMAIL', 'hello@sakurarestaurant.com');
define('RESTAURANT_HOURS', 'Mon–Sun: 11:00 AM – 10:00 PM');

// Email (SMTP via Gmail)
define('SMTP_HOST', env_or('SMTP_HOST', 'smtp.gmail.com'));
define('SMTP_PORT', env_or('SMTP_PORT', '465'));
define('SMTP_USER', env_or('SMTP_USER', 'hello@sakurarestaurant.com'));
define('SMTP_PASS', env_or('SMTP_PASS', 'your-app-password-here'));

// AI (Groq)
define('GROQ_API_KEY', env_or('GROQ_API_KEY', 'your-groq-api-key-here'));
define('GROQ_MODEL', env_or('GROQ_MODEL', 'llama-3.3-70b-versatile'));

// A2A (Agent-to-Agent protocol)
// In production set A2A_BASE_URL to your deployed URL, e.g. https://sakura.onrender.com
define('A2A_BASE_URL', env_or('A2A_BASE_URL', 'http://localhost'));
define('A2A_AGENT_NAME', env_or('A2A_AGENT_NAME', 'Sakura Restaurant Agent'));
