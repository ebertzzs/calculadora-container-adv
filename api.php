<?php

require 'conexao.php';

header('Content-Type: application/json; charset=utf-8');
date_default_timezone_set('America/Sao_Paulo');

$action = $_REQUEST['action'] ?? '';

switch ($action) {

    case 'listar':
        $filtro = $_GET['filtro'] ?? 'todos';
        $sql = "SELECT * FROM tarefas";
        if ($filtro === 'pendente') {
            $sql .= " WHERE status = 'pendente'";
        } elseif ($filtro === 'concluido') {
            $sql .= " WHERE status = 'concluido'";
        }
        $sql .= " ORDER BY created_at DESC";

        $result = mysqli_query($con, $sql);
        $tarefas = [];

        while ($row = mysqli_fetch_assoc($result)) {
            $row['calculo'] = calcular($row);
            $tarefas[] = $row;
        }

        echo json_encode(['success' => true, 'tarefas' => $tarefas]);
        break;

    case 'adicionar':
        $descricao = trim($_POST['descricao'] ?? '');
        $data_entrada = $_POST['data_entrada'] ?? '';
        $data_saida = $_POST['data_saida'] ?? '';
        $pallets = (int)($_POST['pallets'] ?? 1);
        $valor_nf = (float)($_POST['valor_nf'] ?? 0);
        $valor_armazenagem_unitario = (float)($_POST['valor_armazenagem_unitario'] ?? 1.30);
        $taxa_adv = (float)($_POST['taxa_adv'] ?? 0.0015);

        if ($descricao === '' || $data_entrada === '' || $pallets <= 0) {
            echo json_encode(['success' => false, 'message' => 'Preencha todos os campos obrigatorios.']);
            exit;
        }

        $data_saida_sql = ($data_saida !== '') ? "'" . mysqli_real_escape_string($con, $data_saida) . "'" : "NULL";

        $sql = sprintf(
            "INSERT INTO tarefas (descricao, data_entrada, data_saida, pallets, valor_nf, valor_armazenagem_unitario, taxa_adv)
             VALUES ('%s', '%s', %s, %d, %.2f, %.2f, %.6f)",
            mysqli_real_escape_string($con, $descricao),
            mysqli_real_escape_string($con, $data_entrada),
            $data_saida_sql,
            $pallets,
            $valor_nf,
            $valor_armazenagem_unitario,
            $taxa_adv
        );

        if (mysqli_query($con, $sql)) {
            $id = mysqli_insert_id($con);
            $row = mysqli_fetch_assoc(mysqli_query($con, "SELECT * FROM tarefas WHERE id = $id"));
            $row['calculo'] = calcular($row);
            echo json_encode(['success' => true, 'tarefa' => $row]);
        } else {
            echo json_encode(['success' => false, 'message' => 'Erro ao salvar.']);
        }
        break;

    case 'editar':
        $id = (int)($_POST['id'] ?? 0);
        $descricao = trim($_POST['descricao'] ?? '');
        $data_entrada = $_POST['data_entrada'] ?? '';
        $data_saida = $_POST['data_saida'] ?? '';
        $pallets = (int)($_POST['pallets'] ?? 1);
        $valor_nf = (float)($_POST['valor_nf'] ?? 0);
        $valor_armazenagem_unitario = (float)($_POST['valor_armazenagem_unitario'] ?? 1.30);
        $taxa_adv = (float)($_POST['taxa_adv'] ?? 0.0015);

        if ($id <= 0 || $descricao === '' || $data_entrada === '' || $pallets <= 0) {
            echo json_encode(['success' => false, 'message' => 'Dados invalidos.']);
            exit;
        }

        $data_saida_sql = ($data_saida !== '') ? "'" . mysqli_real_escape_string($con, $data_saida) . "'" : "NULL";

        $sql = sprintf(
            "UPDATE tarefas SET
                descricao = '%s',
                data_entrada = '%s',
                data_saida = %s,
                pallets = %d,
                valor_nf = %.2f,
                valor_armazenagem_unitario = %.2f,
                taxa_adv = %.6f
             WHERE id = %d",
            mysqli_real_escape_string($con, $descricao),
            mysqli_real_escape_string($con, $data_entrada),
            $data_saida_sql,
            $pallets,
            $valor_nf,
            $valor_armazenagem_unitario,
            $taxa_adv,
            $id
        );

        if (mysqli_query($con, $sql)) {
            $row = mysqli_fetch_assoc(mysqli_query($con, "SELECT * FROM tarefas WHERE id = $id"));
            $row['calculo'] = calcular($row);
            echo json_encode(['success' => true, 'tarefa' => $row]);
        } else {
            echo json_encode(['success' => false, 'message' => 'Erro ao atualizar.']);
        }
        break;

    case 'excluir':
        $id = (int)($_POST['id'] ?? 0);
        if ($id <= 0) {
            echo json_encode(['success' => false, 'message' => 'ID invalido.']);
            exit;
        }
        if (mysqli_query($con, "DELETE FROM tarefas WHERE id = $id")) {
            echo json_encode(['success' => true]);
        } else {
            echo json_encode(['success' => false, 'message' => 'Erro ao excluir.']);
        }
        break;

    case 'toggle_status':
        $id = (int)($_POST['id'] ?? 0);
        if ($id <= 0) {
            echo json_encode(['success' => false, 'message' => 'ID invalido.']);
            exit;
        }
        $row = mysqli_fetch_assoc(mysqli_query($con, "SELECT status FROM tarefas WHERE id = $id"));
        if (!$row) {
            echo json_encode(['success' => false, 'message' => 'Tarefa nao encontrada.']);
            exit;
        }
        $novo_status = ($row['status'] === 'pendente') ? 'concluido' : 'pendente';
        $data_saida_update = ($novo_status === 'concluido') ? ", data_saida = CURDATE()" : ", data_saida = NULL";

        if (mysqli_query($con, "UPDATE tarefas SET status = '$novo_status' $data_saida_update WHERE id = $id")) {
            $updated = mysqli_fetch_assoc(mysqli_query($con, "SELECT * FROM tarefas WHERE id = $id"));
            $updated['calculo'] = calcular($updated);
            echo json_encode(['success' => true, 'tarefa' => $updated]);
        } else {
            echo json_encode(['success' => false, 'message' => 'Erro ao atualizar status.']);
        }
        break;

    default:
        echo json_encode(['success' => false, 'message' => 'Acao invalida.']);
        break;
}

function calcular($row) {
    $entrada = new DateTime($row['data_entrada']);
    $saida = $row['data_saida'] ? new DateTime($row['data_saida']) : new DateTime();

    $diffDays = $entrada->diff($saida)->days;
    if ($diffDays == 0) $diffDays = 1;

    $pallets = (float)$row['pallets'];
    $valorNota = (float)$row['valor_nf'];
    $valorArmazenagemInput = (float)$row['valor_armazenagem_unitario'];
    $taxaADV = (float)$row['taxa_adv'];

    // Formula 1: Armazenagem
    $y = $diffDays * $pallets;
    $valorArmazenagem = $y * $valorArmazenagemInput;

    // Formula 2: ADV
    $A = $valorNota / 28;
    $B = $A * $diffDays;
    $ADV = $B * $taxaADV;

    // Formula 3: Resultado final
    $resultadoFinal = $valorArmazenagem + $ADV;
    $iss = $resultadoFinal * 0.05;
    $valorFinal = $resultadoFinal + $iss;

    return [
        'diffDays' => $diffDays,
        'valorArmazenagem' => round($valorArmazenagem, 2),
        'ADV' => round($ADV, 2),
        'resultadoFinal' => round($resultadoFinal, 2),
        'iss' => round($iss, 2),
        'valorFinal' => round($valorFinal, 2),
    ];
}

mysqli_close($con);
