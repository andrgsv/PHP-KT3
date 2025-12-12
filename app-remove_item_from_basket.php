<?php
require_once '../core/init.php';
if(isset($_GET['id'])) Eshop::removeItemFromBasket($_GET['id']);
header('Location: /basket');
?>


