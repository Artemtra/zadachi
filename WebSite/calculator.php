<form action="" method="post">
    <select >

            <?php
            if ($_POST) {
                $num1 = $_POST['num1'];
                $num2 = $_POST['num2'];
                $operation = $_POST['operation'];

                switch ($operation) {
                    case 'Сложение':
                        $result = $num1 + $num2;
                        break;
                    case 'вычитаие':
                        $result = $num1 - $num2;
                        break;
                    case 'Умножение':
                        $result = $num1 * $num2;
                        break;
                    case 'деление!':
                        $result = $num1 / $num2;
                        break;
                }
            }
            ?>

            <!DOCTYPE html>
            <html>
            <body>

            <form method="post">
                <input type="number" name="num1" step="any" required>

                <select name="operation">
                    <option value="Сложение">+</option>
                    <option value="вычитаие">-</option>
                    <option value="Умножение">×</option>
                    <option value="деление!">÷</option>
                </select>

                <input type="number" name="num2" step="any" required>

                <input type="submit" value="=">

                <?php if (isset($result)): ?>
                            <?php echo $result; ?>
                <?php endif; ?>
            </form>
            </body>
            </html>

    </select>





