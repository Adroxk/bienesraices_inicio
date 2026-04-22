<?php

require '../../includes/app.php';
use App\propiedad;

$auth = estaAutenticado();

if(!$auth) {
    header('Location: /');
}
// validar el id
$id = $_GET['id'] ?? null;
$id = filter_var($id, FILTER_VALIDATE_INT);

if (!$id) {
    header('Location: /admin');
}

// Base de datos y conexión
// require '../../includes/config/database.php';

$db = conectarDb();

$propiedad = Propiedad::find($id);



// consultar vendedores

$consulta = "SELECT * FROM vendedores";
$resultado = mysqli_query($db, $consulta);


// Arreglo con mensajes de error
$errores = [];






// Ejecutar el codigo después de que se haya enviado el formulario

if ($_SERVER['REQUEST_METHOD'] === 'POST') {
 
    // Asignar los atributos
    $args = [];
    $args['titulo'] = $_POST['titulo'] ?? null;
    $args['precio'] = $_POST['precio'] ?? null;

    $propiedad->sincronizar($args);

    debuguear($propiedad);

    $imagenSubida = $_FILES['imagen'] ?? null;


    if (!$titulo) {
        $errores[] = "Debes añadir un titulo";
    }

    if (!$precio) {
        $errores[] = "El precio es obligatorio";
    }

    if (strlen($descripcion) < 50) {
        $errores[] = "La descripción es obligatoria, al menos 50 caracteres";
    }

    if (!$habitaciones) {
        $errores[] = "El número de habitaciones es obligatorio";
    }

    if (!$baños) {
        $errores[] = "El número de baños es obligatorio";
    }

    if (!$estacionamiento) {
        $errores[] = "El número de estacionamientos es obligatorio";
    }

    if (!$vendedores_id) {
        $errores[] = "Elige un vendedor";
    }



    // Validar por tamaño (1MB máximo) solo si envían archivo nuevo
    $medida = 1000 * 1000; // 1mb
    if (is_array($imagenSubida) && ($imagenSubida['size'] ?? 0) > $medida) {
        $errores[] = 'La imagen es muy pesada, debe pesar menos de 1MB';
    }

    // echo "<pre>";
    // var_dump($errores);
    // echo "</pre>";

    if (empty($errores)) {

        if (!is_dir(CARPETA_IMAGENES)) {
            mkdir(CARPETA_IMAGENES, 0755, true);
        }

        $nombreImagen = '';

        /** Subida de Archivos */
        if (is_array($imagenSubida) && !empty($imagenSubida['name'])) {
            if (!empty($propiedad['imagen']) && is_file(CARPETA_IMAGENES . $propiedad['imagen'])) {
                unlink(CARPETA_IMAGENES . $propiedad['imagen']);
            }

            $nombreImagen = md5(uniqid((string) rand(), true)) . '.jpg';
            move_uploaded_file($imagenSubida['tmp_name'], CARPETA_IMAGENES . $nombreImagen);
        } else {
            $nombreImagen = $propiedad['imagen'];
        }







        // Insertar en la base de datos

        $query = "UPDATE propiedades SET 
        titulo = '$titulo', 
        precio = '$precio', 
        imagen = '$nombreImagen',
        descripcion = '$descripcion',
        habitaciones = $habitaciones, 
        wc = $baños, 
        estacionamiento = $estacionamiento,
        vendedores_id = $vendedores_id 
        WHERE id = $id";

        // echo $query;
        // exit;

        $resultado = mysqli_query($db, $query);

        if ($resultado) {
            // Redireccionar al usuario.
            header('location: /admin?resultado=2');
        }
    }
}




incluirTemplate('header'); ?>

<main class="contenedor seccion">
    <h1>Actualizar</h1>

    <a href="/admin" class="boton boton-verde">volver</a>

    <?php foreach ($errores as $error) : ?>
        <div class="alerta error">
            <?php echo $error; ?>
        </div>
    <?php endforeach; ?>

    <form class="formulario" method="POST" enctype="multipart/form-data">
        
    <?php include '../../includes/templates/formulario_propiedades.php'; ?>

        <input type="submit" value="Actualizar Propiedad" class="boton boton-verde">
    </form>
</main>

<?php incluirTemplate('footer') ?>