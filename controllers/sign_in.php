<?php
session_start();
require( MASTER_ROOT . "views/sign_in_view.php");
?>
<?php

ini_set('display_errors', 1);
error_reporting(E_ALL);



try {
    // Ligação à BD
    $dsn = "mysql:host=127.0.0.1;dbname=db_all_about_trees;charset=utf8";
    $pdo = new PDO($dsn, 'root', '');
    $pdo->setAttribute(PDO::ATTR_ERRMODE, PDO::ERRMODE_EXCEPTION);

    // Só processa se for POST
    if ($_SERVER["REQUEST_METHOD"] == "POST") {

        $email    = $_POST['email'] ?? '';
        $password = $_POST['password'] ?? '';

        // 1️⃣ Verificar se o email existe
        $statement = $pdo->prepare("
            SELECT email, password 
            FROM users 
            WHERE email = :email 
            LIMIT 1
        ");

        $statement->execute([':email' => $email]);
        $user = $statement->fetch(PDO::FETCH_ASSOC);

        // 2️⃣ Se o email não existir → erro
        if (!$user) {
            header("Location: unauthorized.php?error=email_not_found");
            exit();
        }

        // 3️⃣ Verificar password
        if (!password_verify($password, $user['password'])) {
            header("Location: unauthorized.php?error=wrong_password");
            exit();
        }

        // 4️⃣ Login válido → criar sessão
        session_regenerate_id(true);
        $_SESSION['logged_in'] = true;
        $_SESSION['email'] = $user['email'];

        header("Location: dashboard.php");
        exit();
    }

} catch (PDOException $e) {
    echo "Database error: " . $e->getMessage();
}
// function die and dump
//function dd ($value) {
//    echo "<pre>";
//    var_dump($value);
//    echo "</pre>";
//    die();
//    }
//dd($_SERVER);
//?><?php
