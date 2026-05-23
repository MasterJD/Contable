<!DOCTYPE html>
<html lang="en">

<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <link rel="stylesheet" href="css\sidebar.css">
    <link rel="stylesheet" href="css\select.css">
    <link rel="stylesheet" href="css\add_new_cuenta.css">

    <title>Seleccion</title>
</head>

<body>

    <div id="mySidebar" class="sidebar">
        <a href="javascript:void(0)" class="closebtn" onclick="closeNav()"><img class="icons"
                src="img/noun_menu_3138808.png" onclick="openNav()"></img>
        </a>
        <a class="ho1" href="select_add.html"><img class="hover icons" src="img/noun_add coins_707975.png">
            <p class="text">Agregar</p>
        </a>
        <a class="ho1" href="list.html"><img class="hover icons" src="img/noun_List_3137458.png">
            <p class="text">Listar</p>
        </a>
        <a class="ho1" href="modify.html"><img class="hover icons" src="img/noun_modify document_1919427.png">
            <p class="text">Modificar</p>
        </a>
        <a class="ho1" href="delete.html"><img class="hover icons" src="img/noun_Delete_565776.png">
            <p class="text">Eliminar</p>
        </a>
        <a class="ho1" href="daily_report.html"><img class="hover icons" src="img/noun_schedule_1776642.png">
            <p class="text">Diario</p>
        </a>
        <a class="ho1" href="mayor.html"><img class="hover icons" src="img/noun_ledger_2228869.png">
            <p class="text">Mayor</p>
        </a>
        <a class="ho1" href="balance.html"><img class="hover icons" src="img/noun_balance_2732821.png">
            <p class="text">Balance</p>
        </a>
        <a class="ho1" href="index.html"><img class="hover icons" src="img/noun_Home_2135891.png">
            <p class="text">Home</p>
        </a>
    </div>

    <div>

        <img class="img" src="img/noun_menu_3138808.png" onclick="openNav()" alt=""></img>
    </div>

    <?php
        require_once __DIR__ . '/db/local_demo.php';
        echo '<script src="js/modify_cuenta.js"></script>';
        $NumCuenta = $_GET['NumCuenta'] ?? '';
        $row = contabilidad_fetch_row('cuentas', "SELECT * FROM cuentas WHERE NumCuenta='$NumCuenta'", ['NumCuenta' => $NumCuenta]);
        $NumCuenta = $row['NumCuenta'] ?? $NumCuenta;
        $NombreCuenta = $row['NombreCuenta'] ?? '';
        $Tipo = $row['Tipo'] ?? '';

    ?>
    <div class="select_item">

        <form action="modify_cuenta_query.php" method="GET">
            <input type="number" placeholder="Numero" name="NumCuenta" value='<?php echo $NumCuenta?>' readonly>
            <p></p>
            <input type="text" placeholder="Nombre" name="NombreCuenta" value='<?php echo $NombreCuenta?>'>
            <select name="Tipo" value='<?php echo $Tipo?>'>
                <option value="" disabled selected>Tipo</option>
                <option value="A">Activo</option>
                <option value="P">Pasivo</option>
                <option value="C">Caja</option>
                <option value="I">Ingresos</option>
                <option value="G">Gastos</option>
            </select>
            <div><img class="eraser" src="img/noun_erase_822314.png" onclick="delete_fields()"></div>
            <button type="submit" class="fab" name="mod_cuenta">+</button>
        </form>
    </div>
    <script src="js/sidenav.js"></script>
    <script src="js/add_new_cuenta.js"></script>

</body>

</html>