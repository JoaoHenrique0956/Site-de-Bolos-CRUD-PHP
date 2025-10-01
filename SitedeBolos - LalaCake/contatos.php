<?php
// contato.php
?>

<!doctype html>
<html lang="pt-BR">

<head>
    <?php include_once("./layout/head.php"); ?>
    <title>Lalá Cake - Contato</title>
    <!-- Importando Bootstrap Icons -->
    <link rel="stylesheet" href="https://cdn.jsdelivr.net/npm/bootstrap-icons@1.11.1/font/bootstrap-icons.css">
</head>

<body class="p-0">
    <?php include_once("./layout/nav.php"); ?>

    <main class="container py-5">
        <!-- Seção de Contato -->
        <section class="mb-5 text-center">
            <h2>Entre em Contato com João Henrique</h2>
            <p class="lead mx-auto" style="max-width:700px;">
                Você pode me encontrar nas redes abaixo ou visitar meus perfis profissionais e projetos:
            </p>

            <div class="d-flex justify-content-center gap-4 mt-4">
                <!-- GitHub -->
                <a href="https://github.com/joaohenrique0956" target="_blank" class="text-dark fs-2">
                    <i class="bi bi-github"></i>
                </a>

                <!-- LinkedIn -->
                <a href="https://www.linkedin.com/in/jo%C3%A3o-henrique-mendes-oliveira-633ab5377?utm_source=share&utm_campaign=share_via&utm_content=profile&utm_medium=android_app" 
                   target="_blank" class="text-primary fs-2">
                    <i class="bi bi-linkedin"></i>
                </a>

                <!-- Instagram -->
                <a href="https://www.instagram.com/joao.mnds09?igsh=MXJjanphdmxtbjIxZQ==" target="_blank" class="text-danger fs-2">
                    <i class="bi bi-instagram"></i>
                </a>
            </div>
        </section>
    </main>

    <?php include_once("./layout/footer.php"); ?>
    <?php include_once("./layout/script-js.php"); ?>
</body>

</html>
