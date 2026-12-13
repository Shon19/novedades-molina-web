# Novedades Molina · Sitio web

Sitio web para **Novedades Molina**, mi negocio familiar en Zacapoaxtla, Puebla (papelería, electrónica, perfumería, joyería y reparación de equipo de cómputo).

> **Estado:** en desarrollo / fase de pruebas. Proyecto de la carrera de Ingeniería Informática (ITSZ).
>
> **Sitio en línea:** https://novedadesmolina.infinityfreeapp.com

**Tecnologías:** HTML5 · CSS3 · Bootstrap 5 · JavaScript · PHP (PDO) · MySQL · XML / XSD

## Capturas

**Inicio — catálogo de productos**

![Inicio](docs/capturas/inicio_productos.png)

| Acerca de | Contacto |
|---|---|
| ![Acerca de](docs/capturas/acerca_de.png) | ![Contacto](docs/capturas/contacto.png) |

**Simulador de compra** (calcula el total según cantidad, precio y tipo de cliente)

![Simulador](docs/capturas/productos_simulador.png)

## Funcionalidades

- Páginas responsivas con Bootstrap 5: inicio con catálogo, acerca de, contacto y productos.
- Formulario de contacto que envía los mensajes por correo (FormSubmit).
- Simulador de compra en JavaScript con descuentos por tipo de cliente.
- CRUD de usuarios con PHP + PDO + MySQL: `insertar.php`, `leer.php`, `editar.php`, `actualizar.php`, `eliminar.php`, `vaciar.php`.
- Archivos XML (productos, pedidos, categorías, mensajes, usuarios) validados con esquemas XSD (carpeta `XML/`).
- Aviso legal y política de privacidad.

## Cómo ejecutarlo en local

1. Copia la carpeta en `htdocs` de XAMPP.
2. Crea la base de datos con `electronica.sql` en phpMyAdmin.
3. En `conexion.php` ajusta el puerto, usuario y contraseña de tu MySQL local.
4. En `contacto.php` y `simulador.php` cambia `TU_CORREO@ejemplo.com` por el correo que recibirá los mensajes.
5. Abre `http://localhost/novedades-molina-web/principal.html`.

## Estructura

```
principal.html       Página de inicio (catálogo)
index.html           Acerca de (página personal)
contacto.php         Formulario de contacto
simulador.php        Simulador de compra
formulario.html      Alta de usuarios (CRUD)
*.php                Operaciones CRUD con PDO
*.xml / XML/*.xsd    Datos en XML y sus esquemas de validación
estilo/              Hojas de estilo
imagenes/            Imágenes del sitio
```

> Nota: el video de productos (`videos/`) no se incluye en el repositorio por su tamaño.

## Autor

**Héctor Ramiro Molina** · Ingeniería Informática, ITSZ · [github.com/Shon19](https://github.com/Shon19)
