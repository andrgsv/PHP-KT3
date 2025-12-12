<?php require_once '../core/init.php'; ?>
<p>Вернуться в <a href='/catalog'>каталог</a></p>
<h1>Ваша корзина</h1>
<?php

$items = Eshop::getItemsFromBasket();
$basket = Basket::read();
$total = 0;
$n = 1;
?>

<table>

<tr>
    <th>N п/п</th>
    <th>Название</th>
    <th>Автор</th>
    <th>Год издания</th>
    <th>Цена, руб.</th>
    <th>Количество</th>
    <th>Удалить</th>
</tr>
<?php foreach($items as $book):
    $qty = $basket[$book->id] ?? 0;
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
    <td><a href="/remove_item_from_basket?id=<?=$book->id?>">Удалить</a></td>
</tr>

<?php endforeach; ?>

</table>

<p>Всего товаров в корзине на сумму: <?=$total?> руб.</p>

<div style="text-align:center">
    <input type="button" value="Оформить заказ!" onclick="location.href='/create_order'" />
</div>