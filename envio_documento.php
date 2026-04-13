<?php

require 'conexao.php';

$duimp = mysqli_real_escape_string($con, $_POST["duimp"]);
$processo_interno = mysqli_real_escape_string($con, $_POST['processo_interno']);
$proc = mysqli_real_escape_string($con, $_POST['proc']);
$numero_bl = mysqli_real_escape_string($con, $_POST['numero_bl']);
$numero_container = mysqli_real_escape_string($con, $_POST['numero_container']);
$motorista = mysqli_real_escape_string($con, $_POST['motorista']);
$placa = mysqli_real_escape_string($con, $_POST['placa']);
$qnt_pallets = mysqli_real_escape_string($con, $_POST['qnt_pallets']);
$valor_nf = mysqli_real_escape_string($con, $_POST['valor_nf']);
$data_entrada = mysqli_real_escape_string($con, $_POST['data_entrada']);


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
