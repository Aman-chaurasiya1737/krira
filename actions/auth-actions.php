<?php
/**
 * Krira - Authentication Action Handler (Login, Signup, Logout)
 */

require_once __DIR__ . '/../config/app.php';
require_once __DIR__ . '/../includes/auth.php';

$auth = new AuthService();
$isAjax = (!empty($_SERVER['HTTP_X_REQUESTED_WITH']) && strtolower($_SERVER['HTTP_X_REQUESTED_WITH']) === 'xmlhttprequest')
    || (isset($_SERVER['CONTENT_TYPE']) && strpos($_SERVER['CONTENT_TYPE'], 'application/json') !== false);

$action = $_POST['action'] ?? $_GET['action'] ?? '';

switch ($action) {
    case 'signup':
        $name     = trim($_POST['name'] ?? '');
        $email    = trim($_POST['email'] ?? '');
        $password = trim($_POST['password'] ?? '');
        $phone    = trim($_POST['phone'] ?? '');

        $result = $auth->signUp($name, $email, $password, $phone);

        if (!$isAjax) {
            if ($result['success']) {
                $_SESSION['auth_success'] = $result['message'];
                $redirect = !empty($_POST['redirect_to']) ? $_POST['redirect_to'] : '../index.php';
                header('Location: ' . $redirect);
            } else {
                $_SESSION['auth_error'] = $result['message'];
                header('Location: ../signup.php');
            }
            exit;
        }

        header('Content-Type: application/json; charset=utf-8');
        echo json_encode($result);
        exit;

    case 'login':
        $email    = trim($_POST['email'] ?? '');
        $password = trim($_POST['password'] ?? '');

        $result = $auth->login($email, $password);

        if (!$isAjax) {
            if ($result['success']) {
                $_SESSION['auth_success'] = $result['message'];
                $redirect = !empty($_POST['redirect_to']) ? $_POST['redirect_to'] : '../index.php';
                header('Location: ' . $redirect);
            } else {
                $_SESSION['auth_error'] = $result['message'];
                header('Location: ../login.php');
            }
            exit;
        }

        header('Content-Type: application/json; charset=utf-8');
        echo json_encode($result);
        exit;

    case 'logout':
        $auth->logout();
        if (!$isAjax) {
            $_SESSION['auth_success'] = 'You have been logged out of Krira.';
            header('Location: ../index.php');
            exit;
        }

        header('Content-Type: application/json; charset=utf-8');
        echo json_encode(['success' => true, 'message' => 'Logged out successfully.']);
        exit;

    default:
        if ($isAjax) {
            header('Content-Type: application/json; charset=utf-8');
            echo json_encode(['success' => false, 'message' => 'Invalid authentication action.']);
            exit;
        }
        header('Location: ../login.php');
        exit;
}

