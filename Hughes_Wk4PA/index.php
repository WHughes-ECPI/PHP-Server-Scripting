<?php
session_start();

require_once(__DIR__ . "/controller/user_controller.php");
require_once(__DIR__ . "/util/security.php");

Security::checkHTTPS();

$login_msg = "";

if (isset($_POST['login'])) {
    $email = trim($_POST['email']);
    $password = trim($_POST['pw']);

    $user_level = UserController::validUser($email, $password);

    if($user_level == 1) {
        $_SESSION['logged_in'] = true;
        $_SESSION['user_level'] = 1;

        header("Location: ./view/admin.php");
        exit();
    }
    else if ($user_level == 2) {
        $_SESSION['logged_in'] = true;
        $_SESSION['user_level'] = 2;

        header("Location: ./view/user.php");
        exit();
    }
    else if ($user_level == 3) {
        $_SESSION['logged_in'] = true;
        $_SESSION['user_level'] = 3;

        header("Location: ./view/tech.php");
        exit();
    }
    else {
        $login_msg = "Login credentials not authorized.";
    }
}
?>

<html>
    <head>
        <title>Will Hughes Wk 4 Performance Assessment</title>
    </head>
    <body>
        <h1>Will Hughes Wk 4 Performance Assessment</h1>
        <h2>Will Hughes Application Login</h2>

        <form method="POST">
            <h3>Login ID(e-mail):
                <input type="text" name="email">
            </h3>
            <h3>Password:
                <input type="password" name="pw">
            </h3>

            <input type="submit" value="Login" name="login">
        </form>

        <h3><?php echo $login_msg; ?></h3>
    </body>
</html>