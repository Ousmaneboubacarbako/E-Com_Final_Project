<div class="container mx-auto px-4 py-8">
    <div class="max-w-6xl mx-auto">
        <div class="flex flex-col sm:flex-row sm:items-end sm:justify-between gap-3 mb-8">
            <div>
                <p class="text-sm font-semibold uppercase tracking-wide text-blue-600">Your account</p>
                <h1 class="text-3xl font-bold text-gray-900 mt-1">My Wishlist</h1>
                <p class="text-gray-600 mt-2">Products you have saved for later.</p>
            </div>
            <a href="<?= BASE_URL ?>/shop" class="text-blue-600 hover:underline font-semibold">
                <i class="fas fa-arrow-left mr-2"></i>Continue shopping
            </a>
        </div>

        <?php if (empty($products)): ?>
            <div class="bg-white rounded-lg shadow-sm p-12 text-center">
                <i class="fas fa-heart text-5xl text-pink-300 mb-4"></i>
                <h2 class="text-2xl font-semibold mb-2">Your wishlist is empty</h2>
                <p class="text-gray-600 mb-6">Save products you like and find them here later.</p>
                <a href="<?= BASE_URL ?>/shop"
                    class="inline-block bg-blue-600 text-white px-6 py-3 rounded-lg font-semibold hover:bg-blue-700">
                    Browse products
                </a>
            </div>
        <?php else: ?>
            <div class="grid grid-cols-1 sm:grid-cols-2 lg:grid-cols-3 gap-6">
                <?php foreach ($products as $product): ?>
                    <article class="bg-white rounded-lg shadow-sm overflow-hidden flex flex-col">
                        <a href="<?= BASE_URL ?>/product/<?= rawurlencode($product['slug']) ?>">
                            <?php if (!empty($product['image_url'])): ?>
                                <img src="<?= BASE_URL . htmlspecialchars($product['image_url'], ENT_QUOTES, 'UTF-8') ?>"
                                    alt="<?= htmlspecialchars($product['name'], ENT_QUOTES, 'UTF-8') ?>"
                                    class="w-full h-52 object-cover">
                            <?php else: ?>
                                <div class="w-full h-52 bg-gray-100 flex items-center justify-center">
                                    <i class="fas fa-image text-gray-300 text-4xl"></i>
                                </div>
                            <?php endif; ?>
                        </a>
                        <div class="p-5 flex flex-col flex-1">
                            <a href="<?= BASE_URL ?>/product/<?= rawurlencode($product['slug']) ?>"
                                class="font-bold text-lg text-gray-900 hover:text-blue-600">
                                <?= htmlspecialchars($product['name'], ENT_QUOTES, 'UTF-8') ?>
                            </a>
                            <?php if ($product['price'] !== null): ?>
                                <p class="text-blue-600 font-bold mt-2">GHS <?= number_format((float)$product['price'], 2) ?></p>
                            <?php endif; ?>
                            <div class="flex gap-3 mt-auto pt-5">
                                <a href="<?= BASE_URL ?>/product/<?= rawurlencode($product['slug']) ?>"
                                    class="flex-1 text-center bg-blue-600 text-white px-4 py-2 rounded-lg hover:bg-blue-700">
                                    View product
                                </a>
                                <form method="POST" action="<?= BASE_URL ?>/wishlist/remove/<?= (int)$product['id'] ?>">
                                    <input type="hidden" name="csrf_token" value="<?= htmlspecialchars($csrfToken, ENT_QUOTES, 'UTF-8') ?>">
                                    <button type="submit" aria-label="Remove <?= htmlspecialchars($product['name'], ENT_QUOTES, 'UTF-8') ?> from wishlist"
                                        class="px-4 py-2 rounded-lg border border-gray-300 text-red-600 hover:bg-red-50">
                                        <i class="fas fa-trash"></i>
                                    </button>
                                </form>
                            </div>
                        </div>
                    </article>
                <?php endforeach; ?>
            </div>
        <?php endif; ?>
    </div>
</div>
