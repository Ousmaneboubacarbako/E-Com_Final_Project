<div class="max-w-4xl">
    <div class="mb-6">
        <a href="<?= BASE_URL ?>/admin/brands" class="text-blue-600 hover:underline">
            <i class="fas fa-arrow-left mr-2"></i> Back to Brands
        </a>
    </div>

    <div class="bg-white rounded-lg shadow p-8">
        <h2 class="text-2xl font-bold mb-6">Edit Brand</h2>

        <form method="POST" action="<?= BASE_URL ?>/admin/brands/update/<?= $brand['id'] ?>" enctype="multipart/form-data">
            <input type="hidden" name="csrf_token" value="<?= htmlspecialchars($csrfToken, ENT_QUOTES, 'UTF-8') ?>">
            <div class="grid grid-cols-1 md:grid-cols-2 gap-6">
                <!-- Brand Name -->
                <div class="md:col-span-2">
                    <label class="block font-semibold mb-2">Brand Name *</label>
                    <input type="text" 
                           name="name" 
                           required
                           value="<?= htmlspecialchars($brand['name']) ?>"
                           class="w-full px-4 py-2 border border-gray-300 rounded-lg focus:outline-none focus:border-blue-500">
                </div>

                <!-- Slug -->
                <div class="md:col-span-2">
                    <label class="block font-semibold mb-2">Slug</label>
                    <input type="text" 
                           name="slug"
                           value="<?= htmlspecialchars($brand['slug']) ?>"
                           class="w-full px-4 py-2 border border-gray-300 rounded-lg focus:outline-none focus:border-blue-500">
                </div>

                <!-- Website URL -->
                <div class="md:col-span-2">
                    <label class="block font-semibold mb-2">Website URL</label>
                    <input type="url" 
                           name="website_url"
                           value="<?= htmlspecialchars($brand['website_url'] ?? '') ?>"
                           placeholder="https://example.com"
                           class="w-full px-4 py-2 border border-gray-300 rounded-lg focus:outline-none focus:border-blue-500">
                </div>

                <!-- Current Logo -->
                <?php if (!empty($brand['logo_url'])): ?>
                    <div class="md:col-span-2">
                        <label class="block font-semibold mb-2">Current Logo</label>
                        <img src="<?= BASE_URL . htmlspecialchars($brand['logo_url']) ?>" 
                             alt="<?= htmlspecialchars($brand['name']) ?>"
                             class="w-32 h-32 object-contain border rounded p-2">
                    </div>
                <?php endif; ?>

                <!-- Logo Upload -->
                <div class="md:col-span-2">
                    <label class="block font-semibold mb-2">
                        <?= !empty($brand['logo_url']) ? 'Change Logo' : 'Upload Logo' ?>
                    </label>
                    <input type="file" 
                           name="logo" 
                           accept="image/*"
                           class="w-full px-4 py-2 border border-gray-300 rounded-lg focus:outline-none focus:border-blue-500">
                    <p class="text-sm text-gray-500 mt-1">Max 5MB. Leave blank to keep current logo.</p>
                </div>

                <!-- Description -->
                <div class="md:col-span-2">
                    <label class="block font-semibold mb-2">Description</label>
                    <textarea name="description" 
                              rows="4"
                              class="w-full px-4 py-2 border border-gray-300 rounded-lg focus:outline-none focus:border-blue-500"><?= htmlspecialchars($brand['description'] ?? '') ?></textarea>
                </div>

                <!-- Active Status -->
                <div class="md:col-span-2">
                    <label class="flex items-center">
                        <input type="checkbox" 
                               name="is_active" 
                               value="1"
                               <?= $brand['is_active'] ? 'checked' : '' ?>
                               class="rounded border-gray-300 text-blue-600 focus:ring-blue-500">
                        <span class="ml-2 font-semibold">Active (Visible to customers)</span>
                    </label>
                </div>
            </div>

            <div class="flex justify-end gap-4 mt-8">
                <a href="<?= BASE_URL ?>/admin/brands" 
                   class="px-6 py-2 border border-gray-300 rounded-lg hover:bg-gray-50">
                    Cancel
                </a>
                <button type="submit" 
                        class="px-6 py-2 bg-blue-600 text-white rounded-lg hover:bg-blue-700">
                    <i class="fas fa-save mr-2"></i> Update Brand
                </button>
            </div>
        </form>
    </div>
</div>
