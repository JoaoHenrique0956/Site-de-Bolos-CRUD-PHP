<?php
// Conexão com o banco
include_once("db/conexao.php");

// Buscar bolos com categoria
$sql = "SELECT p.produto_id, p.nome, p.descricao, p.preco_venda, c.nome AS categoria
        FROM produtos p
        LEFT JOIN categorias c ON p.categoria_id = c.categoria_id
        ORDER BY p.nome";
$resultado = $conexao->query($sql);
?>

<!doctype html>
<html lang="pt-BR">

<head>
    <?php include_once("./layout/head.php"); ?>
    <title>Lalá Cake - Nossos Bolos</title>
</head>

<body class="p-0">
    <!-- Menu original do frontend -->
    <?php include_once("./layout/nav.php"); ?>

    <main class="container py-5">
        <h1 class="mb-4 text-center">Nossos Bolos</h1>

        <?php if ($resultado && $resultado->num_rows > 0): ?>
            <div class="row row-cols-1 row-cols-md-3 g-4">
                <?php while ($bolo = $resultado->fetch_object()): ?>
                    <div class="col">
                        <div class="card h-100 shadow-sm">
                            <div class="card-body">
                                <h5 class="card-title"><?= htmlspecialchars($bolo->nome) ?></h5>
                                <h6 class="card-subtitle mb-2 text-muted"><?= htmlspecialchars($bolo->categoria ?? "Sem categoria") ?></h6>
                                <p class="card-text"><?= nl2br(htmlspecialchars($bolo->descricao)) ?></p>
                                <p class="card-text"><strong>Preço:</strong> R$ <?= number_format($bolo->preco_venda, 2, ',', '.') ?></p>
                            </div>
                        </div>
                    </div>
                <?php endwhile; ?>
            </div>
        <?php else: ?>
            <p class="text-center">Ainda não temos bolos cadastrados. Volte mais tarde!</p>
        <?php endif; ?>
    </main>

    <?php include_once("./layout/footer.php"); ?>
    <?php include_once("./layout/script-js.php"); ?>
</body>

</html>
