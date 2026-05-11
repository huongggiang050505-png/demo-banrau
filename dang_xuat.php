<?php
session_start();

// 1. Xóa sạch các biến session
$_SESSION = array();

// 2. Nếu sử dụng cookie session, hãy xóa sạch nó
if (ini_get("session.use_cookies")) {
    $params = session_get_cookie_params();
    setcookie(session_name(), '', time() - 42000,
        $params["path"], $params["domain"],
        $params["secure"], $params["httponly"]
    );
}

// 3. Hủy bỏ session
session_destroy();

// 4. Chuyển hướng
header("Location: index.php?status=logged_out");
exit();
?>