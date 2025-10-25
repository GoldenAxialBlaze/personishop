<?php
class Database
{
  private static $conn = null;

  private static $host = "localhost";
  private static $user = "root";
  private static $pass = "";
  private static $dbName = "personishop";

  private function __construct() {}
  private function __clone() {}

  public static function getConnection()
  {
    if (self::$conn === null) {
      try {
        $dsn = "mysql:host=" . self::$host . ";dbname=" . self::$dbName;
        self::$conn = new PDO($dsn, self::$user, self::$pass);
        self::$conn->setAttribute(PDO::ATTR_ERRMODE, PDO::ERRMODE_EXCEPTION);
      } catch (PDOException $e) {
        die("Connection failed: " . $e->getMessage());
      }
    }

    return self::$conn;
  }
}
