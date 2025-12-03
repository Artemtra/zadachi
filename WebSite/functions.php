<?php
function getProducts($conn, $limit = null) {
    $sql = "SELECT * FROM products WHERE stock > 0";
    if ($limit) {
        $sql .= " LIMIT " . intval($limit);
    }
    $result = mysqli_query($conn, $sql);
    $products = [];
    while ($row = mysqli_fetch_assoc($result)) {
        $products[] = $row;
    }
    return $products;
}

function getProduct($conn, $id) {
    $sql = "SELECT * FROM products WHERE id = " . intval($id);
    $result = mysqli_query($conn, $sql);
    return mysqli_fetch_assoc($result);
}

function addToCart($product_id, $quantity = 1) {
    if (isset($_SESSION['cart'][$product_id])) {
        $_SESSION['cart'][$product_id] += $quantity;
    } else {
        $_SESSION['cart'][$product_id] = $quantity;
    }
}

function removeFromCart($product_id) {
    if (isset($_SESSION['cart'][$product_id])) {
        unset($_SESSION['cart'][$product_id]);
    }
}

function getCartTotal($conn) {
    $total = 0;
    if (!empty($_SESSION['cart'])) {
        foreach ($_SESSION['cart'] as $product_id => $quantity) {
            $product = getProduct($conn, $product_id);
            if ($product) {
                $total += $product['price'] * $quantity;
            }
        }
    }
    return $total;
}

function getCartItems($conn) {
    $items = [];
    if (!empty($_SESSION['cart'])) {
        foreach ($_SESSION['cart'] as $product_id => $quantity) {
            $product = getProduct($conn, $product_id);
            if ($product) {
                $product['quantity'] = $quantity;
                $product['subtotal'] = $product['price'] * $quantity;
                $items[] = $product;
            }
        }
    }
    return $items;
}

function createOrder($conn, $customer_data) {
    $cart_total = getCartTotal($conn);
    $sql = "INSERT INTO orders (customer_name, customer_email, customer_phone, total) 
            VALUES ('{$customer_data['name']}', '{$customer_data['email']}', 
                    '{$customer_data['phone']}', {$cart_total})";

    mysqli_query($conn, $sql);
    $order_id = mysqli_insert_id($conn);

    // Добавляем товары заказа
    $cart_items = getCartItems($conn);
    foreach ($cart_items as $item) {
        $sql = "INSERT INTO order_items (order_id, product_id, quantity, price) 
                VALUES ({$order_id}, {$item['id']}, {$item['quantity']}, {$item['price']})";
        mysqli_query($conn, $sql);

        // Уменьшаем количество на складе
        $sql = "UPDATE products SET stock = stock - {$item['quantity']} WHERE id = {$item['id']}";
        mysqli_query($conn, $sql);
    }

    // Очищаем корзину
    $_SESSION['cart'] = [];

    return $order_id;
}
?>