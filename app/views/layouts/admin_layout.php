<!DOCTYPE html>
<html lang="en">

<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title><?= $title ?? 'Admin' ?> - II-Tech Accessories Admin</title>

    <link rel="stylesheet" href="<?= BASE_URL ?>/public/css/app.css">
    <link rel="stylesheet" href="https://cdnjs.cloudflare.com/ajax/libs/font-awesome/6.5.1/css/all.min.css">

    <style>
        body {
            font-family: system-ui, -apple-system, BlinkMacSystemFont, 'Segoe UI', Roboto, sans-serif;
        }
    </style>
</head>

<body class="bg-gray-100">
    <div class="flex h-screen">
        <!-- Sidebar -->
        <aside class="w-64 bg-gray-900 text-white">
            <div class="p-6">
                <img src="<?= BASE_URL ?>/uploads/shopme-logo.png" alt="SHOPME Admin"
                    class="h-14 w-auto object-contain">
            </div>

            <nav class="mt-6">
                <a href="<?= BASE_URL ?>/admin" class="block px-6 py-3 hover:bg-gray-800">
                    <i class="fas fa-tachometer-alt mr-3"></i> Dashboard
                </a>
                <a href="<?= BASE_URL ?>/admin/products" class="block px-6 py-3 hover:bg-gray-800">
                    <i class="fas fa-box mr-3"></i> Products
                </a>
                <a href="<?= BASE_URL ?>/admin/categories" class="block px-6 py-3 hover:bg-gray-800">
                    <i class="fas fa-tags mr-3"></i> Categories
                </a>
                <a href="<?= BASE_URL ?>/admin/brands" class="block px-6 py-3 hover:bg-gray-800">
                    <i class="fas fa-trademark mr-3"></i> Brands
                </a>
                <a href="<?= BASE_URL ?>/admin/orders" class="block px-6 py-3 hover:bg-gray-800">
                    <i class="fas fa-shopping-bag mr-3"></i> Orders
                </a>
                <a href="<?= BASE_URL ?>/admin/profile" class="block px-6 py-3 hover:bg-gray-800">
                    <i class="fas fa-user-cog mr-3"></i> My Profile
                </a>
                <div class="border-t border-gray-700 my-4"></div>
                <a href="<?= BASE_URL ?>/" class="block px-6 py-3 hover:bg-gray-800">
                    <i class="fas fa-store mr-3"></i> View Store
                </a>
                <form method="POST" action="<?= BASE_URL ?>/auth/logout">
                    <input type="hidden" name="csrf_token" value="<?= htmlspecialchars($csrfToken, ENT_QUOTES, 'UTF-8') ?>">
                    <button type="submit" class="block w-full text-left px-6 py-3 hover:bg-gray-800 text-red-400">
                        <i class="fas fa-sign-out-alt mr-3"></i> Logout
                    </button>
                </form>
            </nav>
        </aside>

        <!-- Main Content -->
        <div class="flex-1 overflow-y-auto">
            <!-- Top Bar -->
            <header class="bg-white shadow-sm">
                <div class="flex justify-between items-center px-8 py-4">
                    <h2 class="text-2xl font-semibold text-gray-800"><?= $title ?? 'Admin Panel' ?></h2>
                    <div class="flex items-center space-x-4">
                        <span class="text-gray-600">
                            <i class="fas fa-user-circle mr-2"></i>
                            <?= htmlspecialchars($_SESSION['user']['name'] ?? 'Admin') ?>
                        </span>
                    </div>
                </div>
            </header>

            <!-- Flash Messages -->
            <div class="px-8 py-4">
                <?php if (isset($_SESSION['success'])): ?>
                    <div class="bg-green-100 border border-green-400 text-green-700 px-4 py-3 rounded relative mb-4">
                        <?= htmlspecialchars($_SESSION['success']) ?>
                    </div>
                    <?php unset($_SESSION['success']); ?>
                <?php endif; ?>

                <?php if (isset($_SESSION['error'])): ?>
                    <div class="bg-red-100 border border-red-400 text-red-700 px-4 py-3 rounded relative mb-4">
                        <?= htmlspecialchars($_SESSION['error']) ?>
                    </div>
                    <?php unset($_SESSION['error']); ?>
                <?php endif; ?>

                <?php if (isset($_SESSION['errors']) && is_array($_SESSION['errors'])): ?>
                    <div class="bg-red-100 border border-red-400 text-red-700 px-4 py-3 rounded relative mb-4">
                        <?php foreach ($_SESSION['errors'] as $error): ?>
                            <p><?= htmlspecialchars($error) ?></p>
                        <?php endforeach; ?>
                    </div>
                    <?php unset($_SESSION['errors']); ?>
                <?php endif; ?>
            </div>

            <!-- Content -->
            <main class="px-8 py-6">
                <?= $content ?>
            </main>
        </div>
    </div>
</body>

</html>