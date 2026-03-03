<?php
// ============================================================
// config.php - Configurazione globale progetto (XAMPP + Google Login)
// Cartella progetto: C:\xampp\htdocs\prenotazione_aule\
// URL progetto:      http://localhost/prenotazione_aule/
// ============================================================

// ---------- Google Identity Services (LOGIN) ----------
//define('GOOGLE_CLIENT_ID', '123456789012-abcdefg1234567hijklmnop.apps.googleusercontent.com');
define('GOOGLE_CLIENT_ID', '251721962309-sas9tbrp0kh6ia5fq6m7v5prqmpeg967.apps.googleusercontent.com');

// Dominio ammesso (solo account istituzionali)
define('ALLOWED_DOMAIN', 'itiscannizzaro.edu.it');

// URL del progetto (serve per costruire callback/link in modo pulito)
define('BASE_URL', 'http://localhost/prenotazione_aule');

// Callback che Google deve chiamare (deve essere identico a quello autorizzato in Google Cloud Console)
define('GOOGLE_CALLBACK_URL', BASE_URL . '/auth_callback.php');


// ---------- Database (MySQL su XAMPP) ----------
define('DB_HOST', 'localhost');
define('DB_NAME', 'prenotazione_aule');
define('DB_USER', 'showbiz');
define('DB_PASS', 'showbiz');

// Admin whitelist (array)
define('ADMIN_EMAILS', json_encode([
  // 'giovanna.vita@itiscannizzaro.edu.it'
]));