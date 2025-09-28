<?php
class Database
{
    private static $host = "localhost";
    private static $dbName = "challenge";
    private static $username = "root";
    private static $password = "";
    private static $port = "3306";

    private static $pdo = null;

    public static function connect(): PDO 
    {
        if (self::$pdo === null) {
            try {
                self::$pdo = new PDO('mysql:host=' . self::$host . ';dbname=' . self::$dbName, self::$username, self::$password);
                self::$pdo->setAttribute(PDO::ATTR_ERRMODE, PDO::ERRMODE_EXCEPTION);
            } catch (PDOException $e) {
                die("Database connection failed: " . $e->getMessage());
            }

        }
        return self::$pdo;
    }
}
?>