<?php
session_start();
require_once("db/conection.php");
$db = new Database();
$con = $db->conectar();

?>
<?php
if (isset($_POST['validar'])) {

    $telefono = $_POST['telefono'];
    $nombres = $_POST['nombres'];
    $apellidos = $_POST['apellidos'];
    $clave = $_POST['clave'];
    $saldo = $_POST['saldo'];

    $sql = $con->prepare("SELECT * FROM usuarios WHERE telefono = '$telefono'");
    $sql->execute();

    $fila = $sql ->  fetchAll(PDO::FETCH_ASSOC);
    if ($fila) {
        echo '<script>alert ("Documento o Usuario Existen //Cambielos//");</script>';
        echo '<script>window.location="index.html"</script>';
    }
     
    else
    if($telefono == "" || $nombres == "" || $apellidos == "" || $clave == "" || $saldo == "")    {
        echo '<script>alert("Por favor, complete todos los campos");</script>';
        echo '<script>window.location="index.html"</script>';
    }

    else if ($saldo < 1000000) {
    echo '<script>alert("El saldo inicial debe ser mayor o igual a 1.000.000");</script>';
    echo '<script>window.location="index.html"</script>';
    }

    else{
        $pass_cifrado=password_hash($clave,PASSWORD_DEFAULT,array("pass"=>8));
        $interSQL = $con->prepare("INSERT INTO usuarios (nombres, apellidos, telefono, clave, saldo) 
        VALUES ('$nombres', '$apellidos', '$telefono', '$clave', '$saldo')");
        $interSQL->execute();
        echo '<script>alert("Usuario Registrado Correctamente");</script>';
        echo '<script>window.location="index.html"</script>';
    }
}
?>

<!DOCTYPE html>
<html>

<head>
    <meta charset="utf-8">
    <title>Formulario Inicio Sesion | CAEC</title>
    <link rel="stylesheet" href="controller/css/style.css">
    
</head>

<body onload="form1.usuario.focus()">
    

    <div class="login-box">
        
        <a href="login.html"><img src="controller/img/logo.png" class="avatar" alt="Avatar Image"></a>

        
        <h1>Registro de usuario</h1>
        
        
        <form method="POST" name="form1" id="form1"  autocomplete="off">
            

            <label for="usuario">nombres</label>
            <input type="text" name="nombres" id="nombres" placeholder="Ingrese nombres">
           
            <label for="password">apellidos</label>
            <input type="text" name="apellidos" id="apellidos" placeholder="Ingrese apellidos">
            
            <label for="usuario">telefono</label>
            <input type="tel" name="telefono" id="telefono" placeholder="Digite su telefono">
            
            <label for="password">contraseña</label>
            <input type="password" name="clave" id="clave" placeholder="Ingrese Contraseña">
            
            <label for="password">saldo</label>
            <input type="int" name="saldo" id="saldo" placeholder="Ingrese su saldo inicial mayor a 1.000.00">

            
            <select name="rol" id="rol" class="select">
                <option value="">Seleccione un tipo de usuario</option>
                <?php
                    $control = $con->prepare("SELECT * FROM roles");
                    $control->execute();

                    while ($tp = $control->fetch(PDO::FETCH_ASSOC)) {
                    echo "<option value='" . $tp['id_rol'] . "'>" . $tp['nombre_rol'] . "</option>";
                    }
                ?>
            </select>


            <input type="submit" name="validar" value="validar">
            <a href="login.php">iniciar cesion</a>
            
            <br>

        </form>
    </div>
</body>

</html>