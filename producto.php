<?php
$txtid=(isset($_POST['txtid']))?$_POST['txtid']:"";
$txtnombre=(isset($_POST['txtnombre']))?$_POST['txtnombre']:"";
$txtcontacto=(isset($_POST['txtcontacto']))?$_POST['txtcontacto']:"";
$txtidmaterial=(isset($_POST['txtidmaterial']))?$_POST['txtidmaterial']:"";
$txtidtamaño=(isset($_POST['txtidtamaño']))?$_POST['txtidtamaño']:"";
$txtidproductos=(isset($_POST['txtidproductos']))?$_POST['txtidproductos']:"";


$accion=(isset($_POST['accion']))?$_POST['accion']:"";

$error=array();

$accionAgregar="";
$accionCancelar="";
$mostrarModal=false;

include ("conexion.php");

// Cargar listas ANTES del switch para que estén disponibles siempre
//productos
$sentencia=$pdo->prepare("SELECT * FROM `productos`");
$sentencia->execute();
$listaproductos=$sentencia->fetchAll(PDO::FETCH_ASSOC);

//tamaño
$sentencia=$pdo->prepare("SELECT * FROM `tamaño`");
$sentencia->execute();
$listatamaño=$sentencia->fetchAll(PDO::FETCH_ASSOC);

//material
$sentencia=$pdo->prepare("SELECT * FROM `material`");
$sentencia->execute();
$listamaterial=$sentencia->fetchAll(PDO::FETCH_ASSOC);

switch($accion){
    case "btnAgregar":
      
        if ($txtnombre==""){
            $error['nombre']="¡Complete el campo!";
        }
        if ($txtcontacto==""){
            $error['contacto']="¡Complete el campo!";
        }
        if($txtidmaterial==""){
            $error['idmaterial']="¡Complete el campo!";
        }
        if($txtidtamaño==""){
            $error['idtamaño']="¡Complete el campo!";
        }
        if($txtidproductos==""){
            $error['idproductos']="¡Complete el campo!";
        }
       
          //print_r($_POST);
           //();
           if(count($error)>0){
            $mostrarModal=true;
            break;
        }

        $sentencia=$pdo->prepare("INSERT INTO presupuesto (nombre, idproductos, idtamaño, idmaterial) VALUES (?, ?, ?, ?)");
        
        try {
            $sentencia->execute(array($txtnombre, (int)$txtidproductos, (int)$txtidtamaño, (int)$txtidmaterial));
            header('Location: index.php');
        } catch (PDOException $e) {
            $error['general']="Error al agregar presupuesto";
            $mostrarModal=true;
        }
    break;      
    case "btnCancelar":
        header('Location: index.php');
    break;

}
 //presupuesto
    $sentencia=$pdo->prepare("SELECT presupuesto.*,productos.nombre as nombreProductos, tamaño.nombre as nombreTamaño, material.nombre as nombreMaterial
    FROM presupuesto
    JOIN tamaño ON tamaño.id = presupuesto.idtamaño
    JOIN productos ON productos.id = presupuesto.idproductos
    JOIN material on material.id = presupuesto.idmaterial");

    $sentencia->execute();
    $listapresupuesto=$sentencia->fetchAll(PDO::FETCH_ASSOC);
?>