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

<div class="table">
    <table border="4" class="tabla_cuentas">
        <?php
                require_once __DIR__ . '/db/local_demo.php';

                $Fecha = $_GET['Fecha'] ?? '';

                if(isset($_GET['search_one_date'])){

                    $rows = contabilidad_fetch_rows('partidas', "SELECT * FROM partidas WHERE Fecha='$Fecha'", ['Fecha' => $Fecha]);

                    foreach($rows as $row){
                    echo '<tr>';
                        echo '<th>CC5';
                    echo '</tr>';
                    echo '<tr>';
                        echo '<th>REPORTE DE DIARIO';                        
                    echo '</tr>';
                    echo '<tr>';
                        echo '<th>NUMERO DE PARTIDA: ';
                            echo '<td>'.contabilidad_h($row['NumPartida']).'</td>';
                    echo '</tr>';
                    echo '<tr>';
                        echo '<th>FECHA: ';
                            echo '<td>'.contabilidad_h($row['Fecha']).'</td>';
                    echo '</tr>';
                    echo '<tr>';
                        echo '<th>DESCRICPION: ';
                            echo '<td>'.contabilidad_h($row['Descripcion']).'</td>';
                    echo '</tr>';
                }
                /*$query = "SELECT NombreCuenta,  DebeHaber FROM partidas, cuenta WHERE  partidas.Fecha='$Fecha'";
                $result = mysqli_query($link, $query) or die('Query failed: ' . mysqli_error($link));

                while($row=mysqli_fetch_row($result)){
                    echo '<tr>';
                        echo '<th>EMPRESA: LAGRIMAS DERRAMADAS';
                    echo '</tr>';
                    echo '<tr>';
                        echo '<th>REPORTE DE DIARIO';                        
                    echo '</tr>';
                    echo '<tr>';
                        echo '<th>NUMERO DE PARTIDA: ';
                        echo '<td>'.$row[0].'</td>';
                    echo '</tr>';
                    echo '<tr>';
                        echo '<th>FECHA: ';
                        echo '<td>'.$row[1].'</td>';
                    echo '</tr>';
                    echo '<tr>';
                        echo '<th>DESCRICPION: ';
                        echo '<td>'.$row[2].'</td>';
                    echo '</tr>';
                }*/


        ?>
    </table>
</div>
</body>

</html>




