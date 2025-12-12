<?php

require_once '../core/init.php';

if($_POST){
    $order = new Order();
    $b = Basket::read();
    $order->order_id = $b['order-id'];
    $order->customer = trim($_POST['customer']);
    $order->email = trim($_POST['email']);
    $order->phone = trim($_POST['phone']);
    $order->address = trim($_POST['address']);
    $order->created = date('Y-m-d H:i:s');
    unset($b['order-id']);
    $order->items = $b;

    if(Eshop::saveOrder($order)){
        echo '<h2>Заказ оформлен!</h2><a href="/catalog">В каталог</a>';
    }else{
        echo 'Ошибка';
    }
}

?>