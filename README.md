# Calculadora de Pallets - ADV Transpoli

Gerenciador de tarefas para calcular automaticamente o valor de diaria dos containers/pallets.

## Funcionalidades

- Adicionar, editar e excluir tarefas de calculo
- Filtrar por status (Todos, Pendentes, Concluidos)
- Marcar tarefas como concluidas (define data de saida automaticamente)
- Calculo automatico de Armazenagem, ADV, ISS e Valor Final

## Formulas

### Armazenagem
```
diffDays = diasEntreSaidaEEntrada
y = diffDays * pallets
valorArmazenagem = y * valorArmazenagemUnitario (padrao: R$ 1,30)
```

### ADV (Ad Valorem)
```
A = valorNF / 28
B = A * diffDays
ADV = B * taxaADV (padrao: 0,0015)
```

### Resultado Final
```
resultadoFinal = valorArmazenagem + ADV
ISS = resultadoFinal * 0,05
valorFinal = resultadoFinal + ISS
```

## Requisitos

- PHP 7.4+
- MySQL 5.7+
- Apache ou servidor PHP embutido

## Instalacao

1. Importe o banco de dados:
```bash
mysql -u root < database.sql
```

2. Configure a conexao em `conexao.php` se necessario.

3. Inicie o servidor:
```bash
php -S localhost:8000
```

4. Acesse `http://localhost:8000` no navegador.

## Arquivos

- `index.php` - Pagina principal (gerenciador de tarefas)
- `api.php` - API backend (listar, adicionar, editar, excluir, toggle_status)
- `conexao.php` - Configuracao de conexao com MySQL
- `database.sql` - Schema do banco de dados
- `style.css` - Estilos da interface
