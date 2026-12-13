<div class="container mx-auto px-4 py-16">
    <div class="max-w-md mx-auto">
        <div class="bg-white rounded-lg shadow-sm p-8">
            <h1 class="text-3xl font-bold mb-6 text-center">Login</h1>

            <form method="POST" action="<?= BASE_URL ?>/auth/login" class="space-y-4">
                <input type="hidden" name="csrf_token" value="<?= htmlspecialchars($csrfToken, ENT_QUOTES, 'UTF-8') ?>">
                <div>
                    <label class="block font-semibold mb-2">Email</label>
                    <input type="email" 
                           name="email" 
                           required
                           placeholder="your@email.com"
                           class="w-full px-4 py-3 border border-gray-300 rounded-lg focus:outline-none focus:border-blue-500">
                </div>

                <div>
                    <label class="block font-semibold mb-2">Password</label>
                    <input type="password" 
                           name="password" 
                           required
                           placeholder="••••••••"
                           class="w-full px-4 py-3 border border-gray-300 rounded-lg focus:outline-none focus:border-blue-500">
                </div>

                <div class="text-right">
                    <a href="<?= BASE_URL ?>/auth/forgot-password" class="text-sm text-blue-600 hover:underline">
                        Forgot password?
                    </a>
                </div>

                <button type="submit" 
                        class="w-full bg-blue-600 text-white py-3 rounded-lg font-semibold hover:bg-blue-700">
                    Login
                </button>
            </form>

            <div class="mt-6 text-center">
                <p class="text-gray-600">
                    Don't have an account? 
                    <a href="<?= BASE_URL ?>/auth/register" class="text-blue-600 hover:underline font-semibold">
                        Register here
                    </a>
                </p>
            </div>
        </div>
    </div>
</div>
