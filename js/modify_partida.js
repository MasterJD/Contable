function modify(Partida) {

    if (confirm('Esta seguro que desea modificar el registro?')) {
        window.location.href = 'modify_partida_values.php?NumPartida=' + Partida;
    }
}