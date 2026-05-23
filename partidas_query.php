<?php
require_once __DIR__ . '/db/local_demo.php';

$nopartida = $_GET['no_par'] ?? '';
$date = $_GET['fecha'] ?? '';
$descripcion = $_GET['descrip'] ?? '';
$select_cuenta1 = $_GET['num1'] ?? '';
$select_cuenta2 = $_GET['num2'] ?? '';
$dh1 = $_GET['dh1'] ?? '';
$dh2 = $_GET['dh2'] ?? '';
$t1 = $_GET['t1'] ?? '';
$t2 = $_GET['t2'] ?? '';

if (isset($_GET['add_partida'])) {
    $query = "INSERT INTO partidas (NumPartida, Fecha, Descripcion) VALUES ($nopartida,'$date','$descripcion')";
    contabilidad_write_query($query);

    $query = "INSERT INTO detallepartida (NumPartida, NumCuenta, DebeHaber, Valor) VALUES ($nopartida,'$select_cuenta1','$dh1', $t1)";
    contabilidad_write_query($query);

    $query = "INSERT INTO detallepartida (NumPartida, NumCuenta, DebeHaber, Valor) VALUES ($nopartida,'$select_cuenta2','$dh2', $t2)";
    contabilidad_write_query($query);
    echo '<script language="javascript">';
    echo 'alert("Partida insertada correctamemte")';
    echo '</script>';
    include("index.html");

}

?>