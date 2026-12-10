<?php
define('DB_HOST', 'localhost');
define('DB_NAME', 'church_db');
define('DB_USER', 'root');
define('DB_PASS', '');

define('CONSUMER_KEY', '8ekmg0ow7ib2ng1NY7lXCu3fDKJEg7YZ37wDlCfO2DNhjbZm');
define('CONSUMER_SECRET', '1AMkGK8vItZfn1xMJOpRPZtXH6ePuqmc4rdNRDjBbLeDzpWbOSzG3gYA9JR4BcKD');
define('SHORTCODE', '174379'); // Sandbox
define('PASSKEY', 'bfb279f9aa9bdbcf158e97dd71a467cd2e0c893059b10f78e6b72ada1ed2c919');


// ===== ENVIRONMENT =====
// Set to 'sandbox' while testing, 'production' when going live
// ===== API BASE (hardcoded to sandbox for now) =====
define('API_BASE', 'https://sandbox.safaricom.co.ke');
define('ENV', 'sandbox');

// ===== CALLBACK (update this every time you restart ngrok) =====
define('CALLBACK_URL', 'https://getup-gecko-gauging.ngrok-free.dev/upgraded-ksusda-website/giving-backend-php/api/callback.php');