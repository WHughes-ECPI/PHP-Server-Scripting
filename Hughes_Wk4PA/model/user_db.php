<?php
require_once(__DIR__ . "/database.php");

class UsersDB {
    public static function getUserByEmail($email) {
        $db = new Database();
        $dbConn = $db->getDbConn();

        if (!$dbConn) {
            return null;
        }

        $query = "SELECT * FROM users WHERE EMail = ?";

        $stmt = $dbConn->prepare($query);

        if (!$stmt) {
            return false;
        }

        $stmt->bind_param("s", $email);
        $stmt->execute();

        $result = $stmt->get_result();

        if ($result && $result->num_rows > 0) {
            return $result->fetch_assoc();
        }

        return false;
    }
}
?>