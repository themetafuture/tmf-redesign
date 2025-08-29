<!-- Newsletter Subscription Section -->
<section class="py-20 bg-gradient-to-br from-purple-600 via-blue-600 to-indigo-700 relative overflow-hidden">
    <!-- Background Pattern -->
    <div class="absolute inset-0 opacity-10">
        <div class="absolute top-0 left-0 w-64 h-64 bg-white rounded-full mix-blend-overlay animate-pulse"></div>
        <div class="absolute top-1/2 right-0 w-96 h-96 bg-white rounded-full mix-blend-overlay animate-pulse animation-delay-2000"></div>
        <div class="absolute bottom-0 left-1/3 w-80 h-80 bg-white rounded-full mix-blend-overlay animate-pulse animation-delay-4000"></div>
    </div>

    <div class="container mx-auto px-4 relative z-10">
        <div class="max-w-4xl mx-auto text-center">
            <!-- Main Content -->
            <div class="mb-12">
                <h2 class="text-4xl lg:text-5xl font-bold text-white mb-6">
                    Stay Ahead of the
                    <span class="bg-gradient-to-r from-yellow-300 to-orange-300 bg-clip-text text-transparent">Digital Curve</span>
                </h2>
                
                <p class="text-xl text-blue-100 leading-relaxed max-w-2xl mx-auto mb-8">
                    Get exclusive insights, industry updates, and actionable tips delivered to your inbox. 
                    Join 5,000+ successful business owners who trust our expertise.
                </p>

                <!-- Benefits List -->
                <div class="grid md:grid-cols-3 gap-6 mb-12">
                    <div class="text-center">
                        <div class="w-16 h-16 bg-white/20 backdrop-blur-sm rounded-full flex items-center justify-center mx-auto mb-4">
                            <i data-lucide="mail" class="h-8 w-8 text-white"></i>
                        </div>
                        <h3 class="text-lg font-semibold text-white mb-2">Weekly Insights</h3>
                        <p class="text-blue-100 text-sm">Latest digital marketing trends and strategies</p>
                    </div>
                    
                    <div class="text-center">
                        <div class="w-16 h-16 bg-white/20 backdrop-blur-sm rounded-full flex items-center justify-center mx-auto mb-4">
                            <i data-lucide="gift" class="h-8 w-8 text-white"></i>
                        </div>
                        <h3 class="text-lg font-semibold text-white mb-2">Exclusive Content</h3>
                        <p class="text-blue-100 text-sm">Free resources and tools for subscribers only</p>
                    </div>
                    
                    <div class="text-center">
                        <div class="w-16 h-16 bg-white/20 backdrop-blur-sm rounded-full flex items-center justify-center mx-auto mb-4">
                            <i data-lucide="zap" class="h-8 w-8 text-white"></i>
                        </div>
                        <h3 class="text-lg font-semibold text-white mb-2">Early Access</h3>
                        <p class="text-blue-100 text-sm">Be first to know about new services and offers</p>
                    </div>
                </div>

                <!-- Newsletter Form -->
                <div class="max-w-lg mx-auto">
                    <form id="newsletter-form-main" class="flex flex-col sm:flex-row gap-4 mb-6">
                        <div class="flex-1">
                            <input 
                                type="email" 
                                id="newsletter-email-main" 
                                placeholder="Enter your email address" 
                                class="w-full px-6 py-4 bg-white/10 backdrop-blur-sm border border-white/20 text-white placeholder-blue-200 focus:border-white focus:outline-none focus:ring-2 focus:ring-white/30 rounded-lg text-lg"
                                required
                            >
                        </div>
                        <button 
                            type="submit" 
                            class="group relative overflow-hidden bg-white text-purple-600 hover:text-white font-semibold px-8 py-4 rounded-lg shadow-lg hover:shadow-2xl transform hover:scale-105 transition-all duration-300 border-0"
                        >
                            <span class="relative z-10 flex items-center justify-center">
                                Subscribe Now
                                <i data-lucide="arrow-right" class="ml-2 h-5 w-5 group-hover:translate-x-1 transition-transform duration-300"></i>
                            </span>
                            <div class="absolute inset-0 bg-gradient-to-r from-purple-600 to-blue-600 opacity-0 group-hover:opacity-100 transition-opacity duration-300"></div>
                        </button>
                    </form>
                    
                    <div id="newsletter-message-main" class="text-sm hidden"></div>
                    
                    <p class="text-blue-200 text-sm">
                        <i data-lucide="shield-check" class="h-4 w-4 inline mr-1"></i>
                        No spam. Unsubscribe anytime. Your privacy is protected.
                    </p>
                </div>
            </div>

            <!-- Social Proof -->
            <div class="border-t border-white/20 pt-12">
                <p class="text-blue-200 text-sm mb-8">Trusted by industry leaders and growing businesses</p>
                
                <div class="grid grid-cols-2 md:grid-cols-4 gap-8 items-center opacity-60">
                    <!-- Company Logos Placeholder -->
                    <div class="flex items-center justify-center">
                        <div class="w-24 h-12 bg-white/20 rounded-lg flex items-center justify-center">
                            <span class="text-white font-bold">LOGO</span>
                        </div>
                    </div>
                    <div class="flex items-center justify-center">
                        <div class="w-24 h-12 bg-white/20 rounded-lg flex items-center justify-center">
                            <span class="text-white font-bold">LOGO</span>
                        </div>
                    </div>
                    <div class="flex items-center justify-center">
                        <div class="w-24 h-12 bg-white/20 rounded-lg flex items-center justify-center">
                            <span class="text-white font-bold">LOGO</span>
                        </div>
                    </div>
                    <div class="flex items-center justify-center">
                        <div class="w-24 h-12 bg-white/20 rounded-lg flex items-center justify-center">
                            <span class="text-white font-bold">LOGO</span>
                        </div>
                    </div>
                </div>
            </div>

            <!-- Stats -->
            <div class="grid grid-cols-3 gap-8 mt-12 pt-12 border-t border-white/20">
                <div class="text-center">
                    <div class="text-3xl lg:text-4xl font-bold text-white mb-2">5,000+</div>
                    <div class="text-blue-200 text-sm">Active Subscribers</div>
                </div>
                <div class="text-center">
                    <div class="text-3xl lg:text-4xl font-bold text-white mb-2">98%</div>
                    <div class="text-blue-200 text-sm">Open Rate</div>
                </div>
                <div class="text-center">
                    <div class="text-3xl lg:text-4xl font-bold text-white mb-2">4.9★</div>
                    <div class="text-blue-200 text-sm">Content Rating</div>
                </div>
            </div>
        </div>
    </div>
</section>

<script>
// Additional newsletter form handling for main form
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
            submitButton.innerHTML = '<i data-lucide="loader-2" class="h-5 w-5 animate-spin"></i>';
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
                    mainMessageDiv.className = 'text-sm text-green-300';
                    mainMessageDiv.textContent = result.data;
                    mainEmailInput.value = '';
                } else {
                    mainMessageDiv.className = 'text-sm text-red-300';
                    mainMessageDiv.textContent = result.data || 'An error occurred. Please try again.';
                }
            } catch (error) {
                mainMessageDiv.classList.remove('hidden');
                mainMessageDiv.className = 'text-sm text-red-300';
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
