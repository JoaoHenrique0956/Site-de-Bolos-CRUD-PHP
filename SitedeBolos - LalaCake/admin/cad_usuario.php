<?php
include_once("./layout/validacao.php");

$id = $_GET["id"] ?? "";
$titulo = "Novo";
$nome = $_POST["nome"] ?? "";
$email = $_POST["email"] ?? "";
$senha = $_POST["senha"] ?? "";
$foto = $_FILES["foto"]["tmp_name"] ?? "";

if ($_SERVER["REQUEST_METHOD"] === "POST") {
  try {
    if (is_numeric($_POST["usuario_id"]) && $_POST["usuario_id"] > 0) {
      // UPDATE
      if (!empty($foto)) {
        $binario = file_get_contents($foto);
        $sql = "UPDATE usuarios SET nome=?, email=?, senha=?, foto=? WHERE usuario_id=?";
        $stmt = $conexao->prepare($sql);
        $stmt->bind_param("ssssi", $nome, $email, $senha, $binario, $_POST["usuario_id"]);
      } else {
        $sql = "UPDATE usuarios SET nome=?, email=?, senha=? WHERE usuario_id=?";
        $stmt = $conexao->prepare($sql);
        $stmt->bind_param("sssi", $nome, $email, $senha, $_POST["usuario_id"]);
      }
      $stmt->execute();

    } else {
      // INSERT
      if (!empty($foto)) {
        $binario = file_get_contents($foto);
        $sql = "INSERT INTO usuarios (nome, email, senha, foto) VALUES (?, ?, ?, ?)";
        $stmt = $conexao->prepare($sql);
        $stmt->bind_param("ssss", $nome, $email, $senha, $binario);
      } else {
        $sql = "INSERT INTO usuarios (nome, email, senha) VALUES (?, ?, ?)";
        $stmt = $conexao->prepare($sql);
        $stmt->bind_param("sss", $nome, $email, $senha);
      }
      $stmt->execute();
      $id = $conexao->insert_id;
    }

    header("Location: usuario.php");
    exit;

  } catch (mysqli_sql_exception $e) {
    $erro = "Erro ao salvar: " . $e->getMessage();
  }
}

// SE ESTIVER EDITANDO
if (is_numeric($id) && $id > 0) {
  $sql = "SELECT * FROM usuarios WHERE usuario_id = ?";
  $stmt = $conexao->prepare($sql);
  $stmt->bind_param("i", $id);
  $stmt->execute();
  $resultado = $stmt->get_result();
  if ($linha = $resultado->fetch_object()) {
    $nome = $linha->nome;
    $email = $linha->email;
    $senha = $linha->senha;
    $foto = $linha->foto;
    $titulo = "Alterar";
  }
}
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
          <h1 class="h2">Usuário - <?= $titulo ?></h1>
          <div class="btn-toolbar mb-2 mb-md-0">
            <div class="btn-group me-2">
              <a href="./cad_usuario.php" class="btn btn-sm btn-primary">Novo</a>
              <a href="./usuario.php" class="btn btn-sm btn-warning">Pesquisa</a>
            </div>
          </div>
        </div>

        <?php if (isset($erro)) { ?>
          <div class="alert alert-danger"><?= $erro ?></div>
        <?php } ?>

        <div class="card">
          <div class="card-body">
            <form method="POST" action="" enctype="multipart/form-data">
              <input type="hidden" name="usuario_id" value="<?= $id ?>">

              <div class="row">
                <div class="col-md-7">
                  <div class="mb-3">
                    <label for="nome" class="form-label">Nome</label>
                    <input id="nome" name="nome" type="text" value="<?= $nome ?>" class="form-control" required>
                  </div>
                  <div class="mb-3">
                    <label for="email" class="form-label">E-mail</label>
                    <input id="email" name="email" type="email" value="<?= $email ?>" class="form-control" required>
                  </div>
                  <div class="mb-3">
                    <label for="senha" class="form-label">Senha</label>
                    <input id="senha" name="senha" type="password" value="<?= $senha ?>" class="form-control" required>
                  </div>
                </div>

                <div class="col-md-5">
                  <label class="form-label" for="foto">Foto</label>
                  <input class="form-control" id="foto" name="foto" type="file" accept="image/png, image/jpeg">
                  <?php if (!empty($foto) && !is_string($foto)) { ?>
                    <img class="img-fluid mt-2" src="data:image/jpeg;base64,<?= base64_encode($foto) ?>">
                  <?php } ?>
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
