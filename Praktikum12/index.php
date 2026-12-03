<?php

// varibel scope
$x = 10;

function tampil(){
    global $x;
    return $x;
}

// variabel superglobal => array associative

$_GET['nama'] = "doni";

var_dump($x);
var_dump($_GET);

?>
?>