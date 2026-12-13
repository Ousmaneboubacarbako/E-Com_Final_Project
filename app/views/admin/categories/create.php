<div class="max-w-4xl">
    <div class="mb-6">
        <a href="<?= BASE_URL ?>/admin/categories" class="text-blue-600 hover:underline">
            <i class="fas fa-arrow-left mr-2"></i> Back to Categories
        </a>
    </div>

    <div class="bg-white rounded-lg shadow p-8">
        <h2 class="text-2xl font-bold mb-6">Add New Category</h2>

        <form method="POST" action="<?= BASE_URL ?>/admin/categories/store">
            <input type="hidden" name="csrf_token" value="<?= htmlspecialchars($csrfToken, ENT_QUOTES, 'UTF-8') ?>">
            <div class="grid grid-cols-1 gap-6">
                <!-- Category Name -->
                <div>
                    <label class="block font-semibold mb-2">Category Name *</label>
                    <input type="text" 
                           name="name" 
                           required
                           value="<?= htmlspecialchars($_SESSION['form_data']['name'] ?? '') ?>"
                           class="w-full px-4 py-2 border border-gray-300 rounded-lg focus:outline-none focus:border-blue-500">
                </div>

                <!-- Slug -->
                <div>
                    <label class="block font-semibold mb-2">Slug (URL-friendly name)</label>
                    <input type="text" 
                           name="slug"
                           value="<?= htmlspecialchars($_SESSION['form_data']['slug'] ?? '') ?>"
                           placeholder="leave-blank-for-auto-generate"
                           class="w-full px-4 py-2 border border-gray-300 rounded-lg focus:outline-none focus:border-blue-500">
                    <p class="text-sm text-gray-500 mt-1">Leave blank to auto-generate from category name</p>
                </div>

                <!-- Display Order -->
                <div>
                    <label class="block font-semibold mb-2">Display Order</label>
                    <input type="number" 
                           name="display_order"
                           min="0"
                           value="<?= htmlspecialchars($_SESSION['form_data']['display_order'] ?? '0') ?>"
                           class="w-full px-4 py-2 border border-gray-300 rounded-lg focus:outline-none focus:border-blue-500">
                    <p class="text-sm text-gray-500 mt-1">Lower numbers appear first (0 = first)</p>
                </div>

                <!-- Description -->
                <div>
                    <label class="block font-semibold mb-2">Description</label>
                    <textarea name="description" 
                              rows="4"
                              class="w-full px-4 py-2 border border-gray-300 rounded-lg focus:outline-none focus:border-blue-500"
                              placeholder="Brief description of this category..."><?= htmlspecialchars($_SESSION['form_data']['description'] ?? '') ?></textarea>
                </div>
            </div>

            <div class="flex justify-end gap-4 mt-8">
                <a href="<?= BASE_URL ?>/admin/categories" 
                   class="px-6 py-2 border border-gray-300 rounded-lg hover:bg-gray-50">
                    Cancel
                </a>
                <button type="submit" 
                        class="px-6 py-2 bg-blue-600 text-white rounded-lg hover:bg-blue-700">
                    <i class="fas fa-save mr-2"></i> Create Category
                </button>
            </div>
        </form>
    </div>
</div>

<?php unset($_SESSION['form_data']); ?>
