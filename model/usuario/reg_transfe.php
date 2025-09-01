<?php
session_start();
require_once("../../db/conection.php");
$db = new Database;
$con = $db->conectar();

$doc = $_SESSION['doc_user'];
$sql = $con->prepare("SELECT * FROM usuarios WHERE codigo_unico = :doc");
$sql->bindParam(":doc", $doc);
$sql->execute();
$fila = $sql->fetch(PDO::FETCH_ASSOC);

if (!isset($_SESSION['doc_user'])) {
    header("Location: ../../login.php");
    exit();
}

$sql = $con->prepare("
    SELECT 
        t.id_transferencia,
        u1.nombres AS remitente,
        u2.nombres AS destinatario,
        t.monto,
        t.fecha_hora
    FROM transferencias t
    INNER JOIN usuarios u1 ON t.remitente = u1.codigo_unico
    INNER JOIN usuarios u2 ON t.destinatario = u2.codigo_unico
");
$sql->execute();
$transferencias = $sql->fetchAll(PDO::FETCH_ASSOC);
?>

<!DOCTYPE html>
<html lang="es">
<head>
    <meta charset="UTF-8">
    <title>Lista de Transferencias</title>
    <link href="https://cdn.jsdelivr.net/npm/bootstrap@5.3.3/dist/css/bootstrap.min.css" rel="stylesheet">
    <link rel="stylesheet" href="../../controller/css/ESTILO.css">
</head>
<body>
    <div class="container mt-4 ">
        <div class="d-flex justify-content-between align-items-center bg-light p-3 rounded shadow">
          <a href="index.php" class="navbar"><img src="../../controller/img/logo.png" class="avatar" alt="Avatar Image"></a>
            <a href="../../index.php" class="btn btn-danger">
              Cerrar sesión <i class="bi bi-box-arrow-right"></i>
            </a>
        </div>
    </div>
    <div class="container mt-4 ">
        <h2 class="mb-4">Lista de Transferencias</h2>

        <table class="table table-bordered table-striped table-hover">
            <thead class="table-info">
                <tr>
                    <th>ID</th>
                    <th>Remitente</th>
                    <th>Destinatario</th>
                    <th>Monto</th>
                    <th>Fecha y Hora</th>
                </tr>
            </thead>
            <tbody>
                <?php foreach ($transferencias as $t): ?>
                    <tr>
                        <td><?php echo $t['id_transferencia']; ?></td>
                        <td><?php echo $t['remitente']; ?></td>
                        <td><?php echo $t['destinatario']; ?></td>
                        <td><?php echo $t['monto']; ?></td>
                        <td><?php echo $t['fecha_hora']; ?></td>
                    </tr>
                <?php endforeach; ?>
            </tbody>
        </table>

        <a href="index.php" class="btn btn-secondary mt-3">Volver al panel</a>
    </div>
</body>
</html>
