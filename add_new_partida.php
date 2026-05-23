<!DOCTYPE html>
<html lang="en">

<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <link rel="stylesheet" href="css\sidebar.css">
    <link rel="stylesheet" href="css\add_new_partida.css">

    <title>Agregar Nuevo</title>
</head>

<body>

    <div id="mySidebar" class="sidebar">
        <a href="javascript:void(0)" class="closebtn" onclick="closeNav()"><img class="icons"
                src="img/noun_menu_3138808.png" onclick="openNav()"></img>
        </a>
        <a class="ho1" href="select_add.html"><img class="icons" class="hover" src="img/noun_add coins_707975.png">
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

    <div class="form_elements">
        <form id="form1" class="f1" action="partidas_query.php" method="GET">
            <input id="form_par" class="fields num" type="number" placeholder="No. Partida" name="no_par">
            <input id="form_date" class="fields" type="date" name="fecha">
            <p></p>
            <input id="form_des" class="fields desc" type="text" placeholder="Descripción" name="descrip">
            <p></p>
            <?php
                        require_once __DIR__ . '/db/local_demo.php';
                        echo '<link href="css/add_new_partida.css" rel="stylesheet">';

                        $cuentas = contabilidad_fetch_rows('cuentas', 'SELECT NumCuenta, NombreCuenta FROM cuentas');

                        echo "<select name='num1'>";
                        foreach ($cuentas as $row) {
                            echo "<option value='" . contabilidad_h($row['NumCuenta']) ."'>". contabilidad_h($row['NumCuenta']) .". " . contabilidad_h($row['NombreCuenta']) ."</option>";
                        }
                        echo "</select>";

                    ?>
            <select class="d_h" name="dh1">
                <option value="" disabled selected>D/H</option>
                <option value="D">Debe</option>
                <option value="H">Haber</option>
            </select>
            <input id="total_gas" class="fields tot" type="number" placeholder="Total" name="t1">
            <p></p>
            <?php
                echo '<link href="css/add_new_partida.css" rel="stylesheet">';

                $cuentas = contabilidad_fetch_rows('cuentas', 'SELECT NumCuenta, NombreCuenta FROM cuentas');

                echo "<select name='num2'>";
                foreach ($cuentas as $row) {
                    echo "<option value='" . contabilidad_h($row['NumCuenta']) ."'>". contabilidad_h($row['NumCuenta']) .". " . contabilidad_h($row['NombreCuenta']) ."</option>";
                }
                echo "</select>";

            ?>
            <select class="d_h" name="dh2">
                <option value="" disabled selected>D/H</option>
                <option value="D">Debe</option>
                <option value="H">Haber</option>
            </select>
            <input id="total_gas" class="fields tot" type="number" placeholder="Total" name="t2">
            <div><img class="eraser" src="img//noun_erase_822314.png" onclick="delete_fields()"></div>
            <button type="submit" class="fab" name="add_partida">+</button>
        </form>

    </div>


    <script src="js/sidenav.js"></script>
    <script src="js/add_new_partida.js"></script>

</body>

</html>

