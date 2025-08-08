<?php
//configuracion de la conexion
$servername="sq*****";
$username="if0_*****";
$password="Fa*";
$dbname="if0_3924*******";
//crear conexion
$conn = new mysqli($servername,$username,$password,$dbname);

if($conn->connect_error)
{
    die("Conexion Fallida:".$conn->connect_error);

}
//echo "Conexion exitosa a la base de datos:";
//cerrar conexion
//$conn->close();
?>
