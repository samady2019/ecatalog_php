<?php
/* ===========================
   INITIAL CONFIGURATION FILE
   For Samady Market Project
   Works on cPanel hosting
============================== */

/* 1️⃣ Timezone */
date_default_timezone_set('Asia/Phnom_Penh');

/* 2️⃣ Base Paths */
define('BASE_PATH', str_replace("\\", "/", dirname(__FILE__)) . '/'); 
define('ADMIN_PATH', BASE_PATH . 'sp-admin/');

/* 3️⃣ Base URL (for CSS, JS, Images) */
$protocol = (!empty($_SERVER['HTTPS']) && $_SERVER['HTTPS'] !== 'off' 
             || $_SERVER['SERVER_PORT'] == 443) ? "https://" : "http://";

$domain = $_SERVER['HTTP_HOST']; // Automatically gets your domain, e.g., korkir.com

// If your project is in a subfolder inside public_html, add folder name here. Otherwise, leave empty.
$projectFolder = ''; // Example: 'home' if in public_html/home/

// Build full URL
define('BASE_URL', $protocol . $domain . ($projectFolder ? '/' . trim($projectFolder, '/') : '') . '/');

/* 4️⃣ Admin URL */
define('ADMIN_URL', BASE_URL . 'sp-admin/');

/* 5️⃣ Optional: Debugging */
define('DEBUG', false); // set true to see BASE_URL output for debugging

/* 6️⃣ Example Usage (for reference)
   echo BASE_URL;       -> https://korkir.com/   (or https://korkir.com/home/ if in subfolder)
   echo ADMIN_URL;      -> https://korkir.com/sp-admin/
   echo BASE_PATH;      -> /home/username/public_html/...
============================== */
?>
