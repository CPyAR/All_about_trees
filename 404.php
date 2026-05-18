<?php
require('partials/head.php');    //Carrega o <head> do site
?>
<?php
require('partials/nav.php');      //Carrega a barra de navegação/menu do site
?>
<?php
require('partials/header.php');   //Carrega o cabeçalho visual 
?>
<!DOCTYPE html>
<html lang="en" >
<head>
    <meta charset="UTF-8">  //Permite usar acentos e caracteres especiais
    <!-- Bootstrap 5 CSS & JS -->
    <meta name="viewport" content="width=device-width, initial-scale=1.0">  // Faz a página funcionar bem em telemóveis/tablets
    <title>My project...</title>
    <link
        href="https://cdn.jsdelivr.net/npm/bootstrap@5.3.2/dist/css/bootstrap.min.css"
        rel="stylesheet"
    />
    <script
        src="https://cdn.jsdelivr.net/npm/bootstrap@5.3.2/dist/js/bootstrap.bundle.min.js"
        defer
    >
    </script>
</head>
<body class="h-full">

<div class="min-h-full text-center mt-5">

    <!-- Cabeçalho existente -->
    <h1>404 Not Found</h1>
    <p>This URL doesn’t exist.</p>

    <!-- Caixa de texto explicativa do erro -->
    <div class="alert alert-warning mt-3" role="alert">
        <!-- Esta é a caixa de alerta que explica o erro ao utilizador -->
        Sorry, the page you tried to access does not exist.
    </div>

    <!-- Botão para voltar -->
    <a href="javascript:history.back()" class="btn btn-light mb-3 btn-sm">
        Go Back
        <!-- Botão que permite ao utilizador voltar à página anterior -->
    </a>

</div><!--menu ,footer e depois shearch-->

</body>
</html>

<?php
require('partials/footer.php');  // Carrega o rodapé do site
?>