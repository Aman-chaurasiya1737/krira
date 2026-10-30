<?php
/**
 * Cart Actions Handler (Add, Update, Remove, Apply Coupon)
 */
require_once __DIR__ . '/../config/app.php';
require_once __DIR__ . '/../includes/cart.php';

header('Content-Type: application/json; charset=utf-8');

$cart = new Cart();
$isAjax = (!empty($_SERVER['HTTP_X_REQUESTED_WITH']) && strtolower($_SERVER['HTTP_X_REQUESTED_WITH']) === 'xmlhttprequest')
    || (isset($_SERVER['CONTENT_TYPE']) && strpos($_SERVER['CONTENT_TYPE'], 'application/json') !== false);

$action = $_POST['action'] ?? $_GET['action'] ?? '';

switch ($action) {
    case 'add':
        $productId = (int)($_POST['product_id'] ?? 0);
        $size = trim($_POST['size'] ?? 'M');
        $quantity = (int)($_POST['quantity'] ?? 1);

        $result = $cart->add($productId, $size, $quantity);
        
        if (!$isAjax) {
            // If submitted normally from a form (like Buy Now)
            if (!empty($_POST['redirect_to_checkout'])) {
                header('Location: ../checkout.php');
                exit;
            }
            header('Location: ' . ($_SERVER['HTTP_REFERER'] ?? '../index.php'));
            exit;
        }

        echo json_encode($result);
        exit;

    case 'update':
        $cartKey = trim($_POST['cart_key'] ?? '');
        $quantity = (int)($_POST['quantity'] ?? 1);

        $result = $cart->update($cartKey, $quantity);

        if (!$isAjax) {
            header('Location: ../cart.php');
            exit;
        }

        echo json_encode($result);
        exit;

    case 'remove':
        $cartKey = trim($_POST['cart_key'] ?? $_GET['cart_key'] ?? '');
        $result = $cart->remove($cartKey);

        if (!$isAjax) {
            header('Location: ../cart.php');
            exit;
        }

        echo json_encode($result);
        exit;

    case 'coupon':
        $code = trim($_POST['coupon_code'] ?? '');
        $result = $cart->applyCoupon($code);

        if (!$isAjax) {
            $_SESSION['coupon_message'] = $result;
            header('Location: ../cart.php');
            exit;
        }

        echo json_encode($result);
        exit;

    case 'remove_coupon':
        $cart->removeCoupon();
        if (!$isAjax) {
            header('Location: ../cart.php');
            exit;
        }
        echo json_encode(['success' => true, 'message' => 'Coupon removed.']);
        exit;

    case 'clear':
        $cart->clear();
        if (!$isAjax) {
            header('Location: ../cart.php');
            exit;
        }
        echo json_encode(['success' => true, 'message' => 'Bag emptied.']);
        exit;

    default:
        echo json_encode(['success' => false, 'message' => 'Invalid action specified.']);
        exit;
}

