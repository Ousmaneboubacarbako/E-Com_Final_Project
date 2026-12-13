<div class="container mx-auto px-4 py-16">
    <div class="max-w-md mx-auto">
        <div class="bg-white rounded-lg shadow-sm p-8">
            <h1 class="text-3xl font-bold mb-6 text-center">Create Account</h1>

            <form method="POST" action="<?= BASE_URL ?>/auth/register" class="space-y-4">
                <input type="hidden" name="csrf_token" value="<?= htmlspecialchars($csrfToken, ENT_QUOTES, 'UTF-8') ?>">
                <div>
                    <label class="block font-semibold mb-2">Full Name</label>
                    <input type="text" 
                           name="name" 
                           required
                           placeholder="John Doe"
                           value="<?= htmlspecialchars($_SESSION['form_data']['name'] ?? '') ?>"
                           class="w-full px-4 py-3 border border-gray-300 rounded-lg focus:outline-none focus:border-blue-500">
                </div>

                <div>
                    <label class="block font-semibold mb-2">Email</label>
                    <input type="email" 
                           name="email" 
                           required
                           placeholder="your@email.com"
                           value="<?= htmlspecialchars($_SESSION['form_data']['email'] ?? '') ?>"
                           class="w-full px-4 py-3 border border-gray-300 rounded-lg focus:outline-none focus:border-blue-500">
                </div>

                <div>
                    <label class="block font-semibold mb-2">Password</label>
                    <input type="password" 
                           name="password" 
                           required
                           placeholder="••••••••"
                           minlength="8"
                           class="w-full px-4 py-3 border border-gray-300 rounded-lg focus:outline-none focus:border-blue-500">
                    <p class="text-sm text-gray-600 mt-1">
                        Must be 8+ characters with uppercase, lowercase, and number
                    </p>
                </div>

                <div>
                    <label class="block font-semibold mb-2">Confirm Password</label>
                    <input type="password" 
                           name="confirm_password" 
                           required
                           placeholder="••••••••"
                           minlength="8"
                           class="w-full px-4 py-3 border border-gray-300 rounded-lg focus:outline-none focus:border-blue-500">
                    <p class="text-sm text-gray-600 mt-1">Must match password above</p>
                </div>

                <button type="submit" 
                        class="w-full bg-blue-600 text-white py-3 rounded-lg font-semibold hover:bg-blue-700">
                    Register
                </button>
            </form>

            <div class="mt-6 text-center">
                <p class="text-gray-600">
                    Already have an account? 
                    <a href="<?= BASE_URL ?>/auth/login" class="text-blue-600 hover:underline font-semibold">
                        Login here
                    </a>
                </p>
            </div>
        </div>
    </div>
</div>

<?php unset($_SESSION['form_data']); ?>
