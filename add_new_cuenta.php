<?php
require_once __DIR__ . '/db/local_demo.php';

$numero = $_GET['num'] ?? '';
$nombre = $_GET['nom'] ?? '';
$tipo = $_GET['tipo'] ?? '';

if (isset($_GET['add_cuenta'])) {
    $query = "INSERT INTO cuentas (NumCuenta, NombreCuenta, Tipo) VALUES ($numero,'$nombre','$tipo')";
    contabilidad_write_query($query);
    echo '<script language="javascript">';
    echo 'alert("Cuenta insertada correctamemte")';
    echo '</script>';
    include("index.html");
}

?>

