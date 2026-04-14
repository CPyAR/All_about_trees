<?php
function dd($value){


    echo "<pre>";
    var_dump($value);
    echo "</pre>";
    die();
}
function url_is($value):bool
{
    return $_SERVER['REQUEST_URI']===$value;
}

