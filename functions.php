<?php
function redirect($url) {
    header("Location: $url");
    exit();
}

function isAdminLoggedIn() {
    return isset($_SESSION['admin_logged_in']);
}

function isUserLoggedIn() {
    return isset($_SESSION['user_logged_in']);
}

function uploadImage($file) {
    if ($file['error'] === UPLOAD_ERR_OK) {
        $upload_dir = '../uploads/';
        if (!is_dir($upload_dir)) {
            mkdir($upload_dir, 0755, true);
        }
        $image_name = basename($file['name']);
        $target_path = $upload_dir . uniqid() . '_' . $image_name;
        if (move_uploaded_file($file['tmp_name'], $target_path)) {
            return $target_path;
        }
    }
    return null;
}
?>