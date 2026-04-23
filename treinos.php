<?php include('db.php'); ?>
<!DOCTYPE html>
<html lang="pt-br">
<head>
    <meta charset="UTF-8">
    <title>SaaS Academias - Professor</title>
    <style>
        body { font-family: sans-serif; margin: 40px; background: #f0f2f5; }
        .container { background: white; padding: 30px; border-radius: 12px; max-width: 800px; margin: auto; box-shadow: 0 4px 6px rgba(0,0,0,0.1); }
        .card-treino { background: #fff; border: 1px solid #ddd; padding: 15px; border-radius: 8px; margin-bottom: 15px; border-left: 6px solid #1a73e8; }
        select, input { padding: 10px; margin: 5px 0; border: 1px solid #ddd; border-radius: 4px; }
        button { background: #1a73e8; color: white; border: none; padding: 12px; border-radius: 6px; cursor: pointer; }
    </style>
</head>
<body>

<div class="container">
    <?php include('menu.php'); ?>
    <h2>Montar Novo Treino</h2>
    
    <form action="processar_treino.php" method="POST">
        <div style="display: grid; grid-template-columns: 1fr 1fr; gap: 10px;">
            <select name="aluno_id" required>
                <option value="">Selecione o Aluno</option>
                <?php
                $alunos = $conn->query("SELECT id, nome FROM alunos");
                while($a = $alunos->fetch_assoc()) echo "<option value='{$a['id']}'>{$a['nome']}</option>";
                ?>
            </select>
            <input type="text" name="nome_treino" placeholder="Nome do Treino (ex: Treino B)" required>
        </div>

        <div style="background: #f8f9fa; padding: 15px; border-radius: 8px; margin-top: 15px;">
            <h4>Adicionar Exercício</h4>
            <select name="aparelho_id" required>
                <?php
                $aps = $conn->query("SELECT * FROM aparelhos");
                while($ap = $aps->fetch_assoc()) echo "<option value='{$ap['id']}'>{$ap['nome']}</option>";
                ?>
            </select>
            <input type="number" name="series" placeholder="Séries" style="width: 80px;">
            <input type="number" name="repeticoes" placeholder="Reps" style="width: 80px;">
        </div>
        <br>
        <button type="submit" name="salvar_treino">Salvar Treino Completo</button>
    </form>

    <h3 style="margin-top: 40px;">Treinos Cadastrados</h3>
    <?php
    $treinos = $conn->query("SELECT t.*, a.nome as aluno_nome FROM treinos t JOIN alunos a ON t.aluno_id = a.id");
    while($t = $treinos->fetch_assoc()): ?>
        <div class="card-treino">
            <strong>Aluno:</strong> <?= $t['aluno_nome'] ?> | <strong>Treino:</strong> <?= $t['nome_treino'] ?>
            <ul style="margin: 10px 0 0 0; color: #555;">
                <?php
                $tid = $t['id'];
                $itens = $conn->query("SELECT at.*, ap.nome FROM aparelho_treino at JOIN aparelhos ap ON at.aparelho_id = ap.id WHERE at.treino_id = $tid");
                while($i = $itens->fetch_assoc()) {
                    echo "<li>{$i['nome']}: {$i['series']} x {$i['repeticoes']}</li>";
                }
                ?>
            </ul>
        </div>
    <?php endwhile; ?>
</div>

</body>
</html>