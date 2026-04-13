<?php

$con = mysqli_connect("localhost", "root", "", "form_agendamento");

if (mysqli_connect_errno()) {
    echo "Erro de conexao: " . mysqli_connect_error();
    exit;
}

mysqli_set_charset($con, "utf8mb4");
