<?php

require_once '../../core/init.php';

if($_POST){
    $u = new User();
    $u->login = trim($_POST['login']);
    $u->password = $_POST['password'];
    $u->email = trim($_POST['email']);
    if(Eshop::userAdd($u)){
        echo 'Пользователь добавлен';
    }else{
        echo 'Ошибка';
    }
}

?>