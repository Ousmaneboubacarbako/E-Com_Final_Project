<div class="container mx-auto px-4 py-8">
    <div class="grid grid-cols-1 lg:grid-cols-4 gap-8">
        <!-- Sidebar -->
        <aside class="lg:col-span-1">
            <div class="bg-white rounded-lg shadow p-6">
                <div class="text-center mb-6">
                    <div class="w-20 h-20 bg-blue-100 rounded-full flex items-center justify-center mx-auto mb-3">
                        <i class="fas fa-user text-blue-600 text-3xl"></i>
                    </div>
                    <h3 class="font-bold text-lg"><?= htmlspecialchars($user['name']) ?></h3>
                    <p class="text-sm text-gray-600"><?= htmlspecialchars($user['email']) ?></p>
                </div>

                <nav class="space-y-2">
                    <a href="<?= BASE_URL ?>/account" 
                       class="block px-4 py-2 rounded hover:bg-gray-50 text-gray-700">
                        <i class="fas fa-th-large mr-2"></i> Dashboard
                    </a>
                    <a href="<?= BASE_URL ?>/account/profile" 
                       class="block px-4 py-2 rounded bg-blue-50 text-blue-600 font-semibold">
                        <i class="fas fa-user-edit mr-2"></i> Edit Profile
                    </a>
                    <a href="<?= BASE_URL ?>/account/wishlist" 
                       class="block px-4 py-2 rounded hover:bg-gray-50 text-gray-700">
                        <i class="fas fa-heart mr-2"></i> My Wishlist
                    </a>
                    <a href="<?= BASE_URL ?>/" 
                       class="block px-4 py-2 rounded hover:bg-gray-50 text-gray-700">
                        <i class="fas fa-shopping-bag mr-2"></i> Continue Shopping
                    </a>
                    <form method="POST" action="<?= BASE_URL ?>/auth/logout">
                        <input type="hidden" name="csrf_token" value="<?= htmlspecialchars($csrfToken, ENT_QUOTES, 'UTF-8') ?>">
                        <button type="submit" class="w-full text-left px-4 py-2 rounded hover:bg-gray-50 text-red-600">
                            <i class="fas fa-sign-out-alt mr-2"></i> Logout
                        </button>
                    </form>
                </nav>
            </div>
        </aside>

        <!-- Main Content -->
        <div class="lg:col-span-3">
            <div class="bg-white rounded-lg shadow p-8">
                <h2 class="text-2xl font-bold mb-6">Edit Profile</h2>

                <form method="POST" action="<?= BASE_URL ?>/account/update-profile">
                    <input type="hidden" name="csrf_token" value="<?= htmlspecialchars($csrfToken, ENT_QUOTES, 'UTF-8') ?>">
                    <div class="space-y-6">
                        <!-- Name -->
                        <div>
                            <label class="block font-semibold mb-2">Full Name *</label>
                            <input type="text" 
                                   name="name" 
                                   required
                                   value="<?= htmlspecialchars($user['name']) ?>"
                                   class="w-full px-4 py-3 border border-gray-300 rounded-lg focus:outline-none focus:border-blue-500">
                        </div>

                        <!-- Email -->
                        <div>
                            <label class="block font-semibold mb-2">Email Address *</label>
                            <input type="email" 
                                   name="email" 
                                   required
                                   value="<?= htmlspecialchars($user['email']) ?>"
                                   class="w-full px-4 py-3 border border-gray-300 rounded-lg focus:outline-none focus:border-blue-500">
                        </div>

                        <!-- Change Password Section -->
                        <div class="border-t pt-6 mt-6">
                            <h3 class="text-lg font-semibold mb-4">Change Password</h3>
                            <p class="text-sm text-gray-600 mb-4">Leave blank if you don't want to change your password</p>

                            <div>
                                <label class="block font-semibold mb-2">New Password</label>
                                <input type="password" 
                                       name="new_password"
                                       minlength="6"
                                       placeholder="Enter new password"
                                       class="w-full px-4 py-3 border border-gray-300 rounded-lg focus:outline-none focus:border-blue-500">
                                <p class="text-sm text-gray-500 mt-1">Minimum 6 characters</p>
                            </div>
                        </div>

                        <!-- Account Info -->
                        <div class="border-t pt-6 mt-6">
                            <h3 class="text-lg font-semibold mb-4">Account Information</h3>
                            <div class="bg-gray-50 rounded-lg p-4 space-y-2">
                                <p class="text-sm">
                                    <span class="font-semibold">Member Since:</span> 
                                    <?= date('F j, Y', strtotime($user['created_at'])) ?>
                                </p>
                                <p class="text-sm">
                                    <span class="font-semibold">Account Type:</span> 
                                    <?= ucfirst($user['role'] ?? 'Customer') ?>
                                </p>
                                <?php if (!empty($user['last_login'])): ?>
                                    <p class="text-sm">
                                        <span class="font-semibold">Last Login:</span> 
                                        <?= date('F j, Y g:i A', strtotime($user['last_login'])) ?>
                                    </p>
                                <?php endif; ?>
                            </div>
                        </div>
                    </div>

                    <div class="flex justify-end gap-4 mt-8">
                        <a href="<?= BASE_URL ?>/account" 
                           class="px-6 py-3 border border-gray-300 rounded-lg hover:bg-gray-50">
                            Cancel
                        </a>
                        <button type="submit" 
                                class="px-6 py-3 bg-blue-600 text-white rounded-lg hover:bg-blue-700">
                            Save Changes
                        </button>
                    </div>
                </form>
            </div>
        </div>
    </div>
</div>
