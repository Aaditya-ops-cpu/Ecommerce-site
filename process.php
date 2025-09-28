<?php
session_start();
if (!isset($_SESSION['balance'])) {
    $_SESSION['balance'] = 1000;
}
$action = $_POST['action'] ?? '';
$amount = floatval($_POST['amount'] ?? 0);
switch ($action) {
    case 'withdraw':
        if ($amount <= 0) {
            $_SESSION['message'] = "You have no funds";
        } elseif ($amount > $_SESSION['balance']) {
            $_SESSION['message'] = "Insufficient funds - you don't have enough balance";
        } else {
            $_SESSION['balance'] -= $amount;
            $_SESSION['message'] = "Withdrawal successful. New balance: $" . $_SESSION['balance'];
        }
        break;
    case 'deposit':
        if ($amount <= 0) {
            $_SESSION['message'] = "Deposit amount must be positive";
        } else {
            $_SESSION['balance'] += $amount;
            $_SESSION['message'] = "Deposit successful. New balance: $" . $_SESSION['balance'];
        }
        break;
        
    case 'balance':
    default:
        $_SESSION['message'] = "Current balance: $" . $_SESSION['balance'];
        break;
}
header('Location: index.php');
exit;
?>