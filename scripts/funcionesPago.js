function obtenerPago() {
    const productosDiv = document.getElementById("productos");
    const cantidadHijos = productosDiv.childElementCount;

    if (cantidadHijos > 0) {
        if (confirm("¿Has terminado de escoger tus alimentos y quieres proceder a pagar?") == true) {
            const producto1 = document.querySelectorAll(".productotipo1");
            var alimentos = [];
            var cantidades = [];
            var precios = [];
            for (var i = 0; i < producto1.length; i++) {
                var alimento = producto1[i].querySelector("h5:nth-child(1)").textContent;
                var cantidad = producto1[i].querySelector("h5:nth-child(2)").textContent;
                var precio = producto1[i].querySelector("h5:nth-child(3)").textContent;
        
                alimentos.push(alimento);
                cantidades.push(cantidad);
                precios.push(precio);
            }
            const producto2 = document.querySelectorAll(".productotipo2");
            for (var i = 0; i < producto2.length; i++) {
                var alimento = producto2[i].querySelector("h5:nth-child(1)").textContent;
                var cantidad = producto2[i].querySelector("h5:nth-child(2)").textContent;
                var precio = producto2[i].querySelector("h5:nth-child(3)").textContent;
        
                alimentos.push(alimento);
                cantidades.push(cantidad);
                precios.push(precio);
            }
            const producto3 = document.querySelectorAll(".productotipo3");
            for (var i = 0; i < producto3.length; i++) {
                var alimento = producto3[i].querySelector("h5:nth-child(1)").textContent;
                var cantidad = producto3[i].querySelector("h5:nth-child(2)").textContent;
                var precio = producto3[i].querySelector("h5:nth-child(3)").textContent;
        
                alimentos.push(alimento);
                cantidades.push(cantidad);
                precios.push(precio);
            }
            const producto4 = document.querySelectorAll(".productotipo4");
            for (var i = 0; i < producto4.length; i++) {
                var alimento = producto4[i].querySelector("h5:nth-child(1)").textContent;
                var cantidad = producto4[i].querySelector("h5:nth-child(2)").textContent;
                var precio = producto4[i].querySelector("h5:nth-child(3)").textContent;
        
                alimentos.push(alimento);
                cantidades.push(cantidad);
                precios.push(precio);
            }
            const producto5 = document.querySelectorAll(".productotipo5");
            for (var i = 0; i < producto5.length; i++) {
                var alimento = producto5[i].querySelector("h5:nth-child(1)").textContent;
                var cantidad = producto5[i].querySelector("h5:nth-child(2)").textContent;
                var precio = producto5[i].querySelector("h5:nth-child(3)").textContent;
        
                alimentos.push(alimento);
                cantidades.push(cantidad);
                precios.push(precio);
            }
            var total = document.getElementById('precioActual').textContent;
            var infoDivProductos = document.getElementById('productos').innerHTML
            var getObservaciones = document.getElementById('observaciones').value
            // Aquí puedes asignar los arrays a los campos del formulario
            document.getElementById('info').value = JSON.stringify({alimentos, cantidades, precios});
            document.getElementById('precio').value = total;
            document.getElementById('infoDivProductos').value = infoDivProductos;
            document.getElementById('isButton').value = 'Si';
            document.getElementById('setObservaciones').value = getObservaciones;
            document.getElementById('formularioEnvio').submit();
        }
    } else {
        alert("No has escogido ningún alimento");
    }
}

function seleccion() {
    document.getElementById("envio").click()
}
function validarMetodo() {
    // Obtener los input radio con el nombre "entrega"
    var radios = document.getElementsByName("tipoPago");
    // Variable para indicar si hay alguno seleccionado
    var seleccionado = false;
    // Recorrer los input radio y comprobar si alguno está marcado
    for (var i = 0; i < radios.length; i++) {
        if (radios[i].checked) {
            seleccionado = true;
            break;
        }
    }
    // Si no hay ninguno seleccionado, mostrar una alerta y devolver false
    if (!seleccionado) {
        alert("Debes escoger una opción primero");
        return false;
    }
    var inputFile = document.getElementById("envio"); // Reemplaza "idDelInputFile" con el id de tu input de tipo file
    // Comprobar si el usuario ha seleccionado un archivo
    if (radios[0].checked) {
        if (inputFile.files.length == 0) {
        alert("Debes seleccionar una imagen primero");
        return false;
        }
    }
    var input = document.getElementsByName('nombre')[0];

    // Verifica si el campo de texto está vacío
    if(input.value === '') {
        alert('Por favor, introduce tu nombre');
        return false;
    }
    // Si hay alguno seleccionado, devolver true
    if (confirm("¿Confirmar realizar el pago?") == true){
        return true;
    } else {
        return false
    }
    
}

function restablecerInformacion() {
    if (confirm("Iniciar un nuevo pedido elimina el pedido actual y la información relacionada, ¿Realizar un nuevo pedido?") == true) {            
        // Hacer una solicitud AJAX a un archivo PHP para destruir la sesión
        fetch('destruir_sesion.php')
        .then(response => response.text())
        .then(data => console.log(data))
        .catch((error) => {
            console.error('Error:', error);
        });
        localStorage.clear();
        setTimeout(function() {
            window.location.href = 'index.php';
        }, 1500);
    }
}

function cancelar(id) {
    if (confirm("¿Cancelar el pedido") == true) {            

    $.ajax({
        url: 'php/cancelar.php', // Cambia esto a la ruta de tu archivo PHP
        type: 'POST',
        data: {
            id: id,
        },
        success: function(response) {
            // Aquí puedes manejar la respuesta de tu servidor
            console.log(response);
            fetch('destruir_sesion.php')
            .then(response => response.text())
            .then(data => console.log(data))
            .catch((error) => {
                console.error('Error:', error);
            });
            // Restablecer la información del almacenamiento local
            localStorage.clear();
            setTimeout(function() {
                window.location.href = 'index.php';
            }, 1500);

        },
        error: function(jqXHR, textStatus, errorThrown) {
            // Aquí puedes manejar los errores
            console.log(textStatus, errorThrown);
        }
    });

    }
}

function confirmar() {
    if (confirm("¿Ha terminado de comer y se le ha indicado completar el pedido?") == true) {   
        return true;
    } else {
        return false;
    }
}

function validarMetodoLocal() {
    // Obtener los input radio con el nombre "entrega"
    var radios = document.getElementsByName("tipoPago");
    // Variable para indicar si hay alguno seleccionado
    var seleccionado = false;
    // Recorrer los input radio y comprobar si alguno está marcado
    for (var i = 0; i < radios.length; i++) {
        if (radios[i].checked) {
            seleccionado = true;
            break;
        }
    }
    // Si no hay ninguno seleccionado, mostrar una alerta y devolver false
    if (!seleccionado) {
        alert("Debes escoger una opción primero");
        return false;
    }
    var input = document.getElementsByName('nombre')[0];

    // Verifica si el campo de texto está vacío
    if(input.value === '') {
        alert('Por favor, introduce tu nombre');
        return false;
    }
    // Si hay alguno seleccionado, devolver true
    if (confirm("¿Confirmar su selección?") == true){
        return true;
    } else {
        return false
    }
}