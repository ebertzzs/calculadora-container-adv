<?php


$con = mysqli_connect("localhost","root","","form_agendamento");

if (mysqli_connect_errno()){
    echo "erro de conexao: " . mysqli_connect_error();
}