<!DOCTYPE html>
<html lang="en">

<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <link rel="stylesheet" href="css\sidebar.css">
    <link rel="stylesheet" href="css\select.css">
    <link rel="stylesheet" href="css\list_cuenta.css">

    <title>Lista Cuentas</title>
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
    <script src="js/sidenav.js"></script>
</body>

</html>

<div class="table">
    <form>
        <table border="4" class="tabla_cuentas">
            <?php
                require_once __DIR__ . '/db/local_demo.php';
                $NumCuenta = "";
                echo '<link href="css/modify_cuenta.css" rel="stylesheet">';
                echo '<script src="js/delete_partida.js"></script>';

                $rows = contabilidad_fetch_rows('partidas', 'SELECT * FROM partidas');

                echo '<tr>';
                echo '<th>NumPartida';
                echo '<th>Fecha';
                echo '<th>Descripcion';
                echo '<th>Eliminar';
                echo '</tr>';

                foreach($rows as $row){
                    echo '<tr>';
                    echo '<td>'.contabilidad_h($row['NumPartida']).'</td>';
                    echo '<td>'.contabilidad_h($row['Fecha']).'</td>';
                    echo '<td>'.contabilidad_h($row['Descripcion']).'</td>';
                    echo "<td onClick='deleted(".'"'.contabilidad_h($row['NumPartida']).'"'.")'><img class='modificar' src='img/noun_erase_3141445.png'>";
                    echo '</tr>';
                }
            ?>
        </table>
    </form>
 

