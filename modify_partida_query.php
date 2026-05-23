
<?php
    require_once __DIR__ . '/db/local_demo.php';
    $NumPartida = $_GET['NumPartida'] ?? '';
    $Fecha = $_GET['Fecha'] ?? '';
    $Descripcion = $_GET['Descripcion'] ?? '';

    if (isset($_GET['mod_partida'])) {
        $query = "UPDATE partidas SET Fecha='$Fecha', Descripcion='$Descripcion' WHERE NumPartida='$NumPartida'";
        contabilidad_write_query($query);
        echo '<script language="javascript">';
        echo 'alert("Cuenta modificada correctamemte")';
        echo '</script>';
        include("modify_partida.php");
    }
    
?>