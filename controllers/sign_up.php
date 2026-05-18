<?php
require("views/sign_up_view.php");
?>
<?php

$name = $_GET['name'];
$email = $_GET['email'];
$password = $_GET['password'];

if (isset($_POST['submit'])) {
    try {
        // Definir DSN
        $dsn = "mysql:host=127.0.0.1;dbname=db_all_about_trees;charset=utf8";

        // Criar ligação PDO
        $pdo = new PDO($dsn, 'root', '');

        // Query correta com placeholders
        $statement = $pdo->prepare("
            INSERT INTO users (username, password, email)
            VALUES (:username, :password, :email)
        ");

        // Executar query
        $statement->execute([
            ':username' => $name,
            ':password' => $password,
            ':email'    => $email,
            ':avatar'=> $avatar
        ]);

        echo "Registo inserido com sucesso";

    } catch (PDOException $e) {
        echo "Database error: " . $e->getMessage();
    }


} else {
    echo "Acesso inválido. Submete o formulário primeiro.";
}
// function die and dump
//function dd ($value) {
//    echo "<pre>";
//    var_dump($value);
//    echo "</pre>";
//    die();
//    }
//dd($_SERVER);
//?>