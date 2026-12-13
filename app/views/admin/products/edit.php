<div class="max-w-4xl">
    <div class="mb-6">
        <a href="<?= BASE_URL ?>/admin/products" class="text-blue-600 hover:underline">
            <i class="fas fa-arrow-left mr-2"></i> Back to Products
        </a>
    </div>

    <div class="bg-white rounded-lg shadow p-8">
        <form method="POST" action="<?= BASE_URL ?>/admin/products/update/<?= $product['id'] ?>" enctype="multipart/form-data">
            <input type="hidden" name="csrf_token" value="<?= htmlspecialchars($csrfToken, ENT_QUOTES, 'UTF-8') ?>">
            <input type="hidden" name="variant_id" value="<?= $product['variant_id'] ?>">
            
            <div class="grid grid-cols-1 md:grid-cols-2 gap-6">
                <!-- Product Name -->
                <div class="md:col-span-2">
                    <label class="block font-semibold mb-2">Product Name *</label>
                    <input type="text" 
                           name="name" 
                           required
                           value="<?= htmlspecialchars($product['name']) ?>"
                           class="w-full px-4 py-2 border border-gray-300 rounded-lg focus:outline-none focus:border-blue-500">
                </div>

                <!-- Slug -->
                <div class="md:col-span-2">
                    <label class="block font-semibold mb-2">Slug</label>
                    <input type="text" 
                           name="slug"
                           value="<?= htmlspecialchars($product['slug']) ?>"
                           class="w-full px-4 py-2 border border-gray-300 rounded-lg focus:outline-none focus:border-blue-500">
                </div>

                <!-- Category -->
                <div>
                    <label class="block font-semibold mb-2">Category *</label>
                    <select name="category_id" 
                            required
                            class="w-full px-4 py-2 border border-gray-300 rounded-lg focus:outline-none focus:border-blue-500">
                        <?php foreach ($categories as $category): ?>
                            <option value="<?= $category['id'] ?>" 
                                <?= $product['category_id'] == $category['id'] ? 'selected' : '' ?>>
                                <?= htmlspecialchars($category['name']) ?>
                            </option>
                        <?php endforeach; ?>
                    </select>
                </div>

                <!-- Brand -->
                <div>
                    <label class="block font-semibold mb-2">Brand</label>
                    <select name="brand_id" 
                            class="w-full px-4 py-2 border border-gray-300 rounded-lg focus:outline-none focus:border-blue-500">
                        <option value="">Select Brand (Optional)</option>
                        <?php foreach ($brands as $brand): ?>
                            <option value="<?= $brand['id'] ?>" 
                                <?= ($product['brand_id'] ?? '') == $brand['id'] ? 'selected' : '' ?>>
                                <?= htmlspecialchars($brand['name']) ?>
                            </option>
                        <?php endforeach; ?>
                    </select>
                </div>

                <!-- Price -->
                <div>
                    <label class="block font-semibold mb-2">Price (GHS) *</label>
                    <input type="number" 
                           name="price" 
                           required
                           step="0.01"
                           value="<?= htmlspecialchars($product['price']) ?>"
                           class="w-full px-4 py-2 border border-gray-300 rounded-lg focus:outline-none focus:border-blue-500">
                </div>

                <!-- Stock Quantity -->
                <div>
                    <label class="block font-semibold mb-2">Stock Quantity *</label>
                    <input type="number" 
                           name="stock_quantity" 
                           required
                           min="0"
                           value="<?= htmlspecialchars($product['stock_quantity']) ?>"
                           class="w-full px-4 py-2 border border-gray-300 rounded-lg focus:outline-none focus:border-blue-500">
                </div>

                <!-- Current Image -->
                <?php if (!empty($product['image_url'])): ?>
                    <div class="md:col-span-2">
                        <label class="block font-semibold mb-2">Current Image</label>
                        <img src="<?= BASE_URL . htmlspecialchars($product['image_url']) ?>" 
                             alt="<?= htmlspecialchars($product['name']) ?>"
                             class="w-32 h-32 object-cover rounded border">
                    </div>
                <?php endif; ?>

                <!-- Product Image -->
                <div class="md:col-span-2">
                    <label class="block font-semibold mb-2">New Product Image</label>
                    <input type="file" 
                           name="image" 
                           accept="image/*"
                           class="w-full px-4 py-2 border border-gray-300 rounded-lg focus:outline-none focus:border-blue-500">
                    <p class="text-sm text-gray-500 mt-1">Leave blank to keep current image</p>
                </div>

                <!-- Description -->
                <div class="md:col-span-2">
                    <label class="block font-semibold mb-2">Description</label>
                    <textarea name="description" 
                              rows="5"
                              class="w-full px-4 py-2 border border-gray-300 rounded-lg focus:outline-none focus:border-blue-500"><?= htmlspecialchars($product['description'] ?? '') ?></textarea>
                </div>

                <!-- Featured -->
                <div class="md:col-span-2">
                    <label class="flex items-center">
                        <input type="checkbox" 
                               name="is_featured" 
                               value="1"
                               <?= $product['is_featured'] ? 'checked' : '' ?>
                               class="rounded border-gray-300 text-blue-600 focus:ring-blue-500">
                        <span class="ml-2 font-semibold">Mark as Featured Product</span>
                    </label>
                </div>
            </div>

            <div class="flex justify-end gap-4 mt-8">
                <a href="<?= BASE_URL ?>/admin/products" 
                   class="px-6 py-2 border border-gray-300 rounded-lg hover:bg-gray-50">
                    Cancel
                </a>
                <button type="submit" 
                        class="px-6 py-2 bg-blue-600 text-white rounded-lg hover:bg-blue-700">
                    Update Product
                </button>
            </div>
        </form>
    </div>
</div>
