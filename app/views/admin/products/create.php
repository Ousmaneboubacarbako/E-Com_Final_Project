<div class="max-w-4xl">
    <div class="mb-6">
        <a href="<?= BASE_URL ?>/admin/products" class="text-blue-600 hover:underline">
            <i class="fas fa-arrow-left mr-2"></i> Back to Products
        </a>
    </div>

    <div class="bg-white rounded-lg shadow p-8">
        <form method="POST" action="<?= BASE_URL ?>/admin/products/store" enctype="multipart/form-data">
            <input type="hidden" name="csrf_token" value="<?= htmlspecialchars($csrfToken, ENT_QUOTES, 'UTF-8') ?>">
            <div class="grid grid-cols-1 md:grid-cols-2 gap-6">
                <!-- Product Name -->
                <div class="md:col-span-2">
                    <label class="block font-semibold mb-2">Product Name *</label>
                    <input type="text" 
                           name="name" 
                           required
                           value="<?= htmlspecialchars($_SESSION['form_data']['name'] ?? '') ?>"
                           class="w-full px-4 py-2 border border-gray-300 rounded-lg focus:outline-none focus:border-blue-500">
                </div>

                <!-- Slug -->
                <div class="md:col-span-2">
                    <label class="block font-semibold mb-2">Slug (URL-friendly name)</label>
                    <input type="text" 
                           name="slug"
                           value="<?= htmlspecialchars($_SESSION['form_data']['slug'] ?? '') ?>"
                           placeholder="leave-blank-for-auto-generate"
                           class="w-full px-4 py-2 border border-gray-300 rounded-lg focus:outline-none focus:border-blue-500">
                    <p class="text-sm text-gray-500 mt-1">Leave blank to auto-generate from product name</p>
                </div>

                <!-- Category -->
                <div>
                    <label class="block font-semibold mb-2">Category *</label>
                    <select name="category_id" 
                            required
                            class="w-full px-4 py-2 border border-gray-300 rounded-lg focus:outline-none focus:border-blue-500">
                        <option value="">Select Category</option>
                        <?php foreach ($categories as $category): ?>
                            <option value="<?= $category['id'] ?>" 
                                <?= (($_SESSION['form_data']['category_id'] ?? '') == $category['id']) ? 'selected' : '' ?>>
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
                                <?= (($_SESSION['form_data']['brand_id'] ?? '') == $brand['id']) ? 'selected' : '' ?>>
                                <?= htmlspecialchars($brand['name']) ?>
                            </option>
                        <?php endforeach; ?>
                    </select>
                </div>

                <!-- SKU -->
                <div>
                    <label class="block font-semibold mb-2">SKU *</label>
                    <input type="text" 
                           name="sku" 
                           required
                           value="<?= htmlspecialchars($_SESSION['form_data']['sku'] ?? '') ?>"
                           placeholder="e.g., PROD-001"
                           class="w-full px-4 py-2 border border-gray-300 rounded-lg focus:outline-none focus:border-blue-500">
                </div>

                <!-- Price -->
                <div>
                    <label class="block font-semibold mb-2">Price (GHS) *</label>
                    <input type="number" 
                           name="price" 
                           required
                           step="0.01"
                           min="0"
                           value="<?= htmlspecialchars($_SESSION['form_data']['price'] ?? '') ?>"
                           class="w-full px-4 py-2 border border-gray-300 rounded-lg focus:outline-none focus:border-blue-500">
                </div>

                <!-- Stock Quantity -->
                <div>
                    <label class="block font-semibold mb-2">Stock Quantity *</label>
                    <input type="number" 
                           name="stock_quantity" 
                           required
                           min="0"
                           value="<?= htmlspecialchars($_SESSION['form_data']['stock_quantity'] ?? '0') ?>"
                           class="w-full px-4 py-2 border border-gray-300 rounded-lg focus:outline-none focus:border-blue-500">
                </div>

                <!-- Product Image -->
                <div class="md:col-span-2">
                    <label class="block font-semibold mb-2">Product Image</label>
                    <input type="file" 
                           name="image" 
                           accept="image/*"
                           class="w-full px-4 py-2 border border-gray-300 rounded-lg focus:outline-none focus:border-blue-500">
                    <p class="text-sm text-gray-500 mt-1">Max 5MB. Formats: JPG, PNG, WEBP, GIF</p>
                </div>

                <!-- Description -->
                <div class="md:col-span-2">
                    <label class="block font-semibold mb-2">Description</label>
                    <textarea name="description" 
                              rows="5"
                              class="w-full px-4 py-2 border border-gray-300 rounded-lg focus:outline-none focus:border-blue-500"><?= htmlspecialchars($_SESSION['form_data']['description'] ?? '') ?></textarea>
                </div>

                <!-- Featured -->
                <div class="md:col-span-2">
                    <label class="flex items-center">
                        <input type="checkbox" 
                               name="is_featured" 
                               value="1"
                               <?= isset($_SESSION['form_data']['is_featured']) ? 'checked' : '' ?>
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
                    Create Product
                </button>
            </div>
        </form>
    </div>
</div>

<?php unset($_SESSION['form_data']); ?>
