<?php
session_start();
$users = [
    'admin' => password_hash('admin123', PASSWORD_DEFAULT),
    'user' => password_hash('user123', PASSWORD_DEFAULT),
    'aadi' => password_hash('adi123',PASSWORD_DEFAULT)
];
$products = [
    1 => ['name' => 'T-Shirt', 'price' => 15.99],
    2 => ['name' => 'Jeans', 'price' => 29.99],
    3 => ['name' => 'Sneakers', 'price' => 49.99]
];
if (isset($_POST['login'])) {
    $username = $_POST['username'] ?? '';
    $password = $_POST['password'] ?? '';
    if (isset($users[$username]) && password_verify($password, $users[$username])) {
        $_SESSION['logged_in'] = true;
        $_SESSION['username'] = $username;
        if (!isset($_SESSION['cart'])) {
            $_SESSION['cart'] = [];
        }
    } else {
        $login_error = "Invalid username or password";
    }
}
if (isset($_GET['logout'])) {
    session_destroy();
    header('Location: '.$_SERVER['PHP_SELF']);
    exit();
}
if (isset($_SESSION['logged_in'])) {
    if (isset($_POST['add'])) {
        $id = (int)$_POST['add'];
        if (isset($products[$id])) {
            if (isset($_SESSION['cart'][$id])) {
                $_SESSION['cart'][$id]['qty']++;
            } else {
                $_SESSION['cart'][$id] = [
                    'name' => $products[$id]['name'],
                    'price' => $products[$id]['price'],
                    'qty' => 1
                ];
            }
        }
    }
    if (isset($_POST['remove'])) {
        $id = (int)$_POST['remove'];
        if (isset($_SESSION['cart'][$id])) {
            unset($_SESSION['cart'][$id]);
        }
    }
    $total = 0;
    foreach ($_SESSION['cart'] as $item) {
        $total += $item['price'] * $item['qty'];
    }
}
?>