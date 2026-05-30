<?php
class Database {
    //DB connection parameters
    private $host = "localhost";
    private $dbname = "sdc342_wk3pa";
    private $username = "root";
    private $password = "";

    //DB connection variable
    public $conn;
    private $conn_error;

    //constructor to connect to the DB
    //or set a connection error message
    function __construct() {
        //turn off error reporting since we will handle it ourselves
        mysqli_report(MYSQLI_REPORT_OFF);

        //connect to the DB
        $this->conn = new mysqli($this->host, $this->username, $this->password, $this->dbname);

        //if the connection fails, set the error message
        if ($this->conn->connect_error) {
            $this->conn_error = "Failed to connect to database: " . $this->conn->connect_error;
            $this->conn = false;
        }
    }

    function __destruct() {
        //close the DB connection when the object is destroyed
        if ($this->conn) {
            mysqli_close($this->conn);
        }
    }

    //return the connection if successful, else return false
    function getDbConn() {
        return $this->conn;
    }

    //return the connection error message if there was an error
    function getDbError() {
        return $this->conn_error;
    }

    function getDbHost() {
        return $this->host;
    }

    function getDbName() {
        return $this->dbname;
    }

    function getDbUser() {
        return $this->username;
    }

    function getDbUserPw() {
        return $this->password;
    }
}
?>