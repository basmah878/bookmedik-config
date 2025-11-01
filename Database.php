<?php
class Database {
    private string $host = "localhost";
    private string $user = "bookadmin";
    private string $pass = "basmah";
    private string $ddbb = "bookmedik";

    public static ?Database $db = null;
    public static ?mysqli $con = null;

    public function __construct() {}

    public function connect(): mysqli {
        $con = new mysqli($this->host, $this->user, $this->pass, $this->ddbb);
        if ($con->connect_error) {
            die("❌ Error de conexión: " . $con->connect_error);
        }
        $con->set_charset("utf8");
        return $con;
    }

    public static function getCon(): mysqli {
        if (self::$con === null) {
            $db = new Database();
            self::$con = $db->connect();
        }
        return self::$con;
    }
}
?>





