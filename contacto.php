<!doctype html>
<html lang="es">
  <head>
    <meta charset="utf-8">
    <meta name="viewport" content="width=device-width, initial-scale=1">
    <link rel="stylesheet" href="estilo/estiloPrincipal.css">
    <title>Contacto</title>
    <link href="https://cdn.jsdelivr.net/npm/bootstrap@5.3.8/dist/css/bootstrap.min.css" rel="stylesheet" integrity="sha384-sRIl4kxILFvY47J16cr9ZwB07vP4J8+LH7qKQnuqkuIAvNWLzeN8tE5YBujZqJLB" crossorigin="anonymous">
  </head>
  <body>

    <header>

       <nav class="navbar bg-body-tertiary">
            <div class="container-fluid">
             <img src="imagenes/logo1.jpg" alt="Logo" width="40" height="40" class="d-inline-block align-text-top">

                 <a class="navbar-brand" href="principal.html">Inicio</a>
                     <a class="navbar-brand" href="#">Ubicacion</a>
                         <a class="navbar-brand" href="contacto.php">Contacto</a>
                             <a class="navbar-brand" href="simulador.php">Productos</a>
                                <a class="navbar-brand" href="index.html">Acerca de</a>

  </div>
</nav>

    </header>

    <main class="container my-4">
      <h2>Contacto</h2>

<form action="https://formsubmit.co/TU_CORREO@ejemplo.com" method="POST" class="row g-3">
  <input type="hidden" name="_subject" value="Nuevo mensaje desde la p&aacute;gina de contacto">

  <div class="col-md-6">
    <label for="nombre" class="form-label">Nombre</label>
    <input type="text" class="form-control" id="nombre" name="nombre" required>
  </div>

  <div class="col-md-6">
    <label for="pais" class="form-label">Pa&iacute;s</label>
    <select class="form-select" id="pais" name="pais" required>
      <option value="">Selecciona tu pa&iacute;s</option>
      <option value="M&eacute;xico">M&eacute;xico</option>
      <option value="Guatemala">Guatemala</option>
      <option value="Colombia">Colombia</option>
      <option value="Argentina">Argentina</option>
      <option value="Espa&ntilde;a">Espa&ntilde;a</option>
      <option value="Estados Unidos">Estados Unidos</option>
      <option value="Otro">Otro</option>
    </select>
  </div>

  <div class="col-md-12">
    <label for="mail" class="form-label">Correo electr&oacute;nico</label>
    <input type="email" class="form-control" id="mail" name="mail" placeholder="nombre@ejemplo.com" required>
  </div>

  <div class="col-md-12">
    <label for="mensaje" class="form-label">Mensaje</label>
    <textarea class="form-control" id="mensaje" name="mensaje" rows="5" required></textarea>
  </div>

  <div class="col-12">
    <button class="btn btn-primary" type="submit" id="enviar">Enviar</button>
  </div>
</form>
    </main>

    <footer>
  <div class="row justify-content-center">
    <div class="col-md-4">Sitio desarrollado por Hector Ramiro Molina 2026</div>
    <div class="col-md-4">
      <p><a href="Docs/avisoLegal.pdf">Aviso Legal</a></p>
      <p><a href="Docs/politicaPrivacidad.pdf">Pol&iacute;tica de Privacidad</a></p>
    </div>

    <div class="col-md-4">
      <img id="logo" src="imagenes/logo1.jpg" alt="logo" class="rounded-circle">
    </div>
  </div>

</footer>
    <script src="https://cdn.jsdelivr.net/npm/bootstrap@5.3.8/dist/js/bootstrap.bundle.min.js" integrity="sha384-FKyoEForCGlyvwx9Hj09JcYn3nv7wiPVlz7YYwJrWVcXK/BmnVDxM+D2scQbITxI" crossorigin="anonymous"></script>
  </body>
</html>
