<?php
require_once(__DIR__ . "/../model/user.php");
require_once(__DIR__ . "/../model/user_db.php");

class UserController {
    private static function rowToUser($row) {
        return new User(
            $row['UserId'],
            $row['FirstName'],
            $row['LastName'],
            $row['EMail'],
            $row['Password'],
            $row['RegistrationDate'],
            $row['UserLevel']
        );
    }

    public static function validUser($email, $password) {
        $queryRes = UsersDB::getUserByEmail($email);

        if($queryRes) {
            $user = self::rowToUser($queryRes);

            if($user->getPassword() === $password) {
                return $user->getUserLevel();
            }
        }

        return false;
    }
}
?>