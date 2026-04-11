<?php

require '../../includes/app.php';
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


// Obtener los datos de la propiedad
$consulta = "SELECT * FROM propiedades WHERE id = {$id}";
$resultado = mysqli_query($db, $consulta);
$propiedad = mysqli_fetch_assoc($resultado);
// echo "<pre>";
// var_dump($propiedad);
// echo "</pre>";


// consultar vendedores

$consulta = "SELECT * FROM vendedores";
$resultado = mysqli_query($db, $consulta);


// Arreglo con mensajes de error
$errores = [];

$titulo = $propiedad['titulo'];
$precio = $propiedad['precio'];
$descripcion = $propiedad['descripcion'];
$habitaciones = $propiedad['habitaciones'];
$baños = $propiedad['wc'];
$estacionamiento = $propiedad['estacionamiento'];
$vendedores_id = $propiedad['vendedores_id'] ?? '';  // Usar el operador de fusión de null para evitar errores si no se envía
$imagenActual = $propiedad['imagen'];




// Ejecutar el codigo después de que se haya enviado el formulario

if ($_SERVER['REQUEST_METHOD'] === 'POST') {
    // Sanitizar los datos

    // echo "<pre>";
    // var_dump($_POST);
    // echo "</pre>";



    // echo "<pre>";
    // var_dump($_FILES);
    // echo "</pre>";


    $titulo = mysqli_real_escape_string($db, $_POST['titulo']);
    $precio = mysqli_real_escape_string($db, $_POST['precio']);
    $descripcion = mysqli_real_escape_string($db, $_POST['descripcion']);
    $habitaciones = mysqli_real_escape_string($db, $_POST['habitaciones']);
    $baños = mysqli_real_escape_string($db, $_POST['wc']);
    $estacionamiento = mysqli_real_escape_string($db, $_POST['estacionamiento']);
    $vendedores_id = mysqli_real_escape_string($db, $_POST['vendedores_id'] ?? ''); // Usar el operador de fusión de null para evitar errores si no se envía
    $creado = date('Y/m/d');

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
        <fieldset>
            <legend>Información General</legend>

            <label for="titulo">Titulo:</label>
            <input type="text" id="titulo" name="titulo" placeholder="Titulo de la propiedad" value="<?php echo $titulo; ?>">

            <label for="precio">Precio:</label>
            <input type="number" id="precio" name="precio" placeholder="Precio de la propiedad" value="<?php echo $precio; ?>">

            <label for="imagen">Imagen:</label>
            <input type="file" id="imagen" accept="image/jpeg, image/png" name="imagen">

            <?php if ($imagenActual !== '') : ?>
            <img src="<?php echo htmlspecialchars(imagen_url($imagenActual), ENT_QUOTES, 'UTF-8'); ?>" class="imagen-small" alt="">
            <?php endif; ?>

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

        <input type="submit" value="Actualizar Propiedad" class="boton boton-verde">
    </form>
</main>

<?php incluirTemplate('footer') ?>