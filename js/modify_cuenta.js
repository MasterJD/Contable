function modify(Cuenta) {

    if (confirm('Esta seguro que desea modificar el registro?')) {
        window.location.href = 'modify_cuenta_values.php?NumCuenta=' + Cuenta;
    }
}