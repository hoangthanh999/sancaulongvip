<?php
$API_KEY = "my-secret-2025";
class Database
{
    private $conn;

    public function getConnection()
    {
        $this->conn = null;

        // Lấy URL kết nối từ biến môi trường
        $url = getenv("CLEARDB_DATABASE_URL") ?: getenv("DATABASE_URL");

        if ($url) {
            // Parse URL ra các phần
            $dbparts = parse_url($url);

            $host = $dbparts['host'];
            $port = isset($dbparts['port']) ? $dbparts['port'] : 3306;
            $username = $dbparts['user'];
            $password = $dbparts['pass'];
            $dbname = ltrim($dbparts['path'], '/');

            try {
                $this->conn = new PDO(
                    "mysql:host=$host;port=$port;dbname=$dbname;charset=utf8mb4",
                    $username,
                    $password
                );
                $this->conn->setAttribute(PDO::ATTR_ERRMODE, PDO::ERRMODE_EXCEPTION);
            } catch (PDOException $exception) {
                echo "Connection error: " . $exception->getMessage();
            }
        } else {
            echo "Error: DATABASE_URL environment variable not found.";
        }

        return $this->conn;
    }
}
