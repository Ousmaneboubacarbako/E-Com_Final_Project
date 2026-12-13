<div class="grid grid-cols-1 md:grid-cols-2 lg:grid-cols-4 gap-6 mb-8">
    <!-- Stats Cards -->
    <div class="bg-white rounded-lg shadow p-6">
        <div class="flex items-center justify-between">
            <div>
                <p class="text-gray-500 text-sm">Total Products</p>
                <p class="text-3xl font-bold text-gray-900"><?= $stats['total_products'] ?></p>
            </div>
            <div class="bg-blue-100 rounded-full p-3">
                <i class="fas fa-box text-blue-600 text-2xl"></i>
            </div>
        </div>
    </div>

    <div class="bg-white rounded-lg shadow p-6">
        <div class="flex items-center justify-between">
            <div>
                <p class="text-gray-500 text-sm">Total Orders</p>
                <p class="text-3xl font-bold text-gray-900"><?= $stats['total_orders'] ?></p>
            </div>
            <div class="bg-green-100 rounded-full p-3">
                <i class="fas fa-shopping-bag text-green-600 text-2xl"></i>
            </div>
        </div>
    </div>

    <div class="bg-white rounded-lg shadow p-6">
        <div class="flex items-center justify-between">
            <div>
                <p class="text-gray-500 text-sm">Pending Orders</p>
                <p class="text-3xl font-bold text-gray-900"><?= $stats['pending_orders'] ?></p>
            </div>
            <div class="bg-yellow-100 rounded-full p-3">
                <i class="fas fa-clock text-yellow-600 text-2xl"></i>
            </div>
        </div>
    </div>

    <div class="bg-white rounded-lg shadow p-6">
        <div class="flex items-center justify-between">
            <div>
                <p class="text-gray-500 text-sm">Total Users</p>
                <p class="text-3xl font-bold text-gray-900"><?= $stats['total_users'] ?></p>
            </div>
            <div class="bg-purple-100 rounded-full p-3">
                <i class="fas fa-users text-purple-600 text-2xl"></i>
            </div>
        </div>
    </div>
</div>

<!-- Sales and Inventory Insights -->
<div class="grid grid-cols-1 xl:grid-cols-2 gap-6 mb-8">
    <section class="bg-white rounded-lg shadow p-6">
        <div class="flex items-start justify-between gap-4 mb-5">
            <div>
                <h2 class="text-lg font-semibold text-gray-900">Sales this month</h2>
                <p class="text-sm text-gray-500"><?= date('F Y') ?> | paid orders, excluding cancelled orders</p>
            </div>
            <div class="bg-green-100 rounded-full p-3">
                <i class="fas fa-chart-line text-green-600 text-xl"></i>
            </div>
        </div>

        <p class="text-sm text-gray-600 mb-4">
            <?= (int)$stats['paid_orders_this_month'] ?> paid
            order<?= (int)$stats['paid_orders_this_month'] === 1 ? '' : 's' ?>
        </p>
        <?php if (empty($stats['sales_by_currency'])): ?>
            <p class="rounded-lg bg-gray-50 px-4 py-5 text-gray-500">No paid sales recorded this month.</p>
        <?php else: ?>
            <div class="space-y-3">
                <?php foreach ($stats['sales_by_currency'] as $sales): ?>
                    <div class="flex items-center justify-between border-t pt-3">
                        <span class="font-medium text-gray-700"><?= htmlspecialchars($sales['currency'], ENT_QUOTES, 'UTF-8') ?></span>
                        <span class="text-xl font-bold text-gray-900">
                            <?= htmlspecialchars($sales['currency'], ENT_QUOTES, 'UTF-8') ?>
                            <?= number_format((float)$sales['revenue'], 2) ?>
                        </span>
                    </div>
                <?php endforeach; ?>
            </div>
        <?php endif; ?>
    </section>

    <section class="bg-white rounded-lg shadow p-6">
        <div class="flex items-start justify-between gap-4 mb-5">
            <div>
                <h2 class="text-lg font-semibold text-gray-900">Low-stock inventory</h2>
                <p class="text-sm text-gray-500">Variants with <?= (int)$stats['low_stock_threshold'] ?> or fewer in stock</p>
            </div>
            <div class="bg-amber-100 rounded-full p-3">
                <i class="fas fa-boxes-stacked text-amber-600 text-xl"></i>
            </div>
        </div>

        <?php if ($stats['low_stock_count'] === 0): ?>
            <p class="rounded-lg bg-green-50 px-4 py-5 text-green-700">All product variants are above the low-stock threshold.</p>
        <?php else: ?>
            <p class="text-sm text-amber-700 mb-3">
                <?= (int)$stats['low_stock_count'] ?> variant<?= $stats['low_stock_count'] === 1 ? '' : 's' ?> need attention
            </p>
            <div class="overflow-x-auto">
                <table class="w-full text-sm">
                    <thead>
                        <tr class="text-left text-xs uppercase text-gray-500">
                            <th class="py-2 pr-3">Product</th>
                            <th class="py-2 pr-3">SKU</th>
                            <th class="py-2 pr-3 text-right">Stock</th>
                            <th class="py-2 text-right">Action</th>
                        </tr>
                    </thead>
                    <tbody class="divide-y divide-gray-100">
                        <?php foreach ($stats['low_stock_variants'] as $variant): ?>
                            <tr>
                                <td class="py-3 pr-3 font-medium text-gray-800">
                                    <?= htmlspecialchars($variant['product_name'], ENT_QUOTES, 'UTF-8') ?>
                                </td>
                                <td class="py-3 pr-3 text-gray-500">
                                    <?= htmlspecialchars($variant['sku'], ENT_QUOTES, 'UTF-8') ?>
                                </td>
                                <td class="py-3 pr-3 text-right font-bold <?= (int)$variant['stock_quantity'] === 0 ? 'text-red-600' : 'text-amber-600' ?>">
                                    <?= (int)$variant['stock_quantity'] ?>
                                </td>
                                <td class="py-3 text-right">
                                    <a href="<?= BASE_URL ?>/admin/products/edit/<?= (int)$variant['product_id'] ?>?variant_id=<?= (int)$variant['variant_id'] ?>"
                                        class="text-blue-600 hover:underline">Restock</a>
                                </td>
                            </tr>
                        <?php endforeach; ?>
                    </tbody>
                </table>
            </div>
            <?php if ($stats['low_stock_count'] > count($stats['low_stock_variants'])): ?>
                <p class="text-xs text-gray-500 mt-3">
                    Showing <?= count($stats['low_stock_variants']) ?> of <?= (int)$stats['low_stock_count'] ?> low-stock variants.
                </p>
            <?php endif; ?>
        <?php endif; ?>
    </section>
</div>

<!-- Recent Orders -->
<div class="bg-white rounded-lg shadow">
    <div class="px-6 py-4 border-b flex justify-between items-center">
        <h3 class="text-lg font-semibold">Recent Orders</h3>
        <a href="<?= BASE_URL ?>/admin/orders" class="text-blue-600 hover:underline text-sm">
            View All
        </a>
    </div>
    <div class="overflow-x-auto">
        <table class="w-full">
            <thead class="bg-gray-50">
                <tr>
                    <th class="px-6 py-3 text-left text-xs font-medium text-gray-500 uppercase">Order ID</th>
                    <th class="px-6 py-3 text-left text-xs font-medium text-gray-500 uppercase">Customer</th>
                    <th class="px-6 py-3 text-left text-xs font-medium text-gray-500 uppercase">Amount</th>
                    <th class="px-6 py-3 text-left text-xs font-medium text-gray-500 uppercase">Status</th>
                    <th class="px-6 py-3 text-left text-xs font-medium text-gray-500 uppercase">Date</th>
                </tr>
            </thead>
            <tbody class="bg-white divide-y divide-gray-200">
                <?php if (empty($stats['recent_orders'])): ?>
                    <tr>
                        <td colspan="5" class="px-6 py-4 text-center text-gray-500">No orders yet</td>
                    </tr>
                <?php else: ?>
                    <?php foreach ($stats['recent_orders'] as $order): ?>
                        <tr class="hover:bg-gray-50">
                            <td class="px-6 py-4 whitespace-nowrap">
                                <a href="<?= BASE_URL ?>/admin/orders/<?= $order['id'] ?>" class="text-blue-600 hover:underline">
                                    #<?= $order['id'] ?>
                                </a>
                            </td>
                            <td class="px-6 py-4"><?= htmlspecialchars($order['full_name']) ?></td>
                            <td class="px-6 py-4 font-semibold">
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
                            <td class="px-6 py-4 text-sm text-gray-500">
                                <?= date('M j, Y', strtotime($order['created_at'])) ?>
                            </td>
                        </tr>
                    <?php endforeach; ?>
                <?php endif; ?>
            </tbody>
        </table>
    </div>
</div>

<!-- Quick Actions -->
<div class="grid grid-cols-1 md:grid-cols-3 gap-6 mt-8">
    <a href="<?= BASE_URL ?>/admin/products/create" class="bg-white rounded-lg shadow p-6 hover:shadow-lg transition text-center">
        <i class="fas fa-plus-circle text-blue-600 text-4xl mb-3"></i>
        <h4 class="font-semibold text-lg">Add Product</h4>
        <p class="text-gray-600 text-sm mt-2">Create a new product listing</p>
    </a>

    <a href="<?= BASE_URL ?>/admin/categories/create" class="bg-white rounded-lg shadow p-6 hover:shadow-lg transition text-center">
        <i class="fas fa-folder-plus text-green-600 text-4xl mb-3"></i>
        <h4 class="font-semibold text-lg">Add Category</h4>
        <p class="text-gray-600 text-sm mt-2">Create a new category</p>
    </a>

    <a href="<?= BASE_URL ?>/admin/brands/create" class="bg-white rounded-lg shadow p-6 hover:shadow-lg transition text-center">
        <i class="fas fa-trademark text-purple-600 text-4xl mb-3"></i>
        <h4 class="font-semibold text-lg">Add Brand</h4>
        <p class="text-gray-600 text-sm mt-2">Create a new brand</p>
    </a>
</div>
