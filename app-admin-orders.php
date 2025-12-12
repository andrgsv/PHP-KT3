<?php require_once '../../core/init.php'; ?>

<h1>Поступившие заказы:</h1>
<a href='/admin'>Назад в админку</a>

<hr>
<?php foreach(Eshop::getOrders() as $order): ?>

<h2>Заказ номер: <?=htmlspecialchars($order->order_id)?></h2>
<p><b>Заказчик</b>: <?=htmlspecialchars($order->customer)?></p>
<p><b>Email</b>: <?=$order->email?></p>
<p><b>Телефон</b>: <?=$order->phone?></p>
<p><b>Адрес доставки</b>: <?=htmlspecialchars($order->address)?></p>
<p><b>Дата размещения заказа</b>: <?=$order->created?></p>
<h3>Купленные товары:</h3>

<table>
<tr>
    <th>N п/п</th>
    <th>Название</th>
    <th>Автор</th>
    <th>Год издания</th>
    <th>Цена, руб.</th>
    <th>Количество</th>
</tr>

<?php
$items = Eshop::getOrderedItems($order->order_id);
$n = 1; $total = 0;

foreach($items as $book):
    $qty = Basket::read()[$book->id] ?? 0; // хотя корзина очищена, но на всякий
    $sum = $book->price * $qty;
    $total += $sum;
?>

<tr>
    <td><?=$n++?></td>
    <td><?=htmlspecialchars($book->title)?></td>
    <td><?=htmlspecialchars($book->author)?></td>
    <td><?=$book->pubyear?></td>
    <td><?=$book->price?></td>
    <td><?=$qty?></td>
</tr>

<?php endforeach; ?>
</table>

<p>Всего товаров в заказе на сумму: <?=$total?> руб.</p>
<hr>

<?php endforeach; ?>