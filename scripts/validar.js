function validarFormulario() {
    // Obtener los input radio con el nombre "entrega"
    var radios = document.getElementsByName("entrega");
    // Variable para indicar si hay alguno seleccionado
    var seleccionado = false;
    // Recorrer los input radio y comprobar si alguno está marcado
    for (var i = 0; i < radios.length; i++) {
        if (radios[i].checked) {
            seleccionado = true;
            break;
        }
    }

    // Obtener el valor del campo de texto "direccion"
    var direccion = document.getElementsByName("direccion")[0].value;

    if (confirm("¿Confirmas la opción de entrega seleccionada?") == true) {
        // Si no hay ninguno seleccionado, mostrar una alerta y devolver false
        if (!seleccionado) {
            alert("Debes escoger una opción primero");
            return false;
        }
        // Si el campo "direccion" está vacío, mostrar una alerta y devolver false
        else if (radios[1].checked && direccion.trim() === "") {
            alert("Debes ingresar una dirección");
            return false;
        }        
        else {
            return true;
        }
    } else {
        return false;
    }
}
