<div class="container mx-auto px-4 py-8">
    <h1 class="text-3xl font-bold mb-8">Checkout</h1>

    <div class="grid grid-cols-1 lg:grid-cols-3 gap-8">
        <!-- Checkout Form -->
        <div class="lg:col-span-2">
            <form method="POST" action="<?= BASE_URL ?>/checkout/process" class="bg-white rounded-lg shadow-sm p-6">
                <input type="hidden" name="csrf_token" value="<?= htmlspecialchars($csrfToken, ENT_QUOTES, 'UTF-8') ?>">
                <h2 class="text-xl font-bold mb-6">Shipping Information</h2>

                <div class="grid grid-cols-1 md:grid-cols-2 gap-4 mb-4">
                    <div>
                        <label class="block font-semibold mb-2">Full Name *</label>
                        <input type="text" 
                               name="full_name" 
                               required
                               value="<?= htmlspecialchars($_SESSION['form_data']['full_name'] ?? $_SESSION['user']['name'] ?? '') ?>"
                               class="w-full px-4 py-2 border border-gray-300 rounded-lg focus:outline-none focus:border-blue-500">
                    </div>

                    <div>
                        <label class="block font-semibold mb-2">Email *</label>
                        <input type="email" 
                               name="email" 
                               required
                               value="<?= htmlspecialchars($_SESSION['form_data']['email'] ?? $_SESSION['user']['email'] ?? '') ?>"
                               class="w-full px-4 py-2 border border-gray-300 rounded-lg focus:outline-none focus:border-blue-500">
                    </div>
                </div>

                <div class="mb-4">
                    <label class="block font-semibold mb-2">Phone *</label>
                    <input type="tel" 
                           name="phone" 
                           required
                           value="<?= htmlspecialchars($_SESSION['form_data']['phone'] ?? '') ?>"
                           class="w-full px-4 py-2 border border-gray-300 rounded-lg focus:outline-none focus:border-blue-500">
                </div>

                <div class="mb-4">
                    <label class="block font-semibold mb-2">Address *</label>
                    <textarea name="address" 
                              required
                              rows="3"
                              class="w-full px-4 py-2 border border-gray-300 rounded-lg focus:outline-none focus:border-blue-500"><?= htmlspecialchars($_SESSION['form_data']['address'] ?? '') ?></textarea>
                </div>

                <div class="grid grid-cols-1 md:grid-cols-2 gap-4 mb-6">
                    <div>
                        <label class="block font-semibold mb-2">City *</label>
                        <input type="text" 
                               name="city" 
                               required
                               value="<?= htmlspecialchars($_SESSION['form_data']['city'] ?? '') ?>"
                               class="w-full px-4 py-2 border border-gray-300 rounded-lg focus:outline-none focus:border-blue-500">
                    </div>

                    <div>
                        <label class="block font-semibold mb-2">Postal Code</label>
                        <input type="text" 
                               name="postal_code"
                               value="<?= htmlspecialchars($_SESSION['form_data']['postal_code'] ?? '') ?>"
                               class="w-full px-4 py-2 border border-gray-300 rounded-lg focus:outline-none focus:border-blue-500">
                    </div>
                </div>

                <button type="submit" 
                        class="w-full bg-blue-600 text-white py-3 rounded-lg font-semibold hover:bg-blue-700">
                    Continue to Paystack
                </button>
            </form>
        </div>

        <!-- Order Summary -->
        <div class="lg:col-span-1">
            <div class="bg-white rounded-lg shadow-sm p-6 sticky top-4">
                <h2 class="text-xl font-bold mb-4">Order Summary</h2>

                <div class="space-y-3 mb-6">
                    <?php foreach ($cartItems as $item): ?>
                        <div class="flex justify-between text-sm">
                            <span class="text-gray-600">
                                <?= htmlspecialchars($item['product_name']) ?> x <?= $item['quantity'] ?>
                            </span>
                            <span class="font-semibold">
                                GHS <?= number_format($item['price'] * $item['quantity'], 2) ?>
                            </span>
                        </div>
                    <?php endforeach; ?>
                </div>

                <div class="border-t pt-4 space-y-2">
                    <div class="flex justify-between">
                        <span class="text-gray-600">Subtotal</span>
                        <span class="font-semibold">GHS <?= number_format($cartTotal, 2) ?></span>
                    </div>
                    <div class="flex justify-between">
                        <span class="text-gray-600">Shipping</span>
                        <span class="font-semibold text-green-600">FREE</span>
                    </div>
                    <div class="border-t pt-2">
                        <div class="flex justify-between text-lg font-bold">
                            <span>Total</span>
                            <span class="text-blue-600">GHS <?= number_format($cartTotal, 2) ?></span>
                        </div>
                    </div>
                </div>
            </div>
        </div>
    </div>
</div>

<?php unset($_SESSION['form_data']); ?>
