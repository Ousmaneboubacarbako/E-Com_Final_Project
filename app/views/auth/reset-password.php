<div class="container mx-auto px-4 py-16">
    <div class="max-w-md mx-auto">
        <div class="bg-white rounded-lg shadow-sm p-8">
            <h1 class="text-3xl font-bold mb-6 text-center">Reset Password</h1>

            <?php if (empty($tokenValid)): ?>
                <div class="bg-red-100 border border-red-400 text-red-700 px-4 py-3 rounded mb-6" role="alert">
                    This password reset link is invalid, expired, or has already been used.
                </div>
                <p class="text-center">
                    <a href="<?= BASE_URL ?>/auth/forgot-password" class="text-blue-600 hover:underline font-semibold">
                        Request a new reset link
                    </a>
                </p>
            <?php else: ?>
                <?php if (!empty($errors) && is_array($errors)): ?>
                    <div class="bg-red-100 border border-red-400 text-red-700 px-4 py-3 rounded mb-6" role="alert">
                        <?php foreach ($errors as $error): ?>
                            <p><?= htmlspecialchars($error, ENT_QUOTES, 'UTF-8') ?></p>
                        <?php endforeach; ?>
                    </div>
                <?php endif; ?>

                <form method="POST" action="<?= BASE_URL ?>/auth/reset-password" class="space-y-4">
                    <input type="hidden" name="csrf_token" value="<?= htmlspecialchars($csrfToken, ENT_QUOTES, 'UTF-8') ?>">
                    <div>
                        <label for="new-password" class="block font-semibold mb-2">New password</label>
                        <input
                            id="new-password"
                            type="password"
                            name="password"
                            required
                            minlength="8"
                            autocomplete="new-password"
                            class="w-full px-4 py-3 border border-gray-300 rounded-lg focus:outline-none focus:border-blue-500">
                        <p class="text-sm text-gray-600 mt-2">
                            Use at least 8 characters, including uppercase, lowercase, and a number.
                        </p>
                    </div>

                    <div>
                        <label for="confirm-password" class="block font-semibold mb-2">Confirm new password</label>
                        <input
                            id="confirm-password"
                            type="password"
                            name="confirm_password"
                            required
                            minlength="8"
                            autocomplete="new-password"
                            class="w-full px-4 py-3 border border-gray-300 rounded-lg focus:outline-none focus:border-blue-500">
                    </div>

                    <button type="submit"
                        class="w-full bg-blue-600 text-white py-3 rounded-lg font-semibold hover:bg-blue-700">
                        Save New Password
                    </button>
                </form>
            <?php endif; ?>
        </div>
    </div>
</div>
