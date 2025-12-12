<?php

require_once '../../core/init.php';

if($_POST){
    $b = new Book();
    $b->title = trim($_POST['title']);
    $b->author = trim($_POST['author']);
    $b->pubyear = (int)$_POST['pubyear'];
    $b->price = (float)$_POST['price'];
    if(Eshop::addItemToCatalog($b)){
        header('Location: /admin');
    }else{
        echo 'Ошибка';
    }
}

?>