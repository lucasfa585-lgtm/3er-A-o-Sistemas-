<?php

class Conexion {

public $host = "localhost";
public $user = "root";
private $password = "";
public $database = "issp2026";
public $conexion;

public function conectar (){
    $this->conexion = mysqli_connect($this->host, $this->user, $this->password, $this->database);
}
}

?>