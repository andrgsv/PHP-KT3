<?php
session_start();

require_once 'Eshop.class.php';
require_once 'Book.class.php';
require_once 'Order.class.php';
require_once 'User.class.php';
require_once 'Basket.class.php';

$db = [
    'host' => DB['HOST'],
    'dbname' => DB['NAME'],
    'user' => DB['USER'],
    'pass' => DB['PASS']
];

Eshop::init($db);
Basket::init();

$path = parse_url($_SERVER['REQUEST_URI'], PHP_URL_PATH);
$admin_pages = ['/admin', '/admin/add_item_to_catalog', '/admin/save_item_to_catalog', '/admin/orders', '/admin/create_user', '/admin/save_user', '/admin/logout'];

if(in_array($path, $admin_pages) || strpos($path, '/admin') === 0){
    if(!Eshop::isAdmin()){
        header('Location: /enter.php');
        exit;
    }
}
?>






