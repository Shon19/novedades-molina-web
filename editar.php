<?php
include 'conexion.php';

$id = $_GET['id']; // Recibimos el ID desde la URL

$sql = "SELECT * FROM usuario WHERE noUsuario = :id";
$stmt = $conexion->prepare($sql);
$stmt->bindParam(':id', $id);
$stmt->execute();

// FETCH (sin "All") porque solo buscamos a una persona
$usuario = $stmt->fetch(PDO::FETCH_ASSOC);
?>
<!doctype html>
<html lang="en">
  <head>
    <meta charset="utf-8">
    <meta name="viewport" content="width=device-width, initial-scale=1">
    <link rel="stylesheet" href="estilo/estiloPrincipal.css">
    <title>Editar usuario</title>
    <link href="https://cdn.jsdelivr.net/npm/bootstrap@5.3.8/dist/css/bootstrap.min.css" rel="stylesheet" integrity="sha384-sRIl4kxILFvY47J16cr9ZwB07vP4J8+LH7qKQnuqkuIAvNWLzeN8tE5YBujZqJLB" crossorigin="anonymous">
  </head>
  <body>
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

<!-- Formulario pre-llenado -->
<form action="actualizar.php" method="POST">
    <input type="hidden" name="id" value="<?php echo $usuario['noUsuario']; ?>">

    <label>Nombre:</label>
    <input type="text" name="nombre" value="<?php echo $usuario['nombre']; ?>">

    <button type="submit">Actualizar</button>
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