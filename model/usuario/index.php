<?php
session_start();
require_once("../../db/conection.php");
$db = new Database();
$con = $db->conectar();

$doc = $_SESSION['doc_user'];
$sql = $con->prepare("SELECT * FROM usuarios WHERE telefono = $doc");

$sql->execute();
$fila = $sql->fetch();

?>

<?php
if (isset($_POST['btnclose'])) {
    session_destroy();
    header("Location: ../../login.html");
}
?>

<!DOCTYPE html>
<html lang="es">
<head>
    <meta charset="UTF-8">
    <title>Panel Administrador</title>
    <meta name="viewport" content="width=device-width, initial-scale=1">
    <!-- Bootstrap -->
    <link href="https://cdn.jsdelivr.net/npm/bootstrap@5.3.3/dist/css/bootstrap.min.css" rel="stylesheet">
    <!-- Iconos Bootstrap -->
    <link href="https://cdn.jsdelivr.net/npm/bootstrap-icons@1.10.5/font/bootstrap-icons.css" rel="stylesheet">
    <link rel="stylesheet" href="../../controller/css/ESTILO.css">
</head>
<body>
    <div class="container mt-4">
        <!-- Encabezado -->
        <div class="d-flex justify-content-between align-items-center bg-light p-3 rounded shadow">
            <a href="" class="navbar"><img src="../../controller/img/logo.png" class="avatar" alt="Avatar Image"></a>
            <a href="../../index.php" class="btn btn-danger">
                Cerrar sesión <i class="bi bi-box-arrow-right"></i>
            </a>
        </div>

        <!-- Opciones -->
        <div class="row text-center mt-5">
            <div class="col-md-6 mb-4">
                <a href="editperf.php" class="text-decoration-none">
                    <div class="p-4 border rounded shadow-sm h-100">
                        <i class="bi bi-person-fill display-1 "></i>
                        <h5 class="mt-3">Editar Perfil</h5>
                    </div>
                </a>
            </div>
            <div class="col-md-6 mb-4">
                <a href="trasferencias.php" class="text-decoration-none">
                    <div class="p-4 border rounded shadow-sm h-100">
                        <i class="bi bi-person-add display-1 "></i>
                        <h5 class="mt-3">Trasferencias</h5>
                    </div>
                </a>
            </div>
            <div class="col-md-6 mb-4">
                <a href="reg_transfe.php" class="text-decoration-none ">
                    <div class="p-4 border rounded shadow-sm h-100 ">
                        <i class="bi bi-bag-plus display-1 "></i>
                        <h5 class="mt-3">Registro de Transferencias</h5>
                    </div>
                </a>
            </div>
        </div>
    </div>

    <!-- Bootstrap JS (opcional) -->
    <script src="https://cdn.jsdelivr.net/npm/bootstrap@5.3.3/dist/js/bootstrap.bundle.min.js"></script>
</body>
</html>
