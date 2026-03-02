function validarFormulario() {
    let nombre = document.forms["formReservacion"]["nombre_cliente"].value;
    if (nombre == "") {
        alert("El nombre es obligatorio");
        return false;
    }
    return true;
}