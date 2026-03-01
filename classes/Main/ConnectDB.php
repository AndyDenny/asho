<?php

namespace classes\Main;

use mysqli;

class ConnectDB
{
    private mysqli $conn;

    public function __construct() {
     $path_to_settings = $_SERVER['DOCUMENT_ROOT'] . '/connection.php';
     $settings = file_exists($path_to_settings) ? require_once $path_to_settings : null;
     $this->conn = new mysqli($settings["servername"], $settings["username"], $settings["password"], $settings["database"]);
     if ($this->conn->connect_error) {
         die("Ошибка подключения: " . $this->conn->connect_error);
     }


 }
 public function getConnection(): mysqli
 {
     return $this->conn;
 }

 public function getRoleById($role_id = 1): array{ // method should move to another class
     $query = 'SELECT * FROM roles_table WHERE user_role_id = ?';
     $arrReturn = $this->conn->execute_query($query, [$role_id]);
     return $arrReturn->fetch_array(MYSQLI_ASSOC);
 }

}