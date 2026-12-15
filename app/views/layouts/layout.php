<!DOCTYPE html>
<html lang="en">
<!--
AI Contribution: 45%
Independent Contribution: 55%

AI-assisted sections:
- Selected password-recovery forms and product-price fallbacks.
- Template formatting and presentation refinements.

Independently developed:
- Original visual direction and page structure.
- Interface requirements and user experience decisions.
- Review and testing of updated templates.

-->

<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title><?= $title ?? 'ShopMe' ?> - II-Tech Accessories E-Commerce</title>

    <link rel="stylesheet" href="<?= BASE_URL ?>/public/css/app.css">

    <!-- Font Awesome for icons -->
    <link rel="stylesheet" href="https://cdnjs.cloudflare.com/ajax/libs/font-awesome/6.5.1/css/all.min.css">

    <style>
        body {
            font-family: system-ui, -apple-system, BlinkMacSystemFont, 'Segoe UI', Roboto, sans-serif;
        }
    </style>
</head>

<body class="bg-gray-50">
    <!-- Navigation -->
    <nav class="bg-white shadow-sm border-b">
        <div class="container mx-auto px-4">
            <div class="flex justify-between items-center h-16">
                <!-- Logo -->
                <a href="<?= BASE_URL ?>/" class="flex items-center gap-2" aria-label="II-Tech Accessories home">
                    <img src="<?= BASE_URL ?>/uploads/shopme-logo.png" alt="SHOPME" class="h-12 w-auto object-contain">
                    <span class="text-lg font-bold text-gray-800">II-<span class="text-amber-500">Tech
                            Accessories</span></span>
                </a>

                <!-- Menu -->
                <div class="hidden md:flex items-center space-x-8">
                    <a href="<?= BASE_URL ?>/" class="text-gray-700 hover:text-gray-900">Home</a>
                    <a href="<?= BASE_URL ?>/shop" class="text-gray-700 hover:text-gray-900">Shop</a>
                </div>

                <!-- Right Menu -->
                <div class="flex items-center space-x-4">
                    <?php
                    $isAdmin = isset($_SESSION['user']['role']) && $_SESSION['user']['role'] === 'admin';
                    ?>
                    <?php if (!$isAdmin): ?>
                        <!-- Cart: available to guests and customers only -->
                        <?php
                        $cart = new \Models\Cart();
                        $cartCount = $cart->getCount();
                        ?>
                        <a id="cart-link" href="<?= BASE_URL ?>/cart"
                            aria-label="Shopping cart (<?= (int) $cartCount ?> items)"
                            class="relative text-gray-700 hover:text-gray-900">
                            <i class="fas fa-shopping-cart text-xl"></i>
                            <span id="cart-count" aria-live="polite"
                                class="absolute -top-2 -right-2 bg-red-500 text-white text-xs rounded-full h-5 w-5 flex items-center justify-center <?= $cartCount > 0 ? '' : 'hidden' ?>">
                                <?= (int) $cartCount ?>
                            </span>
                        </a>
                    <?php endif; ?>

                    <!-- User Menu -->
                    <?php if (isset($_SESSION['user_id'])): ?>
                        <?php if (isset($_SESSION['user']['role']) && $_SESSION['user']['role'] === 'admin'): ?>
                            <!-- Admin Menu -->
                            <a href="<?= BASE_URL ?>/admin" class="text-gray-700 hover:text-gray-900">
                                <i class="fas fa-tachometer-alt mr-1"></i> Admin
                            </a>
                        <?php else: ?>
                            <!-- Customer Menu -->
                            <a href="<?= BASE_URL ?>/account" class="text-gray-700 hover:text-gray-900">
                                <i class="fas fa-user mr-1"></i> My Account
                            </a>
                            <a href="<?= BASE_URL ?>/account/wishlist" class="text-gray-700 hover:text-gray-900">
                                <i class="fas fa-heart mr-1"></i> Wishlist
                            </a>
                        <?php endif; ?>
                        <form method="POST" action="<?= BASE_URL ?>/auth/logout" class="inline">
                            <input type="hidden" name="csrf_token" value="<?= htmlspecialchars($csrfToken, ENT_QUOTES, 'UTF-8') ?>">
                            <button type="submit" class="text-gray-700 hover:text-gray-900">
                                <i class="fas fa-sign-out-alt"></i> Logout
                            </button>
                        </form>
                    <?php else: ?>
                        <a href="<?= BASE_URL ?>/auth/login" class="text-gray-700 hover:text-gray-900">
                            Login
                        </a>
                        <a href="<?= BASE_URL ?>/auth/register"
                            class="bg-blue-600 text-white px-4 py-2 rounded-lg hover:bg-blue-700">
                            Register
                        </a>
                    <?php endif; ?>
                </div>
            </div>
        </div>
    </nav>

    <!-- Flash Messages -->
    <?php if (isset($_SESSION['welcome'])): ?>
        <div id="welcome-message" class="hidden"><?= htmlspecialchars($_SESSION['welcome'], ENT_QUOTES, 'UTF-8') ?></div>
        <?php unset($_SESSION['welcome']); ?>
    <?php endif; ?>

    <?php if (isset($_SESSION['success'])): ?>
        <div class="bg-green-100 border border-green-400 text-green-700 px-4 py-3 rounded relative mt-4 container mx-auto"
            role="alert">
            <span class="block sm:inline"><?= htmlspecialchars($_SESSION['success']) ?></span>
        </div>
        <?php unset($_SESSION['success']); ?>
    <?php endif; ?>

    <?php if (isset($_SESSION['error'])): ?>
        <div class="bg-red-100 border border-red-400 text-red-700 px-4 py-3 rounded relative mt-4 container mx-auto"
            role="alert">
            <span class="block sm:inline"><?= htmlspecialchars($_SESSION['error']) ?></span>
        </div>
        <?php unset($_SESSION['error']); ?>
    <?php endif; ?>

    <?php if (isset($_SESSION['errors']) && is_array($_SESSION['errors'])): ?>
        <div class="bg-red-100 border border-red-400 text-red-700 px-4 py-3 rounded relative mt-4 container mx-auto"
            role="alert">
            <?php foreach ($_SESSION['errors'] as $error): ?>
                <p><?= htmlspecialchars($error) ?></p>
            <?php endforeach; ?>
        </div>
        <?php unset($_SESSION['errors']); ?>
    <?php endif; ?>

    <!-- Main Content -->
    <main>
        <?= $content ?>
    </main>

    <!-- Footer -->
    <footer class="bg-gray-900 text-white mt-16">
        <div class="container mx-auto px-4 py-8">
            <div class="grid grid-cols-1 md:grid-cols-4 gap-8">
                <div>
                    <h3 class="text-xl font-bold mb-4">II-Tech Accessories</h3>
                    <p class="text-gray-400">Your trusted online shopping destination</p>
                </div>
                <div>
                    <h4 class="font-semibold mb-4">Quick Links</h4>
                    <ul class="space-y-2 text-gray-400">
                        <li><a href="<?= BASE_URL ?>/" class="hover:text-white">Home</a></li>
                        <li><a href="<?= BASE_URL ?>/shop" class="hover:text-white">Shop</a></li>
                        <li><a href="<?= BASE_URL ?>/about" class="hover:text-white">About Us</a></li>
                        <?php if (!$isAdmin): ?>
                            <li><a href="<?= BASE_URL ?>/cart" class="hover:text-white">Cart</a></li>
                        <?php endif; ?>
                    </ul>
                </div>
                <div>
                    <h4 class="font-semibold mb-4">Customer Service</h4>
                    <ul class="space-y-2 text-gray-400">
                        <li><a href="<?= BASE_URL ?>/contact" class="hover:text-white">Contact Us</a></li>
                        <li><a href="<?= BASE_URL ?>/shipping" class="hover:text-white">Shipping Info</a></li>
                        <li><a href="<?= BASE_URL ?>/returns" class="hover:text-white">Returns</a></li>
                        <li><a href="<?= BASE_URL ?>/privacy" class="hover:text-white">Privacy Policy</a></li>
                    </ul>
                </div>
                <div>
                    <h4 class="font-semibold mb-4">Follow Us</h4>
                    <div class="flex space-x-4">
                        <a href="#" class="text-gray-400 hover:text-white"><i class="fab fa-facebook text-2xl"></i></a>
                        <a href="#" class="text-gray-400 hover:text-white"><i class="fab fa-twitter text-2xl"></i></a>
                        <a href="#" class="text-gray-400 hover:text-white"><i class="fab fa-instagram text-2xl"></i></a>
                    </div>
                </div>
            </div>
            <div class="border-t border-gray-800 mt-8 pt-8 text-center text-gray-400">
                <p>&copy; <?= date('Y') ?> II-Tech Accessories. All rights reserved.</p>
            </div>
        </div>
    </footer>
    <div id="cart-feedback" role="status" aria-live="polite"
        class="hidden fixed top-20 right-4 z-50 rounded-lg px-4 py-3 shadow-lg">
    </div>
    <script src="https://cdn.jsdelivr.net/npm/sweetalert2@11"></script>
    <script>
        (function () {
            const feedback = document.getElementById('cart-feedback');
            const cartCount = document.getElementById('cart-count');
            const cartLink = document.getElementById('cart-link');
            let feedbackTimer;

            function showCartFeedback(message, isError) {
                feedback.textContent = message;
                feedback.classList.remove('hidden', 'bg-red-100', 'text-red-800', 'bg-green-100', 'text-green-800');
                feedback.classList.add(isError ? 'bg-red-100' : 'bg-green-100');
                feedback.classList.add(isError ? 'text-red-800' : 'text-green-800');
                window.clearTimeout(feedbackTimer);
                feedbackTimer = window.setTimeout(function () {
                    feedback.classList.add('hidden');
                }, 3000);
            }

            const welcomeMessage = document.getElementById('welcome-message');
            if (welcomeMessage) {
                const name = welcomeMessage.textContent.trim();
                if (window.Swal) {
                    window.Swal.fire({
                        toast: true,
                        position: 'top-end',
                        icon: 'success',
                        title: 'Welcome back, ' + name + '!',
                        text: "We're glad you're here.",
                        showConfirmButton: false,
                        timer: 3500,
                        timerProgressBar: true
                    });
                } else {
                    showCartFeedback('Welcome back, ' + name + '!', false);
                }
            }

            document.addEventListener('submit', async function (event) {
                const form = event.target;
                if (!(form instanceof HTMLFormElement) || !form.matches('form[data-cart-add]')) {
                    return;
                }

                event.preventDefault();
                const button = form.querySelector('button[type="submit"]');
                if (button) {
                    button.disabled = true;
                }

                try {
                    const response = await fetch(form.action, {
                        method: 'POST',
                        headers: {
                            'X-Requested-With': 'XMLHttpRequest',
                            'Accept': 'application/json'
                        },
                        body: new FormData(form),
                        credentials: 'same-origin'
                    });
                    const result = await response.json();

                    if (!response.ok || !result.success) {
                        throw new Error(result.message || 'Could not add this product to your cart.');
                    }

                    const count = Number(result.cartCount);
                    cartCount.textContent = String(count);
                    cartCount.classList.toggle('hidden', count < 1);
                    cartLink.setAttribute('aria-label', 'Shopping cart (' + count + ' items)');
                    if (window.Swal) {
                        window.Swal.fire({
                            toast: true,
                            position: 'top-end',
                            icon: 'success',
                            title: 'Added to cart',
                            showConfirmButton: false,
                            timer: 2500,
                            timerProgressBar: true
                        });
                    } else {
                        showCartFeedback('Added to cart', false);
                    }
                } catch (error) {
                    showCartFeedback(error.message || 'Could not add this product to your cart.', true);
                } finally {
                    if (button) {
                        button.disabled = false;
                    }
                }
            });
        })();
    </script>
</body>

</html>