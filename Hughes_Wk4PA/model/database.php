<?php
class Database {
    //set DB connection parameters
    private $host = "localhost";
    private $db_name = "sdc342_wk4pa";
    private $username = "root";
    private $password = "";

    //set DB connection variable and error variable
    private $conn;
    private $conn_error = "";

    public function __construct() 
    {
        //turn off error reporting 
        mysqli_report(MYSQLI_REPORT_OFF);

        $this->conn = new mysqli(
            $this->host, 
            $this->username, 
            $this->password, 
            $this->db_name
        );

        if($this->conn->connect_error) {
            $this->conn_error = "Failed to connect to DB: " . $this->conn->connect_error;
            $this->conn = false;
        }
    }

    public function __destruct() {
        if($this->conn) {
            $this->conn->close();
        }
    }

    public function getDbConn() {
        return $this->conn;
    }

    public function getDbError() {
        return $this->conn_error;
    }
}
?>