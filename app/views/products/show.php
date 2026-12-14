<div class="container mx-auto px-4 py-8">
    <div class="grid grid-cols-1 md:grid-cols-2 gap-8">
        <!-- Product Image -->
        <div class="bg-white rounded-lg shadow-sm p-6">
            <?php if (!empty($product['image_url'])): ?>
                <img src="<?= BASE_URL . htmlspecialchars($product['image_url']) ?>" 
                     alt="<?= htmlspecialchars($product['name']) ?>"
                     class="w-full h-96 object-cover rounded-lg">
            <?php else: ?>
                <div class="w-full h-96 bg-gray-200 flex items-center justify-center rounded-lg">
                    <i class="fas fa-image text-gray-400 text-8xl"></i>
                </div>
            <?php endif; ?>
        </div>

        <!-- Product Details -->
        <div class="bg-white rounded-lg shadow-sm p-6">
            <div class="mb-4">
                <a href="<?= BASE_URL ?>/shop?category=<?= $product['category_id'] ?>" 
                   class="text-sm text-blue-600 hover:underline">
                    <?= htmlspecialchars($product['category_name'] ?? 'Category') ?>
                </a>
            </div>

            <h1 class="text-3xl font-bold mb-4"><?= htmlspecialchars($product['name']) ?></h1>

            <a href="#reviews" class="inline-flex items-center gap-2 mb-6 text-sm text-gray-600 hover:text-blue-600">
                <?php if ((int)$reviewSummary['review_count'] > 0): ?>
                    <span class="text-amber-500" aria-label="<?= number_format((float)$reviewSummary['average_rating'], 1) ?> out of 5 stars">
                        <?php for ($star = 1; $star <= 5; $star++): ?>
                            <i class="fas fa-star <?= $star <= round((float)$reviewSummary['average_rating']) ? '' : 'text-gray-300' ?>"></i>
                        <?php endfor; ?>
                    </span>
                    <span><?= number_format((float)$reviewSummary['average_rating'], 1) ?> (<?= (int)$reviewSummary['review_count'] ?> reviews)</span>
                <?php else: ?>
                    <span class="text-gray-500">No reviews yet</span>
                <?php endif; ?>
            </a>

            <div class="flex items-baseline gap-4 mb-6">
                <span class="text-4xl font-bold text-blue-600">
                    <?php if (isset($product['price']) && is_numeric($product['price'])): ?>
                        GHS <?= number_format((float)$product['price'], 2) ?>
                    <?php else: ?>
                        <span class="text-base text-gray-500">Price unavailable</span>
                    <?php endif; ?>
                </span>
                <?php if ($product['stock_quantity'] > 0): ?>
                    <span class="text-green-600 font-semibold">
                        <i class="fas fa-check-circle"></i> In Stock (<?= $product['stock_quantity'] ?>)
                    </span>
                <?php else: ?>
                    <span class="text-red-600 font-semibold">
                        <i class="fas fa-times-circle"></i> Out of Stock
                    </span>
                <?php endif; ?>
            </div>

            <div class="mb-6">
                <h3 class="font-semibold mb-2">Description</h3>
                <p class="text-gray-700 leading-relaxed">
                    <?= nl2br(htmlspecialchars($product['description'] ?? 'No description available.')) ?>
                </p>
            </div>

            <div class="mb-6">
                <p class="text-sm text-gray-600">SKU: <?= htmlspecialchars($product['sku'] ?? 'N/A') ?></p>
            </div>

            <?php if ($isCustomer): ?>
                <?php if ($isWishlisted): ?>
                    <form method="POST" action="<?= BASE_URL ?>/wishlist/remove/<?= (int)$product['id'] ?>" class="mb-6">
                        <input type="hidden" name="csrf_token" value="<?= htmlspecialchars($csrfToken, ENT_QUOTES, 'UTF-8') ?>">
                        <button type="submit" class="w-full border border-pink-300 text-pink-700 py-3 rounded-lg font-semibold hover:bg-pink-50">
                            <i class="fas fa-heart mr-2"></i>Saved to Wishlist
                        </button>
                    </form>
                <?php else: ?>
                    <form method="POST" action="<?= BASE_URL ?>/wishlist/add/<?= (int)$product['id'] ?>" class="mb-6">
                        <input type="hidden" name="csrf_token" value="<?= htmlspecialchars($csrfToken, ENT_QUOTES, 'UTF-8') ?>">
                        <button type="submit" class="w-full border border-gray-300 text-gray-700 py-3 rounded-lg font-semibold hover:bg-gray-50">
                            <i class="far fa-heart mr-2"></i>Save to Wishlist
                        </button>
                    </form>
                <?php endif; ?>
            <?php else: ?>
                <a href="<?= BASE_URL ?>/auth/login" class="block mb-6 text-center border border-gray-300 text-gray-700 py-3 rounded-lg font-semibold hover:bg-gray-50">
                    <i class="far fa-heart mr-2"></i>Sign in to save to Wishlist
                </a>
            <?php endif; ?>

            <!-- Add to Cart Form -->
            <?php if (!empty($product['variant_id']) && (int)($product['stock_quantity'] ?? 0) > 0): ?>
                <form method="POST" action="<?= BASE_URL ?>/cart/add" class="space-y-4" data-cart-add>
                    <input type="hidden" name="csrf_token" value="<?= htmlspecialchars($csrfToken, ENT_QUOTES, 'UTF-8') ?>">
                    <input type="hidden" name="product_id" value="<?= $product['id'] ?>">
                    <input type="hidden" name="variant_id" value="<?= $product['variant_id'] ?>">
                    
                    <div>
                        <label class="block font-semibold mb-2">Quantity</label>
                        <input type="number" 
                               name="quantity" 
                               value="1" 
                               min="1" 
                               max="<?= $product['stock_quantity'] ?>"
                               class="w-24 px-4 py-2 border border-gray-300 rounded-lg">
                    </div>

                    <button type="submit" 
                            class="w-full bg-blue-600 text-white py-3 rounded-lg font-semibold hover:bg-blue-700 flex items-center justify-center gap-2">
                        <i class="fas fa-shopping-cart"></i> Add to Cart
                    </button>
                </form>
            <?php else: ?>
                <button disabled 
                        class="w-full bg-gray-300 text-gray-600 py-3 rounded-lg font-semibold cursor-not-allowed">
                    Out of Stock
                </button>
            <?php endif; ?>
        </div>
    </div>

    <section id="reviews" class="mt-12 bg-white rounded-lg shadow-sm p-6 md:p-8">
        <div class="flex flex-col sm:flex-row sm:items-end sm:justify-between gap-3 mb-8">
            <div>
                <h2 class="text-2xl font-bold">Customer Reviews</h2>
                <?php if ((int)$reviewSummary['review_count'] > 0): ?>
                    <p class="text-gray-600 mt-1">
                        <?= number_format((float)$reviewSummary['average_rating'], 1) ?> out of 5
                        from <?= (int)$reviewSummary['review_count'] ?> review<?= (int)$reviewSummary['review_count'] === 1 ? '' : 's' ?>
                    </p>
                <?php else: ?>
                    <p class="text-gray-600 mt-1">No reviews yet.</p>
                <?php endif; ?>
            </div>
            <?php if ($canReview): ?>
                <span class="text-sm text-green-700"><i class="fas fa-check-circle mr-1"></i>Verified purchase</span>
            <?php endif; ?>
        </div>

        <?php if ($canReview): ?>
            <form method="POST" action="<?= BASE_URL ?>/reviews/<?= (int)$product['id'] ?>" class="mb-10 p-5 bg-gray-50 rounded-lg">
                <input type="hidden" name="csrf_token" value="<?= htmlspecialchars($csrfToken, ENT_QUOTES, 'UTF-8') ?>">
                <h3 class="font-semibold text-lg mb-4"><?= $customerReview ? 'Update your review' : 'Write a review' ?></h3>
                <div class="grid grid-cols-1 md:grid-cols-4 gap-4">
                    <div>
                        <label for="review-rating" class="block text-sm font-semibold mb-2">Rating</label>
                        <select id="review-rating" name="rating" required class="w-full px-3 py-2 border border-gray-300 rounded-lg">
                            <option value="">Choose stars</option>
                            <?php for ($rating = 5; $rating >= 1; $rating--): ?>
                                <option value="<?= $rating ?>" <?= (int)($customerReview['rating'] ?? 0) === $rating ? 'selected' : '' ?>>
                                    <?= $rating ?> star<?= $rating === 1 ? '' : 's' ?>
                                </option>
                            <?php endfor; ?>
                        </select>
                    </div>
                    <div class="md:col-span-3">
                        <label for="review-text" class="block text-sm font-semibold mb-2">Your review</label>
                        <textarea id="review-text" name="review" required maxlength="2000" rows="4"
                            placeholder="Share what you think about this product..."
                            class="w-full px-3 py-2 border border-gray-300 rounded-lg"><?= htmlspecialchars($customerReview['review'] ?? '', ENT_QUOTES, 'UTF-8') ?></textarea>
                    </div>
                </div>
                <button type="submit" class="mt-4 bg-blue-600 text-white px-5 py-2 rounded-lg font-semibold hover:bg-blue-700">
                    <?= $customerReview ? 'Update review' : 'Submit review' ?>
                </button>
            </form>
        <?php elseif (!$isCustomer): ?>
            <p class="mb-8 text-sm text-gray-600">Sign in with a customer account and purchase this product to leave a review.</p>
        <?php else: ?>
            <p class="mb-8 text-sm text-gray-600">Reviews are available to customers who have purchased this product.</p>
        <?php endif; ?>

        <?php if (!empty($reviews)): ?>
            <div class="divide-y divide-gray-200">
                <?php foreach ($reviews as $review): ?>
                    <article class="py-5 first:pt-0 last:pb-0">
                        <div class="flex flex-col sm:flex-row sm:items-center sm:justify-between gap-2">
                            <h3 class="font-semibold text-gray-900"><?= htmlspecialchars($review['customer_name'], ENT_QUOTES, 'UTF-8') ?></h3>
                            <time class="text-sm text-gray-500" datetime="<?= htmlspecialchars($review['updated_at'], ENT_QUOTES, 'UTF-8') ?>">
                                <?= date('M j, Y', strtotime($review['updated_at'])) ?>
                            </time>
                        </div>
                        <div class="text-amber-500 my-2" aria-label="<?= (int)$review['rating'] ?> out of 5 stars">
                            <?php for ($star = 1; $star <= 5; $star++): ?>
                                <i class="fas fa-star <?= $star <= (int)$review['rating'] ? '' : 'text-gray-300' ?>"></i>
                            <?php endfor; ?>
                        </div>
                        <p class="text-gray-700 whitespace-pre-line"><?= htmlspecialchars($review['review'], ENT_QUOTES, 'UTF-8') ?></p>
                    </article>
                <?php endforeach; ?>
            </div>
        <?php endif; ?>
    </section>

    <!-- Related Products -->
    <?php if (!empty($relatedProducts)): ?>
        <div class="mt-16">
            <h2 class="text-2xl font-bold mb-6">Related Products</h2>
            <div class="grid grid-cols-1 md:grid-cols-2 lg:grid-cols-4 gap-6">
                <?php foreach ($relatedProducts as $related): ?>
                    <?php if ($related['id'] != $product['id']): ?>
                        <div class="bg-white rounded-lg shadow-sm hover:shadow-md transition overflow-hidden">
                            <?php if (!empty($related['image_url'])): ?>
                                <img src="<?= BASE_URL . htmlspecialchars($related['image_url']) ?>" 
                                     alt="<?= htmlspecialchars($related['name']) ?>"
                                     class="w-full h-40 object-cover">
                            <?php else: ?>
                                <div class="w-full h-40 bg-gray-200 flex items-center justify-center">
                                    <i class="fas fa-image text-gray-400 text-3xl"></i>
                                </div>
                            <?php endif; ?>
                            
                            <div class="p-4">
                                <h3 class="font-bold mb-2">
                                    <a href="<?= BASE_URL ?>/product/<?= htmlspecialchars($related['slug']) ?>" 
                                       class="hover:text-blue-600">
                                        <?= htmlspecialchars($related['name']) ?>
                                    </a>
                                </h3>
                                <p class="text-blue-600 font-bold">
                                    <?php if (isset($related['price']) && is_numeric($related['price'])): ?>
                                        GHS <?= number_format((float)$related['price'], 2) ?>
                                    <?php else: ?>
                                        <span class="text-sm text-gray-500">Price unavailable</span>
                                    <?php endif; ?>
                                </p>
                            </div>
                        </div>
                    <?php endif; ?>
                <?php endforeach; ?>
            </div>
        </div>
    <?php endif; ?>
</div>
