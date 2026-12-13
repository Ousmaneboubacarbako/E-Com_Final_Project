<div class="max-w-4xl">
    <div class="mb-6">
        <a href="<?= BASE_URL ?>/admin/brands" class="text-blue-600 hover:underline">
            <i class="fas fa-arrow-left mr-2"></i> Back to Brands
        </a>
    </div>

    <div class="bg-white rounded-lg shadow p-8">
        <h2 class="text-2xl font-bold mb-6">Add New Brand</h2>

        <form method="POST" action="<?= BASE_URL ?>/admin/brands/store" enctype="multipart/form-data">
            <input type="hidden" name="csrf_token" value="<?= htmlspecialchars($csrfToken, ENT_QUOTES, 'UTF-8') ?>">
            <div class="grid grid-cols-1 md:grid-cols-2 gap-6">
                <!-- Brand Name -->
                <div class="md:col-span-2">
                    <label class="block font-semibold mb-2">Brand Name *</label>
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
                    <p class="text-sm text-gray-500 mt-1">Leave blank to auto-generate from brand name</p>
                </div>

                <!-- Website URL -->
                <div class="md:col-span-2">
                    <label class="block font-semibold mb-2">Website URL</label>
                    <input type="url" 
                           name="website_url"
                           value="<?= htmlspecialchars($_SESSION['form_data']['website_url'] ?? '') ?>"
                           placeholder="https://example.com"
                           class="w-full px-4 py-2 border border-gray-300 rounded-lg focus:outline-none focus:border-blue-500">
                </div>

                <!-- Logo Upload -->
                <div class="md:col-span-2">
                    <label class="block font-semibold mb-2">Brand Logo</label>
                    <input type="file" 
                           name="logo" 
                           accept="image/*"
                           class="w-full px-4 py-2 border border-gray-300 rounded-lg focus:outline-none focus:border-blue-500">
                    <p class="text-sm text-gray-500 mt-1">Max 5MB. Formats: JPG, PNG, WEBP, GIF</p>
                </div>

                <!-- Description -->
                <div class="md:col-span-2">
                    <label class="block font-semibold mb-2">Description</label>
                    <textarea name="description" 
                              rows="4"
                              class="w-full px-4 py-2 border border-gray-300 rounded-lg focus:outline-none focus:border-blue-500"><?= htmlspecialchars($_SESSION['form_data']['description'] ?? '') ?></textarea>
                </div>

                <!-- Active Status -->
                <div class="md:col-span-2">
                    <label class="flex items-center">
                        <input type="checkbox" 
                               name="is_active" 
                               value="1"
                               <?= isset($_SESSION['form_data']['is_active']) || !isset($_SESSION['form_data']) ? 'checked' : '' ?>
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
                    <i class="fas fa-save mr-2"></i> Create Brand
                </button>
            </div>
        </form>
    </div>
</div>

<?php unset($_SESSION['form_data']); ?>
