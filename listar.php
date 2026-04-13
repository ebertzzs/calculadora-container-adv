<?php
require 'conexao.php';

$sql = "SELECT * FROM bdtranspoli ORDER BY id DESC";
$result = mysqli_query($con, $sql);
?>

<!DOCTYPE html>
<html lang="pt-BR">
<head>
<meta charset="UTF-8">
<title>Registros</title>

<style>
body { font-family: Arial; padding: 20px; }
table { border-collapse: collapse; width: 100%; }
th, td { border: 1px solid #ccc; padding: 8px; text-align: center; }
th { background: #f4f4f4; }
tr:hover { background: #f9f9f9; }
</style>

</head>
<body>

<h2>Registros Salvos</h2>

<table>
<tr>
    <th>ID</th>
    <th>DUIMP</th>
    <th>Processo</th>
    <th>Container</th>
    <th>Pallets</th>
    <th>Valor NF</th>
    <th>Dias</th>
    <th>Armazenagem</th>
    <th>ADV</th>
    <th>Valor Final</th>
    <th>Data Entrada</th>
</tr>

<?php while($row = mysqli_fetch_assoc($result)) { 

    $entrada = new DateTime($row['data_entrada']);
    $saida = new DateTime();

    $dias = $entrada->diff($saida)->days;

    $armazenagem = $dias * $row['qnt_pallets'] * 1.30;
    $adv = (($row['valor_nf'] / 28) * $dias) * 0.0015;

    $total = $armazenagem + $adv;
    $iss = $total * 0.05;
    $valorFinal = $total + $iss;
?>
<tr>
    <td><?= $row['id'] ?></td>
    <td><?= $row['duimp'] ?></td>
    <td><?= $row['processo_interno'] ?></td>
    <td><?= $row['numero_container'] ?></td>
    <td><?= $row['qnt_pallets'] ?></td>
    <td>R$ <?= number_format($row['valor_nf'], 2, ',', '.') ?></td>
    <td><?= $dias ?></td>
    <td>R$ <?= number_format($armazenagem, 2, ',', '.') ?></td>
    <td>R$ <?= number_format($adv, 2, ',', '.') ?></td>
    <td><strong>R$ <?= number_format($valorFinal, 2, ',', '.') ?></strong></td>
    <td><?= $row['data_entrada'] ?></td>
</tr>
<?php } ?>

</table>

</body>
</html>
