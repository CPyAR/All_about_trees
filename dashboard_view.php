<?php
require('partials/head.php');
?>
<?php
require('partials/admin_nav.php');
?>
<?php
require('partials/header.php');
?>
<main class="container mt-4">
    <div class="d-flex justify-content-between align-items-center mb-4">
        <div>
            <h1>Admin Dashboard</h1>
            <p>Bem-vindo(a), Administrador</p>
        </div>
        <div>
            <a class="btn btn-light btn-sm" href="">Sair</a>
        </div>
    </div>

    <div class="row g-3 mb-4">
        <div class="col-md-3">
            <div class="card text-center">
                <div class="card-body">
                    <h5 class="card-title">Utilizadores</h5>
                    <p class="card-text fs-4">120</p>
                </div>
            </div>
        </div>
        <div class="col-md-3">
            <div class="card text-center">
                <div class="card-body">
                    <h5 class="card-title">Pedidos</h5>
                    <p class="card-text fs-4">34 em aberto</p>
                </div>
            </div>
        </div>
        <div class="col-md-3">
            <div class="card text-center">
                <div class="card-body">
                    <h5 class="card-title">Visitas</h5>
                    <p class="card-text fs-4">5.2k hoje</p>
                </div>
            </div>
        </div>
        <div class="col-md-3">
            <div class="card text-center">
                <div class="card-body">
                    <h5 class="card-title">Atividade</h5>
                    <p class="card-text fs-4">15 novos leads</p>
                </div>
            </div>
        </div>
    </div>

    <h2>Últimas ações</h2>
    <?php
    $dsn='mysql:host=localhost;port=3306;dbname=trees;charset=utf8mb4';
    try{
        $pdo=new PDO($dsn,'root');
        $statement= $pdo-> prepare("select * from utilizadores");
        $statement->execute();
        $posts = $statement->fetchAll(PDO::FETCH_ASSOC);
        foreach($posts as $post){
            echo "<li>" . $post['nome'] . " - " . $post['email'] . "</li>";
        }
    }catch(PDOException $e){
        echo "Erro: " . $e->getMessage();
    }
    
    ?>
    <table class="table table-striped">
        <thead>
            <tr>
                <th scope="col">#</th>
                <th scope="col">Descrição</th>
                <th scope="col">Data</th>
                <th scope="col">Status</th>
            </tr>
        </thead>
        <tbody>
            <tr>
                <th scope="row">1</th>
                <td>Usuário João criado</td>
                <td>16/03/2026</td>
                <td>Concluído</td>
            </tr>
            <tr>
                <th scope="row">2</th>
                <td>Pedido 452 processado</td>
                <td>16/03/2026</td>
                <td>Concluído</td>
            </tr>
            <tr>
                <th scope="row">3</th>
                <td>Produto X adicionado</td>
                <td>15/03/2026</td>
                <td>Pendente</td>
            </tr>
        </tbody>
    </table>
</main>
<?php
require('partials/footer.php');
?>
<?php
require('partials/footer.php');
?>