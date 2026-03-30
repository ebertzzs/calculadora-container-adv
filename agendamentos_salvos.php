<!DOCTYPE html>
<html lang="pt-BR">
<head>
  <meta charset="UTF-8">
  <title>Calculadora</title>
  <style>
    body { font-family: Arial; padding: 20px; }
    input { display: block; margin-bottom: 10px; }
    .resultado { margin-top: 20px; font-weight: bold; }
  </style>
</head>
<body>

<h2>Calcular Armazenagem</h2>

<form id="formCalc">
  <label>Data de Entrada:</label>
  <input type="date" name="data_entrada" required>

  <label>Quantidade de Pallets:</label>
  <input type="number" name="qnt_pallets" required>

  <label>Valor da NF:</label>
  <input type="number" name="valor_nf" step="0.01" required>

  <button type="submit">Calcular</button>
</form>

<div class="resultado" id="resultado"></div>

<script>
document.getElementById('formCalc').addEventListener('submit', function(e) {
  e.preventDefault();

  const formData = new FormData(this);

  fetch('calcular.php', {
    method: 'POST',
    body: formData
  })
  .then(res => res.json())
  .then(data => {

    document.getElementById('resultado').innerHTML = `
      <p>Dias: ${data.diffDays}</p>
      <p>Armazenagem: R$ ${data.valorArmazenagem}</p>
      <p>ADV: R$ ${data.ADV}</p>
      <p>Valor NFS-e: R$ ${data.resultadoFinal}</p>
      <p><strong>Valor Final: R$ ${data.valorFinal}</strong></p>

      <hr>

      <p>DUIMP: ${data.dados?.duimp ?? ''}</p>
      <p>Processo Interno: ${data.dados?.processo_interno ?? ''}</p>
      <p>Container: ${data.dados?.numero_container ?? ''}</p>
    `;
  })
  .catch(err => {
    console.error(err);
    alert('Erro ao calcular');
  });
});
</script>

</body>
</html>