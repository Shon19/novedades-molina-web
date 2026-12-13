<!doctype html>
<html lang="en">
  <head>
    <meta charset="utf-8">
    <meta name="viewport" content="width=device-width, initial-scale=1">
    <link rel="stylesheet" href="estilo/estiloPrincipal.css">
    <title>Simulador</title>
    <link href="https://cdn.jsdelivr.net/npm/bootstrap@5.3.8/dist/css/bootstrap.min.css" rel="stylesheet" integrity="sha384-sRIl4kxILFvY47J16cr9ZwB07vP4J8+LH7qKQnuqkuIAvNWLzeN8tE5YBujZqJLB" crossorigin="anonymous">
  </head>
  <body>
<script>
  function calcular(){
    let cantidad;
    let precio;
    let producto;
    let descuento=0;
    let total;
    let subtotal;
    let tipoCliente;
    let envio;
    let descuentoAdicional=0;
    let totalFinal;
    // let cantidad,precio,producto,descuento,total,subtotal.
    alert("Simulador de compra");
    producto=document.getElementById("producto").value//prompt("Ingresar el nombre del producto");
    cantidad=document.getElementById("cantidad").value;//Number(prompt("Ingresar cantidad"));
    precio=document.getElementById("precio").value;//Number(prompt("Ingresar el precio"));
    tipoCliente=document.getElementById("tipo").value;

    switch (producto) {
      case "Audífonos":
        descuento = 0.03;
        break;
      case "Control Xbox Elite Series 2":
        descuento = 0.04;
        break;
      case "Volante Logitech G920":
        descuento = 0.05;
        break;
      default:
    
    }

    subtotal=cantidad*precio;
    descuento=subtotal*descuento;
    total=subtotal-descuento;

    if (total>10000){
      alert("Ganaste un cupón de descuento adicional para tu próxima compra");
    } else {
      alert("Siga participando para su próximo descuento");
    }

    if(tipoCliente=="normal"){
      descuentoAdicional=0;
    }
    if(tipoCliente=="frecuente"){
      descuentoAdicional=.05*total;
    }
    totalFinal=total-descuentoAdicional;
    if(totalFinal>5000){envio=0;}
    else{envio=150;}
    totalFinal=totalFinal+envio;
    alert("Subtotal $"+subtotal+
    "\nDescuento $"+descuento+
    "\nTotal $"+total+
    "\nDescuento adicional $"+descuentoAdicional+
    "\nEnvio $"+envio+
    "\nTotal final $"+totalFinal);

    }// F in de la funcion GG 
</script>

    <header>

       <nav class="navbar bg-body-tertiary">
            <div class="container-fluid">
             <img src="imagenes/logo1.jpg" alt="Logo" width="40" height="40" class="d-inline-block align-text-top">

                 <a class="navbar-brand" href="principal.html">Inicio</a>
                     <a class="navbar-brand" href="#">Ubicacion</a>
                         <a class="navbar-brand" href="#">Contacto</a>
                             <a class="navbar-brand" href="#">Productos</a>
                                <a class="navbar-brand" href="index.html">Acerca de</a>
                         
  </div>
</nav> 

    </header>
<form action="https://formsubmit.co/TU_CORREO@ejemplo.com" method="POST" class="row g-3 needs-validation" novalidate>      
  <div class="col-md-4">
    <label for="producto" class="form-label">Producto</label>
    <input type="text" class="form-control" id="producto" name="producto" required>
    <div class="valid-feedback">
      Looks good!
    </div>
  </div>
  <div class="col-md-4">
    <label for="cantidad" class="form-label">Cantidad</label>
    <input type="number" class="form-control" id="cantidad" name="cantidad" required>
    <div class="valid-feedback">
      Looks good!
    </div>
  </div>


<div class="col-md-4">
    <label for="precio" class="form-label">Precio</label>
    <input type="number" step="0.01" class="form-control" id="precio" name="precio" required>
    <div class="valid-feedback">
      Looks good!
    </div>
  </div>

    <div class="col-md-4">
    <label for="tipo" class="form-label">Tipo de cliente</label>
    <select class="form-select" id="tipo" name="tipo" required>
      <option value="normal">Normal</option>
      <option value="frecuente">Frecuente</option>
    </select>
    <div class="valid-feedback">
      Looks good!
    </div>
  </div>

  <div class="col-12">
    <button class="btn btn-primary" type="submit" onclick="calcular();">Calcular</button>
  </div>
</div>
</form>


    <footer>
  <div class="row justify-content-center">
    <div class="col-md-4">Sitio desarrollado por Hector Ramiro Molina 2026</div>  
    <div class="col-md-4">
      <p><a href="Docs/avisoLegal.pdf">Aviso Legal</a></p>
      <p><a href="Docs/politicaPrivacidad.pdf">Política de Privacidad</a></p>
    </div> 

    <div class="col-md-4">
      <img id="logo" src="imagenes/logo1.jpg" alt="logo" class="rounded-circle">
    </div>
  </div>
  
</footer>
    <script src="https://cdn.jsdelivr.net/npm/bootstrap@5.3.8/dist/js/bootstrap.bundle.min.js" integrity="sha384-FKyoEForCGlyvwx9Hj09JcYn3nv7wiPVlz7YYwJrWVcXK/BmnVDxM+D2scQbITxI" crossorigin="anonymous"></script>
  </body>
</html>