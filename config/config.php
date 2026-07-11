<?php
/**
 * config.php
 * Central configuration for the PHP Native admin panel.
 * No framework, no database server - JSON files are the storage layer.
 *
 * IMPORTANT - DATA LOCATION SWITCH
 * ---------------------------------
 * During development (this project run via XAMPP, frontend run via
 * `npm run dev` separately) the JSON data + uploads live inside
 * "frontend/public/" so Vite can serve them directly at /data/*.json
 * and /uploads/* without any extra config.
 *
 * When you deploy to production:
 *   1) Run `npm run build` inside /frontend -> creates /frontend/dist
 *   2) Upload the CONTENTS of /frontend/dist to your hosting root
 *      (this also copies data/ and uploads/ since they live in /public)
 *   3) Upload the /admin folder as a sibling of that root
 *   4) Change ENVIRONMENT below to 'production'
 *   5) Change FRONTEND_DOMAIN below to your live domain
 */

define('ENVIRONMENT', 'development'); // 'development' or 'production'

/**
 * FRONTEND_DOMAIN
 * ----------------
 * The public URL where the React frontend is served. Every image the
 * admin uploads is saved into the frontend's public/uploads folder, and
 * its stored URL is built as: FRONTEND_DOMAIN + "/uploads/{folder}/{file}".
 *
 * This means the admin never needs to know whether it's running on the
 * same host as the frontend or not - it just needs to know this one
 * domain. Update it whenever the frontend's address changes:
 *
 *   Development (Vite dev server): http://localhost:5173
 *   Production (after deploy):      https://www.nusantarakretek.co.id
 *
 * NOTE: keep this WITHOUT a trailing slash.
 */
define('FRONTEND_DOMAIN', 'http://localhost:5173');

if (ENVIRONMENT === 'development') {
    // Points into the frontend's public folder (used by `npm run dev`)
    define('DATA_PATH', realpath(__DIR__ . '/../../frontend/public/data'));
    define('UPLOADS_PATH', realpath(__DIR__ . '/../../frontend/public/uploads'));
} else {
    // Production: data/ and uploads/ sit at the site root, next to /admin
    define('DATA_PATH', realpath(__DIR__ . '/../../data'));
    define('UPLOADS_PATH', realpath(__DIR__ . '/../../uploads'));
}

// Admin credentials (change this before going live!)
define('ADMIN_USERNAME', 'admin');
define('ADMIN_PASSWORD_HASH', password_hash('admin123', PASSWORD_DEFAULT));

// Session
if (session_status() === PHP_SESSION_NONE) {
    session_start();
}

date_default_timezone_set('Asia/Jakarta');
