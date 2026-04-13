<?php
?>
<!DOCTYPE html>
<html lang="pt-BR">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>Calculadora ADV - Transpoli</title>
    <link rel="stylesheet" href="style.css">
</head>
<body>

<datalist id="listaMotoristas">
    <option value="Jose Josnei">
    <option value="Francisco Machado">
</datalist>
<datalist id="listaPlacas">
    <option value="AYK8G66"></option>
    <option value="RLO9D54"></option>
</datalist>

<form action="envio_documento.php" method="POST">

    <label for="duimp">
        Duimp:
    </label>
    <input type="text" id="duimp" name="duimp">

    <label for="processo_interno">
        Processo interno:
    </label>
    <input type="text" id="processo_interno" name="processo_interno">

    <label for="proc">
        PROC:
    </label>
    <input type="text" id="proc" name="proc">

    <label for="numero_bl">
        Bl Original:
    </label>
    <input type="text" id="numero_bl" name="numero_bl">

    <label for="numero_container">
        Container:
    </label>
    <input type="text" id="numero_container" name="numero_container">

    <label for="motorista">
        Nome do motorista:
    </label>
    <input type="text" name="motorista" id="motorista" list="listaMotoristas">

    <label for="placa">
        Placa:
    </label>
    <input type="text" name="placa" id="placa" list="listaPlacas">

    <label for="qnt_pallets">
        Quantidade de Pallets:
    </label>
    <input type="text" name="qnt_pallets" id="qnt_pallets">

    <label for="valor_nf">
        Valor da NF-e
    </label>
    <input type="text" name="valor_nf" id="valor_nf">

    <label for="data_entrada">
        Data de entrada:
    </label>
    <input type="date" name="data_entrada" id="data_entrada">

    <input type="submit" value="enviar">

</form>

</body>
</html>
