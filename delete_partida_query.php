
<?php
    require_once __DIR__ . '/db/local_demo.php';
    $NumPartida = $_GET['NumPartida'] ?? '';

    $query = "DELETE FROM partidas WHERE NumPartida='$NumPartida'";
    contabilidad_write_query($query);
    include("delete_partida.php");
    
    
?>