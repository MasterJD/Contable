function deleted(Partida) {

    if (confirm('Esta seguro que desea eliminar el registro?')) {
        window.location.href = 'delete_partida_query.php?NumPartida=' + Partida;
    }
}