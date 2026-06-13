<?php
class Security {
    public static function checkHTTPS() {
        if ((!isset($_SERVER['HTTPS']) || $_SERVER['HTTPS'] !== 'on')
            && $_SERVER['HTTP_HOST'] !== 'localhost') {
        $redirect = "https://" . $_SERVER['HTTP_HOST'] . $_SERVER['REQUEST_URI'];
        header("Location: " . $redirect);
        exit();
        }
    }

    public static function logout() {
        $_SESSION = array();

        if(ini_get("session.use_cookies")) {
            $params = session_get_cookie_params();

            setcookie(
                session_name(),
                "",
                time() - 42000,
                $params["path"],
                $params["domain"],
                $params["secure"],
                $params["httponly"]
            );
        }

        session_destroy();

        header("Location: ../index.php");
        exit();
    }

    public static function checkAuthority($requiredLevel) {
        if (!isset($_SESSION["logged_in"]) ||
            $_SESSION["logged_in"] !== true ||
            !isset($_SESSION["user_level"]) ||
            $_SESSION["user_level"] != $requiredLevel) 
            {
            header("Location: ../index.php");
            exit();
            }
    }
}
?>