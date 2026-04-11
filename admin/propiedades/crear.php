<?php
// Base de datos y conexión
require '../../includes/app.php';
// require '../../includes/funciones.php';

use App\Propiedad;
use Intervention\Image\Drivers\Gd\Driver;
use Intervention\Image\ImageManager as Image;

estaAutenticado();



$db = conectarDb();

// consultar vendedores

$consulta = "SELECT * FROM vendedores";
$resultado = mysqli_query($db, $consulta);

// Arreglo con mensajes de error
$errores = [];

$titulo = '';
$precio = '';
$descripcion = '';
$habitaciones = '';
$baños = '';
$estacionamiento = '';
$vendedores_id = '';  // Usar el operador de fusión de null para evitar errores si no se envía

// Ejecutar el codigo después de que se haya enviado el formulario



if ($_SERVER['REQUEST_METHOD'] === 'POST') {

    $archivoImagen = $_FILES['imagen'] ?? null;

    $args = $_POST;
    $args['imagen'] = $archivoImagen;
    $propiedad = new Propiedad($args);

    $nombreImagen = md5(uniqid((string) rand(), true)) . '.jpg';

    $errores = $propiedad->validar();

    if (empty($errores)) {

        if (!is_dir(CARPETA_IMAGENES)) {
            mkdir(CARPETA_IMAGENES, 0755, true);
        }

        $subidaOk = is_array($archivoImagen)
            && ($archivoImagen['error'] ?? UPLOAD_ERR_NO_FILE) === UPLOAD_ERR_OK
            && !empty($archivoImagen['tmp_name'])
            && is_uploaded_file($archivoImagen['tmp_name']);

        if ($subidaOk) {
            $manager = new Image(Driver::class);
            $imagen = $manager->read($archivoImagen['tmp_name'])->cover(800, 600);
            $imagen->save(CARPETA_IMAGENES . $nombreImagen);
            $propiedad->setImagen($nombreImagen);
        }

        $resultado = $propiedad->guardar();

        header('Location: /admin?resultado=1');
    }
}





incluirTemplate('header'); ?>

<main class="contenedor seccion">
    <h1>Crear</h1>

    <a href="/admin" class="boton boton-verde">volver</a>

    <?php foreach ($errores as $error) : ?>
        <div class="alerta error">
            <?php echo $error; ?>
        </div>
    <?php endforeach; ?>

    <form class="formulario" method="POST" action="/admin/propiedades/crear.php" enctype="multipart/form-data">
        <fieldset>
            <legend>Información General</legend>

            <label for="titulo">Titulo:</label>
            <input type="text" id="titulo" name="titulo" placeholder="Titulo de la propiedad" value="<?php echo $titulo; ?>">

            <label for="precio">Precio:</label>
            <input type="number" id="precio" name="precio" placeholder="Precio de la propiedad" value="<?php echo $precio; ?>">

            <label for="imagen">Imagen:</label>
            <input type="file" id="imagen" accept="image/jpeg, image/png" name="imagen">

            <label for="descripcion">Descripción:</label>
            <textarea id="descripcion" name="descripcion" placeholder="Descripción de la propiedad"><?php echo $descripcion; ?></textarea>
        </fieldset>

        <fieldset>
            <legend>Información Propiedad</legend>

            <label for="habitaciones">Habitaciones:</label>
            <input type="number" id="habitaciones" name="habitaciones" placeholder="Ej: 3" min="1" max="9" value="<?php echo $habitaciones; ?>">

            <label for="baños">Baños:</label>
            <input type="number" id="baños" name="wc" placeholder="Ej: 3" min="1" max="9" value="<?php echo $baños; ?>">

            <label for="estacionamiento">Estacionamiento:</label>
            <input type="number" id="estacionamiento" name="estacionamiento" placeholder="Ej: 3" min="1" max="9" value="<?php echo $estacionamiento; ?>">
        </fieldset>

        <fieldset>
            <legend>Vendedor</legend>

            <select name="vendedores_id" id="vendedores_id">
                <option value="" disabled selected>-- Seleccione --</option>
                <?php while ($vendedor = mysqli_fetch_assoc($resultado)) : ?>
                    <option <?php echo $vendedores_id === $vendedor['id'] ? 'selected' : ''; ?> value="<?php echo $vendedor['id']; ?>"><?php echo $vendedor['nombre'] . " " . $vendedor['apellido'];  ?></option>
                <?php endwhile; ?>
            </select>
        </fieldset>

        <input type="submit" value="Crear Propiedad" class="boton boton-verde">
    </form>
</main>

<?php incluirTemplate('footer') ?>