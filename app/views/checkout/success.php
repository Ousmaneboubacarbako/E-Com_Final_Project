<div class="container mx-auto px-4 py-16">
    <div class="max-w-xl mx-auto bg-white rounded-lg shadow-sm p-8 text-center">
        <div class="text-green-600 text-5xl mb-4">
            <i class="fas fa-check-circle"></i>
        </div>
        <h1 class="text-3xl font-bold mb-3">Payment received</h1>
        <p class="text-gray-600 mb-2">Your order has been placed successfully.</p>
        <p class="font-semibold mb-6">Order #<?= (int)$orderId ?></p>
        <a href="<?= BASE_URL ?>/shop"
           class="inline-block bg-blue-600 text-white px-6 py-3 rounded-lg font-semibold hover:bg-blue-700">
            Continue Shopping
        </a>
    </div>
</div>
