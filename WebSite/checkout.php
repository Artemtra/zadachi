> Artem:
<?php else: ?>
            <table>
                <thead>
                    <tr>
                        <th>Товар</th>
                        <th>Цена</th>
                        <th>Количество</th>
                        <th>Сумма</th>
                        <th>Действия</th>
                    </tr>
                </thead>
                <tbody>
                    <?php foreach ($cart_items as $item): ?>
                    <tr>
                        <td><?php echo $item['name']; ?></td>
                        <td><?php echo $item['price']; ?> руб.</td>
                        <td><?php echo $item['quantity']; ?></td>
                        <td><?php echo $item['subtotal']; ?> руб.</td>
                        <td>
                            <a href="cart.php?action=remove&id=<?php echo $item['id']; ?>">Удалить</a>
                        </td>
                    </tr>
                    <?php endforeach; ?>
                </tbody>
                <tfoot>
                    <tr>
                        <td colspan="3">Итого:</td>
                        <td colspan="2"><?php echo $cart_total; ?> руб.</td>
                    </tr>
                </tfoot>
            </table>

            <div class="cart-actions">
                <a href="cart.php?action=clear" class="btn">Очистить корзину</a>
                <a href="checkout.php" class="btn btn-primary">Оформить заказ</a>
            </div>
        <?php endif; ?>

        <a href="index.php" class="btn">Продолжить покупки</a>
    </main>
</body>
</html>
