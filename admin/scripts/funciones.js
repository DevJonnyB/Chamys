function mostrar(id) {
    context = 'oculto' + id;
    var obj = document.getElementById(context);
    if (obj.style.display === 'none') {
        obj.style.display = 'flex';
    }
}
function mostrar_dupl(iddupl) {
    context = 'oculto_dupl' + iddupl;
    var obj = document.getElementById(context);
    if (obj.style.display === 'none') {
        obj.style.display = 'flex';
    }
}
function mostrar_dupl2(iddupl) {
    context = 'oculto_dupl2' + iddupl;
    var obj = document.getElementById(context);
    if (obj.style.display === 'none') {
        obj.style.display = 'flex';
    }
}

function guardar(id) {
    context = 'estado' + id;
    var valor = document.getElementById(context).value;
    $.ajax({
        url: 'scripts/guardarMesa.php', // Cambia esto a la ruta de tu archivo PHP
        type: 'POST',
        data: {
            id: id,
            valor: valor
        },
        success: function(response) {
            // Aquí puedes manejar la respuesta de tu servidor
            console.log(response);
        },
        error: function(jqXHR, textStatus, errorThrown) {
            // Aquí puedes manejar los errores
            console.log(textStatus, errorThrown);
        }
    });
    context2 = 'dis' + id;
    var texto = document.getElementById(context).value;
    var cambiar = document.getElementById(context2);
    if (texto == 0){
        cambiar.innerHTML = 'No'
    } else if (texto == 1){
        cambiar.innerHTML = 'Si'
    }
}

function guardarOrden(id) {
    context = 'estadosel'+id;
    var seleccion = document.getElementById(context).value;
    
    $.ajax({
        url: 'scripts/guardarOrden.php', // Cambia esto a la ruta de tu archivo PHP
        type: 'POST',
        data: {
            id: id,
            valor: seleccion
        },
        success: function(response) {
            // Aquí puedes manejar la respuesta de tu servidor
            console.log(response);
        },
        error: function(jqXHR, textStatus, errorThrown) {
            // Aquí puedes manejar los errores
            console.log(textStatus, errorThrown);
        }
    });
    context2 = 'estado0' + id;
    var cambiar = document.getElementById(context2);
    if (seleccion == 0){
        cambiar.innerHTML = 'Sin atender'
    } else if (seleccion == 1){
        cambiar.innerHTML = 'Revisada'
    } else if (seleccion == 2){
        cambiar.innerHTML = 'Rechazada'
    } else if (seleccion == 3){
        cambiar.innerHTML = 'Atendida (domicilio)'
    } else if (seleccion == 4){
        cambiar.innerHTML = 'Atendida (en restaurant)'
    }
    console.log(seleccion);
    console.log(cambiar);
}

function guardarOrdendupl(id) {
    context1 = 'estadodupl'+id;
    var seleccion1 = document.getElementById(context1).value;
    
    $.ajax({
        url: 'scripts/guardarOrden.php', // Cambia esto a la ruta de tu archivo PHP
        type: 'POST',
        data: {
            id: id,
            valor: seleccion1
        },
        success: function(response) {
            // Aquí puedes manejar la respuesta de tu servidor
            console.log(response);
        },
        error: function(jqXHR, textStatus, errorThrown) {
            // Aquí puedes manejar los errores
            console.log(textStatus, errorThrown);
        }
    });
    context22 = 'estado1' + id;
    var cambiar2 = document.getElementById(context22);
    if (seleccion1 == 0){
        cambiar2.innerHTML = 'Sin atender'
    } else if (seleccion1 == 1){
        cambiar2.innerHTML = 'Revisada'
    } else if (seleccion1 == 2){
        cambiar2.innerHTML = 'Rechazada'
    } else if (seleccion1 == 3){
        cambiar2.innerHTML = 'Atendida (domicilio)'
    } else if (seleccion1 == 4){
        cambiar2.innerHTML = 'Atendida (en restaurant)'
    }
    console.log(seleccion1);
    console.log(cambiar2);
}

function guardarOrdendupl2(id) {
    context = 'estadodupl2'+id;
    var seleccion = document.getElementById(context).value;
    
    $.ajax({
        url: 'scripts/guardarOrden.php', // Cambia esto a la ruta de tu archivo PHP
        type: 'POST',
        data: {
            id: id,
            valor: seleccion
        },
        success: function(response) {
            // Aquí puedes manejar la respuesta de tu servidor
            console.log(response);
        },
        error: function(jqXHR, textStatus, errorThrown) {
            // Aquí puedes manejar los errores
            console.log(textStatus, errorThrown);
        }
    });
    context2 = 'estado2' + id;
    var cambiar3 = document.getElementById(context2);
    if (seleccion == 0){
        cambiar3.innerHTML = 'Sin atender'
    } else if (seleccion == 1){
        cambiar3.innerHTML = 'Revisada'
    } else if (seleccion == 2){
        cambiar3.innerHTML = 'Rechazada'
    } else if (seleccion == 3){
        cambiar3.innerHTML = 'Atendida (domicilio)'
    } else if (seleccion == 4){
        cambiar3.innerHTML = 'Atendida (en restaurant)'
    }
}