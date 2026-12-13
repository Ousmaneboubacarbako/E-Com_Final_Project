<div class="container mx-auto px-4 py-16">
    <div class="max-w-md mx-auto">
        <div class="bg-white rounded-lg shadow-sm p-8">
            <h1 class="text-3xl font-bold mb-4 text-center">Forgot Password?</h1>
            <p class="text-gray-600 mb-6 text-center">
                Enter the email address on your account and we'll send a password reset link if it matches.
            </p>

            <form method="POST" action="<?= BASE_URL ?>/auth/forgot-password" class="space-y-4">
                <input type="hidden" name="csrf_token" value="<?= htmlspecialchars($csrfToken, ENT_QUOTES, 'UTF-8') ?>">
                <div>
                    <label for="reset-email" class="block font-semibold mb-2">Email</label>
                    <input
                        id="reset-email"
                        type="email"
                        name="email"
                        required
                        autocomplete="email"
                        placeholder="your@email.com"
                        class="w-full px-4 py-3 border border-gray-300 rounded-lg focus:outline-none focus:border-blue-500">
                </div>

                <button type="submit"
                    class="w-full bg-blue-600 text-white py-3 rounded-lg font-semibold hover:bg-blue-700">
                    Send Reset Link
                </button>
            </form>

            <p class="mt-6 text-center">
                <a href="<?= BASE_URL ?>/auth/login" class="text-blue-600 hover:underline font-semibold">
                    Back to login
                </a>
            </p>
        </div>
    </div>
</div>
