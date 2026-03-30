<?php

require 'conexao.php';

$duimp = $_POST["duimp"];
$processo_interno = $_POST['processo_interno'];
$proc = $_POST['proc'];
$numero_bl = $_POST['numero_bl'];
$numero_container = $_POST['numero_container'];
$motorista = $_POST['motorista'];
$placa = $_POST['placa'];
$qnt_pallets = $_POST['qnt_pallets'];
$valor_nf = $_POST['valor_nf'];
$data_entrada = $_POST['data_entrada'];


$sql = "INSERT INTO bdtranspoli 
(duimp, processo_interno, proc, numero_bl, numero_container, motorista, placa, qnt_pallets, valor_nf, data_entrada) 
VALUES 
('$duimp', '$processo_interno', '$proc', '$numero_bl', '$numero_container', '$motorista', '$placa', '$qnt_pallets', '$valor_nf', '$data_entrada')";

$result = mysqli_query($con, $sql);

if($result == true){
    echo 'Enviado com sucesso';
}else{
  echo 'ERROR';
};