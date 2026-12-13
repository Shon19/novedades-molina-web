<?php
include 'conexion.php';

// 1 Preparar la consulta de selección
$sql = "SELECT * FROM usuario";
$stmt = $conexion->prepare($sql);

// 2 Ejecutar
$stmt->execute();

// 3 Obtener todos los resultados
$usuarios = $stmt->fetchAll(PDO::FETCH_ASSOC);
?>
<!doctype html>
<html lang="en">
  <head>
    <meta charset="utf-8">
    <meta name="viewport" content="width=device-width, initial-scale=1">
    <link rel="stylesheet" href="estilo/estiloPrincipal.css">
    <title>Usuarios Registrados</title>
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

<main class="container my-4">
  <h2>Usuarios Registrados</h2>

  <table class="table table-striped table-bordered">
    <thead class="table-dark">
      <tr>
        <th>ID</th> <th>Nombre Completo</th> <th>Correo</th> <th>País</th> <th>Acciones</th>
      </tr>
    </thead>
    <tbody>
      <?php foreach ($usuarios as $user) { ?>
      <tr>
        <td><?php echo $user['noUsuario']; ?></td>
        <td><?php echo $user['nombre'] . ' ' . $user['apellidoP'] . ' ' . $user['apellidoM']; ?></td>
        <td><?php echo $user['correo']; ?></td>
        <td><?php echo $user['pais']; ?></td>
        <td>
          <!-- Enlaces para Editar y Eliminar -->
          <a href="editar.php?id=<?php echo $user['noUsuario']; ?>">Editar</a> |
          <a href="eliminar.php?id=<?php echo $user['noUsuario']; ?>" onclick="return confirm('¿Seguro que deseas eliminar este usuario?');">Eliminar</a>
        </td>
      </tr>
      <?php } ?>
    </tbody>
  </table>
</main>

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