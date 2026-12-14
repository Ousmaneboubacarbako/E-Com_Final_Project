<div class="container mx-auto px-4 py-8">
    <div class="flex flex-col md:flex-row gap-8">
        <!-- Sidebar -->
        <aside class="w-full md:w-64">
            <div class="bg-white rounded-lg shadow-sm p-6">
                <h3 class="text-lg font-bold mb-4">Categories</h3>
                <ul class="space-y-2">
                    <li>
                        <a href="<?= BASE_URL ?>/shop" 
                           class="block py-2 px-3 rounded <?= !$categoryId ? 'bg-blue-100 text-blue-600' : 'hover:bg-gray-100' ?>">
                            All Products
                        </a>
                    </li>
                    <?php foreach ($categories as $cat): ?>
                        <li>
                            <a href="<?= BASE_URL ?>/shop?category=<?= $cat['id'] ?>" 
                               class="block py-2 px-3 rounded <?= $categoryId == $cat['id'] ? 'bg-blue-100 text-blue-600' : 'hover:bg-gray-100' ?>">
                                <?= htmlspecialchars($cat['name']) ?>
                                <span class="text-sm text-gray-500">(<?= $cat['product_count'] ?>)</span>
                            </a>
                        </li>
                    <?php endforeach; ?>
                </ul>
            </div>
        </aside>

        <!-- Products Grid -->
        <div class="flex-1">
            <!-- Search Bar -->
            <div class="bg-white rounded-lg shadow-sm p-4 mb-6">
                <form method="GET" action="<?= BASE_URL ?>/shop" class="flex gap-2">
                    <?php if ($categoryId): ?>
                        <input type="hidden" name="category" value="<?= $categoryId ?>">
                    <?php endif; ?>
                    <input type="text" 
                           name="search" 
                           value="<?= htmlspecialchars($search ?? '') ?>"
                           placeholder="Search products..." 
                           class="flex-1 px-4 py-2 border border-gray-300 rounded-lg focus:outline-none focus:border-blue-500">
                    <button type="submit" class="bg-blue-600 text-white px-6 py-2 rounded-lg hover:bg-blue-700">
                        <i class="fas fa-search"></i> Search
                    </button>
                </form>
            </div>

            <!-- Products -->
            <?php if (empty($products)): ?>
                <div class="bg-white rounded-lg shadow-sm p-12 text-center">
                    <i class="fas fa-box-open text-6xl text-gray-300 mb-4"></i>
                    <p class="text-gray-600 text-lg">No products found</p>
                </div>
            <?php else: ?>
                <div class="grid grid-cols-1 md:grid-cols-2 lg:grid-cols-3 gap-6">
                    <?php foreach ($products as $product): ?>
                        <div class="bg-white rounded-lg shadow-sm hover:shadow-md transition overflow-hidden">
                            <?php if (!empty($product['image_url'])): ?>
                                <img src="<?= BASE_URL . htmlspecialchars($product['image_url']) ?>" 
                                     alt="<?= htmlspecialchars($product['name']) ?>"
                                     class="w-full h-48 object-cover">
                            <?php else: ?>
                                <div class="w-full h-48 bg-gray-200 flex items-center justify-center">
                                    <i class="fas fa-image text-gray-400 text-4xl"></i>
                                </div>
                            <?php endif; ?>
                            
                            <div class="p-4">
                                <span class="text-xs text-blue-600 font-semibold">
                                    <?= htmlspecialchars($product['category_name'] ?? '') ?>
                                </span>
                                <h3 class="text-lg font-bold mt-1 mb-2">
                                    <a href="<?= BASE_URL ?>/product/<?= htmlspecialchars($product['slug']) ?>" 
                                       class="hover:text-blue-600">
                                        <?= htmlspecialchars($product['name']) ?>
                                    </a>
                                </h3>
                                
                                <div class="flex flex-wrap justify-between items-center gap-2 mt-4">
                                    <span class="text-xl font-bold text-blue-600">
                                        <?php if (isset($product['price']) && is_numeric($product['price'])): ?>
                                            GHS <?= number_format((float)$product['price'], 2) ?>
                                        <?php else: ?>
                                            <span class="text-sm text-gray-500">Price unavailable</span>
                                        <?php endif; ?>
                                    </span>
                                    <div class="flex gap-2">
                                        <a href="<?= BASE_URL ?>/product/<?= htmlspecialchars($product['slug']) ?>"
                                           class="bg-gray-100 text-gray-800 px-3 py-2 rounded-lg text-sm hover:bg-gray-200">
                                            View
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

                <!-- Pagination -->
                <?php if ($totalPages > 1): ?>
                    <div class="mt-8 flex justify-center">
                        <nav class="flex gap-2">
                            <?php for ($i = 1; $i <= $totalPages; $i++): ?>
                                <a href="<?= BASE_URL ?>/shop?page=<?= $i ?><?= $categoryId ? '&category=' . $categoryId : '' ?><?= $search ? '&search=' . urlencode($search) : '' ?>" 
                                   class="px-4 py-2 rounded-lg <?= $i == $currentPage ? 'bg-blue-600 text-white' : 'bg-white text-gray-700 hover:bg-gray-100' ?>">
                                    <?= $i ?>
                                </a>
                            <?php endfor; ?>
                        </nav>
                    </div>
                <?php endif; ?>
            <?php endif; ?>
        </div>
    </div>
</div>
