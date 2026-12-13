<div class="max-w-6xl">
    <div class="mb-6">
        <a href="<?= BASE_URL ?>/admin/orders" class="text-blue-600 hover:underline">
            <i class="fas fa-arrow-left mr-2"></i> Back to Orders
        </a>
    </div>

    <!-- Order Header -->
    <div class="bg-white rounded-lg shadow p-8 mb-6">
        <div class="flex justify-between items-start">
            <div>
                <h1 class="text-3xl font-bold text-gray-800 mb-2">
                    Order #<?= str_pad($order['id'], 5, '0', STR_PAD_LEFT) ?>
                </h1>
                <p class="text-gray-600">
                    Placed on <?= date('F d, Y \a\t h:i A', strtotime($order['created_at'])) ?>
                </p>
            </div>
            <div class="text-right">
                <?php
                $statusColors = [
                    'pending' => 'bg-yellow-100 text-yellow-800 border-yellow-300',
                    'processing' => 'bg-blue-100 text-blue-800 border-blue-300',
                    'shipped' => 'bg-purple-100 text-purple-800 border-purple-300',
                    'delivered' => 'bg-green-100 text-green-800 border-green-300',
                    'cancelled' => 'bg-red-100 text-red-800 border-red-300',
                ];
                $colorClass = $statusColors[$order['status']] ?? 'bg-gray-100 text-gray-800 border-gray-300';
                ?>
                <span class="px-4 py-2 inline-flex text-sm font-semibold rounded-lg border-2 <?= $colorClass ?>">
                    <?= ucfirst($order['status']) ?>
                </span>
            </div>
        </div>
    </div>

    <div class="grid grid-cols-1 md:grid-cols-3 gap-6 mb-6">
        <!-- Customer Information -->
        <div class="bg-white rounded-lg shadow p-6">
            <h2 class="text-lg font-bold mb-4 flex items-center">
                <i class="fas fa-user mr-2 text-blue-600"></i> Customer Information
            </h2>
            <div class="space-y-2 text-sm">
                <p><strong>Name:</strong> <?= htmlspecialchars($order['full_name']) ?></p>
                <p><strong>Email:</strong> <?= htmlspecialchars($order['email']) ?></p>
                <p><strong>Phone:</strong> <?= htmlspecialchars($order['phone']) ?></p>
            </div>
        </div>

        <!-- Shipping Address -->
        <div class="bg-white rounded-lg shadow p-6">
            <h2 class="text-lg font-bold mb-4 flex items-center">
                <i class="fas fa-map-marker-alt mr-2 text-green-600"></i> Shipping Address
            </h2>
            <div class="space-y-1 text-sm">
                <p><?= nl2br(htmlspecialchars($order['address'])) ?></p>
                <p><?= htmlspecialchars($order['city']) ?></p>
                <?php if (!empty($order['postal_code'])): ?>
                    <p><?= htmlspecialchars($order['postal_code']) ?></p>
                <?php endif; ?>
            </div>
        </div>

        <!-- Order Summary -->
        <div class="bg-white rounded-lg shadow p-6">
            <h2 class="text-lg font-bold mb-4 flex items-center">
                <i class="fas fa-dollar-sign mr-2 text-purple-600"></i> Order Summary
            </h2>
            <div class="space-y-2 text-sm">
                <div class="flex justify-between">
                    <span>Subtotal:</span>
                    <span><?= htmlspecialchars($order['currency'] ?? 'USD') ?> <?= number_format($order['total_amount'], 2) ?></span>
                </div>
                <div class="flex justify-between border-t pt-2 font-bold text-lg">
                    <span>Total:</span>
                    <span class="text-blue-600"><?= htmlspecialchars($order['currency'] ?? 'USD') ?> <?= number_format($order['total_amount'], 2) ?></span>
                </div>
            </div>
        </div>
    </div>

    <!-- Order Items -->
    <div class="bg-white rounded-lg shadow overflow-hidden mb-6">
        <div class="px-6 py-4 bg-gray-50 border-b">
            <h2 class="text-lg font-bold flex items-center">
                <i class="fas fa-shopping-cart mr-2 text-blue-600"></i> Order Items
            </h2>
        </div>
        <table class="min-w-full divide-y divide-gray-200">
            <thead class="bg-gray-50">
                <tr>
                    <th class="px-6 py-3 text-left text-xs font-medium text-gray-500 uppercase">Product</th>
                    <th class="px-6 py-3 text-left text-xs font-medium text-gray-500 uppercase">Price</th>
                    <th class="px-6 py-3 text-left text-xs font-medium text-gray-500 uppercase">Quantity</th>
                    <th class="px-6 py-3 text-left text-xs font-medium text-gray-500 uppercase">Subtotal</th>
                </tr>
            </thead>
            <tbody class="bg-white divide-y divide-gray-200">
                <?php foreach ($order['items'] as $item): ?>
                    <tr>
                        <td class="px-6 py-4">
                            <div class="flex items-center">
                                <div>
                                    <div class="text-sm font-medium text-gray-900">
                                        <?= htmlspecialchars($item['product_name']) ?>
                                    </div>
                                    <a href="<?= BASE_URL ?>/product/<?= htmlspecialchars($item['product_slug']) ?>" 
                                       target="_blank"
                                       class="text-xs text-blue-600 hover:underline">
                                        View Product
                                    </a>
                                </div>
                            </div>
                        </td>
                        <td class="px-6 py-4 whitespace-nowrap text-sm text-gray-900">
                            <?= htmlspecialchars($order['currency'] ?? 'USD') ?> <?= number_format($item['price'], 2) ?>
                        </td>
                        <td class="px-6 py-4 whitespace-nowrap text-sm text-gray-900">
                            <?= $item['quantity'] ?>
                        </td>
                        <td class="px-6 py-4 whitespace-nowrap text-sm font-semibold text-gray-900">
                            <?= htmlspecialchars($order['currency'] ?? 'USD') ?> <?= number_format($item['subtotal'], 2) ?>
                        </td>
                    </tr>
                <?php endforeach; ?>
            </tbody>
        </table>
    </div>

    <!-- Update Status -->
    <div class="bg-white rounded-lg shadow p-6">
        <h2 class="text-lg font-bold mb-4 flex items-center">
            <i class="fas fa-edit mr-2 text-orange-600"></i> Update Order Status
        </h2>
        <form method="POST" action="<?= BASE_URL ?>/admin/orders/<?= $order['id'] ?>/update-status" class="flex items-end gap-4">
            <input type="hidden" name="csrf_token" value="<?= htmlspecialchars($csrfToken, ENT_QUOTES, 'UTF-8') ?>">
            <div class="flex-1">
                <label class="block font-semibold mb-2">Change Status</label>
                <select name="status" 
                        class="w-full px-4 py-2 border border-gray-300 rounded-lg focus:outline-none focus:border-blue-500">
                    <option value="pending" <?= $order['status'] === 'pending' ? 'selected' : '' ?>>Pending</option>
                    <option value="processing" <?= $order['status'] === 'processing' ? 'selected' : '' ?>>Processing</option>
                    <option value="shipped" <?= $order['status'] === 'shipped' ? 'selected' : '' ?>>Shipped</option>
                    <option value="delivered" <?= $order['status'] === 'delivered' ? 'selected' : '' ?>>Delivered</option>
                    <option value="cancelled" <?= $order['status'] === 'cancelled' ? 'selected' : '' ?>>Cancelled</option>
                </select>
            </div>
            <button type="submit" 
                    class="px-6 py-2 bg-blue-600 text-white rounded-lg hover:bg-blue-700">
                <i class="fas fa-save mr-2"></i> Update Status
            </button>
        </form>
    </div>
</div>
