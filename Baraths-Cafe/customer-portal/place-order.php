    <?php
    ob_start();
    require_once 'includes/functions.php';

    if (session_status() === PHP_SESSION_NONE) {
        session_start();
    }

    if (!is_logged_in()) {
        flash('error', 'Please sign in before placing your order.');
        redirect('login.php');
    }

    if ($_SERVER['REQUEST_METHOD'] !== 'POST' || empty($_SESSION['cart'])) {
        redirect('cart.php');
    }

    $name = trim($_POST['customer_name'] ?? '');
    $phone = trim($_POST['phone'] ?? '');
    $address = trim($_POST['address'] ?? '');
    $paymentMethod = $_POST['payment_method'] ?? '';

    if (
        $name === '' ||
        $phone === '' ||
        $address === '' ||
        !in_array($paymentMethod, ['Cash on Delivery', 'UPI'], true)
    ) {
        flash('error', 'Please enter all required details.');
        redirect('checkout.php');
    }

    $pdo = db();

    try {
        $pdo->beginTransaction();

        $cartItems = [];
        $total = 0;

        foreach ($_SESSION['cart'] as $itemId => $cartItem) {

            $stmt = $pdo->prepare(
                "SELECT id, name, price
                FROM menu_items
                WHERE id = ? AND is_available = 1"
            );

            $stmt->execute([(int) $itemId]);
            $item = $stmt->fetch();

            if (!$item) {
                throw new Exception('A selected menu item is unavailable.');
            }

            $quantity = max(1, (int) $cartItem['quantity']);
            $price = (float) $item['price'];
            $subtotal = $price * $quantity;

            $total += $subtotal;

            $cartItems[] = [
                'id' => (int) $item['id'],
                'name' => $item['name'],
                'price' => $price,
                'quantity' => $quantity,
                'subtotal' => $subtotal
            ];
        }

        $stmt = $pdo->prepare(
            "INSERT INTO orders
            (user_id, customer_name, phone, delivery_address,
            total_amount, payment_method)
            VALUES (?, ?, ?, ?, ?, ?)"
        );

        $stmt->execute([
            (int) $_SESSION['user_id'],
            $name,
            $phone,
            $address,
            $total,
            $paymentMethod
        ]);

        $orderId = (int) $pdo->lastInsertId();

        $itemStmt = $pdo->prepare(
            "INSERT INTO order_items
            (order_id, menu_item_id, item_name, quantity, price, subtotal)
            VALUES (?, ?, ?, ?, ?, ?)"
        );

        foreach ($cartItems as $item) {
            $itemStmt->execute([
                $orderId,
                $item['id'],
                $item['name'],
                $item['quantity'],
                $item['price'],
                $item['subtotal']
            ]);
        }

        $pdo->commit();

        unset($_SESSION['cart']);

        redirect('order-success.php?id=' . $orderId);

    } catch (Throwable $e) {

        if ($pdo->inTransaction()) {
            $pdo->rollBack();
        }

        flash('error', 'Unable to place your order. Please try again.');
        redirect('checkout.php');
    }DomainException::fromException($e);