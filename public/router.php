<?php
//dd($_SERVER);

//https://www.php.net/manual/en/function.var-dump.php
//https://www.php.net/manual/en/function.parse-str.php

$uri = parse_url($_SERVER["REQUEST_URI"])['path'];
//http://localhost:9090/about?ana separates query string from the path
//dd(parse_url($uri));

//Router
$routes = [
    '/'         => __DIR__ . '/index.php',
    '/album'    => MASTER_ROOT . 'src/controllers/album.php',
    '/about'    => MASTER_ROOT . 'src/controllers/about.php',
    '/contact'  => MASTER_ROOT . 'src/controllers/contact.php',
    '/sign_up'=>  MASTER_ROOT . 'src/controllers/sign_up.php',
    '/sign_in'=>  MASTER_ROOT . 'src/controllers/sign_in.php',
    '/tree_track'=> MASTER_ROOT . 'src/controllers/tree_track.php',
];

// function abort
function abort($status_code = 404)
{
    http_response_code($status_code);
    if (file_exists(MASTER_ROOT . "views/{$status_code}.php")) {
    require MASTER_ROOT ."views/{$status_code}.php";
    }
    // kill the execution
    die();
}


function route_to_controller($uri, $routes)
{
    // If the URI is just '/', STOP here and let the rest of index.php load.
    // DO NOT require index.php again.
    if ($uri === '/') {
        return; 
    }

    if (array_key_exists($uri, $routes)) {
        require $routes[$uri];
        exit(); // Stop index.php so it doesn't show home content on other pages
    } else {
        abort();
    }
}
// call the function
route_to_controller($uri,$routes);