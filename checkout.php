<?php

class ShopeeCheckoutService {
    private const MINIMUM_SPENDING_FOR_DISCOUNT = 50000;
    private const SHIPPING_DISCOUNT_AMOUNT = 10000;

    public function executeCheckout(array $product, string $username): void {
        if (!$this->isProductAvailable($product)) {
            echo "Maaf, stok habis!";
            return;
        }

        $finalPrice = $this->calculateFinalPrice($product);
        $this->saveToDatabase($username, $finalPrice);

        echo "Berhasil Checkout untuk user: " . $username;
    }

    private function isProductAvailable(array $product): bool {
        return $product['stock_quantity'] > 0;
    }

    private function calculateFinalPrice(array $product): int {
        $subTotal = $product['price'] * $product['purchase_quantity'];
        
        if ($subTotal >= self::MINIMUM_SPENDING_FOR_DISCOUNT) {
            return $subTotal - self::SHIPPING_DISCOUNT_AMOUNT;
        }

        return $subTotal;
    }

    private function saveToDatabase(string $username, int $amount): void {
        // Logika database dipisahkan di sini
    }
}

// Data simulasi yang lebih rapi
$productData = [
    'stock_quantity' => 5, 
    'price' => 25000, 
    'purchase_quantity' => 2
];

$checkout = new ShopeeCheckoutService();
$checkout->executeCheckout($productData, "Aulya24");
?>