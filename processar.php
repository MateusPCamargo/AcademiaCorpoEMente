<?php
include('db.php');

if (isset($_POST['cadastrar'])) {
    $nome = $_POST['nome'];
    $cpf = $_POST['cpf'];
    $data = $_POST['data_nasc'];
    $tel = $_POST['telefone'];
    $plano = $_POST['plano_id'];

    $sql = "INSERT INTO alunos (nome, cpf, data_nasc, telefone, plano_id) VALUES ('$nome', '$cpf', '$data', '$tel', '$plano')";
    $conn->query($sql);
    header("Location: index.php");
}

if (isset($_GET['excluir'])) {
    $id = $_GET['excluir'];
    $conn->query("DELETE FROM alunos WHERE id = $id");
    header("Location: index.php");
}
?>