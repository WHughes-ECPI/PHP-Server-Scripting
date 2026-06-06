<?php
namespace Models;

class Database
{
    //DB connection parameters
    private $host = 'localhost';
    private $db_name = "sdc342_wk3midterm";
    private $username = 'root';
    private $password = '';

    //DB connection variable
    public $conn;
    private $conn_error;

    //constructor to connect to the DB
    //or send a connection error message
    function getDbConn()
    {
        //turn off error reporting for the connection
        mysqli_report(MYSQLI_REPORT_OFF);

        //connect to the DB
        $this->conn = new \mysqli($this->host, $this->username, $this->password, $this->db_name);

        //if the connection fails, set the error message
        if ($this->conn->connect_error) {
            $this->conn_error = "Failed to connect to database: " . $this->conn->connect_error;
            $this->conn = false;
        }

        return $this->conn;
    }

    function __destruct()
    {
        //close the DB connection if it exists
        if ($this->conn) {
            \mysqli_close($this->conn);
        }
    }

    //return the connection error message if it occurs
    function getDbError()
    {
        return $this->conn_error;
    }

    //get Database connection methods
    function getDbHost()
    {
        return $this->host;
    }

    function getDbName()
    {
        return $this->db_name;
    }

    function getDbUser()
    {
        return $this->username;
    }

    function getDbUserPw()
    {
        return $this->password;
    }
}
?>