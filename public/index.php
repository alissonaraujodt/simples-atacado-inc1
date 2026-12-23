<?php
declare(strict_types=1);

$arquivoDados = __DIR__ . '/../data/produtos.json';

if (!is_dir(dirname($arquivoDados))) {
    mkdir(dirname($arquivoDados), 0777, true);
}

$produtos = [];
if (is_file($arquivoDados)) {
    $conteudo = file_get_contents($arquivoDados);
    $decodificado = json_decode((string) $conteudo, true);
    if (is_array($decodificado)) {
        $produtos = $decodificado;
    }
}

$mensagem = '';

if ($_SERVER['REQUEST_METHOD'] === 'POST') {
    $nome = trim($_POST['nome'] ?? '');
    $variacao = trim($_POST['variacao'] ?? '');
    $precoCusto = (float) ($_POST['preco_custo'] ?? 0);
    $precoVenda = (float) ($_POST['preco_venda'] ?? 0);
    $quantidade = (int) ($_POST['quantidade_atual'] ?? 0);
    $minimo = (int) ($_POST['estoque_minimo'] ?? 5);

    if ($nome !== '' && $variacao !== '') {
        $produtos[] = [
            'id' => count($produtos) + 1,
            'nome' => $nome,
            'variacao' => $variacao,
            'preco_custo' => $precoCusto,
            'preco_venda' => $precoVenda,
            'quantidade_atual' => $quantidade,
            'estoque_minimo' => $minimo,
        ];

        file_put_contents(
            $arquivoDados,
            json_encode($produtos, JSON_PRETTY_PRINT | JSON_UNESCAPED_UNICODE)
        );

        header('Location: index.php?ok=1');
        exit;
    }

    $mensagem = 'Preencha nome e variação da peça.';
}
?>
<!DOCTYPE html>
<html lang="pt-BR">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>Simples Atacado — Incremento 1</title>
    <style>
        body { font-family: Arial, sans-serif; margin: 16px; max-width: 960px; }
        form { display: grid; gap: 10px; grid-template-columns: repeat(auto-fit, minmax(180px, 1fr)); margin-bottom: 24px; }
        input, button { padding: 10px; font-size: 14px; }
        button { cursor: pointer; }
        table { width: 100%; border-collapse: collapse; }
        th, td { border: 1px solid #ccc; padding: 8px; text-align: left; }
        .baixo { background: #ffe5e5; font-weight: bold; }
    </style>
</head>
<body>
    <h1>Simples Atacado — Cadastro e Estoque (Incremento 1)</h1>

    <?php if (isset($_GET['ok'])): ?>
        <p>Peça salva com sucesso.</p>
    <?php elseif ($mensagem !== ''): ?>
        <p><?= htmlspecialchars($mensagem, ENT_QUOTES, 'UTF-8') ?></p>
    <?php endif; ?>

    <form method="POST">
        <input type="text" name="nome" placeholder="Nome da peça" required>
        <input type="text" name="variacao" placeholder="Tamanho / Cor" required>
        <input type="number" step="0.01" name="preco_custo" placeholder="Custo (R$)" required>
        <input type="number" step="0.01" name="preco_venda" placeholder="Venda atacado (R$)" required>
        <input type="number" name="quantidade_atual" placeholder="Qtd inicial" required>
        <input type="number" name="estoque_minimo" value="5" placeholder="Mínimo" required>
        <button type="submit">Salvar peça</button>
    </form>

    <table>
        <thead>
            <tr>
                <th>Peça</th>
                <th>Variação</th>
                <th>Custo</th>
                <th>Venda</th>
                <th>Saldo</th>
                <th>Mínimo</th>
                <th>Status</th>
            </tr>
        </thead>
        <tbody>
            <?php foreach ($produtos as $p): ?>
                <?php $baixo = (int) $p['quantidade_atual'] <= (int) $p['estoque_minimo']; ?>
                <tr class="<?= $baixo ? 'baixo' : '' ?>">
                    <td><?= htmlspecialchars((string) $p['nome'], ENT_QUOTES, 'UTF-8') ?></td>
                    <td><?= htmlspecialchars((string) $p['variacao'], ENT_QUOTES, 'UTF-8') ?></td>
                    <td>R$ <?= number_format((float) $p['preco_custo'], 2, ',', '.') ?></td>
                    <td>R$ <?= number_format((float) $p['preco_venda'], 2, ',', '.') ?></td>
                    <td><?= (int) $p['quantidade_atual'] ?></td>
                    <td><?= (int) $p['estoque_minimo'] ?></td>
                    <td><?= $baixo ? 'Estoque baixo' : 'OK' ?></td>
                </tr>
            <?php endforeach; ?>
        </tbody>
    </table>
</body>
</html>