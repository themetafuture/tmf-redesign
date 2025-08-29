</main>

<footer class="bg-gray-900 text-white">
    <!-- Main Footer -->
    <div class="container mx-auto px-4 py-16">
        <div class="grid lg:grid-cols-5 gap-8">
            <!-- Company Info -->
            <div class="lg:col-span-2 space-y-6">
                <a href="<?php echo esc_url(home_url('/')); ?>" class="inline-block">
                    <?php if (has_custom_logo()) : ?>
                        <?php 
                        $logo = wp_get_attachment_image_src(get_theme_mod('custom_logo'), 'full');
                        if ($logo) :
                        ?>
                            <img src="<?php echo esc_url($logo[0]); ?>" alt="<?php bloginfo('name'); ?>" class="h-10 w-auto filter brightness-0 invert">
                        <?php endif; ?>
                    <?php else : ?>
                        <img src="<?php echo get_template_directory_uri(); ?>/assets/images/logo.png" alt="<?php bloginfo('name'); ?>" class="h-10 w-auto filter brightness-0 invert">
                    <?php endif; ?>
                </a>

                <p class="text-gray-300 leading-relaxed max-w-md">
                    We're a full-service digital marketing agency helping businesses grow their online presence and achieve
                    measurable results through innovative strategies and cutting-edge technology.
                </p>

                <div class="space-y-3">
                    <div class="flex items-center space-x-3 text-gray-300">
                        <i data-lucide="map-pin" class="h-4 w-4 text-purple-400 flex-shrink-0"></i>
                        <span class="text-sm"><?php echo esc_html(tmf_get_option('tmf_address', '123 Business Ave, Suite 100, City, State 12345')); ?></span>
                    </div>
                    <div class="flex items-center space-x-3 text-gray-300">
                        <i data-lucide="phone" class="h-4 w-4 text-purple-400 flex-shrink-0"></i>
                        <a href="tel:<?php echo esc_attr(str_replace(array(' ', '(', ')', '-'), '', tmf_get_option('tmf_phone', '+1 (555) 123-4567'))); ?>" class="text-sm hover:text-purple-400 transition-colors">
                            <?php echo esc_html(tmf_get_option('tmf_phone', '+1 (555) 123-4567')); ?>
                        </a>
                    </div>
                    <div class="flex items-center space-x-3 text-gray-300">
                        <i data-lucide="mail" class="h-4 w-4 text-purple-400 flex-shrink-0"></i>
                        <a href="mailto:<?php echo esc_attr(tmf_get_option('tmf_email', 'hello@themetafuture.com')); ?>" class="text-sm hover:text-purple-400 transition-colors">
                            <?php echo esc_html(tmf_get_option('tmf_email', 'hello@themetafuture.com')); ?>
                        </a>
                    </div>
                </div>

                <div class="flex space-x-4">
                    <a href="#" class="group w-10 h-10 bg-gray-800 hover:bg-gradient-to-r hover:from-purple-600 hover:to-blue-600 rounded-full flex items-center justify-center transition-all duration-300 transform hover:scale-110">
                        <i data-lucide="facebook" class="h-5 w-5 group-hover:scale-110 transition-transform"></i>
                    </a>
                    <a href="#" class="group w-10 h-10 bg-gray-800 hover:bg-gradient-to-r hover:from-purple-600 hover:to-blue-600 rounded-full flex items-center justify-center transition-all duration-300 transform hover:scale-110">
                        <i data-lucide="twitter" class="h-5 w-5 group-hover:scale-110 transition-transform"></i>
                    </a>
                    <a href="#" class="group w-10 h-10 bg-gray-800 hover:bg-gradient-to-r hover:from-purple-600 hover:to-blue-600 rounded-full flex items-center justify-center transition-all duration-300 transform hover:scale-110">
                        <i data-lucide="instagram" class="h-5 w-5 group-hover:scale-110 transition-transform"></i>
                    </a>
                    <a href="#" class="group w-10 h-10 bg-gray-800 hover:bg-gradient-to-r hover:from-purple-600 hover:to-blue-600 rounded-full flex items-center justify-center transition-all duration-300 transform hover:scale-110">
                        <i data-lucide="linkedin" class="h-5 w-5 group-hover:scale-110 transition-transform"></i>
                    </a>
                    <a href="#" class="group w-10 h-10 bg-gray-800 hover:bg-gradient-to-r hover:from-purple-600 hover:to-blue-600 rounded-full flex items-center justify-center transition-all duration-300 transform hover:scale-110">
                        <i data-lucide="youtube" class="h-5 w-5 group-hover:scale-110 transition-transform"></i>
                    </a>
                </div>
            </div>

            <!-- Services -->
            <div>
                <h3 class="text-lg font-semibold mb-6 text-white">Services</h3>
                <ul class="space-y-3">
                    <li><a href="<?php echo esc_url(home_url('/digital-marketing/seo-services')); ?>" class="text-gray-300 hover:text-purple-400 transition-colors text-sm">SEO Services</a></li>
                    <li><a href="<?php echo esc_url(home_url('/digital-marketing/google-ads-management')); ?>" class="text-gray-300 hover:text-purple-400 transition-colors text-sm">Google Ads Management</a></li>
                    <li><a href="<?php echo esc_url(home_url('/digital-marketing/social-media-advertising')); ?>" class="text-gray-300 hover:text-purple-400 transition-colors text-sm">Social Media Marketing</a></li>
                    <li><a href="<?php echo esc_url(home_url('/web-development/custom-websites')); ?>" class="text-gray-300 hover:text-purple-400 transition-colors text-sm">Web Development</a></li>
                    <li><a href="<?php echo esc_url(home_url('/web-development/ecommerce-development')); ?>" class="text-gray-300 hover:text-purple-400 transition-colors text-sm">E-commerce Development</a></li>
                    <li><a href="<?php echo esc_url(home_url('/web-development/ui-ux-design')); ?>" class="text-gray-300 hover:text-purple-400 transition-colors text-sm">UI/UX Design</a></li>
                </ul>
            </div>

            <!-- Company -->
            <div>
                <h3 class="text-lg font-semibold mb-6 text-white">Company</h3>
                <ul class="space-y-3">
                    <li><a href="<?php echo esc_url(home_url('/company/about-us')); ?>" class="text-gray-300 hover:text-purple-400 transition-colors text-sm">About Us</a></li>
                    <li><a href="<?php echo esc_url(home_url('/company/our-team')); ?>" class="text-gray-300 hover:text-purple-400 transition-colors text-sm">Our Team</a></li>
                    <li><a href="<?php echo esc_url(home_url('/company/case-studies')); ?>" class="text-gray-300 hover:text-purple-400 transition-colors text-sm">Case Studies</a></li>
                    <li><a href="<?php echo esc_url(home_url('/company/testimonials')); ?>" class="text-gray-300 hover:text-purple-400 transition-colors text-sm">Testimonials</a></li>
                    <li><a href="<?php echo esc_url(home_url('/company/careers')); ?>" class="text-gray-300 hover:text-purple-400 transition-colors text-sm">Careers</a></li>
                    <li><a href="<?php echo esc_url(home_url('/company/contact-us')); ?>" class="text-gray-300 hover:text-purple-400 transition-colors text-sm">Contact Us</a></li>
                </ul>
            </div>

            <!-- Resources -->
            <div>
                <h3 class="text-lg font-semibold mb-6 text-white">Resources</h3>
                <ul class="space-y-3">
                    <li><a href="<?php echo esc_url(home_url('/company/blog')); ?>" class="text-gray-300 hover:text-purple-400 transition-colors text-sm">Blog</a></li>
                    <li><a href="<?php echo esc_url(home_url('/insight')); ?>" class="text-gray-300 hover:text-purple-400 transition-colors text-sm">Insights</a></li>
                    <li><a href="<?php echo esc_url(home_url('/tools')); ?>" class="text-gray-300 hover:text-purple-400 transition-colors text-sm">Free Tools</a></li>
                    <li><a href="<?php echo esc_url(home_url('/templates')); ?>" class="text-gray-300 hover:text-purple-400 transition-colors text-sm">Templates</a></li>
                    <li><a href="<?php echo esc_url(home_url('/guides')); ?>" class="text-gray-300 hover:text-purple-400 transition-colors text-sm">Guides</a></li>
                    <li><a href="<?php echo esc_url(home_url('/webinars')); ?>" class="text-gray-300 hover:text-purple-400 transition-colors text-sm">Webinars</a></li>
                </ul>
            </div>
        </div>

        <!-- Newsletter Signup -->
        <div class="mt-12 pt-8 border-t border-gray-800">
            <div class="max-w-md">
                <h3 class="text-lg font-semibold mb-4 text-white">Stay Updated</h3>
                <p class="text-gray-300 text-sm mb-4">
                    Get the latest digital marketing tips and insights delivered to your inbox.
                </p>
                <form id="newsletter-form" class="flex space-x-2">
                    <input type="email" id="newsletter-email" name="email" placeholder="Enter your email" class="flex-1 bg-gray-800 border border-gray-700 text-white placeholder-gray-400 focus:border-purple-500 rounded-lg px-3 py-2 focus:outline-none" required>
                    <button type="submit" class="group relative overflow-hidden bg-gradient-to-r from-purple-600 to-blue-600 hover:from-purple-700 hover:to-blue-700 px-6 rounded-lg shadow-lg hover:shadow-xl transform hover:scale-105 transition-all duration-300 border-0">
                        <span class="relative z-10">
                            <i data-lucide="arrow-right" class="h-4 w-4 group-hover:translate-x-1 transition-transform duration-300"></i>
                        </span>
                        <div class="absolute inset-0 bg-gradient-to-r from-white/20 to-transparent opacity-0 group-hover:opacity-100 transition-opacity duration-300"></div>
                    </button>
                </form>
                <div id="newsletter-message" class="mt-2 text-sm hidden"></div>
            </div>
        </div>
    </div>

    <div class="border-t border-gray-800"></div>

    <!-- Bottom Footer -->
    <div class="container mx-auto px-4 py-6">
        <div class="flex flex-col md:flex-row items-center justify-between space-y-4 md:space-y-0">
            <div class="flex items-center space-x-4 text-sm text-gray-400">
                <span>© <?php echo date('Y'); ?> <?php bloginfo('name'); ?>. All rights reserved.</span>
                <span class="hidden md:inline">|</span>
                <div class="flex items-center space-x-4">
                    <a href="<?php echo esc_url(home_url('/privacy')); ?>" class="hover:text-purple-400 transition-colors">Privacy Policy</a>
                    <span class="text-gray-600">•</span>
                    <a href="<?php echo esc_url(home_url('/terms')); ?>" class="hover:text-purple-400 transition-colors">Terms of Service</a>
                    <span class="text-gray-600">•</span>
                    <a href="<?php echo esc_url(home_url('/cookies')); ?>" class="hover:text-purple-400 transition-colors">Cookie Policy</a>
                    <span class="text-gray-600">•</span>
                    <a href="<?php echo esc_url(home_url('/gdpr')); ?>" class="hover:text-purple-400 transition-colors">GDPR</a>
                </div>
            </div>

            <div class="flex items-center space-x-1 text-sm text-gray-400">
                <span>Made with</span>
                <i data-lucide="heart" class="h-4 w-4 text-red-500 fill-current"></i>
                <span>by The Meta Future Team</span>
            </div>
        </div>
    </div>
</footer>

<!-- Get Started Popup -->
<div id="get-started-popup" class="fixed inset-0 bg-black bg-opacity-50 z-50 flex items-center justify-center opacity-0 invisible transition-all duration-300">
    <div class="bg-white rounded-2xl shadow-2xl max-w-md w-full mx-4 transform scale-95 transition-transform duration-300">
        <div class="p-6">
            <div class="flex justify-between items-center mb-6">
                <h2 class="text-2xl font-bold text-gray-900">Get Started</h2>
                <button onclick="closeGetStartedPopup()" class="text-gray-400 hover:text-gray-600">
                    <i data-lucide="x" class="h-6 w-6"></i>
                </button>
            </div>
            
            <form id="contact-form" class="space-y-4">
                <div>
                    <label for="contact-name" class="block text-sm font-medium text-gray-700 mb-1">Name *</label>
                    <input type="text" id="contact-name" name="name" required class="w-full px-3 py-2 border border-gray-300 rounded-md focus:outline-none focus:ring-2 focus:ring-purple-500 focus:border-transparent">
                </div>
                
                <div>
                    <label for="contact-email" class="block text-sm font-medium text-gray-700 mb-1">Email *</label>
                    <input type="email" id="contact-email" name="email" required class="w-full px-3 py-2 border border-gray-300 rounded-md focus:outline-none focus:ring-2 focus:ring-purple-500 focus:border-transparent">
                </div>
                
                <div>
                    <label for="contact-company" class="block text-sm font-medium text-gray-700 mb-1">Company</label>
                    <input type="text" id="contact-company" name="company" class="w-full px-3 py-2 border border-gray-300 rounded-md focus:outline-none focus:ring-2 focus:ring-purple-500 focus:border-transparent">
                </div>
                
                <div>
                    <label class="block text-sm font-medium text-gray-700 mb-2">Services Interested In</label>
                    <div class="space-y-2">
                        <label class="flex items-center">
                            <input type="checkbox" name="services[]" value="SEO" class="rounded border-gray-300 text-purple-600 focus:ring-purple-500">
                            <span class="ml-2 text-sm text-gray-700">SEO & Digital Marketing</span>
                        </label>
                        <label class="flex items-center">
                            <input type="checkbox" name="services[]" value="WebDev" class="rounded border-gray-300 text-purple-600 focus:ring-purple-500">
                            <span class="ml-2 text-sm text-gray-700">Web Development</span>
                        </label>
                        <label class="flex items-center">
                            <input type="checkbox" name="services[]" value="Design" class="rounded border-gray-300 text-purple-600 focus:ring-purple-500">
                            <span class="ml-2 text-sm text-gray-700">UI/UX Design</span>
                        </label>
                        <label class="flex items-center">
                            <input type="checkbox" name="services[]" value="Ecommerce" class="rounded border-gray-300 text-purple-600 focus:ring-purple-500">
                            <span class="ml-2 text-sm text-gray-700">E-commerce Development</span>
                        </label>
                    </div>
                </div>
                
                <div>
                    <label for="contact-message" class="block text-sm font-medium text-gray-700 mb-1">Message *</label>
                    <textarea id="contact-message" name="message" rows="4" required class="w-full px-3 py-2 border border-gray-300 rounded-md focus:outline-none focus:ring-2 focus:ring-purple-500 focus:border-transparent" placeholder="Tell us about your project..."></textarea>
                </div>
                
                <button type="submit" class="w-full bg-gradient-to-r from-purple-600 to-blue-600 hover:from-purple-700 hover:to-blue-700 text-white font-medium py-3 px-4 rounded-md transition-all duration-300 transform hover:scale-105">
                    Send Message
                </button>
            </form>
            
            <div id="contact-message" class="mt-4 text-sm hidden"></div>
        </div>
    </div>
</div>

<?php wp_footer(); ?>
</body>
</html>
