<?php
include 'conecta.php';
include 'consulta.php';
$id = $_POST['id'];
$nome = $_POST['nome'];
$distrito = $_POST['distrito'];
$populacao = $_POST['populacao'];
$sql = "UPDATE city SET Name='".$nome."', District='".$distrito."', Population ='".$populacao."'WHERE ID = $id";
       
if($pdo->query($sql)){
 consultar();
}else{
    echo "erro";
}
?>