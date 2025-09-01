<?php
session_start();
require_once("../../db/conection.php");

$db = new Database();
$con = $db->conectar();

// ID del usuario logueado
$emisor_id = $_SESSION['id_user'] ?? null;

if (!$emisor_id) {
    echo '<script>alert("Debes iniciar sesión primero."); window.location="../../login.html";</script>';
    exit();
}

// Procesar el formulario
if ($_SERVER["REQUEST_METHOD"] == "POST") {
    $receptor_id = $_POST['receptor'];
    $monto = $_POST['monto'];

    // Verificar saldo del emisor
    $sql = $con->prepare("SELECT saldo FROM usuarios WHERE codigo_unico = :id");
    $sql->bindValue(":id", $emisor_id, PDO::PARAM_INT);
    $sql->execute();
    $emisor = $sql->fetch(PDO::FETCH_ASSOC);

    if ($emisor['saldo'] < $monto) {
        echo '<script>alert("Saldo insuficiente."); window.location="trasferencias.php";</script>';
        exit();
    }

    try {
        $con->beginTransaction();

        // Restar saldo al emisor
        $sql = $con->prepare("UPDATE usuarios SET saldo = saldo - :monto WHERE codigo_unico = :id");
        $sql->bindValue(":monto", $monto, PDO::PARAM_INT);
        $sql->bindValue(":id", $emisor_id, PDO::PARAM_INT);
        $sql->execute();

        // Sumar saldo al receptor
        $sql = $con->prepare("UPDATE usuarios SET saldo = saldo + :monto WHERE codigo_unico = :id");
        $sql->bindValue(":monto", $monto, PDO::PARAM_INT);
        $sql->bindValue(":id", $receptor_id, PDO::PARAM_INT);
        $sql->execute();

        // Registrar transferencia
        $sql = $con->prepare("INSERT INTO transferencias (remitente, destinatario, monto, fecha_hora) 
                              VALUES (:emisor, :receptor, :monto, NOW())");
        $sql->bindValue(":emisor", $emisor_id, PDO::PARAM_INT);
        $sql->bindValue(":receptor", $receptor_id, PDO::PARAM_INT);
        $sql->bindValue(":monto", $monto, PDO::PARAM_INT);
        $sql->execute();

        $con->commit();
        echo '<script>alert("Transferencia realizada con éxito."); window.location="trasferencias.php";</script>';
    } catch (Exception $e) {
        $con->rollBack();
        echo '<script>alert("Error en la transferencia: ' . $e->getMessage() . '"); window.location="trasferencias.php";</script>';
    }
}
?>

<!DOCTYPE html>
<html lang="es">
<head>
    <meta charset="UTF-8">
    <title>Transferencias</title>
</head>
<body>
    <h2>Realizar Transferencia</h2>
    <form method="POST" action="trasferencias.php">
        <label for="receptor">Seleccione destinatario:</label>
        <select name="receptor" id="receptor" required>
            <option value="">-- Seleccione un usuario --</option>
            <?php
            $sql = $con->prepare("SELECT codigo_unico, nombres, apellidos FROM usuarios WHERE codigo_unico != :id");
            $sql->bindValue(":id", $emisor_id, PDO::PARAM_INT);
            $sql->execute();
            while ($row = $sql->fetch(PDO::FETCH_ASSOC)) {
                echo "<option value='" . $row['codigo_unico'] . "'>" . $row['nombres'] . " " . $row['apellidos'] . "</option>";
            }
            ?>
        </select><br><br>

        <label for="monto">Monto a transferir:</label>
        <input type="number" name="monto" id="monto" min="1" required><br><br>

        <button type="submit">Enviar</button>
        <a href="index.php"><button >volver</button></a>
    </form>
</body>
</html>
