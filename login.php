<!DOCTYPE html>
<html>

<head>
    <meta charset="utf-8">
    <title>Formulario Inicio Sesion | CAEC</title>
    <link rel="stylesheet" href="controller/css/style.css">
    
</head>

<body onload="form1.usuario.focus()">
    

    <div class="login-box">
       
        <a href="index.php"><img src="controller/img/logo.png" class="avatar" alt="Avatar Image"></a>

           
        <h1>INICIO SESION</h1>
        
        
        <form method="POST" name="form1" id="form1" action="controller/inicio.php" autocomplete="off">
           

           
            <label for="password">telefono</label>
            <input type="tel" name="telefono" id="telefono" placeholder="Ingrese telefono">

            <label for="password">contraseña</label>
            <input type="password" name="clave" id="clave" placeholder="Ingrese su clave">

            <input type="submit" name="inicio" id="inicio" value="Validar">



            
            <a href="recordarcontra.php">Recordar Contraseña?</a>
           
            <br>
            
            <a href="registrarme.php">Registrarme?</a>

        </form>
    </div>
</body>

</html>