<?php
session_start();
require_once("../../db/conection.php");
$db = new Database();
$con = $db->conectar();

if (!isset($_SESSION['doc_user'])) {
    header("Location: ../../login.php");
    exit();
}

$codigo = $_SESSION['doc_user'];
$sql = $con->prepare("SELECT * FROM usuarios WHERE codigo_unico = :codigo");
$sql->bindParam(":codigo", $codigo);
$sql->execute();
$usuario = $sql->fetch(PDO::FETCH_ASSOC);

if (isset($_POST['guardar'])) {
    $nombres = $_POST['nombres'];
    $apellidos = $_POST['apellidos'];
    $clave = $_POST['clave'];

    if (strlen($clave) != 8) {
        echo "La clave debe tener 8 dígitos.";
    } else {
        $update = $con->prepare("UPDATE usuarios SET nombres = :nombres, apellidos = :apellidos, clave = :clave WHERE codigo_unico = :codigo");
        $update->bindParam(":nombres", $nombres);
        $update->bindParam(":apellidos", $apellidos);
        $update->bindParam(":clave", $clave);
        $update->bindParam(":codigo", $codigo);
        $update->execute();

        echo "✅ Datos actualizados correctamente.";
    }
}
?>

<!DOCTYPE html>
<html lang="es">
<head>
    <meta charset="UTF-8">
    <title>Editar Perfil</title>
    <link rel="stylesheet" href="../../controller/css/style.css">
</head>
<body>
    <div class="container">
        <h2>Editar Perfil</h2>
        <form method="POST">
            <label>Código:</label>
            <input type="text" value="<?php echo $usuario['codigo_unico']; ?>" disabled>

            <label>Teléfono:</label>
            <input type="text" value="<?php echo $usuario['telefono']; ?>" disabled>

            <label>Nombres:</label>
            <input type="text" name="nombres" value="<?php echo $usuario['nombres']; ?>">

            <label>Apellidos:</label>
            <input type="text" name="apellidos" value="<?php echo $usuario['apellidos']; ?>">

            <label>Clave (8 dígitos):</label>
            <input type="text" name="clave" value="<?php echo $usuario['clave']; ?>">

            <button type="submit" name="guardar">Guardar cambios</button>
        </form>
    </div>
</body>
</html>
