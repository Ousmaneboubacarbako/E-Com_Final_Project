<div class="container mx-auto px-4 py-8">
    <div class="mb-6">
        <a href="<?= BASE_URL ?>/account" class="text-blue-600 hover:underline">
            <i class="fas fa-arrow-left mr-2"></i> Back to Dashboard
        </a>
    </div>

    <div class="bg-white rounded-lg shadow p-8">
        <div class="flex justify-between items-start mb-6">
            <div>
                <h1 class="text-3xl font-bold mb-2">Order #<?= $order['id'] ?></h1>
                <p class="text-gray-600">Placed on <?= date('F j, Y g:i A', strtotime($order['created_at'])) ?></p>
            </div>
            <div>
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
                <span class="px-4 py-2 rounded-full text-sm font-semibold <?= $color ?>">
                    <?= ucfirst($order['status']) ?>
                </span>
            </div>
        </div>

        <div class="grid grid-cols-1 md:grid-cols-2 gap-8 mb-8">
            <!-- Shipping Address -->
            <div>
                <h3 class="font-semibold text-lg mb-3">Shipping Address</h3>
                <div class="bg-gray-50 rounded-lg p-4">
                    <p class="font-semibold"><?= htmlspecialchars($order['full_name']) ?></p>
                    <p class="text-gray-700"><?= htmlspecialchars($order['address']) ?></p>
                    <p class="text-gray-700"><?= htmlspecialchars($order['city']) ?></p>
                    <?php if (!empty($order['postal_code'])): ?>
                        <p class="text-gray-700"><?= htmlspecialchars($order['postal_code']) ?></p>
                    <?php endif; ?>
                    <p class="text-gray-700 mt-2">
                        <i class="fas fa-phone mr-2"></i><?= htmlspecialchars($order['phone']) ?>
                    </p>
                    <p class="text-gray-700">
                        <i class="fas fa-envelope mr-2"></i><?= htmlspecialchars($order['email']) ?>
                    </p>
                </div>
            </div>

            <!-- Order Summary -->
            <div>
                <h3 class="font-semibold text-lg mb-3">Order Summary</h3>
                <div class="bg-gray-50 rounded-lg p-4">
                    <div class="flex justify-between mb-2">
                        <span class="text-gray-700">Subtotal:</span>
                        <span class="font-semibold"><?= htmlspecialchars($order['currency'] ?? 'USD') ?> <?= number_format($order['total_amount'], 2) ?></span>
                    </div>
                    <div class="flex justify-between mb-2">
                        <span class="text-gray-700">Shipping:</span>
                        <span class="font-semibold text-green-600">FREE</span>
                    </div>
                    <div class="border-t pt-2 mt-2">
                        <div class="flex justify-between">
                            <span class="text-lg font-semibold">Total:</span>
                            <span class="text-lg font-bold text-blue-600">
                                <?= htmlspecialchars($order['currency'] ?? 'USD') ?> <?= number_format($order['total_amount'], 2) ?>
                            </span>
                        </div>
                    </div>
                </div>
            </div>
        </div>

        <!-- Order Items -->
        <div>
            <h3 class="font-semibold text-lg mb-4">Order Items</h3>
            <div class="border rounded-lg overflow-hidden">
                <table class="w-full">
                    <thead class="bg-gray-50">
                        <tr>
                            <th class="px-6 py-3 text-left text-xs font-medium text-gray-500 uppercase">Product</th>
                            <th class="px-6 py-3 text-left text-xs font-medium text-gray-500 uppercase">Price</th>
                            <th class="px-6 py-3 text-left text-xs font-medium text-gray-500 uppercase">Quantity</th>
                            <th class="px-6 py-3 text-left text-xs font-medium text-gray-500 uppercase">Subtotal</th>
                        </tr>
                    </thead>
                    <tbody class="divide-y divide-gray-200">
                        <?php foreach ($order['items'] as $item): ?>
                            <tr>
                                <td class="px-6 py-4">
                                    <a href="<?= BASE_URL ?>/product/<?= htmlspecialchars($item['product_slug']) ?>" 
                                       class="text-blue-600 hover:underline font-medium">
                                        <?= htmlspecialchars($item['product_name']) ?>
                                    </a>
                                </td>
                                <td class="px-6 py-4 text-gray-700">
                                    <?= htmlspecialchars($order['currency'] ?? 'USD') ?> <?= number_format($item['price'], 2) ?>
                                </td>
                                <td class="px-6 py-4 text-gray-700">
                                    <?= $item['quantity'] ?>
                                </td>
                                <td class="px-6 py-4 font-semibold text-gray-900">
                                    <?= htmlspecialchars($order['currency'] ?? 'USD') ?> <?= number_format($item['subtotal'], 2) ?>
                                </td>
                            </tr>
                        <?php endforeach; ?>
                    </tbody>
                </table>
            </div>
        </div>

        <!-- Order Status Timeline -->
        <div class="mt-8">
            <h3 class="font-semibold text-lg mb-4">Order Status</h3>
            <div class="relative">
                <div class="flex items-center justify-between">
                    <?php
                    $statuses = ['pending', 'processing', 'shipped', 'delivered'];
                    $currentIndex = array_search($order['status'], $statuses);
                    if ($currentIndex === false) $currentIndex = 0;
                    
                    foreach ($statuses as $index => $status):
                        $isActive = $index <= $currentIndex;
                        $isCurrent = $index == $currentIndex;
                    ?>
                        <div class="flex flex-col items-center flex-1">
                            <div class="relative">
                                <div class="w-10 h-10 rounded-full flex items-center justify-center <?= $isActive ? 'bg-blue-600 text-white' : 'bg-gray-200 text-gray-400' ?>">
                                    <i class="fas fa-<?= $status === 'pending' ? 'clock' : ($status === 'processing' ? 'cog' : ($status === 'shipped' ? 'truck' : 'check')) ?>"></i>
                                </div>
                                <?php if ($index < count($statuses) - 1): ?>
                                    <div class="absolute top-5 left-10 h-0.5 <?= $isActive && $index < $currentIndex ? 'bg-blue-600' : 'bg-gray-200' ?>" 
                                         style="width: calc(100vw / <?= count($statuses) ?> - 40px);"></div>
                                <?php endif; ?>
                            </div>
                            <p class="text-xs mt-2 font-semibold <?= $isActive ? 'text-blue-600' : 'text-gray-400' ?>">
                                <?= ucfirst($status) ?>
                            </p>
                        </div>
                    <?php endforeach; ?>
                </div>
            </div>
        </div>

        <?php if ($order['status'] === 'pending'): ?>
            <div class="mt-8 pt-6 border-t">
                <form method="POST"
                      action="<?= BASE_URL ?>/account/order/<?= $order['id'] ?>/cancel"
                      onsubmit="return confirm('Are you sure you want to cancel this order?');">
                    <input type="hidden" name="csrf_token" value="<?= htmlspecialchars($csrfToken, ENT_QUOTES, 'UTF-8') ?>">
                    <button type="submit"
                            class="bg-red-600 text-white px-6 py-3 rounded-lg font-semibold hover:bg-red-700">
                        <i class="fas fa-times-circle mr-2"></i>Cancel Order
                    </button>
                </form>
            </div>
        <?php endif; ?>
    </div>
</div>
