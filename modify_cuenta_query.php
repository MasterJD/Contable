
<?php
    require_once __DIR__ . '/db/local_demo.php';
    $NumCuenta = $_GET['NumCuenta'] ?? '';
    $NombreCuenta = $_GET['NombreCuenta'] ?? '';
    $Tipo = $_GET['Tipo'] ?? '';

    if (isset($_GET['mod_cuenta'])) {
        $query = "UPDATE cuentas SET NombreCuenta='$NombreCuenta', Tipo='$Tipo' WHERE NumCuenta='$NumCuenta'";
        contabilidad_write_query($query);
        echo '<script language="javascript">';
        echo 'alert("Cuenta modificada correctamemte")';
        echo '</script>';
        include("modify_cuenta.php");
    }
    
?>