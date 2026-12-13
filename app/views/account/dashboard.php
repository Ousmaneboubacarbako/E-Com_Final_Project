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
                       class="block px-4 py-2 rounded bg-blue-50 text-blue-600 font-semibold">
                        <i class="fas fa-th-large mr-2"></i> Dashboard
                    </a>
                    <a href="<?= BASE_URL ?>/account/profile" 
                       class="block px-4 py-2 rounded hover:bg-gray-50 text-gray-700">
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
            <!-- Welcome Card -->
            <div class="bg-gradient-to-r from-blue-600 to-purple-600 text-white rounded-lg shadow p-8 mb-6">
                <h1 class="text-3xl font-bold mb-2">Welcome back, <?= htmlspecialchars($user['name']) ?>!</h1>
                <p class="text-blue-100">Manage your orders and account settings</p>
            </div>

            <!-- Stats -->
            <div class="grid grid-cols-1 md:grid-cols-3 gap-6 mb-8">
                <div class="bg-white rounded-lg shadow p-6">
                    <div class="flex items-center justify-between">
                        <div>
                            <p class="text-gray-500 text-sm">Total Orders</p>
                            <p class="text-3xl font-bold text-gray-900"><?= count($orders) ?></p>
                        </div>
                        <div class="bg-blue-100 rounded-full p-3">
                            <i class="fas fa-shopping-bag text-blue-600 text-2xl"></i>
                        </div>
                    </div>
                </div>

                <div class="bg-white rounded-lg shadow p-6">
                    <div class="flex items-center justify-between">
                        <div>
                            <p class="text-gray-500 text-sm">Member Since</p>
                            <p class="text-xl font-bold text-gray-900">
                                <?= date('M Y', strtotime($user['created_at'])) ?>
                            </p>
                        </div>
                        <div class="bg-green-100 rounded-full p-3">
                            <i class="fas fa-calendar text-green-600 text-2xl"></i>
                        </div>
                    </div>
                </div>

                <div class="bg-white rounded-lg shadow p-6">
                    <div class="flex items-center justify-between">
                        <div>
                            <p class="text-gray-500 text-sm">Account Status</p>
                            <p class="text-xl font-bold text-green-600">Active</p>
                        </div>
                        <div class="bg-purple-100 rounded-full p-3">
                            <i class="fas fa-check-circle text-purple-600 text-2xl"></i>
                        </div>
                    </div>
                </div>
            </div>

            <!-- Recent Orders -->
            <div class="bg-white rounded-lg shadow">
                <div class="px-6 py-4 border-b">
                    <h3 class="text-xl font-semibold">Recent Orders</h3>
                </div>

                <?php if (empty($orders)): ?>
                    <div class="p-12 text-center">
                        <i class="fas fa-shopping-bag text-gray-300 text-6xl mb-4"></i>
                        <p class="text-gray-600 text-lg mb-4">No orders yet</p>
                        <a href="<?= BASE_URL ?>/shop" 
                           class="bg-blue-600 text-white px-6 py-3 rounded-lg hover:bg-blue-700 inline-block">
                            Start Shopping
                        </a>
                    </div>
                <?php else: ?>
                    <div class="overflow-x-auto">
                        <table class="w-full">
                            <thead class="bg-gray-50">
                                <tr>
                                    <th class="px-6 py-3 text-left text-xs font-medium text-gray-500 uppercase">Order ID</th>
                                    <th class="px-6 py-3 text-left text-xs font-medium text-gray-500 uppercase">Date</th>
                                    <th class="px-6 py-3 text-left text-xs font-medium text-gray-500 uppercase">Amount</th>
                                    <th class="px-6 py-3 text-left text-xs font-medium text-gray-500 uppercase">Status</th>
                                    <th class="px-6 py-3 text-left text-xs font-medium text-gray-500 uppercase">Action</th>
                                </tr>
                            </thead>
                            <tbody class="divide-y divide-gray-200">
                                <?php foreach ($orders as $order): ?>
                                    <tr class="hover:bg-gray-50">
                                        <td class="px-6 py-4 font-medium">#<?= $order['id'] ?></td>
                                        <td class="px-6 py-4 text-sm text-gray-600">
                                            <?= date('M j, Y', strtotime($order['created_at'])) ?>
                                        </td>
                                        <td class="px-6 py-4 font-semibold text-blue-600">
                                            <?= htmlspecialchars($order['currency'] ?? 'USD') ?> <?= number_format($order['total_amount'], 2) ?>
                                        </td>
                                        <td class="px-6 py-4">
                                            <?php
                                            $statusColors = [
                                                'pending' => 'bg-yellow-100 text-yellow-800',
                                                'processing' => 'bg-blue-100 text-blue-800',
                                                'shipped' => 'bg-purple-100 text-purple-800',
                                                'delivered' => 'bg-green-100 text-green-800',
                                                'cancelled' => 'bg-red-100 text-red-800'
                                            ];
                                            $color = $statusColors[$order['status']] ?? 'bg-gray-100 text-gray-800';
                                            ?>
                                            <span class="px-2 py-1 rounded-full text-xs font-semibold <?= $color ?>">
                                                <?= ucfirst($order['status']) ?>
                                            </span>
                                        </td>
                                        <td class="px-6 py-4">
                                            <a href="<?= BASE_URL ?>/account/order/<?= $order['id'] ?>" 
                                               class="text-blue-600 hover:underline text-sm">
                                                View Details
                                            </a>
                                        </td>
                                    </tr>
                                <?php endforeach; ?>
                            </tbody>
                        </table>
                    </div>
                <?php endif; ?>
            </div>
        </div>
    </div>
</div>
