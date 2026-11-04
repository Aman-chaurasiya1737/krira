<?php
/**
 * Shopping Cart Manager (Session-based)
 */

require_once __DIR__ . '/products_data.php';

class Cart {
    public function __construct() {
        if (!isset($_SESSION['cart'])) {
            $_SESSION['cart'] = [];
        }
        if (!isset($_SESSION['coupon'])) {
            $_SESSION['coupon'] = null;
        }
    }

    /**
     * Generate unique cart key based on product ID and selected size
     */
    private function getCartKey(int $productId, string $size): string {
        return $productId . '_' . strtoupper(trim($size));
    }

    /**
     * Add item to cart
     */
    public function add(int $productId, string $size = 'M', int $quantity = 1): array {
        $product = getProductById($productId);
        if (!$product) {
            return ['success' => false, 'message' => 'Product not found.'];
        }

        $size = in_array(strtoupper($size), $product['sizes']) ? strtoupper($size) : ($product['sizes'][0] ?? 'M');
        $key = $this->getCartKey($productId, $size);

        if (isset($_SESSION['cart'][$key])) {
            $_SESSION['cart'][$key]['quantity'] += max(1, $quantity);
        } else {
            $_SESSION['cart'][$key] = [
                'cart_key'   => $key,
                'product_id' => $productId,
                'name'       => $product['name'],
                'category'   => $product['category'],
                'price'      => $product['price'],
                'image'      => $product['image'],
                'fabric'     => $product['fabric'],
                'size'       => $size,
                'quantity'   => max(1, $quantity),
            ];
        }

        return [
            'success'     => true,
            'message'     => 'Added ' . htmlspecialchars($product['name']) . ' (Size ' . $size . ') to your bag!',
            'cart_count'  => $this->getTotalCount(),
            'cart_total'  => $this->getTotal(),
            'item'        => $_SESSION['cart'][$key]
        ];
    }

    /**
     * Update item quantity
     */
    public function update(string $cartKey, int $quantity): array {
        if ($quantity <= 0) {
            return $this->remove($cartKey);
        }

        if (isset($_SESSION['cart'][$cartKey])) {
            $_SESSION['cart'][$cartKey]['quantity'] = $quantity;
            return [
                'success'    => true,
                'cart_count' => $this->getTotalCount(),
                'subtotal'   => $this->getSubtotal(),
                'total'      => $this->getTotal(),
                'item_total' => $_SESSION['cart'][$cartKey]['price'] * $quantity
            ];
        }

        return ['success' => false, 'message' => 'Item not found in cart.'];
    }

    /**
     * Remove item from cart
     */
    public function remove(string $cartKey): array {
        if (isset($_SESSION['cart'][$cartKey])) {
            unset($_SESSION['cart'][$cartKey]);
            return [
                'success'    => true,
                'message'    => 'Item removed from bag.',
                'cart_count' => $this->getTotalCount(),
                'subtotal'   => $this->getSubtotal(),
                'total'      => $this->getTotal()
            ];
        }

        return ['success' => false, 'message' => 'Item not in cart.'];
    }

    /**
     * Clear all items in cart
     */
    public function clear(): void {
        $_SESSION['cart'] = [];
        $_SESSION['coupon'] = null;
    }

    /**
     * Get all cart items
     */
    public function getItems(): array {
        return $_SESSION['cart'] ?? [];
    }

    /**
     * Get total number of individual items in cart
     */
    public function getTotalCount(): int {
        $count = 0;
        foreach ($this->getItems() as $item) {
            $count += (int)$item['quantity'];
        }
        return $count;
    }

    /**
     * Calculate Subtotal
     */
    public function getSubtotal(): float {
        $subtotal = 0.0;
        foreach ($this->getItems() as $item) {
            $subtotal += ($item['price'] * $item['quantity']);
        }
        return $subtotal;
    }

    /**
     * Apply coupon code
     */
    public function applyCoupon(string $code): array {
        $code = strtoupper(trim($code));
        if ($code === 'UTSAV20') {
            $_SESSION['coupon'] = [
                'code' => 'UTSAV20',
                'type' => 'percent',
                'value' => 20,
                'description' => 'Festive 20% Off'
            ];
            return ['success' => true, 'message' => 'Coupon UTSAV20 applied! You saved 20%.'];
        } elseif ($code === 'KRIRA500' || $code === 'SUHAAN500') {
            $_SESSION['coupon'] = [
                'code' => 'KRIRA500',
                'type' => 'fixed',
                'value' => 500,
                'description' => 'Flat ₹500 Off'
            ];
            return ['success' => true, 'message' => 'Coupon KRIRA500 applied! Flat ₹500 off.'];
        }

        return ['success' => false, 'message' => 'Invalid coupon code. Try "UTSAV20" or "KRIRA500".'];
    }

    /**
     * Remove current coupon
     */
    public function removeCoupon(): void {
        $_SESSION['coupon'] = null;
    }

    /**
     * Get active coupon details
     */
    public function getCoupon(): ?array {
        return $_SESSION['coupon'] ?? null;
    }

    /**
     * Calculate discount amount
     */
    public function getDiscount(): float {
        $coupon = $this->getCoupon();
        if (!$coupon) return 0.0;

        $subtotal = $this->getSubtotal();
        if ($coupon['type'] === 'percent') {
            return round(($subtotal * $coupon['value']) / 100, 2);
        } elseif ($coupon['type'] === 'fixed') {
            return min($subtotal, (float)$coupon['value']);
        }
        return 0.0;
    }

    /**
     * Calculate Shipping (Free above ₹999)
     */
    public function getShippingFee(): float {
        $subtotal = $this->getSubtotal();
        if ($subtotal <= 0 || $subtotal >= 999) {
            return 0.0;
        }
        return 99.0;
    }

    /**
     * Calculate Final Total Payable
     */
    public function getTotal(): float {
        $subtotal = $this->getSubtotal();
        if ($subtotal <= 0) return 0.0;

        $discount = $this->getDiscount();
        $shipping = $this->getShippingFee();

        return max(0, ($subtotal - $discount + $shipping));
    }
}

