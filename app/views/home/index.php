<!-- Hero Section -->
<div class="relative isolate overflow-hidden min-h-[420px] bg-gray-900 text-white">
    <video
        class="absolute inset-0 -z-20 h-full w-full object-cover"
        autoplay
        muted
        loop
        playsinline
        aria-hidden="true">
        <source src="<?= BASE_URL ?>/uploads/shopme-hero.mp4" type="video/mp4">
    </video>
    <div class="absolute inset-0 -z-10 bg-gradient-to-r from-black/75 via-black/45 to-black/10"></div>

    <div class="container mx-auto px-4 py-20 md:py-24">
        <div class="max-w-3xl">
            <h1 class="text-4xl md:text-5xl font-bold mb-4">Welcome to II-Tech Accessories</h1>
            <p class="text-lg md:text-xl mb-8">Discover amazing products at unbeatable prices</p>
            <a href="<?= BASE_URL ?>/shop"
                class="bg-white text-blue-600 px-8 py-3 rounded-lg font-semibold hover:bg-gray-100 inline-block">
                Shop Now
            </a>
        </div>
    </div>
</div>

<!-- Categories Section -->
<div class="container mx-auto px-4 py-16">
    <h2 class="text-3xl font-bold mb-8">Shop by Category</h2>
    <div class="grid grid-cols-2 md:grid-cols-3 lg:grid-cols-5 gap-6">
        <?php
        $categoryIcons = [
            'phone-accessories' => 'fa-mobile-screen-button',
            'laptops' => 'fa-laptop',
            'perfumes' => 'fa-spray-can',
            'shoes' => 'fa-shoe-prints',
            'cosmetics' => 'fa-spa'
        ];
        ?>
        <?php foreach ($categories as $category): ?>
            <a href="<?= BASE_URL ?>/shop?category=<?= $category['id'] ?>"
                class="bg-white p-6 rounded-lg shadow-sm hover:shadow-md transition text-center">
                <i class="fas <?= $categoryIcons[$category['slug'] ?? ''] ?? 'fa-box' ?> text-4xl text-blue-600 mb-4"></i>
                <h3 class="font-semibold"><?= htmlspecialchars($category['name']) ?></h3>
                <p class="text-sm text-gray-600"><?= $category['product_count'] ?> products</p>
            </a>
        <?php endforeach; ?>
    </div>
</div>

<!-- Featured Products Section -->
<div class="container mx-auto px-4 py-16 bg-gray-100">
    <h2 class="text-3xl font-bold mb-8">Featured Products</h2>
    <div class="grid grid-cols-1 md:grid-cols-2 lg:grid-cols-3 gap-8">
        <?php foreach ($featuredProducts as $product): ?>
            <div class="bg-white rounded-lg shadow-sm hover:shadow-md transition overflow-hidden">
                <?php if (!empty($product['image_url'])): ?>
                    <img src="<?= BASE_URL . htmlspecialchars($product['image_url']) ?>"
                        alt="<?= htmlspecialchars($product['name']) ?>" class="w-full h-64 object-cover">
                <?php else: ?>
                    <div class="w-full h-64 bg-gray-200 flex items-center justify-center">
                        <i class="fas fa-image text-gray-400 text-6xl"></i>
                    </div>
                <?php endif; ?>

                <div class="p-6">
                    <span class="text-sm text-blue-600 font-semibold">
                        <?= htmlspecialchars($product['category_name'] ?? '') ?>
                    </span>
                    <h3 class="text-xl font-bold mt-2 mb-2">
                        <a href="<?= BASE_URL ?>/product/<?= htmlspecialchars($product['slug']) ?>"
                            class="hover:text-blue-600">
                            <?= htmlspecialchars($product['name']) ?>
                        </a>
                    </h3>
                    <p class="text-gray-600 mb-4 line-clamp-2"><?= htmlspecialchars($product['description'] ?? '') ?></p>

                    <div class="flex flex-wrap justify-between items-center gap-2">
                        <span class="text-2xl font-bold text-blue-600">
                            <?php if (isset($product['price']) && is_numeric($product['price'])): ?>
                                GHS <?= number_format((float)$product['price'], 2) ?>
                            <?php else: ?>
                                <span class="text-sm text-gray-500">Price unavailable</span>
                            <?php endif; ?>
                        </span>
                        <div class="flex gap-2">
                            <a href="<?= BASE_URL ?>/product/<?= htmlspecialchars($product['slug']) ?>"
                                class="bg-gray-100 text-gray-800 px-3 py-2 rounded-lg text-sm hover:bg-gray-200">
                                View Details
                            </a>
                            <?php if (!empty($product['variant_id']) && (int)$product['stock_quantity'] > 0): ?>
                                <form method="POST" action="<?= BASE_URL ?>/cart/add" data-cart-add>
                                    <input type="hidden" name="csrf_token" value="<?= htmlspecialchars($csrfToken, ENT_QUOTES, 'UTF-8') ?>">
                                    <input type="hidden" name="product_id" value="<?= (int)$product['id'] ?>">
                                    <input type="hidden" name="variant_id" value="<?= (int)$product['variant_id'] ?>">
                                    <input type="hidden" name="quantity" value="1">
                                    <button type="submit"
                                            class="bg-blue-600 text-white px-3 py-2 rounded-lg text-sm hover:bg-blue-700">
                                        Add to Cart
                                    </button>
                                </form>
                            <?php endif; ?>
                        </div>
                    </div>
                </div>
            </div>
        <?php endforeach; ?>
    </div>
</div>

<!-- CTA Section -->
<div class="bg-blue-600 text-white">
    <div class="container mx-auto px-4 py-16 text-center">
        <h2 class="text-4xl font-bold mb-4">Ready to Start Shopping?</h2>
        <p class="text-xl mb-8">Join thousands of satisfied customers today</p>
        <div class="space-x-4">
            <a href="<?= BASE_URL ?>/shop"
                class="bg-white text-blue-600 px-8 py-3 rounded-lg font-semibold hover:bg-gray-100 inline-block">
                Browse Products
            </a>
            <?php if (!isset($_SESSION['user_id'])): ?>
                <a href="<?= BASE_URL ?>/auth/register"
                    class="bg-transparent border-2 border-white text-white px-8 py-3 rounded-lg font-semibold hover:bg-white hover:text-blue-600 inline-block">
                    Sign Up Free
                </a>
            <?php endif; ?>
        </div>
    </div>
</div>