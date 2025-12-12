<?php require_once '../core/init.php'; ?>

<h1>Каталог товаров</h1>
<p class='admin'><a href='/admin'>админка</a></p>
<p>Товаров в <a href='/basket'>корзине</a>: <?=array_sum(array_slice(Basket::read(),1))?></p>

<table>
<tr>
    <th>Название</th>
    <th>Автор</th>
    <th>Год издания</th>
    <th>Цена, руб.</th>
    <th>В корзину</th>
</tr>

<?php foreach(Eshop::getItemsFromCatalog() as $book): ?>

<tr>
    <td><?=htmlspecialchars($book->title)?></td>
    <td><?=htmlspecialchars($book->author)?></td>
    <td><?=$book->pubyear?></td>
    <td><?=$book->price?></td>
    <td><a href="/add_item_to_basket?id=<?=$book->id?>">В корзину</a></td>
</tr>

<?php endforeach; ?>

</table>





