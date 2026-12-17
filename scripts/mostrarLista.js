function mostrarLista() {
    document.getElementById('lista').style.display = 'flex';
}
function ocultarLista() {
    document.getElementById('lista').style.display = 'none';
}
// Mostrar u ocultar según tipo de alimento
function mostrarHamburguesa() {
    var lista = document.getElementById('lista1');
    if (lista.style.display === 'none') {
        lista.style.display = 'block';
    } else {
        lista.style.display = 'none';
    }
}
function mostrarPasta() {
    var listaPasta = document.getElementById('lista2');
    if (listaPasta.style.display === 'none') {
        listaPasta.style.display = 'block';
    } else {
        listaPasta.style.display = 'none';
    }
}
function mostrarEntrada() {
    var listaEntrada = document.getElementById('lista3');
    if (listaEntrada.style.display === 'none') {
        listaEntrada.style.display = 'block';
    } else {
        listaEntrada.style.display = 'none';
    }
}
function mostrarBebida() {
    var listaEntrada = document.getElementById('lista4');
    if (listaEntrada.style.display === 'none') {
        listaEntrada.style.display = 'block';
    } else {
        listaEntrada.style.display = 'none';
    }
}
function mostrarDesayuno() {
    var listaDesayuno = document.getElementById('lista5');
    if (listaDesayuno.style.display === 'none') {
        listaDesayuno.style.display = 'block';
    } else {
        listaDesayuno.style.display = 'none';
    }
}
// Funciones de envio de alimento 
function enviarHamburguesa(id) {
    var idHamburguesa = 'hamburguesa' + id;
    document.getElementById(String(idHamburguesa)).style.display = 'block';
    setTimeout(function() {
        document.getElementById(String(idHamburguesa)).style.display = 'none';
    }, 1500);
    // Obtén el elemento 'lista'
    var lista = document.getElementById('lista');
    var tipoHamburguesa = document.getElementById(String('Alim1valor' + id)).textContent;
    var precioHamburguesa = document.getElementById(String('Alim1precio' + id)).textContent;
    var cantidad = document.getElementById(String('cantidad' + id)).value;

    // Busca un div existente con el mismo tipo de hamburguesa
    var idSelectH5 = ".productotipo1 h5#alim1Id"+id;
    var divExistente = document.querySelector(idSelectH5);

    while (divExistente) {
        var contextHamburguesa = tipoHamburguesa;
        if (divExistente.textContent === contextHamburguesa) {
            // Actualiza la cantidad y el precio en el div existente
            var cantidadExistente = document.getElementById(String('cantAlim1Id'+id));
            var precioExistente = document.getElementById(String('precAlim1Id'+id));
            var precioHamburguesaNum = parseFloat((precioHamburguesa).replace('$', ''))
            var suma = Number(cantidadExistente.textContent) + Number(cantidad);
            var resultado = String(suma);
            cantidadExistente.textContent = resultado;
            var precioActualizado = Number(precioHamburguesaNum)*Number(cantidadExistente.textContent)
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
    var precioNumerico = parseFloat(precioHamburguesa.replace('$', ''));
    var precioInicial = (precioNumerico*cantidad).toFixed(2);

    // Crea el nuevo div si no encontraste uno existente
    var nuevoDiv = `
        <div class='productotipo1' 
        style='
        display:flex; 
        flex-direction:row;
        justify-content: space-evenly;
        justify-content: space-around;
        align-items: center;
        justify-items: center;
        '>
            <h5 id='alim1Id${id}' style='width:60%'>${tipoHamburguesa}</h5>
            <h5 id='cantAlim1Id${id}'style='width:10%'>${cantidad}</h5>
            <h5 id='precAlim1Id${id}' class='precioTipo1' style='width:20%'>$ ${precioInicial}</h5>
            <button id='borrarAlim' onClick='eliminarDivProdTipo1(this)'>
                <img src='img/borrar.png' alt="borrar">
            </button>
        </div>
    `;
    // Inserta el nuevo div antes del botón y el div#precioTotal
    var divProductos = document.getElementById('productos');
    divProductos.insertAdjacentHTML('beforeend', nuevoDiv);

    obtenerPrecioOnLoad()
}
function enviarPasta(id) {
    var idPasta1 = 'pasta' + id;
    document.getElementById(String(idPasta1)).style.display = 'block';
    setTimeout(function() {
        document.getElementById(String(idPasta1)).style.display = 'none';
    }, 1500);

    // Obtén el elemento 'lista'
    var lista = document.getElementById('lista');
    var tipoPasta = document.getElementById(String('Alim2valor' + id)).textContent;
    var precioPasta = document.getElementById(String('Alim2precio' + id)).textContent;
    var cantidadPasta = document.getElementById(String('cantidadAlim2' + id)).value;

    // Busca un div existente con el mismo tipo de hamburguesa
    var idSelectH5 = ".productotipo2 h5#alim2Id"+id;
    var divExistente = document.querySelector(idSelectH5);
    while (divExistente) {
        var contextPasta = 'PASTA ' + tipoPasta;
        if (divExistente.textContent === contextPasta) {
            // Actualiza la cantidad y el precio en el div existente
            var cantidadExistente = document.getElementById(String('cantAlim2Id'+id));
            var precioExistente = document.getElementById(String('precAlim2Id'+id));
            var precioPastaNum = parseFloat((precioPasta).replace('$', ''))
            var suma = Number(cantidadExistente.textContent) + Number(cantidadPasta);
            var resultado = String(suma);
            cantidadExistente.textContent = resultado;
            var precioActualizado = Number(precioPastaNum)*Number(cantidadExistente.textContent)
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
    var precioNumerico = parseFloat(precioPasta.replace('$', ''));
    var precioInicial = (precioNumerico*cantidadPasta).toFixed(2);

    // Crea el nuevo div si no encontraste uno existente
    var nuevoDiv = `
        <div class='productotipo2' 
        style='
        display:flex; 
        flex-direction:row;
        justify-content: space-evenly;
        justify-content: space-around;
        align-items: center;
        justify-items: center;
        '>
            <h5 id='alim2Id${id}' style='width:60%'>PASTA ${tipoPasta}</h5>
            <h5 id='cantAlim2Id${id}'style='width:10%'>${cantidadPasta}</h5>
            <h5 id='precAlim2Id${id}' class='precioTipo2' style='width:20%'>$ ${precioInicial}</h5>
            <button id='borrarAlim' onClick='eliminarDivProdTipo2(this)'>
                <img src='img/borrar.png' alt="borrar">
            </button>
        </div>
    `;

    // Inserta el nuevo div antes del botón y el div#precioTotal
    var divProductos = document.getElementById('productos');
    divProductos.insertAdjacentHTML('beforeend', nuevoDiv);
    obtenerPrecioOnLoad()
}
function enviarPasta2(id) {
    var idPasta1 = 'pasta' + id;
    document.getElementById(String(idPasta1)).style.display = 'block';
    setTimeout(function() {
        document.getElementById(String(idPasta1)).style.display = 'none';
    }, 1500);

    // Obtén el elemento 'lista'
    var lista = document.getElementById('lista');
    var tipoPasta = document.getElementById(String('Alim2valor' + id)).textContent;
    var precioPasta = document.getElementById(String('Alim2precio' + id)).textContent;
    var cantidadPasta = document.getElementById(String('cantidadAlim2' + id)).value;
    var eleccion = document.getElementById('opcionAlim2' + id).selectedOptions[0].textContent;
    if (eleccion === 'CON POLLO') {
        var tipoEleccion = 1
    } else {
        var tipoEleccion = 2
    }
    // Busca un div existente con el mismo tipo de hamburguesa
    var idSelectH5 = ".productotipo2 h5#alim2Id"+id+".elec"+tipoEleccion;
    var divExistente = document.querySelector(idSelectH5);
    while (divExistente) {
        var contextPasta = 'PASTA ' + tipoPasta + ' ' + eleccion;
        if (divExistente.textContent === contextPasta) {
            // Actualiza la cantidad y el precio en el div existente
            var cantidadExistente = document.getElementById(String('cantAlim2Id'+id+tipoEleccion));
            var precioExistente = document.getElementById(String('precAlim2Id'+id+tipoEleccion));
            var precioPastaNum = parseFloat((precioPasta).replace('$', ''))
            var suma = Number(cantidadExistente.textContent) + Number(cantidadPasta);
            var resultado = String(suma);
            cantidadExistente.textContent = resultado;
            var precioActualizado = Number(precioPastaNum)*Number(cantidadExistente.textContent)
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
    var precioNumerico = parseFloat(precioPasta.replace('$', ''));
    var precioInicial = (precioNumerico*cantidadPasta).toFixed(2);

    // Crea el nuevo div si no encontraste uno existente
    var nuevoDiv = `
        <div class='productotipo2' 
        style='
        display:flex; 
        flex-direction:row;
        justify-content: space-evenly;
        justify-content: space-around;
        align-items: center;
        justify-items: center;
        '>
            <h5 id='alim2Id${id}' class='elec${tipoEleccion}' style='width:60%'>PASTA ${tipoPasta} ${eleccion}</h5>
            <h5 id='cantAlim2Id${id}${tipoEleccion}'style='width:10%'>${cantidadPasta}</h5>
            <h5 id='precAlim2Id${id}${tipoEleccion}' class='precioTipo2' style='width:20%'>$ ${precioInicial}</h5>
            <button id='borrarAlim' onClick='eliminarDivProdTipo2(this)'>
                <img src='img/borrar.png' alt="borrar">
            </button>
        </div>
    `;
    // Inserta el nuevo div antes del botón y el div#precioTotal
    var divProductos = document.getElementById('productos');
    divProductos.insertAdjacentHTML('beforeend', nuevoDiv);
    obtenerPrecioOnLoad()
}
function enviarEntrada3(id) {
    var idEntrada1 = 'entrada' + id;
    document.getElementById(String(idEntrada1)).style.display = 'block';
    setTimeout(function() {
        document.getElementById(String(idEntrada1)).style.display = 'none';
    }, 1500);

    // Obtén el elemento 'lista'
    var lista = document.getElementById('lista');
    var tipoEntrada = document.getElementById(String('Alim3valor' + id)).textContent;
    var precioEntrada = document.getElementById(String('Alim3precio' + id)).textContent;
    var cantidadEntrada = document.getElementById(String('cantidadAlim3' + id)).value;
    var eleccion = document.getElementById('opcionAlim3' + id).selectedOptions[0].textContent;
    switch (eleccion) {
        case "POLLO A LA PLANCHA":
            var tipoEleccion = 1;
            break;
        case "QUESOS":
            var tipoEleccion = 2;
            break;
        case "VEGETARIANO":
            var tipoEleccion = 3;
            break;
        case "CLÁSICO":
            var tipoEleccion = 4;
            break;
        case "CON PAPAS":
            var tipoEleccion = 5;
            break;
        case "CON QUESO":
            var tipoEleccion = 6;
            break;
        case "HAWAIANO":
            var tipoEleccion = 7;
            break;
        case "CHAMPIÑON CON QUESO":
            var tipoEleccion = 8;
            break;
        case "ARRACHERA":
            var tipoEleccion = 9;
            break;
    }
    // Busca un div existente con el mismo tipo de hamburguesa
    var idSelectH5 = ".productotipo3 h5#alim3Id"+id+".elec"+tipoEleccion;
    var divExistente = document.querySelector(idSelectH5);
    while (divExistente) {
        var contextEntrada =  tipoEntrada + ' ' + eleccion;
        if (divExistente.textContent === contextEntrada) {
            // Actualiza la cantidad y el precio en el div existente
            var cantidadExistente = document.getElementById(String('cantAlim3Id'+id+tipoEleccion));
            var precioExistente = document.getElementById(String('precAlim3Id'+id+tipoEleccion));
            var precioEntradaNum = parseFloat((precioEntrada).replace('$', ''))
            var suma = Number(cantidadExistente.textContent) + Number(cantidadEntrada);
            var resultado = String(suma);
            cantidadExistente.textContent = resultado;
            var precioActualizado = Number(precioEntradaNum)*Number(cantidadExistente.textContent)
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
    var precioNumerico = parseFloat(precioEntrada.replace('$', ''));
    var precioInicial = (precioNumerico*cantidadEntrada).toFixed(2);
    
    // Crea el nuevo div si no encontraste uno existente
    var nuevoDiv = `
        <div class='productotipo3' 
        style='
        display:flex; 
        flex-direction:row;
        justify-content: space-evenly;
        justify-content: space-around;
        align-items: center;
        justify-items: center;
        '>
            <h5 id='alim3Id${id}' class='elec${tipoEleccion}' style='width:60%'>${tipoEntrada} ${eleccion}</h5>
            <h5 id='cantAlim3Id${id}${tipoEleccion}'style='width:10%'>${cantidadEntrada}</h5>
            <h5 id='precAlim3Id${id}${tipoEleccion}' class='precioTipo3' style='width:20%'>$ ${precioInicial}</h5>
            <button id='borrarAlim' onClick='eliminarDivProdTipo3(this)'>
                <img src='img/borrar.png' alt="borrar">
            </button>            
        </div>
    `;

    // Inserta el nuevo div antes del botón y el div#precioTotal
    var divProductos = document.getElementById('productos');
    divProductos.insertAdjacentHTML('beforeend', nuevoDiv);
    obtenerPrecioOnLoad()
}
function enviarEntrada3tipo1(id) {
    var idEntrada2 = 'entrada' + id;
    document.getElementById(String(idEntrada2)).style.display = 'block';
    setTimeout(function() {
        document.getElementById(String(idEntrada2)).style.display = 'none';
    }, 1500);

    // Obtén el elemento 'lista'
    var lista = document.getElementById('lista');
    var tipoEntrada = document.getElementById(String('Alim3valor' + id)).textContent;
    var precioEntrada = document.getElementById(String('Alim3precio' + id)).textContent;
    var cantidadEntrada = document.getElementById(String('cantidadAlim3' + id)).value;

    // Busca un div existente con el mismo tipo de hamburguesa
    var idSelectH5 = ".productotipo3 h5#alim3Id"+id
    var divExistente = document.querySelector(idSelectH5);
    while (divExistente) {
        if (divExistente.textContent === tipoEntrada) {
            // Actualiza la cantidad y el precio en el div existente
            var cantidadExistente = document.getElementById(String('cantAlim3Id'+id));
            var precioExistente = document.getElementById(String('precAlim3Id'+id));
            var precioEntradaNum = parseFloat((precioEntrada).replace('$', ''))
            var suma = Number(cantidadExistente.textContent) + Number(cantidadEntrada);
            var resultado = String(suma);
            cantidadExistente.textContent = resultado;
            var precioActualizado = Number(precioEntradaNum)*Number(cantidadExistente.textContent)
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
    var precioNumerico = parseFloat(precioEntrada.replace('$', ''));
    var precioInicial = (precioNumerico*cantidadEntrada).toFixed(2);

    // Crea el nuevo div si no encontraste uno existente
    var nuevoDiv = `
        <div class='productotipo3' 
        style='
        display:flex; 
        flex-direction:row;
        justify-content: space-evenly;
        justify-content: space-around;
        align-items: center;
        justify-items: center;        
        '>
            <h5 id='alim3Id${id}' style='width:60%'>${tipoEntrada}</h5>
            <h5 id='cantAlim3Id${id}'style='width:10%'>${cantidadEntrada}</h5>
            <h5 id='precAlim3Id${id}' class='precioTipo3' style='width:20%'>$ ${precioInicial}</h5>
            <button id='borrarAlim' onClick='eliminarDivProdTipo3(this)'>
                <img src='img/borrar.png' alt="borrar">
            </button>            
        </div>
    `;
    // Inserta el nuevo div antes del botón y el div#precioTotal
    var divProductos = document.getElementById('productos');
    divProductos.insertAdjacentHTML('beforeend', nuevoDiv);
    obtenerPrecioOnLoad()
}
function enviarEntrada3Tipo3(id) {
    var idEntrada = 'entrada' + id;
    document.getElementById(String(idEntrada)).style.display = 'block';
    setTimeout(function() {
        document.getElementById(String(idEntrada)).style.display = 'none';
    }, 1500);

    // Obtén el elemento 'lista'
    var lista = document.getElementById('lista');
    var tipoEntrada = document.getElementById(String('Alim3valor' + id)).textContent;
    var precioEntrada = document.getElementById(String('Alim3precio' + id)).textContent;
    var cantidadEntrada = document.getElementById(String('cantidadAlim3' + id)).value;

    // Busca un div existente con el mismo tipo de hamburguesa
    var idSelectH5 = ".productotipo3 h5#alim3Id"+id
    var divExistente = document.querySelector(idSelectH5);
    while (divExistente) {
        if (divExistente.textContent === tipoEntrada) {
            // Actualiza la cantidad y el precio en el div existente
            var cantidadExistente = document.getElementById(String('cantId'+id));
            var precioExistente = document.getElementById(String('precId'+id));
            var precioEntradaNum = parseFloat((precioEntrada).replace('$', ''))
            var suma = Number(cantidadExistente.textContent) + Number(cantidadEntrada);
            var resultado = String(suma);
            cantidadExistente.textContent = resultado;
            var precioActualizado = Number(precioEntradaNum)*Number(cantidadExistente.textContent)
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
    var precioNumerico = parseFloat(precioEntrada.replace('$', ''));
    var precioInicial = (precioNumerico*cantidadEntrada).toFixed(2);
    
    // Crea el nuevo div si no encontraste uno existente
    var nuevoDiv = `
        <div class='productotipo3' 
        style='
        display:flex; 
        flex-direction:row;
        justify-content: space-evenly;
        justify-content: space-around;
        align-items: center;
        justify-items: center;        
        '>
            <h5 id='alimId${id}' style='width:60%'>${tipoEntrada}</h5>
            <h5 id='cantId${id}'style='width:10%'>${cantidadEntrada}</h5>
            <h5 id='precId${id}' class='precioTipo3' style='width:20%'>$ ${precioInicial}</h5>
            <button id='borrarAlim' onClick='eliminarDivProdTipo3(this)'>
                <img src='img/borrar.png' alt="borrar">
            </button>            
        </div>
    `;
    // Inserta el nuevo div antes del botón y el div#precioTotal
    var divProductos = document.getElementById('productos');
    divProductos.insertAdjacentHTML('beforeend', nuevoDiv);
    obtenerPrecioOnLoad()
}
function enviarDesayuno1(id) {
    var idDesayuno = 'desayunos' + id;
    document.getElementById(String(idDesayuno)).style.display = 'block';
    setTimeout(function() {
        document.getElementById(String(idDesayuno)).style.display = 'none';
    }, 1500);

    // Obtén el elemento 'lista'
    var lista = document.getElementById('lista');
    var tipo = document.getElementById(String('Alim5valor' + id)).textContent;
    var precio = document.getElementById(String('Alim5precio' + id)).textContent;
    var cantidad = document.getElementById(String('cantidadAlim5' + id)).value;

    // Busca un div existente con el mismo tipo de hamburguesa
    var idSelectH5 = ".productotipo5 h5#alim5Id"+id
    var divExistente = document.querySelector(idSelectH5);
    while (divExistente) {
        if (divExistente.textContent === tipo) {
            // Actualiza la cantidad y el precio en el div existente
            var cantidadExistente = document.getElementById(String('cantAlim5Id'+id));
            var precioExistente = document.getElementById(String('precAlim5Id'+id));
            var precioNum = parseFloat((precio).replace('$', ''))
            var suma = Number(cantidadExistente.textContent) + Number(cantidad);
            var resultado = String(suma);
            cantidadExistente.textContent = resultado;
            var precioActualizado = Number(precioNum)*Number(cantidadExistente.textContent)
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
        <div class='productotipo5' 
        style='
        display:flex; 
        flex-direction:row;
        justify-content: space-evenly;
        justify-content: space-around;
        align-items: center;
        justify-items: center;
        '>
            <h5 id='alim5Id${id}' style='width:60%'>${tipo}</h5>
            <h5 id='cantAlim5Id${id}'style='width:10%'>${cantidad}</h5>
            <h5 id='precAlim5Id${id}' class='precioTipo5' style='width:20%'>$ ${precioInicial}</h5>
            <button id='borrarAlim' onClick='eliminarDivProdTipo5(this)'>
                <img src='img/borrar.png' alt="borrar">
            </button>            
        </div>
    `;
    // Inserta el nuevo div antes del botón y el div#precioTotal
    var divProductos = document.getElementById('productos');
    divProductos.insertAdjacentHTML('beforeend', nuevoDiv);
    obtenerPrecioOnLoad()
}
function enviarDesayuno2(id) {
    var idDesayuno = 'desayunos' + id;
    document.getElementById(String(idDesayuno)).style.display = 'block';
    setTimeout(function() {
        document.getElementById(String(idDesayuno)).style.display = 'none';
    }, 1500);

    // Obtén el elemento 'lista'
    var lista = document.getElementById('lista');
    var tipo = document.getElementById(String('Alim5valor' + id)).textContent;
    var precio = document.getElementById(String('Alim5precio' + id)).textContent;
    var cantidad = document.getElementById(String('cantidadAlim5' + id)).value;
    var eleccion = document.getElementById('opcionAlim5' + id).selectedOptions[0].textContent;
    switch (eleccion) {
        case "LECHERA":
            var tipoEleccion = 1;  
            break;
        case "NUTELLA":
            var tipoEleccion = 2;
            break;
        case "CAJETA":
            var tipoEleccion = 3;
            break;
        case "MIEL":
            var tipoEleccion = 4;
            break;
        case "CHOCOMILK":
            var tipoEleccion = 5;
            break;
        case "PLATANO":
            var tipoEleccion = 6;
            break;
        case "VAINILLA":
            var tipoEleccion = 7;
            break;
        case "AVENA":
            var tipoEleccion = 8;
            break;
        case "GRANOLA":
            var tipoEleccion = 9;
            break;
        case "FRESA":
            var tipoEleccion = 10;
            break;
        case "CON POLLO":
            var tipoEleccion = 11;
            break;
        case "CON HUEVO":
            var tipoEleccion = 12;
            break;
        case "CON ARRACHERA":
            var tipoEleccion = 13;
            break;
        case "A LA MEXICANA":
            var tipoEleccion = 14;
            break;
        case "CON JAMON":
            var tipoEleccion = 15;
            break;
        case "CON LONGANIZA":
            var tipoEleccion = 16;
            break;
        case "CON SALCHICHA":
            var tipoEleccion = 17;
            break;
        case "RANCHEROS":
            var tipoEleccion = 18;
            break;
        case "ESTRELLADOS":
            var tipoEleccion = 19;
            break;
        case "ESPINACAS":
            var tipoEleccion = 20;
            break;
        case "CHAMPIÑONES":
            var tipoEleccion = 21;
            break;
        case "JAMÓN":
            var tipoEleccion = 22;
            break;
        case "CHISTORRA":
            var tipoEleccion = 23;
            break;
        case "VEGETALES":
            var tipoEleccion = 24;
            break; 
    }
    // Busca un div existente con el mismo tipo de hamburguesa
    var idSelectH5 = ".productotipo5 h5#alim5Id"+id+".elec"+tipoEleccion;
    var divExistente = document.querySelector(idSelectH5);
    if (tipoEleccion>0 && tipoEleccion<5){
        while (divExistente) {
            var context = 'HOT CAKES TOPPING DE ' + eleccion;
            if (divExistente.textContent === context) {
                // Actualiza la cantidad y el precio en el div existente
                var cantidadExistente = document.getElementById(String('cantAlim5Id'+id+tipoEleccion));
                var precioExistente = document.getElementById(String('precAlim5Id'+id+tipoEleccion));
                var precioNum = parseFloat((precio).replace('$', ''))
                var suma = Number(cantidadExistente.textContent) + Number(cantidad);
                var resultado = String(suma);
                cantidadExistente.textContent = resultado;
                var precioActualizado = Number(precioNum)*Number(cantidadExistente.textContent)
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
            <div class='productotipo5' 
            style='
            display:flex; 
            flex-direction:row;
            justify-content: space-evenly;
            justify-content: space-around;
            align-items: center;
            justify-items: center;
            '>
                <h5 id='alim5Id${id}' class='elec${tipoEleccion}' style='width:60%'>HOT CAKES TOPPING DE ${eleccion}</h5>
                <h5 id='cantAlim5Id${id}${tipoEleccion}'style='width:10%'>${cantidad}</h5>
                <h5 id='precAlim5Id${id}${tipoEleccion}' class='precioTipo5' style='width:20%'>$ ${precioInicial}</h5>
                <button id='borrarAlim' onClick='eliminarDivProdTipo5(this)'>
                    <img src='img/borrar.png' alt="borrar">
                </button>
            </div>
        `;
    } else if (tipoEleccion>4 && tipoEleccion<11) {
        while (divExistente) {
            var context = 'LICUADO DE ' + eleccion;
            if (divExistente.textContent === context) {
                // Actualiza la cantidad y el precio en el div existente
                var cantidadExistente = document.getElementById(String('cantAlim5Id'+id+tipoEleccion));
                var precioExistente = document.getElementById(String('precAlim5Id'+id+tipoEleccion));
                var precioNum = parseFloat((precio).replace('$', ''))
                var suma = Number(cantidadExistente.textContent) + Number(cantidad);
                var resultado = String(suma);
                cantidadExistente.textContent = resultado;
                var precioActualizado = Number(precioNum)*Number(cantidadExistente.textContent)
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
            <div class='productotipo5' 
            style='
            display:flex; 
            flex-direction:row;
            justify-content: space-evenly;
            justify-content: space-around;
            '>
                <h5 id='alim5Id${id}' class='elec${tipoEleccion}' style='width:60%'>LICUADO DE ${eleccion}</h5>
                <h5 id='cantAlim5Id${id}${tipoEleccion}'style='width:10%'>${cantidad}</h5>
                <h5 id='precAlim5Id${id}${tipoEleccion}' class='precioTipo5' style='width:20%'>$ ${precioInicial}</h5>
                <button id='borrarAlim' onClick='eliminarDivProdTipo5(this)'>
                    <img src='img/borrar.png' alt="borrar">
                </button>                
            </div>
        `;
    } else if (tipoEleccion>10 && tipoEleccion<14) {
        while (divExistente) {
            var context = 'CHILAQUILES ' + eleccion;
            if (divExistente.textContent === context) {
                // Actualiza la cantidad y el precio en el div existente
                var cantidadExistente = document.getElementById(String('cantAlim5Id'+id+tipoEleccion));
                var precioExistente = document.getElementById(String('precAlim5Id'+id+tipoEleccion));
                var precioNum = parseFloat((precio).replace('$', ''))
                var suma = Number(cantidadExistente.textContent) + Number(cantidad);
                var resultado = String(suma);
                cantidadExistente.textContent = resultado;
                var precioActualizado = Number(precioNum)*Number(cantidadExistente.textContent)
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
            <div class='productotipo5' 
            style='
            display:flex; 
            flex-direction:row;
            justify-content: space-evenly;
            justify-content: space-around;
            align-items: center;
            justify-items: center;
            '>
                <h5 id='alim5Id${id}' class='elec${tipoEleccion}' style='width:60%'>CHILAQUILES ${eleccion}</h5>
                <h5 id='cantAlim5Id${id}${tipoEleccion}'style='width:10%'>${cantidad}</h5>
                <h5 id='precAlim5Id${id}${tipoEleccion}' class='precioTipo5' style='width:20%'>$ ${precioInicial}</h5>
                <button id='borrarAlim' onClick='eliminarDivProdTipo5(this)'>
                    <img src='img/borrar.png' alt="borrar">
                </button>                
            </div>
        `;
        } else if (tipoEleccion>13 && tipoEleccion<20) {
        while (divExistente) {
            var context = 'HUEVOS AL GUSTO ' + eleccion;
            if (divExistente.textContent === context) {
                // Actualiza la cantidad y el precio en el div existente
                var cantidadExistente = document.getElementById(String('cantAlim5Id'+id+tipoEleccion));
                var precioExistente = document.getElementById(String('precAlim5Id'+id+tipoEleccion));
                var precioNum = parseFloat((precio).replace('$', ''))
                var suma = Number(cantidadExistente.textContent) + Number(cantidad);
                var resultado = String(suma);
                cantidadExistente.textContent = resultado;
                var precioActualizado = Number(precioNum)*Number(cantidadExistente.textContent)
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
            <div class='productotipo5' 
            style='
            display:flex; 
            flex-direction:row;
            justify-content: space-evenly;
            justify-content: space-around;
            align-items: center;
            justify-items: center;            
            '>
                <h5 id='alim5Id${id}' class='elec${tipoEleccion}' style='width:60%'>HUEVOS AL GUSTO ${eleccion}</h5>
                <h5 id='cantAlim5Id${id}${tipoEleccion}'style='width:10%'>${cantidad}</h5>
                <h5 id='precAlim5Id${id}${tipoEleccion}' class='precioTipo5' style='width:20%'>$ ${precioInicial}</h5>
                <button id='borrarAlim' onClick='eliminarDivProdTipo5(this)'>
                    <img src='img/borrar.png' alt="borrar">
                </button>
            </div>
        `;
    } else if (tipoEleccion>19 && tipoEleccion<25) {
        while (divExistente) {
            var context = 'OMELETTE DE ' + eleccion;
            if (divExistente.textContent === context) {
                // Actualiza la cantidad y el precio en el div existente
                var cantidadExistente = document.getElementById(String('cantAlim5Id'+id+tipoEleccion));
                var precioExistente = document.getElementById(String('precAlim5Id'+id+tipoEleccion));
                var precioNum = parseFloat((precio).replace('$', ''))
                var suma = Number(cantidadExistente.textContent) + Number(cantidad);
                var resultado = String(suma);
                cantidadExistente.textContent = resultado;
                var precioActualizado = Number(precioNum)*Number(cantidadExistente.textContent)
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
            <div class='productotipo5' 
            style='
            display:flex; 
            flex-direction:row;
            justify-content: space-evenly;
            justify-content: space-around;
            align-items: center;
            justify-items: center;
            '>
                <h5 id='alim5Id${id}' class='elec${tipoEleccion}' style='width:60%'>OMELETTE DE ${eleccion}</h5>
                <h5 id='cantAlim5Id${id}${tipoEleccion}'style='width:10%'>${cantidad}</h5>
                <h5 id='precAlim5Id${id}${tipoEleccion}' class='precioTipo5' style='width:20%'>$ ${precioInicial}</h5>
                <button id='borrarAlim' onClick='eliminarDivProdTipo2(this)'>
                    <img src='img/borrar.png' alt="borrar">
                </button>
            </div>
        `;
    }
    // Inserta el nuevo div antes del botón y el div#precioTotal
    var divProductos = document.getElementById('productos');
    divProductos.insertAdjacentHTML('beforeend', nuevoDiv);
    obtenerPrecioOnLoad()
}
// Funciones de actualización de precio
function actualizarPrecio(id) {
    const selectTipo = document.getElementById('opcionAlim2' + id);
    const h5Precio = document.getElementById('Alim2precio' + id);
    const nuevoPrecio = selectTipo.value;
    h5Precio.textContent = '$' + nuevoPrecio;
}
function actualizarPrecioAlim3(id) {
    const selectTipoEntrada = document.getElementById('opcionAlim3' + id);
    const h5PrecioEntrada = document.getElementById('Alim3precio' + id);
    const nuevoPrecioEntrada = selectTipoEntrada.value;
    h5PrecioEntrada.textContent = '$' + nuevoPrecioEntrada;
}
function actualizarPrecioAlim5(id) {
    const selectTipoBebida = document.getElementById('opcionAlim5' + id);
    const h5PrecioBebida = document.getElementById('Alim5precio' + id);
    const nuevoPrecioBebida = selectTipoBebida.value;
    h5PrecioBebida.textContent = '$ ' + nuevoPrecioBebida;
}
// Función para eliminar un div al hacer clic en el botón
function eliminarDivProdTipo1(boton) {
    // Encuentra el div padre del botón (el div que deseas eliminar)
    const divAEliminar = boton.closest('.productotipo1');

    // Si se encontró el div, elimínalo
    if (divAEliminar) {
        divAEliminar.remove();
    }
    obtenerPrecioOnLoad()
}
function eliminarDivProdTipo2(boton) {
    // Encuentra el div padre del botón (el div que deseas eliminar)
    const divAEliminar = boton.closest('.productotipo2');

    // Si se encontró el div, elimínalo
    if (divAEliminar) {
        divAEliminar.remove();
    }
    obtenerPrecioOnLoad()
}
function eliminarDivProdTipo3(boton) {
    // Encuentra el div padre del botón (el div que deseas eliminar)
    const divAEliminar = boton.closest('.productotipo3');

    // Si se encontró el div, elimínalo
    if (divAEliminar) {
        divAEliminar.remove();
    }
    obtenerPrecioOnLoad()
}
function eliminarDivProdTipo5(boton) {
    // Encuentra el div padre del botón (el div que deseas eliminar)
    const divAEliminar = boton.closest('.productotipo5');

    // Si se encontró el div, elimínalo
    if (divAEliminar) {
        divAEliminar.remove();
    }
    obtenerPrecioOnLoad()
}

// Iteración para obtención del total

function obtenerPrecio() {
    let resultado1 = 0;
    let elementos1 = document.getElementsByClassName('precioTipo1');
    
    for(let i = 0; i < elementos1.length; i++) {
        let valor = elementos1[i].textContent.replace('$ ', '');
        resultado1 += parseFloat(valor);
    }

    let resultado2 = 0;
    let elementos2 = document.getElementsByClassName('precioTipo2');
    
    for(let i = 0; i < elementos2.length; i++) {
        let valor = elementos2[i].textContent.replace('$ ', '');
        resultado2 += parseFloat(valor);
    }

    let resultado3 = 0;
    let elementos3 = document.getElementsByClassName('precioTipo3');
    
    for(let i = 0; i < elementos3.length; i++) {
        let valor = elementos3[i].textContent.replace('$ ', '');
        resultado3 += parseFloat(valor);
    }

    let resultado4 = 0;
    let elementos4 = document.getElementsByClassName('precioTipo4');
    
    for(let i = 0; i < elementos4.length; i++) {
        let valor = elementos4[i].textContent.replace('$ ', '');
        resultado4 += parseFloat(valor);
    }

    let resultado5 = 0;
    let elementos5 = document.getElementsByClassName('precioTipo5');
    
    for(let i = 0; i < elementos5.length; i++) {
        let valor = elementos5[i].textContent.replace('$ ', '');
        resultado5 += parseFloat(valor);
    }
    let resultadoFinal = resultado1 + resultado2 + resultado3 + resultado4 + resultado5
    return resultadoFinal;
}
function obtenerPrecioOnLoad(){
    var result = obtenerPrecio();
    var h5PrecioFinal = document.getElementById('precioActual');
    var contextPrecio = '$ ' + (result).toFixed(2);
    h5PrecioFinal.textContent = contextPrecio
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
    // Aquí puedes asignar los arrays a los campos del formulario
    localStorage.setItem('info',JSON.stringify({alimentos, cantidades, precios}));
    localStorage.setItem('precio',total);
    localStorage.setItem('infoDiv',infoDivProductos);
}
function obtenerPrecioRe(){
    var result = obtenerPrecio();
    var h5PrecioFinal = document.getElementById('precioActual');
    var contextPrecio = '$ ' + (result).toFixed(2);
    h5PrecioFinal.textContent = contextPrecio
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
    // Aquí puedes asignar los arrays a los campos del formulario
    localStorage.setItem('info',JSON.stringify({alimentos, cantidades, precios}));
    localStorage.setItem('precio',total);
    localStorage.setItem('infoDiv',infoDivProductos);
}