<?php
    $idpdto=$_GET['id_pdto'];
    include("conexion.php");

    $sql="delete from inventario where id_pdto='".$idpdto."'";
    $resultado=mysqli_query($conexion,$sql);
    
    if ($resultado){
           
               echo " <script language='JavaScript'>
                   alert('Los datos fueron ELIMINADOS correctamente de la BD');
                   location.assign('listamat.php');
                   </script>";
           }
             
        else{
           echo " <script language='JavaScript'>
                   alert('ERROR: Los datos NO fueron ELIMINADOS de la BD');
                   location.assign('listamat.php');
                   </script>"; 
        }
          


?>