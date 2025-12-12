<?php
require_once '../core/init.php';
if(isset($_GET['id'])) Eshop::addItemToBasket($_GET['id']);
header('Location: /catalog');
?>

