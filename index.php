<?php include('db.php'); ?>
<!DOCTYPE html>
<html lang="pt-br">
<head>
    <meta charset="UTF-8">
    <title>SaaS Academias - Proprietário</title>
    <style>
        body { font-family: 'Segoe UI', Tahoma, Geneva, Verdana, sans-serif; margin: 40px; background: #f0f2f5; }
        .container { background: white; padding: 30px; border-radius: 12px; max-width: 800px; margin: auto; box-shadow: 0 4px 6px rgba(0,0,0,0.1); }
        h2, h3 { color: #1a73e8; }
        input, select { width: 100%; padding: 12px; margin: 8px 0; border: 1px solid #ddd; border-radius: 6px; box-sizing: border-box; }
        button { background: #28a745; color: white; border: none; padding: 12px 25px; border-radius: 6px; cursor: pointer; width: 100%; font-size: 16px; }
        button:hover { background: #218838; }
        table { width: 100%; border-collapse: collapse; margin-top: 20px; }
        th, td { padding: 12px; border-bottom: 1px solid #eee; text-align: left; }
        th { background: #f8f9fa; }
        .badge { background: #e8f0fe; color: #1967d2; padding: 4px 8px; border-radius: 4px; font-size: 12px; }
    </style>
</head>
<body>

<div class="container">
    <?php include('menu.php'); ?>
    
    <h2>Cadastrar Aluno</h2>
    <form action="processar.php" method="POST">
        <input type="text" name="nome" placeholder="Nome do Aluno" required>
        <input type="text" name="cpf" placeholder="CPF" required>
        <input type="date" name="data_nasc" required>
        <input type="text" name="telefone" placeholder="Telefone">
        
        <label>Selecionar Plano:</label>
        <select name="plano_id" required>
            <?php
            $planos = $conn->query("SELECT * FROM planos");
            while($p = $planos->fetch_assoc()) {
                echo "<option value='{$p['id']}'>{$p['nome']} (R$ {$p['valor']})</option>";
            }
            ?>
        </select>
        <button type="submit" name="cadastrar">Finalizar Cadastro</button>
    </form>

    <hr style="margin: 40px 0; border: 0; border-top: 1px solid #eee;">

    <h3>Alunos Ativos</h3>
    <table>
        <tr>
            <th>Nome</th>
            <th>Plano</th>
            <th>Ações</th>
        </tr>
        <?php
        $res = $conn->query("SELECT a.*, p.nome as nome_plano FROM alunos a JOIN planos p ON a.plano_id = p.id");
        while($row = $res->fetch_assoc()): ?>
        <tr>
            <td><?= $row['nome'] ?></td>
            <td><span class="badge"><?= $row['nome_plano'] ?></span></td>
            <td><a href="processar.php?excluir=<?= $row['id'] ?>" style="color:#d93025; text-decoration:none;">Remover</a></td>
        </tr>
        <?php endwhile; ?>
    </table>

    <h3 style="margin-top: 40px;">Aparelhos na Academia</h3>
    <div style="display: flex; gap: 10px; flex-wrap: wrap;">
        <?php
        $aps = $conn->query("SELECT * FROM aparelhos");
        while($ap = $aps->fetch_assoc()): ?>
            <div style="background:#f8f9fa; border:1px solid #ddd; padding:10px; border-radius:8px;">
                <strong><?= $ap['nome'] ?></strong><br>
                <small>Status: <?= $ap['estado_conservacao'] ?></small>
            </div>
        <?php endwhile; ?>
    </div>
</div>

</body>
</html>