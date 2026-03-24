<?php
class Database {
    private $host = "localhost";
    private $username = "root";
    private $password = "";
    private $dbname = "consultlink";

    public function connect() {
        $conn = new mysqli(
            $this->host,
            $this->username,
            $this->password,
            $this->dbname
        );

        if ($conn->connect_error) {
            throw new Exception("Database connection failed");
        }

        $conn->set_charset("utf8mb4");
        return $conn;
    }
}
