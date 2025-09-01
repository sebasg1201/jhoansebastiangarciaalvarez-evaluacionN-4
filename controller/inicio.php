<?php
session_start();
require_once("../db/conection.php");

$db = new Database();
$con = $db->conectar();

if (isset($_POST["inicio"])) {

   $telefono = $_POST["telefono"];
   $clave = $_POST["clave"];

   $sql = $con->prepare("SELECT * FROM usuarios WHERE telefono = :telefono AND clave = :clave");
   $sql->bindParam(":telefono", $telefono);
   $sql->bindParam(":clave", $clave);
   $sql->execute();
   $fila = $sql->fetch(PDO::FETCH_ASSOC);

   if ($fila) {
      
      $_SESSION['id_user'] = $fila['codigo_unico'];
      $_SESSION['nombres'] = $fila['nombres'];
      $_SESSION['usuario'] = $fila['telefono'];
      $_SESSION['tipo']    = $fila['id_rol']; 

     
      if ($_SESSION['tipo'] == 1) {
         header("Location: ../model/admin/index.php");
         exit();
      } elseif ($_SESSION['tipo'] == 2) {
         header("Location: ../model/usuario/index.php");
         exit();
      } else {
         echo "No tienes un rol asignado correctamente.";
      }
   } else {
      echo "Usuario o contraseña incorrectos";
   }

} else {
   echo "Acceso no permitido directamente.";
}
?>
