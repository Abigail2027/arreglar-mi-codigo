<?php 
session_start(); 
include("php/conexion.php");

// Consulta productos 
$sql = "SELECT * FROM productos"; 
$resultado = $conn->query($sql); 

require_once ("include/header.php")
?>