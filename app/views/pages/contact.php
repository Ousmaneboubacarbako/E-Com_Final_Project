<div class="container mx-auto px-4 py-16">
    <div class="max-w-4xl mx-auto">
        <h1 class="text-4xl font-bold mb-8">Contact Us</h1>

        <div class="grid grid-cols-1 md:grid-cols-2 gap-8">
            <!-- Contact Form -->
            <div class="bg-white rounded-lg shadow p-8">
                <h2 class="text-2xl font-bold mb-6">Send Us a Message</h2>

                <form method="POST" action="<?= BASE_URL ?>/contact/submit">
                    <input type="hidden" name="csrf_token"
                        value="<?= htmlspecialchars($csrfToken, ENT_QUOTES, 'UTF-8') ?>">
                    <div class="space-y-4">
                        <div>
                            <label class="block font-semibold mb-2">Your Name *</label>
                            <input type="text" name="name" required
                                value="<?= htmlspecialchars($_SESSION['form_data']['name'] ?? '') ?>"
                                class="w-full px-4 py-3 border border-gray-300 rounded-lg focus:outline-none focus:border-blue-500">
                        </div>

                        <div>
                            <label class="block font-semibold mb-2">Email Address *</label>
                            <input type="email" name="email" required
                                value="<?= htmlspecialchars($_SESSION['form_data']['email'] ?? '') ?>"
                                class="w-full px-4 py-3 border border-gray-300 rounded-lg focus:outline-none focus:border-blue-500">
                        </div>

                        <div>
                            <label class="block font-semibold mb-2">Subject *</label>
                            <input type="text" name="subject" required
                                value="<?= htmlspecialchars($_SESSION['form_data']['subject'] ?? '') ?>"
                                class="w-full px-4 py-3 border border-gray-300 rounded-lg focus:outline-none focus:border-blue-500">
                        </div>

                        <div>
                            <label class="block font-semibold mb-2">Message *</label>
                            <textarea name="message" required rows="5"
                                class="w-full px-4 py-3 border border-gray-300 rounded-lg focus:outline-none focus:border-blue-500"><?= htmlspecialchars($_SESSION['form_data']['message'] ?? '') ?></textarea>
                        </div>

                        <button type="submit"
                            class="w-full bg-blue-600 text-white py-3 rounded-lg font-semibold hover:bg-blue-700">
                            Send Message
                        </button>
                    </div>
                </form>
            </div>

            <!-- Contact Information -->
            <div>
                <div class="bg-gradient-to-br from-blue-600 to-purple-600 text-white rounded-lg p-8 mb-6">
                    <h2 class="text-2xl font-bold mb-6">Get In Touch</h2>

                    <div class="space-y-4">
                        <div class="flex items-start">
                            <i class="fas fa-map-marker-alt text-2xl mr-4 mt-1"></i>
                            <div>
                                <h4 class="font-semibold mb-1">Address</h4>
                                <p class="text-blue-100">1 University Avenue, Berekuso<br>Accra, Berekuso</p>
                            </div>
                        </div>

                        <div class="flex items-start">
                            <i class="fas fa-phone text-2xl mr-4 mt-1"></i>
                            <div>
                                <h4 class="font-semibold mb-1">Phone</h4>
                                <p class="text-blue-100">+233 50 369 8980</p>
                            </div>
                        </div>

                        <div class="flex items-start">
                            <i class="fas fa-envelope text-2xl mr-4 mt-1"></i>
                            <div>
                                <h4 class="font-semibold mb-1">Email</h4>
                                <p class="text-blue-100">support@shopme.com</p>
                            </div>
                        </div>

                        <div class="flex items-start">
                            <i class="fas fa-clock text-2xl mr-4 mt-1"></i>
                            <div>
                                <h4 class="font-semibold mb-1">Business Hours</h4>
                                <p class="text-blue-100">
                                    Mon - Fri: 9:00 AM - 6:00 PM<br>
                                    Sat - Sun: 10:00 AM - 4:00 PM
                                </p>
                            </div>
                        </div>
                    </div>
                </div>

                <div class="bg-white rounded-lg shadow p-8">
                    <h3 class="text-xl font-bold mb-4">Follow Us</h3>
                    <div class="flex space-x-4">
                        <a href="#" class="text-blue-600 hover:text-blue-700 text-3xl">
                            <i class="fab fa-facebook"></i>
                        </a>
                        <a href="#" class="text-blue-400 hover:text-blue-500 text-3xl">
                            <i class="fab fa-twitter"></i>
                        </a>
                        <a href="#" class="text-pink-600 hover:text-pink-700 text-3xl">
                            <i class="fab fa-instagram"></i>
                        </a>
                        <a href="#" class="text-red-600 hover:text-red-700 text-3xl">
                            <i class="fab fa-youtube"></i>
                        </a>
                    </div>
                </div>
            </div>
        </div>
    </div>
</div>

<?php unset($_SESSION['form_data']); ?>