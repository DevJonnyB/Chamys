function enviarBebida1(id) {
    var idBebida1 = 'bebida' + id;
    document.getElementById(String(idBebida1)).style.display = 'block';
    setTimeout(function() {
        document.getElementById(String(idBebida1)).style.display = 'none';
    }, 1500);

    // Obtén el elemento 'lista'
    var lista = document.getElementById('lista');
    // var tipo = document.getElementById(String('Alim4valor' + id)).textContent;
    var precio = document.getElementById(String('Alim4precio' + id)).textContent;
    var cantidad = document.getElementById(String('cantidadAlim4' + id)).value;
    var eleccion = document.getElementById('opcionAlim4' + id).selectedOptions[0].textContent;
    var eleccion2 = document.getElementById('opcionAlim4sub2' + id).selectedOptions[0].textContent;
    switch (eleccion) {
        case "Vaso 500 ml.":
            var tipoEleccion = 1;
            break;
        case "1 Litro":
            var tipoEleccion = 2;
            break;
        case "JARRA 2 L.":
            var tipoEleccion = 3;
            break;

    }
    switch (eleccion2) {
        case "LIMÓN FRESA":
            var tipoEleccion2 = 1;
            break;
        case "LIMÓN KIWI":
            var tipoEleccion2 = 2;
            break;
        case "LIMÓN FRESH":
            var tipoEleccion2 = 3;
            break;
        case "MARACUYA":
            var tipoEleccion2 = 4;
            break;
    }
    // Busca un div existente con el mismo tipo de hamburguesa
    var idSelectH5 = ".productotipo4 h5#alim4Id"+id+".elec"+tipoEleccion+tipoEleccion2;
    var divExistente = document.querySelector(idSelectH5);
    while (divExistente) {
        var context = 'SODA ' + eleccion + ' SABOR ' + eleccion2;
        if (divExistente.textContent === context) {
            // Actualiza la cantidad y el precio en el div existente
            var cantidadExistente = document.getElementById(String('cantAlim4Id'+id+tipoEleccion+tipoEleccion2));
            var precioExistente = document.getElementById(String('precAlim4Id'+id+tipoEleccion+tipoEleccion2));
            var precioBebidaNum = parseFloat((precio).replace('$', ''))
            var suma = Number(cantidadExistente.textContent) + Number(cantidad);
            var resultado = String(suma);
            cantidadExistente.textContent = resultado;
            var precioActualizado = Number(precioBebidaNum)*Number(cantidadExistente.textContent)
            precioExistente.textContent = '$ ' + (precioActualizado).toFixed(2);
            var result = obtenerPrecio();
            var h5PrecioFinal = document.getElementById('precioActual');
            var contextPrecio = '$ ' + (result).toFixed(2);
            h5PrecioFinal.textContent = contextPrecio
            return; // Sal del bucle si encontraste un div existente
        }
        divExistente = divExistente.parentElement.nextElementSibling.querySelector(idSelectH5);
    }
    // Actualizar precios
    var precioNumerico = parseFloat(precio.replace('$', ''));
    var precioInicial = (precioNumerico*cantidad).toFixed(2);
        
    // Crea el nuevo div si no encontraste uno existente
    var nuevoDiv = `
        <div class='productotipo4' 
        style='
        display:flex; 
        flex-direction:row;
        justify-content: space-evenly;
        justify-content: space-around;
        align-items: center;
        justify-items: center;
        '>
            <h5 id='alim4Id${id}' class='elec${tipoEleccion}${tipoEleccion2}' style='width:60%'>SODA ${eleccion} SABOR ${eleccion2}</h5>
            <h5 id='cantAlim4Id${id}${tipoEleccion}${tipoEleccion2}'style='width:10%'>${cantidad}</h5>
            <h5 id='precAlim4Id${id}${tipoEleccion}${tipoEleccion2}' class='precioTipo4' style='width:20%'>$ ${precioInicial}</h5>
            <button id='borrarAlim' onClick='eliminarDivProdTipo4(this)'>
                <img src='img/borrar.png' alt="borrar">
            </button>
        </div>
    `;
    // Inserta el nuevo div antes del botón y el div#precioTotal
    var divProductos = document.getElementById('productos');
    divProductos.insertAdjacentHTML('beforeend', nuevoDiv);
    var result = obtenerPrecio();
    var h5PrecioFinal = document.getElementById('precioActual');
    var contextPrecio = '$ ' + (result).toFixed(2);
    h5PrecioFinal.textContent = contextPrecio
}
function enviarBebida2(id) {
    var idBebida1 = 'bebida' + id;
    document.getElementById(String(idBebida1)).style.display = 'block';
    setTimeout(function() {
        document.getElementById(String(idBebida1)).style.display = 'none';
    }, 1500);

    // Obtén el elemento 'lista'
    var lista = document.getElementById('lista');
    var tipo = document.getElementById(String('Alim4valor' + id)).textContent;
    var precio = document.getElementById(String('Alim4precio' + id)).textContent;
    var cantidad = document.getElementById(String('cantidadAlim4' + id)).value;
    var eleccion = document.getElementById('opcionAlim4' + id).selectedOptions[0].textContent;
    switch (eleccion) {
        case "Vaso 500 ml.":
            var tipoEleccion = 1;
            break;
        case "1 Litro":
            var tipoEleccion = 2;
            break;
        case "JARRA 2 L.":
            var tipoEleccion = 3;
            break;
    }
    // Busca un div existente con el mismo tipo de hamburguesa
    var idSelectH5 = ".productotipo4 h5#alim4Id"+id+".elec"+tipoEleccion;
    var divExistente = document.querySelector(idSelectH5);
    while (divExistente) {
        var context = tipo + ' ' + eleccion;
        if (divExistente.textContent === context) {
            // Actualiza la cantidad y el precio en el div existente
            var cantidadExistente = document.getElementById(String('cantAlim4Id'+id+tipoEleccion));
            var precioExistente = document.getElementById(String('precAlim4Id'+id+tipoEleccion));
            var precioBebidaNum = parseFloat((precio).replace('$', ''))
            var suma = Number(cantidadExistente.textContent) + Number(cantidad);
            var resultado = String(suma);
            cantidadExistente.textContent = resultado;
            var precioActualizado = Number(precioBebidaNum)*Number(cantidadExistente.textContent)
            precioExistente.textContent = '$ ' + (precioActualizado).toFixed(2);
            var result = obtenerPrecio();
            var h5PrecioFinal = document.getElementById('precioActual');
            var contextPrecio = '$ ' + (result).toFixed(2);
            h5PrecioFinal.textContent = contextPrecio
            return; // Sal del bucle si encontraste un div existente
        }
        divExistente = divExistente.parentElement.nextElementSibling.querySelector(idSelectH5);
    }
    // Actualizar precios
    var precioNumerico = parseFloat(precio.replace('$', ''));
    var precioInicial = (precioNumerico*cantidad).toFixed(2);
    
    // Crea el nuevo div si no encontraste uno existente
    var nuevoDiv = `
        <div class='productotipo4' 
        style='
        display:flex; 
        flex-direction:row;
        justify-content: space-evenly;
        justify-content: space-around;
        align-items: center;
        justify-items: center;
        '>
            <h5 id='alim4Id${id}' class='elec${tipoEleccion}' style='width:60%'>${tipo} ${eleccion}</h5>
            <h5 id='cantAlim4Id${id}${tipoEleccion}'style='width:10%'>${cantidad}</h5>
            <h5 id='precAlim4Id${id}${tipoEleccion}' class='precioTipo4' style='width:20%'>$ ${precioInicial}</h5>
            <button id='borrarAlim' onClick='eliminarDivProdTipo4(this)'>
                <img src='img/borrar.png' alt="borrar">
            </button>
        </div>
    `;
    // Inserta el nuevo div antes del botón y el div#precioTotal
    var divProductos = document.getElementById('productos');
    divProductos.insertAdjacentHTML('beforeend', nuevoDiv);
    var result = obtenerPrecio();
    var h5PrecioFinal = document.getElementById('precioActual');
    var contextPrecio = '$ ' + (result).toFixed(2);
    h5PrecioFinal.textContent = contextPrecio
}
function enviarBebida3(id) {
    var idBebida1 = 'bebida' + id;
    document.getElementById(String(idBebida1)).style.display = 'block';
    setTimeout(function() {
        document.getElementById(String(idBebida1)).style.display = 'none';
    }, 1500);

    // Obtén el elemento 'lista'
    var lista = document.getElementById('lista');
    var tipo = document.getElementById(String('Alim4valor' + id)).textContent;
    var precio = document.getElementById(String('Alim4precio' + id)).textContent;
    var cantidad = document.getElementById(String('cantidadAlim4' + id)).value;
    var eleccion = document.getElementById('opcionAlim4' + id).selectedOptions[0].textContent;
    switch (eleccion) {
        case "Vaso 500 ml.":
            var tipoEleccion = 1;
            break;
        case "1 Litro":
            var tipoEleccion = 2;
            break;
        case "JARRA 2 L.":
            var tipoEleccion = 3;
            break;
    }
    // Busca un div existente con el mismo tipo de hamburguesa
    var idSelectH5 = ".productotipo4 h5#alim4Id"+id+".elec"+tipoEleccion;
    var divExistente = document.querySelector(idSelectH5);
    while (divExistente) {
        var context = tipo + ' ' + eleccion;
        if (divExistente.textContent === context) {
            // Actualiza la cantidad y el precio en el div existente
            var cantidadExistente = document.getElementById(String('cantAlim4Id'+id+tipoEleccion));
            var precioExistente = document.getElementById(String('precAlim4Id'+id+tipoEleccion));
            var precioBebidaNum = parseFloat((precio).replace('$', ''))
            var suma = Number(cantidadExistente.textContent) + Number(cantidad);
            var resultado = String(suma);
            cantidadExistente.textContent = resultado;
            var precioActualizado = Number(precioBebidaNum)*Number(cantidadExistente.textContent)
            precioExistente.textContent = '$ ' + (precioActualizado).toFixed(2);
            var result = obtenerPrecio();
            var h5PrecioFinal = document.getElementById('precioActual');
            var contextPrecio = '$ ' + (result).toFixed(2);
            h5PrecioFinal.textContent = contextPrecio
            return; // Sal del bucle si encontraste un div existente
        }
        divExistente = divExistente.parentElement.nextElementSibling.querySelector(idSelectH5);
    }
    // Actualizar precios
    var precioNumerico = parseFloat(precio.replace('$', ''));
    var precioInicial = (precioNumerico*cantidad).toFixed(2);

    // Crea el nuevo div si no encontraste uno existente
    var nuevoDiv = `
        <div class='productotipo4' 
        style='
        display:flex; 
        flex-direction:row;
        justify-content: space-evenly;
        justify-content: space-around;
        align-items: center;
        justify-items: center;
        '>
            <h5 id='alim4Id${id}' class='elec${tipoEleccion}' style='width:60%'>${tipo} ${eleccion}</h5>
            <h5 id='cantAlim4Id${id}${tipoEleccion}'style='width:10%'>${cantidad}</h5>
            <h5 id='precAlim4Id${id}${tipoEleccion}' class='precioTipo4' style='width:20%'>$ ${precioInicial}</h5>
            <button id='borrarAlim' onClick='eliminarDivProdTipo4(this)'>
                <img src='img/borrar.png' alt="borrar">
            </button>            
        </div>
    `;
    // Inserta el nuevo div antes del botón y el div#precioTotal
    var divProductos = document.getElementById('productos');
    divProductos.insertAdjacentHTML('beforeend', nuevoDiv);
    var result = obtenerPrecio();
    var h5PrecioFinal = document.getElementById('precioActual');
    var contextPrecio = '$ ' + (result).toFixed(2);
    h5PrecioFinal.textContent = contextPrecio
}
function enviarBebida4(id) {
    var idBebida1 = 'bebida' + id;
    document.getElementById(String(idBebida1)).style.display = 'block';
    setTimeout(function() {
        document.getElementById(String(idBebida1)).style.display = 'none';
    }, 1500);

    // Obtén el elemento 'lista'
    var lista = document.getElementById('lista');
    // var tipo = document.getElementById(String('Alim4valor' + id)).textContent;
    var precio = document.getElementById(String('Alim4precio' + id)).textContent;
    var cantidad = document.getElementById(String('cantidadAlim4' + id)).value;
    var eleccion = document.getElementById('opcionAlim4' + id).selectedOptions[0].textContent;
    switch (eleccion) {
        case "AGUA":
            var tipoEleccion = 1;
            break;
        case "COCA COLA":
            var tipoEleccion = 2;
            break;
        case "COCA COLA SIN AZUCAR":
            var tipoEleccion = 3;
            break;
        case "AGUA MINERAL":
            var tipoEleccion = 4;
            break;
    }
    // Busca un div existente con el mismo tipo de hamburguesa
    var idSelectH5 = ".productotipo4 h5#alim4Id"+id+".elec"+tipoEleccion;
    var divExistente = document.querySelector(idSelectH5);
    while (divExistente) {
        var context = eleccion;
        if (divExistente.textContent === context) {
            // Actualiza la cantidad y el precio en el div existente
            var cantidadExistente = document.getElementById(String('cantAlim4Id'+id+tipoEleccion));
            var precioExistente = document.getElementById(String('precAlim4Id'+id+tipoEleccion));
            var precioBebidaNum = parseFloat((precio).replace('$', ''))
            var suma = Number(cantidadExistente.textContent) + Number(cantidad);
            var resultado = String(suma);
            cantidadExistente.textContent = resultado;
            var precioActualizado = Number(precioBebidaNum)*Number(cantidadExistente.textContent)
            precioExistente.textContent = '$ ' + (precioActualizado).toFixed(2);
            var result = obtenerPrecio();
            var h5PrecioFinal = document.getElementById('precioActual');
            var contextPrecio = '$ ' + (result).toFixed(2);
            h5PrecioFinal.textContent = contextPrecio
            return; // Sal del bucle si encontraste un div existente
        }
        divExistente = divExistente.parentElement.nextElementSibling.querySelector(idSelectH5);
    }
    // Actualizar precios
    var precioNumerico = parseFloat(precio.replace('$', ''));
    var precioInicial = (precioNumerico*cantidad).toFixed(2);

    // Crea el nuevo div si no encontraste uno existente
    var nuevoDiv = `
        <div class='productotipo4' 
        style='
        display:flex; 
        flex-direction:row;
        justify-content: space-evenly;
        justify-content: space-around;
        align-items: center;
        justify-items: center;
        '>
            <h5 id='alim4Id${id}' class='elec${tipoEleccion}' style='width:60%'>${eleccion}</h5>
            <h5 id='cantAlim4Id${id}${tipoEleccion}'style='width:10%'>${cantidad}</h5>
            <h5 id='precAlim4Id${id}${tipoEleccion}' class='precioTipo4' style='width:20%'>$ ${precioInicial}</h5>
            <button id='borrarAlim' onClick='eliminarDivProdTipo4(this)'>
                <img src='img/borrar.png' alt="borrar">
            </button>
        </div>
    `;
    // Inserta el nuevo div antes del botón y el div#precioTotal
    var divProductos = document.getElementById('productos');
    divProductos.insertAdjacentHTML('beforeend', nuevoDiv);
    var result = obtenerPrecio();
    var h5PrecioFinal = document.getElementById('precioActual');
    var contextPrecio = '$ ' + (result).toFixed(2);
    h5PrecioFinal.textContent = contextPrecio
}
function enviarBebida5(id) {
    var idBebida1 = 'bebida' + id;
    document.getElementById(String(idBebida1)).style.display = 'block';
    setTimeout(function() {
        document.getElementById(String(idBebida1)).style.display = 'none';
    }, 1500);

    // Obtén el elemento 'lista'
    var lista = document.getElementById('lista');
    // var tipo = document.getElementById(String('Alim4valor' + id)).textContent;
    var precio = document.getElementById(String('Alim4precio' + id)).textContent;
    var cantidad = document.getElementById(String('cantidadAlim4' + id)).value;
    var eleccion = document.getElementById('opcionAlim4' + id).selectedOptions[0].textContent;
    switch (eleccion) {
        case "DURAZNO":
            var tipoEleccion = 1;
            break;
        case "PIÑA":
            var tipoEleccion = 2;
            break;
        case "FRESA":
            var tipoEleccion = 3;
            break;
        case "TAMARINDO":
            var tipoEleccion = 4;
            break;
    }
    // Busca un div existente con el mismo tipo de hamburguesa
    var idSelectH5 = ".productotipo4 h5#alim4Id"+id+".elec"+tipoEleccion;
    var divExistente = document.querySelector(idSelectH5);
    while (divExistente) {
        var context = 'CHAMIGOMA DE ' + eleccion;
        if (divExistente.textContent === context) {
            // Actualiza la cantidad y el precio en el div existente
            var cantidadExistente = document.getElementById(String('cantAlim4Id'+id+tipoEleccion));
            var precioExistente = document.getElementById(String('precAlim4Id'+id+tipoEleccion));
            var precioBebidaNum = parseFloat((precio).replace('$', ''))
            var suma = Number(cantidadExistente.textContent) + Number(cantidad);
            var resultado = String(suma);
            cantidadExistente.textContent = resultado;
            var precioActualizado = Number(precioBebidaNum)*Number(cantidadExistente.textContent)
            precioExistente.textContent = '$ ' + (precioActualizado).toFixed(2);
            var result = obtenerPrecio();
            var h5PrecioFinal = document.getElementById('precioActual');
            var contextPrecio = '$ ' + (result).toFixed(2);
            h5PrecioFinal.textContent = contextPrecio
            return; // Sal del bucle si encontraste un div existente
        }
        divExistente = divExistente.parentElement.nextElementSibling.querySelector(idSelectH5);
    }
    // Actualizar precios
    var precioNumerico = parseFloat(precio.replace('$', ''));
    var precioInicial = (precioNumerico*cantidad).toFixed(2);

    // Crea el nuevo div si no encontraste uno existente
    var nuevoDiv = `
        <div class='productotipo4' 
        style='
        display:flex; 
        flex-direction:row;
        justify-content: space-evenly;
        justify-content: space-around;
        align-items: center;
        justify-items: center;
        '>
            <h5 id='alim4Id${id}' style='width:60%'>CHAMIGOMA DE ${eleccion}</h5>
            <h5 id='cantAlim4Id${id}${tipoEleccion}'style='width:10%'>${cantidad}</h5>
            <h5 id='precAlim4Id${id}' class='precioTipo4' style='width:20%'>$ ${precioInicial}</h5>
            <button id='borrarAlim' onClick='eliminarDivProdTipo4(this)'>
                <img src='img/borrar.png' alt="borrar">
            </button>
        </div>
    `;
    // Inserta el nuevo div antes del botón y el div#precioTotal
    var divProductos = document.getElementById('productos');
    divProductos.insertAdjacentHTML('beforeend', nuevoDiv);
    var result = obtenerPrecio();
    var h5PrecioFinal = document.getElementById('precioActual');
    var contextPrecio = '$ ' + (result).toFixed(2);
    h5PrecioFinal.textContent = contextPrecio
}
function enviarBebida6(id) {
    var idBebida1 = 'bebida' + id;
    document.getElementById(String(idBebida1)).style.display = 'block';
    setTimeout(function() {
        document.getElementById(String(idBebida1)).style.display = 'none';
    }, 1500);

    // Obtén el elemento 'lista'
    var lista = document.getElementById('lista');
    var tipo = document.getElementById(String('Alim4valor' + id)).textContent;
    var precio = document.getElementById(String('Alim4precio' + id)).textContent;
    var cantidad = document.getElementById(String('cantidadAlim4' + id)).value;

    // Busca un div existente con el mismo tipo de hamburguesa
    var idSelectH5 = ".productotipo4 h5#alim4Id"+id;
    var divExistente = document.querySelector(idSelectH5);
    while (divExistente) {
        var context = tipo;
        if (divExistente.textContent === context) {
            // Actualiza la cantidad y el precio en el div existente
            var cantidadExistente = document.getElementById(String('cantAlim4Id'+id));
            var precioExistente = document.getElementById(String('precAlim4Id'+id));
            var precioBebidaNum = parseFloat((precio).replace('$', ''))
            var suma = Number(cantidadExistente.textContent) + Number(cantidad);
            var resultado = String(suma);
            cantidadExistente.textContent = resultado;
            var precioActualizado = Number(precioBebidaNum)*Number(cantidadExistente.textContent)
            precioExistente.textContent = '$ ' + (precioActualizado).toFixed(2);
            var result = obtenerPrecio();
            var h5PrecioFinal = document.getElementById('precioActual');
            var contextPrecio = '$ ' + (result).toFixed(2);
            h5PrecioFinal.textContent = contextPrecio
            return; // Sal del bucle si encontraste un div existente
        }
        divExistente = divExistente.parentElement.nextElementSibling.querySelector(idSelectH5);
    }
    // Actualizar precios
    var precioNumerico = parseFloat(precio.replace('$', ''));
    var precioInicial = (precioNumerico*cantidad).toFixed(2);
        
    // Crea el nuevo div si no encontraste uno existente
    var nuevoDiv = `
        <div class='productotipo4' 
        style='
        display:flex; 
        flex-direction:row;
        justify-content: space-evenly;
        justify-content: space-around;
        align-items: center;
        justify-items: center;
        '>
            <h5 id='alim4Id${id}' style='width:60%'>${tipo}</h5>
            <h5 id='cantAlim4Id${id}'style='width:10%'>${cantidad}</h5>
            <h5 id='precAlim4Id${id}' class='precioTipo4' style='width:20%'>$ ${precioInicial}</h5>
            <button id='borrarAlim' onClick='eliminarDivProdTipo4(this)'>
                <img src='img/borrar.png' alt="borrar">
            </button>
        </div>
    `;
    // Inserta el nuevo div antes del botón y el div#precioTotal
    var divProductos = document.getElementById('productos');
    divProductos.insertAdjacentHTML('beforeend', nuevoDiv);
    var result = obtenerPrecio();
    var h5PrecioFinal = document.getElementById('precioActual');
    var contextPrecio = '$ ' + (result).toFixed(2);
    h5PrecioFinal.textContent = contextPrecio
}
function enviarBebida7(id) {
    var idBebida1 = 'bebida' + id;
    document.getElementById(String(idBebida1)).style.display = 'block';
    setTimeout(function() {
        document.getElementById(String(idBebida1)).style.display = 'none';
    }, 1500);

    // Obtén el elemento 'lista'
    var lista = document.getElementById('lista');
    var tipo = document.getElementById(String('Alim4valor' + id)).textContent;
    var precio = document.getElementById(String('Alim4precio' + id)).textContent;
    var cantidad = document.getElementById(String('cantidadAlim4' + id)).value;
    var eleccion = document.getElementById('opcionAlim4' + id).selectedOptions[0].textContent;
    switch (eleccion) {
        case "DIABLITO":
            var tipoEleccionAlim = 'CHAMIGOMA ESPECIAL ';
            var tipoEleccion = 1;
            break;
        case "VAMPIRO":
            var tipoEleccionAlim = 'CHAMIGOMA ESPECIAL ';
            var tipoEleccion = 2;
            break;
        case "CHOCOPLATANO":
            var tipoEleccionAlim = 'MACHACADO ESPECIAL ';
            var tipoEleccion = 3;
            break;
        case "FRESA CON QUESO DE BOLA":
            var tipoEleccionAlim = 'MACHACADO ESPECIAL ';
            var tipoEleccion = 4;
            break;
        case "QUESO DE BOLA":
            var tipoEleccionAlim = 'MACHACADO ESPECIAL ';
            var tipoEleccion = 5;
            break;
        case "GLORIA":
            var tipoEleccionAlim = 'MACHACADO ESPECIAL ';
            var tipoEleccion = 6;
            break;
        case "ROMPOPE":
            var tipoEleccionAlim = 'MACHACADO ESPECIAL ';
            var tipoEleccion = 7;
            break;
    }
    // Busca un div existente con el mismo tipo de hamburguesa
    var idSelectH5 = ".productotipo4 h5#alim4Id"+id+".elec"+tipoEleccion;
    var divExistente = document.querySelector(idSelectH5);
    while (divExistente) {
        var context = tipoEleccionAlim + eleccion;
        if (divExistente.textContent === context) {
            // Actualiza la cantidad y el precio en el div existente
            var cantidadExistente = document.getElementById(String('cantAlim4Id'+id+tipoEleccion));
            var precioExistente = document.getElementById(String('precAlim4Id'+id+tipoEleccion));
            var precioBebidaNum = parseFloat((precio).replace('$', ''))
            var suma = Number(cantidadExistente.textContent) + Number(cantidad);
            var resultado = String(suma);
            cantidadExistente.textContent = resultado;
            var precioActualizado = Number(precioBebidaNum)*Number(cantidadExistente.textContent)
            precioExistente.textContent = '$ ' + (precioActualizado).toFixed(2);
            var result = obtenerPrecio();
            var h5PrecioFinal = document.getElementById('precioActual');
            var contextPrecio = '$ ' + (result).toFixed(2);
            h5PrecioFinal.textContent = contextPrecio
            return; // Sal del bucle si encontraste un div existente
        }
        divExistente = divExistente.parentElement.nextElementSibling.querySelector(idSelectH5);
    }
    // Actualizar precios
    var precioNumerico = parseFloat(precio.replace('$', ''));
    var precioInicial = (precioNumerico*cantidad).toFixed(2);
        
    // Crea el nuevo div si no encontraste uno existente
    var nuevoDiv = `
        <div class='productotipo4' 
        style='
        display:flex; 
        flex-direction:row;
        justify-content: space-evenly;
        justify-content: space-around;
        align-items: center;
        justify-items: center;
        '>
            <h5 id='alim4Id${id}' class='elec${tipoEleccion}' style='width:60%'>${tipoEleccionAlim}${eleccion}</h5>
            <h5 id='cantAlim4Id${id}${tipoEleccion}'style='width:10%'>${cantidad}</h5>
            <h5 id='precAlim4Id${id}${tipoEleccion}' class='precioTipo4' style='width:20%'>$ ${precioInicial}</h5>
            <button id='borrarAlim' onClick='eliminarDivProdTipo4(this)'>
                <img src='img/borrar.png' alt="borrar">
            </button>
        </div>
    `;
    // Inserta el nuevo div antes del botón y el div#precioTotal
    var divProductos = document.getElementById('productos');
    divProductos.insertAdjacentHTML('beforeend', nuevoDiv);
    var result = obtenerPrecio();
    var h5PrecioFinal = document.getElementById('precioActual');
    var contextPrecio = '$ ' + (result).toFixed(2);
    h5PrecioFinal.textContent = contextPrecio
}
function enviarBebida8(id) {
    var idBebida1 = 'bebidaPlus' + id;
    document.getElementById(String(idBebida1)).style.display = 'block';
    setTimeout(function() {
        document.getElementById(String(idBebida1)).style.display = 'none';
    }, 1500);

    // Obtén el elemento 'lista'
    var lista = document.getElementById('lista');
    var tipo = document.getElementById(String('Alim4valorPlus' + id)).textContent;
    var precio = document.getElementById(String('Alim4precioPlus' + id)).textContent;
    var cantidad = document.getElementById(String('cantidadAlim4Plus' + id)).value;

    // Busca un div existente con el mismo tipo de hamburguesa
    var idSelectH5 = ".productotipo4 h5#alim4Id"+id;
    var divExistente = document.querySelector(idSelectH5);
    while (divExistente) {
        var context = 'BEBIDA CALIENTE TIPO ' + tipo;
        if (divExistente.textContent === context) {
            // Actualiza la cantidad y el precio en el div existente
            var cantidadExistente = document.getElementById(String('cantAlim4Id'+id));
            var precioExistente = document.getElementById(String('precAlim4Id'+id));
            var precioBebidaNum = parseFloat((precio).replace('$', ''))
            var suma = Number(cantidadExistente.textContent) + Number(cantidad);
            var resultado = String(suma);
            cantidadExistente.textContent = resultado;
            var precioActualizado = Number(precioBebidaNum)*Number(cantidadExistente.textContent)
            precioExistente.textContent = '$ ' + (precioActualizado).toFixed(2);
            var result = obtenerPrecio();
            var h5PrecioFinal = document.getElementById('precioActual');
            var contextPrecio = '$ ' + (result).toFixed(2);
            h5PrecioFinal.textContent = contextPrecio
            return; // Sal del bucle si encontraste un div existente
        }
        divExistente = divExistente.parentElement.nextElementSibling.querySelector(idSelectH5);
    }
    // Actualizar precios
    var precioNumerico = parseFloat(precio.replace('$', ''));
    var precioInicial = (precioNumerico*cantidad).toFixed(2);
        
    // Crea el nuevo div si no encontraste uno existente
    var nuevoDiv = `
        <div class='productotipo4' 
        style='
        display:flex; 
        flex-direction:row;
        justify-content: space-evenly;
        justify-content: space-around;
        align-items: center;
        justify-items: center;
        '>
            <h5 id='alim4Id${id}' style='width:60%'>BEBIDA CALIENTE TIPO ${tipo}</h5>
            <h5 id='cantAlim4Id${id}'style='width:10%'>${cantidad}</h5>
            <h5 id='precAlim4Id${id}' class='precioTipo4' style='width:20%'>$ ${precioInicial}</h5>
            <button id='borrarAlim' onClick='eliminarDivProdTipo4(this)'>
                <img src='img/borrar.png' alt="borrar">
            </button>
        </div>
    `;
    // Inserta el nuevo div antes del botón y el div#precioTotal
    var divProductos = document.getElementById('productos');
    divProductos.insertAdjacentHTML('beforeend', nuevoDiv);
    var result = obtenerPrecio();
    var h5PrecioFinal = document.getElementById('precioActual');
    var contextPrecio = '$ ' + (result).toFixed(2);
    h5PrecioFinal.textContent = contextPrecio
}
function enviarBebida9(id) {
    var idBebida1 = 'bebidaPlus' + id;
    document.getElementById(String(idBebida1)).style.display = 'block';
    setTimeout(function() {
        document.getElementById(String(idBebida1)).style.display = 'none';
    }, 1500);

    // Obtén el elemento 'lista'
    var lista = document.getElementById('lista');
    var tipo = document.getElementById(String('Alim4valorPlus' + id)).textContent;
    var precio = document.getElementById(String('Alim4precioPlus' + id)).textContent;
    var cantidad = document.getElementById(String('cantidadAlim4Plus' + id)).value;
    var eleccion = document.getElementById('opcionAlim4Plus' + id).selectedOptions[0].textContent;
    switch (eleccion) {
        case "VERDE TROPICAL":
            var tipoEleccion = 1;
            break;
        case "ARANDANOS":
            var tipoEleccion = 2;
            break;
        case "CITRICOS":
            var tipoEleccion = 3;
            break;
        case "MANZANILLA":
            var tipoEleccion = 4;
            break;
        case "JENGIBRE":
            var tipoEleccion = 5;
            break;
        case "FRUTOS ROJOS":
            var tipoEleccion = 6;
            break;
        case "CANELA":
            var tipoEleccion = 7;
            break;
    }
    // Busca un div existente con el mismo tipo de hamburguesa
    var idSelectH5 = ".productotipo4 h5#alim4Id"+id+".elec"+tipoEleccion;
    var divExistente = document.querySelector(idSelectH5);
    while (divExistente) {
        var context = tipo + ' ' + eleccion;
        if (divExistente.textContent === context) {
            // Actualiza la cantidad y el precio en el div existente
            var cantidadExistente = document.getElementById(String('cantAlim4Id'+id+tipoEleccion));
            var precioExistente = document.getElementById(String('precAlim4Id'+id+tipoEleccion));
            var precioBebidaNum = parseFloat((precio).replace('$', ''))
            var suma = Number(cantidadExistente.textContent) + Number(cantidad);
            var resultado = String(suma);
            cantidadExistente.textContent = resultado;
            var precioActualizado = Number(precioBebidaNum)*Number(cantidadExistente.textContent)
            precioExistente.textContent = '$ ' + (precioActualizado).toFixed(2);
            var result = obtenerPrecio();
            var h5PrecioFinal = document.getElementById('precioActual');
            var contextPrecio = '$ ' + (result).toFixed(2);
            h5PrecioFinal.textContent = contextPrecio
            return; // Sal del bucle si encontraste un div existente
        }
        divExistente = divExistente.parentElement.nextElementSibling.querySelector(idSelectH5);
    }
    // Actualizar precios
    var precioNumerico = parseFloat(precio.replace('$', ''));
    var precioInicial = (precioNumerico*cantidad).toFixed(2);
        
    // Crea el nuevo div si no encontraste uno existente
    var nuevoDiv = `
        <div class='productotipo4' 
        style='
        display:flex; 
        flex-direction:row;
        justify-content: space-evenly;
        justify-content: space-around;
        align-items: center;
        justify-items: center;
        '>
            <h5 id='alim4Id${id}' class='elec${tipoEleccion}' style='width:60%'>${tipo} ${eleccion}</h5>
            <h5 id='cantAlim4Id${id}${tipoEleccion}'style='width:10%'>${cantidad}</h5>
            <h5 id='precAlim4Id${id}${tipoEleccion}' class='precioTipo4' style='width:20%'>$ ${precioInicial}</h5>
            <button id='borrarAlim' onClick='eliminarDivProdTipo4(this)'>
                <img src='img/borrar.png' alt="borrar">
            </button>
        </div>
    `;
    // Inserta el nuevo div antes del botón y el div#precioTotal
    var divProductos = document.getElementById('productos');
    divProductos.insertAdjacentHTML('beforeend', nuevoDiv);
    var result = obtenerPrecio();
    var h5PrecioFinal = document.getElementById('precioActual');
    var contextPrecio = '$ ' + (result).toFixed(2);
    h5PrecioFinal.textContent = contextPrecio
}
function enviarBebida10(id) {
    var idBebida1 = 'bebidaPlus' + id;
    document.getElementById(String(idBebida1)).style.display = 'block';
    setTimeout(function() {
        document.getElementById(String(idBebida1)).style.display = 'none';
    }, 1500);

    // Obtén el elemento 'lista'
    var lista = document.getElementById('lista');
    var tipo = document.getElementById(String('Alim4valorPlus' + id)).textContent;
    var precio = document.getElementById(String('Alim4precioPlus' + id)).textContent;
    var cantidad = document.getElementById(String('cantidadAlim4Plus' + id)).value;

    // Busca un div existente con el mismo tipo de hamburguesa
    var idSelectH5 = ".productotipo4 h5#alim4Id"+id;
    var divExistente = document.querySelector(idSelectH5);
    while (divExistente) {
        var context = tipo;
        if (divExistente.textContent === context) {
            // Actualiza la cantidad y el precio en el div existente
            var cantidadExistente = document.getElementById(String('cantAlim4Id'+id));
            var precioExistente = document.getElementById(String('precAlim4Id'+id));
            var precioBebidaNum = parseFloat((precio).replace('$', ''))
            var suma = Number(cantidadExistente.textContent) + Number(cantidad);
            var resultado = String(suma);
            cantidadExistente.textContent = resultado;
            var precioActualizado = Number(precioBebidaNum)*Number(cantidadExistente.textContent)
            precioExistente.textContent = '$ ' + (precioActualizado).toFixed(2);
            var result = obtenerPrecio();
            var h5PrecioFinal = document.getElementById('precioActual');
            var contextPrecio = '$ ' + (result).toFixed(2);
            h5PrecioFinal.textContent = contextPrecio
            return; // Sal del bucle si encontraste un div existente
        }
        divExistente = divExistente.parentElement.nextElementSibling.querySelector(idSelectH5);
    }
    // Actualizar precios
    var precioNumerico = parseFloat(precio.replace('$', ''));
    var precioInicial = (precioNumerico*cantidad).toFixed(2);
        
    // Crea el nuevo div si no encontraste uno existente
    var nuevoDiv = `
        <div class='productotipo4' 
        style='
        display:flex; 
        flex-direction:row;
        justify-content: space-evenly;
        justify-content: space-around;
        align-items: center;
        justify-items: center;
        '>
            <h5 id='alim4Id${id}' style='width:60%'>${tipo}</h5>
            <h5 id='cantAlim4Id${id}'style='width:10%'>${cantidad}</h5>
            <h5 id='precAlim4Id${id}' class='precioTipo4' style='width:20%'>$ ${precioInicial}</h5>
            <button id='borrarAlim' onClick='eliminarDivProdTipo4(this)'>
                <img src='img/borrar.png' alt="borrar">
            </button>
        </div>
    `;
    // Inserta el nuevo div antes del botón y el div#precioTotal
    var divProductos = document.getElementById('productos');
    divProductos.insertAdjacentHTML('beforeend', nuevoDiv);
    var result = obtenerPrecio();
    var h5PrecioFinal = document.getElementById('precioActual');
    var contextPrecio = '$ ' + (result).toFixed(2);
    h5PrecioFinal.textContent = contextPrecio
}
// Funciones para actualizar un precio
function actualizarPrecioAlim4Tipo1(id) {
    const selectTipo = document.getElementById('opcionAlim4' + id);
    const h5Precio = document.getElementById('Alim4precio' + id);
    const nuevoPrecio = selectTipo.value;
    h5Precio.textContent = '$' + nuevoPrecio;
}
function actualizarPrecioAlim4Tipo2(id) {
    const selectTipo = document.getElementById('opcionAlim4' + id);
    const h5Precio = document.getElementById('Alim4precio' + id);
    const nuevoPrecio = selectTipo.value;
    h5Precio.textContent = '$' + nuevoPrecio;
}
function actualizarPrecioAlim4Tipo3(id) {
    const selectTipo = document.getElementById('opcionAlim4' + id);
    const h5Precio = document.getElementById('Alim4precio' + id);
    const nuevoPrecio = selectTipo.value;
    h5Precio.textContent = '$' + nuevoPrecio;
}
function actualizarPrecioAlim4Tipo4(id) {
    const selectTipo = document.getElementById('opcionAlim4' + id);
    const h5Precio = document.getElementById('Alim4precio' + id);
    const nuevoPrecio = selectTipo.value;
    h5Precio.textContent = '$' + nuevoPrecio;
}
function actualizarPrecioAlim4Tipo5(id) {
    const selectTipo = document.getElementById('opcionAlim4' + id);
    const h5Precio = document.getElementById('Alim4precio' + id);
    const nuevoPrecio = selectTipo.value;
    h5Precio.textContent = '$' + nuevoPrecio;
}
function eliminarDivProdTipo4(boton) {
    // Encuentra el div padre del botón (el div que deseas eliminar)
    const divAEliminar = boton.closest('.productotipo4');

    // Si se encontró el div, elimínalo
    if (divAEliminar) {
        divAEliminar.remove();
    }
    var result = obtenerPrecio();
    var h5PrecioFinal = document.getElementById('precioActual');
    var contextPrecio = '$ ' + (result).toFixed(2);
    h5PrecioFinal.textContent = contextPrecio
}
// Iteración para obtención del total
