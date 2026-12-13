<div class="max-w-4xl mx-auto">
    <div class="bg-white rounded-lg shadow-sm overflow-hidden">
        <div class="bg-gradient-to-r from-gray-800 to-gray-900 px-8 py-8 text-white">
            <div class="flex items-center gap-5">
                <div class="w-16 h-16 rounded-full bg-white/10 flex items-center justify-center">
                    <i class="fas fa-user-shield text-3xl"></i>
                </div>
                <div>
                    <h1 class="text-2xl font-bold"><?= htmlspecialchars($user['name'], ENT_QUOTES, 'UTF-8') ?></h1>
                    <p class="text-gray-300"><?= htmlspecialchars($user['email'], ENT_QUOTES, 'UTF-8') ?></p>
                    <span class="inline-block mt-2 px-3 py-1 rounded-full bg-amber-400/20 text-amber-200 text-xs font-semibold">
                        Administrator
                    </span>
                </div>
            </div>
        </div>

        <form method="POST" action="<?= BASE_URL ?>/admin/profile" class="p-8">
            <input type="hidden" name="csrf_token" value="<?= htmlspecialchars($csrfToken, ENT_QUOTES, 'UTF-8') ?>">
            <div class="mb-8">
                <h2 class="text-xl font-semibold text-gray-900">Profile details</h2>
                <p class="text-sm text-gray-500 mt-1">Update the name and email address associated with your account.</p>
            </div>

            <div class="grid grid-cols-1 md:grid-cols-2 gap-6">
                <div>
                    <label for="name" class="block text-sm font-medium text-gray-700 mb-2">Full name</label>
                    <input id="name" type="text" name="name" required autocomplete="name"
                        value="<?= htmlspecialchars($user['name'], ENT_QUOTES, 'UTF-8') ?>"
                        class="w-full px-4 py-3 border border-gray-300 rounded-lg focus:outline-none focus:ring-2 focus:ring-blue-500">
                </div>
                <div>
                    <label for="email" class="block text-sm font-medium text-gray-700 mb-2">Email address</label>
                    <input id="email" type="email" name="email" required autocomplete="email"
                        value="<?= htmlspecialchars($user['email'], ENT_QUOTES, 'UTF-8') ?>"
                        class="w-full px-4 py-3 border border-gray-300 rounded-lg focus:outline-none focus:ring-2 focus:ring-blue-500">
                </div>
            </div>

            <div class="border-t border-gray-200 mt-8 pt-8">
                <h2 class="text-xl font-semibold text-gray-900">Change password</h2>
                <p class="text-sm text-gray-500 mt-1 mb-5">Leave blank to keep your current password.</p>
                <div class="max-w-md">
                    <label for="new_password" class="block text-sm font-medium text-gray-700 mb-2">New password</label>
                    <input id="new_password" type="password" name="new_password" minlength="6"
                        autocomplete="new-password" placeholder="At least 6 characters"
                        class="w-full px-4 py-3 border border-gray-300 rounded-lg focus:outline-none focus:ring-2 focus:ring-blue-500">
                </div>
            </div>

            <div class="flex justify-end mt-8 pt-6 border-t border-gray-200">
                <button type="submit"
                    class="inline-flex items-center gap-2 px-6 py-3 bg-blue-600 text-white rounded-lg font-semibold hover:bg-blue-700 focus:outline-none focus:ring-2 focus:ring-blue-500 focus:ring-offset-2">
                    <i class="fas fa-save"></i> Save changes
                </button>
            </div>
        </form>
    </div>
</div>
