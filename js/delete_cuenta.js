function deleted(Cuenta) {

    if (confirm('Esta seguro que desea eliminar el registro?')) {
        window.location.href = 'delete_cuenta_query.php?NumCuenta=' + Cuenta;
    }
}