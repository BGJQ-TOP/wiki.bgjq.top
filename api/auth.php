<?php
require_once __DIR__ . '/../includes/User.php';
require_once __DIR__ . '/../includes/helpers.php';

header('Content-Type: application/json');
header('Access-Control-Allow-Origin: https://wiki.bgjq.top');
header('Access-Control-Allow-Methods: GET, POST, PUT, DELETE, OPTIONS');
header('Access-Control-Allow-Headers: Content-Type, Authorization');

$userModel = new User();
$method = $_SERVER['REQUEST_METHOD'];

switch ($method) {
    case 'POST':
        $input = json_decode(file_get_contents('php://input'), true);
        $action = $_GET['action'] ?? '';

        if ($action === 'register') {
            if (isset($input['username']) && isset($input['password']) && isset($input['invite_code'])) {
                $username = validateString($input['username'], 3, 50);
                $password = validateString($input['password'], 6, 255);
                $inviteCode = validateString($input['invite_code'], 1, 255);
                if (!$username || !$password || !$inviteCode) {
                    echo json_encode(['success' => false, 'message' => '参数格式不正确']);
                    break;
                }
                $email = isset($input['email']) && !empty($input['email']) ? validateEmail($input['email']) : '';
                if (isset($input['email']) && !empty($input['email']) && !$email) {
                    echo json_encode(['success' => false, 'message' => '邮箱格式不正确']);
                    break;
                }
                $result = $userModel->register($username, $password, $email, $inviteCode);
                echo json_encode($result);
            } else {
                echo json_encode(['success' => false, 'message' => '缺少必要参数']);
            }
        } elseif ($action === 'login') {
            if (isset($input['username']) && isset($input['password'])) {
                $username = validateString($input['username'], 1, 50);
                $password = validateString($input['password'], 1, 255);
                if (!$username || !$password) {
                    echo json_encode(['success' => false, 'message' => '参数格式不正确']);
                    break;
                }
                $result = $userModel->login($username, $password);
                echo json_encode($result);
            } else {
                echo json_encode(['success' => false, 'message' => '缺少必要参数']);
            }
        } elseif ($action === 'logout') {
            $userModel->logout();
            echo json_encode(['success' => true]);
        } elseif ($action === 'generate_invite' && $userModel->isAdmin()) {
            $code = $userModel->generateInviteCode($_SESSION['user_id']);
            echo json_encode(['success' => true, 'code' => $code]);
        } else {
            echo json_encode(['success' => false, 'message' => '无效的操作']);
        }
        break;

    case 'GET':
        $action = $_GET['action'] ?? '';

        if ($action === 'check') {
            echo json_encode([
                'success' => true,
                'logged_in' => $userModel->isLoggedIn(),
                'is_admin' => $userModel->isAdmin(),
                'user' => $userModel->getCurrentUser()
            ]);
        } elseif ($action === 'invite_codes' && $userModel->isAdmin()) {
            $codes = $userModel->getInviteCodes();
            echo json_encode(['success' => true, 'data' => $codes]);
        } else {
            echo json_encode(['success' => false, 'message' => '无效的操作']);
        }
        break;

    default:
        echo json_encode(['success' => false, 'message' => '不支持的请求方法']);
        break;
}
