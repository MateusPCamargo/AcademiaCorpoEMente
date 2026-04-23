<?php
include('db.php');

if (isset($_POST['salvar_treino'])) {
    $aluno_id = $_POST['aluno_id'];
    $nome_treino = $_POST['nome_treino'];
    $aparelho_id = $_POST['aparelho_id'];
    $series = $_POST['series'];
    $repeticoes = $_POST['repeticoes'];

    $sql_t = "INSERT INTO treinos (aluno_id, nome_treino) VALUES ('$aluno_id', '$nome_treino')";
    
    if ($conn->query($sql_t) === TRUE) {
        $last_id = $conn->insert_id;
        $sql_at = "INSERT INTO aparelho_treino (treino_id, aparelho_id, series, repeticoes) 
                   VALUES ('$last_id', '$aparelho_id', '$series', '$repeticoes')";
        $conn->query($sql_at);
        header("Location: treinos.php");
    }
}
?>