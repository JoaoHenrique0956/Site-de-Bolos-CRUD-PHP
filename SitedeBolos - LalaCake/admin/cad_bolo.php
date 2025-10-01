<?php
include_once("./layout/validacao.php");

$id = $_GET["id"] ?? "";
$titulo = "Novo";

// Campos do bolo
$nome = $_POST["nome"] ?? "";
$categoria_id = $_POST["categoria_id"] ?? "";
$descricao = $_POST["descricao"] ?? "";
$ingredientes = $_POST["ingredientes"] ?? "";
$preco_venda = $_POST["preco_venda"] ?? "";
$gluten = isset($_POST["gluten"]) ? 1 : 0;
$lactose = isset($_POST["lactose"]) ? 1 : 0;
$alergenicos = isset($_POST["alergenicos"]) ? 1 : 0;

// Salvar/alterar bolo
if ($_SERVER["REQUEST_METHOD"] === "POST") {
    try {
        if (is_numeric($_POST["bolo_id"]) && $_POST["bolo_id"] > 0) {
            // UPDATE
            $sql = "UPDATE produtos SET nome=?, descricao=?, ingredientes=?, preco_venda=?, gluten=?, lactose=?, alergenicos=?, categoria_id=? WHERE produto_id=?";
            $stmt = $conexao->prepare($sql);
            $stmt->bind_param(
                "sssddiiii",
                $nome,
                $descricao,
                $ingredientes,
                $preco_venda,
                $gluten,
                $lactose,
                $alergenicos,
                $categoria_id,
                $_POST["bolo_id"]
            );
            $stmt->execute();
        } else {
            // INSERT
            $sql = "INSERT INTO produtos (nome, descricao, ingredientes, preco_venda, gluten, lactose, alergenicos, categoria_id) VALUES (?, ?, ?, ?, ?, ?, ?, ?)";
            $stmt = $conexao->prepare($sql);
            $stmt->bind_param(
                "sssddiii",
                $nome,
                $descricao,
                $ingredientes,
                $preco_venda,
                $gluten,
                $lactose,
                $alergenicos,
                $categoria_id
            );
            $stmt->execute();
            $id = $conexao->insert_id;
        }

        header("Location: admbolo.php");
        exit;

    } catch (mysqli_sql_exception $e) {
        $erro = "Erro ao salvar: " . $e->getMessage();
    }
}

// SE ESTIVER EDITANDO
if (is_numeric($id) && $id > 0) {
    $sql = "SELECT * FROM produtos WHERE produto_id = ?";
    $stmt = $conexao->prepare($sql);
    $stmt->bind_param("i", $id);
    $stmt->execute();
    $resultado = $stmt->get_result();
    if ($linha = $resultado->fetch_object()) {
        $nome = $linha->nome;
        $descricao = $linha->descricao;
        $ingredientes = $linha->ingredientes;
        $preco_venda = $linha->preco_venda;
        $gluten = $linha->gluten;
        $lactose = $linha->lactose;
        $alergenicos = $linha->alergenicos;
        $categoria_id = $linha->categoria_id;
        $titulo = "Alterar";
    }
}

// Buscar categorias
$categorias = $conexao->query("SELECT * FROM categorias ORDER BY nome");
?>

<!doctype html>
<html lang="pt-BR" data-bs-theme="auto">
<head>
    <title>Sistema - Lalá Cake</title>
    <?php include_once("./layout/head.php"); ?>
</head>
<body>
<?php include_once("./layout/botao_tema.php"); ?>
<?php include_once("./layout/menu_principal.php"); ?>

<div class="container-fluid">
    <div class="row">
        <?php include_once("./layout/menu_lateral.php") ?>

        <main class="col-md-9 ms-sm-auto col-lg-10 px-md-4">

            <div class="d-flex justify-content-between flex-wrap flex-md-nowrap align-items-center pt-3 pb-2 mb-3 border-bottom">
                <h1 class="h2">Bolo - <?= $titulo ?></h1>
                <div class="btn-toolbar mb-2 mb-md-0">
                    <div class="btn-group me-2">
                        <a href="./cad_bolo.php" class="btn btn-sm btn-primary">Novo</a>
                        <a href="./admbolo.php" class="btn btn-sm btn-warning">Pesquisa</a>
                    </div>
                </div>
            </div>

            <?php if (isset($erro)) { ?>
                <div class="alert alert-danger"><?= $erro ?></div>
            <?php } ?>

            <div class="card">
                <div class="card-body">
                    <form method="POST" action="">
                        <input type="hidden" name="bolo_id" value="<?= $id ?>">

                        <div class="row">
                            <div class="col-md-7">
                                <div class="mb-3">
                                    <label for="nome" class="form-label">Nome</label>
                                    <input id="nome" name="nome" type="text" value="<?= $nome ?>" class="form-control" required>
                                </div>

                                <div class="mb-3">
                                    <label for="categoria_id" class="form-label">Categoria</label>
                                    <select id="categoria_id" name="categoria_id" class="form-control" required>
                                        <option value="">Selecione</option>
                                        <?php while ($cat = $categorias->fetch_object()): ?>
                                            <option value="<?= $cat->categoria_id ?>" <?= ($categoria_id == $cat->categoria_id) ? "selected" : "" ?>>
                                                <?= $cat->nome ?>
                                            </option>
                                        <?php endwhile; ?>
                                    </select>
                                </div>

                                <div class="mb-3">
                                    <label for="descricao" class="form-label">Descrição</label>
                                    <textarea id="descricao" name="descricao" class="form-control" required><?= $descricao ?></textarea>
                                </div>

                                <div class="mb-3">
                                    <label for="ingredientes" class="form-label">Ingredientes</label>
                                    <textarea id="ingredientes" name="ingredientes" class="form-control" required><?= $ingredientes ?></textarea>
                                </div>

                                <div class="mb-3">
                                    <label for="preco_venda" class="form-label">Preço</label>
                                    <input id="preco_venda" name="preco_venda" type="number" step="0.01" value="<?= $preco_venda ?>" class="form-control" required>
                                </div>

                                <div class="mb-3">
                                    <label class="form-label">Características</label><br>
                                    <input type="checkbox" name="gluten" <?= $gluten ? "checked" : "" ?>> Contém Glúten<br>
                                    <input type="checkbox" name="lactose" <?= $lactose ? "checked" : "" ?>> Contém Lactose<br>
                                    <input type="checkbox" name="alergenicos" <?= $alergenicos ? "checked" : "" ?>> Contém Alérgenos
                                </div>
                            </div>
                        </div>

                        <hr>
                        <button type="submit" class="btn btn-success">Salvar</button>
                    </form>
                </div>
            </div>

        </main>
    </div>
</div>

<?php include_once("./layout/script_js.php"); ?>
</body>
</html>
