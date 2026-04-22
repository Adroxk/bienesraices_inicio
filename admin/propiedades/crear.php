<?php
// Base de datos y conexión
require '../../includes/app.php';
// require '../../includes/funciones.php';

use App\Propiedad;
use Intervention\Image\Drivers\Gd\Driver;
use Intervention\Image\ImageManager as Image;
use Intervention\Image\Exceptions\NotWritableException;

estaAutenticado();



$db = conectarDb();

$propiedad = new Propiedad;
// consultar vendedores

$consulta = "SELECT * FROM vendedores";
$resultado = mysqli_query($db, $consulta);

// Arreglo con mensajes de error
$errores = Propiedad::getErrores();

  // Usar el operador de fusión de null para evitar errores si no se envía

// Ejecutar el codigo después de que se haya enviado el formulario



if ($_SERVER['REQUEST_METHOD'] === 'POST') {
    $propiedad = new Propiedad($_POST);

  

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

        if (!is_writable(CARPETA_IMAGENES)) {
            $errores[] = 'La carpeta de imagenes no tiene permisos de escritura.';
        }

        $subidaOk = is_array($archivoImagen)
            && ($archivoImagen['error'] ?? UPLOAD_ERR_NO_FILE) === UPLOAD_ERR_OK
            && !empty($archivoImagen['tmp_name'])
            && is_uploaded_file($archivoImagen['tmp_name']);

        if ($subidaOk && empty($errores)) {
            try {
                $manager = new Image(Driver::class);
                $imagen = $manager->read($archivoImagen['tmp_name'])->cover(800, 600);
                $imagen->save(CARPETA_IMAGENES . $nombreImagen);
                $propiedad->setImagen($nombreImagen);
            } catch (NotWritableException $e) {
                $errores[] = 'No se pudo guardar la imagen. Verifica permisos en la carpeta imagenes.';
            }
        }

        if (empty($errores)) {
            $resultado = $propiedad->guardar();

            header('Location: /admin?resultado=1');
        }
    }
}





incluirTemplate('header'); ?>

<main class="contenedor seccion">
    <h1>Crear</h1>

    <a href="/admin" class="boton boton-verde">volver</a>

    <?php if ($_SERVER['REQUEST_METHOD'] === 'POST') : ?>
        <?php foreach ($errores as $error) : ?>
            <div class="alerta error">
                <?php echo $error; ?>
            </div>
        <?php endforeach; ?>
    <?php endif; ?>

    <form class="formulario" method="POST" action="/admin/propiedades/crear.php" enctype="multipart/form-data">
        <?php include '../../includes/templates/formulario_propiedades.php'; ?>

        <input type="submit" value="Crear Propiedad" class="boton boton-verde">
    </form>
</main>

<?php incluirTemplate('footer') ?>