<?php
/**
 * functions.php
 * Small helper library used across the admin panel.
 * PHP's only jobs here: read JSON, write JSON, handle file uploads.
 */

/** Read a JSON file from the data folder and decode it as an associative array. */
function read_json($file)
{
    $path = DATA_PATH . '/' . $file;
    if (!file_exists($path)) {
        return [];
    }
    $content = file_get_contents($path);
    $data = json_decode($content, true);
    return is_array($data) ? $data : [];
}

/** Encode an array as JSON and write it back to the data folder. */
function write_json($file, $data)
{
    $path = DATA_PATH . '/' . $file;
    $json = json_encode($data, JSON_PRETTY_PRINT | JSON_UNESCAPED_SLASHES | JSON_UNESCAPED_UNICODE);
    return file_put_contents($path, $json) !== false;
}

/** Get the next auto-increment id for a collection. */
function next_id($items)
{
    if (empty($items)) return 1;
    $ids = array_column($items, 'id');
    return max($ids) + 1;
}

/**
 * Handle a single uploaded image file, move it into the target
 * uploads subfolder, and return its public URL as an ABSOLUTE address
 * built from FRONTEND_DOMAIN, e.g.:
 *   http://localhost:5173/uploads/products/products_64f...a1.jpg
 * Returns null if no file was uploaded.
 */
function handle_upload($fieldName, $subfolder)
{
    if (!isset($_FILES[$fieldName]) || $_FILES[$fieldName]['error'] !== UPLOAD_ERR_OK) {
        return null;
    }

    $allowed = ['jpg', 'jpeg', 'png', 'webp', 'gif'];
    $originalName = $_FILES[$fieldName]['name'];
    $ext = strtolower(pathinfo($originalName, PATHINFO_EXTENSION));

    if (!in_array($ext, $allowed)) {
        return null;
    }

    $targetDir = UPLOADS_PATH . '/' . $subfolder;
    if (!is_dir($targetDir)) {
        mkdir($targetDir, 0775, true);
    }

    $fileName = uniqid($subfolder . '_') . '.' . $ext;
    $targetPath = $targetDir . '/' . $fileName;

    if (move_uploaded_file($_FILES[$fieldName]['tmp_name'], $targetPath)) {
        return rtrim(FRONTEND_DOMAIN, '/') . '/public/uploads/' . $subfolder . '/' . $fileName;
    }

    return null;
}

/**
 * resolve_image_input - decides the final image value for a form field
 * that offers BOTH an "external link" text input and a "file" upload
 * input. Priority order:
 *   1) If the URL text field is filled in, use it as-is (external image).
 *   2) Else if a file was uploaded, use the newly generated upload URL.
 *   3) Else keep whatever value already existed (editing without changes).
 *
 * $urlField  - name of the POST text input holding a pasted image URL
 * $fileField - name of the $_FILES file input
 * $subfolder - uploads subfolder (products / gallery / news / logo)
 * $existing  - the current stored value (when editing), or null
 */
function resolve_image_input($urlField, $fileField, $subfolder, $existing = null)
{
    $url = trim($_POST[$urlField] ?? '');
    if ($url !== '') {
        // Using an external/manual link - if the previous value was a
        // local upload, clean it up since it's no longer referenced.
        if ($existing && $existing !== $url) {
            delete_upload_file($existing);
        }
        return $url;
    }

    $uploaded = handle_upload($fileField, $subfolder);
    if ($uploaded) {
        if ($existing) {
            delete_upload_file($existing);
        }
        return $uploaded;
    }

    return $existing;
}

/**
 * Delete an uploaded file given its stored URL, but ONLY if it actually
 * points at our own FRONTEND_DOMAIN + /uploads/ location. External links
 * (e.g. https://picsum.photos/...) are left untouched since we don't own
 * that file.
 */
function delete_upload_file($url)
{
    if (!$url) return;

    $prefix = rtrim(FRONTEND_DOMAIN, '/') . '/uploads/';
    if (strpos($url, $prefix) !== 0) {
        return; // not one of our own uploaded files
    }

    $relative = substr($url, strlen($prefix)); // e.g. "products/products_abc.jpg"
    $path = UPLOADS_PATH . '/' . $relative;
    if (file_exists($path)) {
        @unlink($path);
    }
}

/** Simple HTML-safe echo helper. */
function e($value)
{
    echo htmlspecialchars($value ?? '', ENT_QUOTES, 'UTF-8');
}

/** Redirect helper. */
function redirect($url)
{
    header('Location: ' . $url);
    exit;
}

/** Flash message helpers using session. */
function set_flash($message, $type = 'success')
{
    $_SESSION['flash'] = ['message' => $message, 'type' => $type];
}

function get_flash()
{
    if (isset($_SESSION['flash'])) {
        $flash = $_SESSION['flash'];
        unset($_SESSION['flash']);
        return $flash;
    }
    return null;
}
