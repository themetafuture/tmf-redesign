<!-- Newsletter Subscription Section -->
<section class="py-20 bg-gradient-to-br from-purple-600 to-blue-600 relative overflow-hidden">
    <!-- Background Pattern -->
    <div class="absolute inset-0 opacity-10">
        <div class="absolute top-10 left-10 w-20 h-20 border border-white rounded-full"></div>
        <div class="absolute top-32 right-20 w-16 h-16 border border-white rounded-full"></div>
        <div class="absolute bottom-20 left-32 w-12 h-12 border border-white rounded-full"></div>
        <div class="absolute bottom-32 right-10 w-24 h-24 border border-white rounded-full"></div>
    </div>

    <div class="container mx-auto px-4 relative">
        <div class="max-w-4xl mx-auto">
            <div class="text-center mb-12">
                <div class="inline-flex items-center bg-white/20 text-white border border-white/30 rounded-full px-4 py-2 mb-4">
                    <i data-lucide="mail" class="h-3 w-3 mr-1"></i>
                    Newsletter
                </div>
                <h2 class="text-4xl font-bold text-white mb-4">Stay Ahead of the Digital Curve</h2>
                <p class="text-xl text-purple-100 max-w-2xl mx-auto">
                    Join 10,000+ marketers and business owners who get our weekly insights, tips, and exclusive resources
                </p>
            </div>

            <div class="grid lg:grid-cols-2 gap-12 items-center">
                <!-- Benefits -->
                <div class="space-y-6">
                    <h3 class="text-2xl font-bold text-white mb-6">What you'll get:</h3>

                    <div class="grid gap-4">
                        <!-- Weekly Marketing Tips -->
                        <div class="bg-white/10 border border-white/20 backdrop-blur-sm rounded-lg p-4">
                            <div class="flex items-start space-x-4">
                                <div class="w-10 h-10 bg-white/20 rounded-lg flex items-center justify-center text-white flex-shrink-0">
                                    <i data-lucide="trending-up" class="h-5 w-5"></i>
                                </div>
                                <div>
                                    <h4 class="font-semibold text-white mb-1">Weekly Marketing Tips</h4>
                                    <p class="text-purple-100 text-sm">Get actionable insights delivered to your inbox</p>
                                </div>
                            </div>
                        </div>

                        <!-- Exclusive Resources -->
                        <div class="bg-white/10 border border-white/20 backdrop-blur-sm rounded-lg p-4">
                            <div class="flex items-start space-x-4">
                                <div class="w-10 h-10 bg-white/20 rounded-lg flex items-center justify-center text-white flex-shrink-0">
                                    <i data-lucide="gift" class="h-5 w-5"></i>
                                </div>
                                <div>
                                    <h4 class="font-semibold text-white mb-1">Exclusive Resources</h4>
                                    <p class="text-purple-100 text-sm">Access to premium guides and templates</p>
                                </div>
                            </div>
                        </div>

                        <!-- Industry Updates -->
                        <div class="bg-white/10 border border-white/20 backdrop-blur-sm rounded-lg p-4">
                            <div class="flex items-start space-x-4">
                                <div class="w-10 h-10 bg-white/20 rounded-lg flex items-center justify-center text-white flex-shrink-0">
                                    <i data-lucide="users" class="h-5 w-5"></i>
                                </div>
                                <div>
                                    <h4 class="font-semibold text-white mb-1">Industry Updates</h4>
                                    <p class="text-purple-100 text-sm">Stay ahead with the latest trends and news</p>
                                </div>
                            </div>
                        </div>

                        <!-- Early Access -->
                        <div class="bg-white/10 border border-white/20 backdrop-blur-sm rounded-lg p-4">
                            <div class="flex items-start space-x-4">
                                <div class="w-10 h-10 bg-white/20 rounded-lg flex items-center justify-center text-white flex-shrink-0">
                                    <i data-lucide="zap" class="h-5 w-5"></i>
                                </div>
                                <div>
                                    <h4 class="font-semibold text-white mb-1">Early Access</h4>
                                    <p class="text-purple-100 text-sm">Be first to know about new services and offers</p>
                                </div>
                            </div>
                        </div>
                    </div>
                </div>

                <!-- Subscription Form -->
                <div class="bg-white rounded-2xl p-8 shadow-2xl">
                    <div class="text-center mb-6">
                        <div class="w-16 h-16 bg-gradient-to-r from-purple-600 to-blue-600 rounded-full flex items-center justify-center mx-auto mb-4">
                            <i data-lucide="mail" class="h-8 w-8 text-white"></i>
                        </div>
                        <h3 class="text-2xl font-bold text-gray-900 mb-2">Get Started Today</h3>
                        <p class="text-gray-600">No spam, unsubscribe anytime. We respect your privacy.</p>
                    </div>

                    <form id="newsletter-form-main" class="space-y-4">
                        <div>
                            <input 
                                type="email" 
                                id="newsletter-email-main" 
                                placeholder="Enter your email address" 
                                class="w-full h-12 px-4 text-lg border-2 border-gray-200 focus:border-purple-500 focus:outline-none rounded-xl"
                                required
                            >
                        </div>

                        <button 
                            type="submit" 
                            class="group relative overflow-hidden w-full h-12 text-lg bg-gradient-to-r from-purple-600 via-purple-700 to-blue-600 hover:from-purple-700 hover:via-purple-800 hover:to-blue-700 text-white font-semibold rounded-xl shadow-lg hover:shadow-xl transform hover:scale-105 transition-all duration-300 border-0"
                        >
                            <span class="relative z-10 flex items-center justify-center">
                                Subscribe Now
                                <i data-lucide="mail" class="ml-2 h-4 w-4 group-hover:scale-110 transition-transform duration-300"></i>
                            </span>
                            <div class="absolute inset-0 bg-gradient-to-r from-white/20 to-transparent opacity-0 group-hover:opacity-100 transition-opacity duration-300"></div>
                        </button>
                    </form>

                    <div id="newsletter-message-main" class="text-sm hidden mt-4"></div>

                    <div class="mt-6 text-center">
                        <div class="flex items-center justify-center space-x-4 text-sm text-gray-500">
                            <div class="flex items-center space-x-1">
                                <i data-lucide="check-circle" class="h-4 w-4 text-green-600"></i>
                                <span>Free forever</span>
                            </div>
                            <div class="flex items-center space-x-1">
                                <i data-lucide="check-circle" class="h-4 w-4 text-green-600"></i>
                                <span>No spam</span>
                            </div>
                            <div class="flex items-center space-x-1">
                                <i data-lucide="check-circle" class="h-4 w-4 text-green-600"></i>
                                <span>Unsubscribe anytime</span>
                            </div>
                        </div>
                    </div>
                </div>
            </div>

            <!-- Social Proof -->
            <div class="text-center mt-12">
                <p class="text-purple-100 mb-4">Trusted by marketing professionals at:</p>
                <div class="flex items-center justify-center space-x-8 opacity-60">
                    <div class="w-24 h-12 bg-white/20 rounded-lg flex items-center justify-center">
                        <span class="text-white font-bold">LOGO</span>
                    </div>
                    <div class="w-24 h-12 bg-white/20 rounded-lg flex items-center justify-center">
                        <span class="text-white font-bold">LOGO</span>
                    </div>
                    <div class="w-24 h-12 bg-white/20 rounded-lg flex items-center justify-center">
                        <span class="text-white font-bold">LOGO</span>
                    </div>
                    <div class="w-24 h-12 bg-white/20 rounded-lg flex items-center justify-center">
                        <span class="text-white font-bold">LOGO</span>
                    </div>
                </div>
            </div>
        </div>
    </div>
</section>

<script>
// Newsletter form handling for main form
document.addEventListener('DOMContentLoaded', function() {
    const mainForm = document.getElementById('newsletter-form-main');
    const mainEmailInput = document.getElementById('newsletter-email-main');
    const mainMessageDiv = document.getElementById('newsletter-message-main');

    if (mainForm && mainEmailInput && mainMessageDiv) {
        mainForm.addEventListener('submit', async function(e) {
            e.preventDefault();

            const email = mainEmailInput.value.trim();
            if (!email) return;

            // Show loading state
            const submitButton = mainForm.querySelector('button[type="submit"]');
            const originalContent = submitButton.innerHTML;
            submitButton.innerHTML = '<div class="flex items-center justify-center space-x-2"><div class="w-4 h-4 border-2 border-white border-t-transparent rounded-full animate-spin"></div><span>Subscribing...</span></div>';
            submitButton.disabled = true;

            try {
                const formData = new FormData();
                formData.append('action', 'tmf_newsletter_subscription');
                formData.append('email', email);
                formData.append('nonce', tmf_ajax.nonce);

                const response = await fetch(tmf_ajax.ajax_url, {
                    method: 'POST',
                    body: formData
                });

                const result = await response.json();

                mainMessageDiv.classList.remove('hidden');
                
                if (result.success) {
                    mainMessageDiv.className = 'text-sm text-green-600 mt-4';
                    mainMessageDiv.textContent = result.data;
                    mainEmailInput.value = '';
                } else {
                    mainMessageDiv.className = 'text-sm text-red-600 mt-4';
                    mainMessageDiv.textContent = result.data || 'An error occurred. Please try again.';
                }
            } catch (error) {
                mainMessageDiv.classList.remove('hidden');
                mainMessageDiv.className = 'text-sm text-red-600 mt-4';
                mainMessageDiv.textContent = 'An error occurred. Please try again.';
            } finally {
                submitButton.innerHTML = originalContent;
                submitButton.disabled = false;
                // Re-initialize Lucide icons
                if (typeof lucide !== 'undefined') {
                    lucide.createIcons();
                }
            }
        });
    }
});
</script>
