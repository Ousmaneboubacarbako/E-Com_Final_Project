<div class="container mx-auto px-4 py-8">
    <h1 class="text-3xl font-bold mb-8">Shopping Cart</h1>

    <?php if (empty($cartItems)): ?>
        <div class="bg-white rounded-lg shadow-sm p-12 text-center">
            <i class="fas fa-shopping-cart text-6xl text-gray-300 mb-4"></i>
            <h2 class="text-2xl font-semibold mb-2">Your cart is empty</h2>
            <p class="text-gray-600 mb-6">Start adding products to your cart!</p>
            <a href="<?= BASE_URL ?>/shop" class="bg-blue-600 text-white px-8 py-3 rounded-lg font-semibold hover:bg-blue-700 inline-block">
                Continue Shopping
            </a>
        </div>
    <?php else: ?>
        <div class="grid grid-cols-1 lg:grid-cols-3 gap-8">
            <!-- Cart Items -->
            <div class="lg:col-span-2 space-y-4">
                <?php foreach ($cartItems as $key => $item): ?>
                    <div class="bg-white rounded-lg shadow-sm p-6 flex gap-4">
                        <?php if (!empty($item['image_url'])): ?>
                            <img src="<?= BASE_URL . htmlspecialchars($item['image_url']) ?>"
                                 alt="<?= htmlspecialchars($item['product_name']) ?>"
                                 class="w-24 h-24 object-cover rounded-lg flex-shrink-0">
                        <?php else: ?>
                            <div class="w-24 h-24 bg-gray-200 rounded-lg flex items-center justify-center flex-shrink-0">
                                <i class="fas fa-image text-gray-400 text-3xl"></i>
                            </div>
                        <?php endif; ?>

                        <div class="flex-1">
                            <h3 class="text-lg font-semibold mb-2">
                                <?= htmlspecialchars($item['product_name']) ?>
                            </h3>
                            <p class="text-blue-600 font-bold mb-4">
                                GHS <?= number_format($item['price'], 2) ?>
                            </p>

                            <div class="flex items-center gap-4">
                                <?php if ($item['stock_quantity'] > 0): ?>
                                    <form method="POST" action="<?= BASE_URL ?>/cart/update" class="flex items-center gap-2">
                                        <input type="hidden" name="csrf_token" value="<?= htmlspecialchars($csrfToken, ENT_QUOTES, 'UTF-8') ?>">
                                        <input type="hidden" name="product_id" value="<?= $item['product_id'] ?>">
                                        <input type="hidden" name="variant_id" value="<?= $item['variant_id'] ?>">
                                        <label class="text-sm font-semibold">Qty:</label>
                                        <input type="number"
                                               name="quantity"
                                               value="<?= $item['quantity'] ?>"
                                               min="1"
                                               max="<?= (int)$item['stock_quantity'] ?>"
                                               class="w-20 px-3 py-1 border border-gray-300 rounded">
                                        <button type="submit" class="text-blue-600 hover:text-blue-700 text-sm">
                                            Update
                                        </button>
                                    </form>
                                    <span class="text-sm text-gray-500">
                                        <?= (int)$item['stock_quantity'] ?> in stock
                                    </span>
                                <?php else: ?>
                                    <span class="text-sm font-semibold text-red-600">Out of stock</span>
                                <?php endif; ?>

                                <form method="POST" action="<?= BASE_URL ?>/cart/remove">
                                    <input type="hidden" name="csrf_token" value="<?= htmlspecialchars($csrfToken, ENT_QUOTES, 'UTF-8') ?>">
                                    <input type="hidden" name="product_id" value="<?= $item['product_id'] ?>">
                                    <input type="hidden" name="variant_id" value="<?= $item['variant_id'] ?>">
                                    <button type="submit" class="text-red-600 hover:text-red-700 text-sm">
                                        <i class="fas fa-trash"></i> Remove
                                    </button>
                                </form>
                            </div>
                        </div>

                        <div class="text-right">
                            <p class="text-lg font-bold">
                                GHS <?= number_format($item['price'] * $item['quantity'], 2) ?>
                            </p>
                        </div>
                    </div>
                <?php endforeach; ?>
            </div>

            <!-- Order Summary -->
            <div class="lg:col-span-1">
                <div class="bg-white rounded-lg shadow-sm p-6 sticky top-4">
                    <h2 class="text-xl font-bold mb-4">Order Summary</h2>

                    <div class="space-y-3 mb-6">
                        <div class="flex justify-between">
                            <span class="text-gray-600">Items (<?= $cartCount ?>)</span>
                            <span class="font-semibold">GHS <?= number_format($cartTotal, 2) ?></span>
                        </div>
                        <div class="flex justify-between">
                            <span class="text-gray-600">Shipping</span>
                            <span class="font-semibold text-green-600">FREE</span>
                        </div>
                        <div class="border-t pt-3">
                            <div class="flex justify-between text-lg font-bold">
                                <span>Total</span>
                                <span class="text-blue-600">GHS <?= number_format($cartTotal, 2) ?></span>
                            </div>
                        </div>
                    </div>

                    <a href="<?= BASE_URL ?>/checkout" 
                       class="block w-full bg-blue-600 text-white text-center py-3 rounded-lg font-semibold hover:bg-blue-700 mb-3">
                        Proceed to Checkout
                    </a>

                    <a href="<?= BASE_URL ?>/shop" 
                       class="block w-full bg-gray-200 text-gray-700 text-center py-3 rounded-lg font-semibold hover:bg-gray-300">
                        Continue Shopping
                    </a>
                </div>
            </div>
        </div>
    <?php endif; ?>
</div>
