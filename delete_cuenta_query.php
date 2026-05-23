
<?php
    require_once __DIR__ . '/db/local_demo.php';
    $NumCuenta = $_GET['NumCuenta'] ?? '';

    $query = "DELETE FROM cuentas WHERE NumCuenta='$NumCuenta'";
    contabilidad_write_query($query);
    include("delete_cuenta.php");
    
    
?>