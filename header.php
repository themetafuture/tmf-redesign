<!DOCTYPE html>
<html <?php language_attributes(); ?> class="scroll-smooth">
<head>
    <meta charset="<?php bloginfo('charset'); ?>">
    <meta name="viewport" content="width=device-width, initial-scale=1">
    <link rel="profile" href="https://gmpg.org/xfn/11">
    <?php wp_head(); ?>
</head>

<body <?php body_class('min-h-screen flex flex-col'); ?>>
<?php wp_body_open(); ?>

<header id="header" class="sticky top-0 z-50 w-full border-b bg-white/95 backdrop-blur supports-[backdrop-filter]:bg-white/60">
    <div class="container flex h-16 items-center mx-auto px-4">
        <div class="mr-4 hidden lg:flex">
            <a href="<?php echo esc_url(home_url('/')); ?>" class="mr-8 flex items-center space-x-2">
                <?php if (has_custom_logo()) : ?>
                    <?php the_custom_logo(); ?>
                <?php else : ?>
                    <img src="<?php echo get_template_directory_uri(); ?>/assets/images/logo.png" alt="<?php bloginfo('name'); ?>" class="h-10 w-auto">
                <?php endif; ?>
            </a>
            <nav class="flex items-center space-x-6">
                <a href="<?php echo esc_url(home_url('/')); ?>" class="text-sm font-medium hover:text-purple-600 transition-colors">
                    Home
                </a>

                <!-- Digital Marketing Dropdown -->
                <div class="relative group">
                    <button class="flex items-center text-sm font-medium hover:text-purple-600 transition-colors">
                        Digital Marketing
                        <i data-lucide="chevron-down" class="ml-1 h-4 w-4"></i>
                    </button>
                    <div class="absolute top-full left-1/2 transform -translate-x-1/2 w-full max-w-6xl bg-white border border-gray-200 shadow-lg opacity-0 invisible group-hover:opacity-100 group-hover:visible transition-all duration-300 z-50">
                        <div class="p-6 grid grid-cols-6 gap-6">
                            <div>
                                <h3 class="text-lg font-semibold mb-3 text-gray-900 flex items-center">
                                    <i data-lucide="search" class="mr-2 h-5 w-5"></i> Organic Search
                                </h3>
                                <div class="space-y-2">
                                    <a href="<?php echo esc_url(home_url('/digital-marketing/organic-search/seo-strategy')); ?>" class="block text-sm text-gray-600 hover:text-purple-600 hover:bg-purple-50 transition-colors py-2 px-2 rounded">SEO Strategy</a>
                                    <a href="<?php echo esc_url(home_url('/digital-marketing/organic-search/keyword-research')); ?>" class="block text-sm text-gray-600 hover:text-purple-600 hover:bg-purple-50 transition-colors py-2 px-2 rounded">Keyword Research</a>
                                    <a href="<?php echo esc_url(home_url('/digital-marketing/organic-search/on-page-optimization')); ?>" class="block text-sm text-gray-600 hover:text-purple-600 hover:bg-purple-50 transition-colors py-2 px-2 rounded">On-Page Optimization</a>
                                    <a href="<?php echo esc_url(home_url('/digital-marketing/organic-search/off-page-optimization')); ?>" class="block text-sm text-gray-600 hover:text-purple-600 hover:bg-purple-50 transition-colors py-2 px-2 rounded">Off-Page Optimization</a>
                                    <a href="<?php echo esc_url(home_url('/digital-marketing/organic-search/technical-seo')); ?>" class="block text-sm text-gray-600 hover:text-purple-600 hover:bg-purple-50 transition-colors py-2 px-2 rounded">Technical SEO</a>
                                    <a href="<?php echo esc_url(home_url('/digital-marketing/organic-search/local-seo')); ?>" class="block text-sm text-gray-600 hover:text-purple-600 hover:bg-purple-50 transition-colors py-2 px-2 rounded">Local SEO</a>
                                    <a href="<?php echo esc_url(home_url('/digital-marketing/organic-search/ecommerce-seo')); ?>" class="block text-sm text-gray-600 hover:text-purple-600 hover:bg-purple-50 transition-colors py-2 px-2 rounded">eCommerce SEO</a>
                                    <a href="<?php echo esc_url(home_url('/digital-marketing/organic-search/seo-audits')); ?>" class="block text-sm text-gray-600 hover:text-purple-600 hover:bg-purple-50 transition-colors py-2 px-2 rounded">SEO Audits</a>
                                </div>
                            </div>

                            <div>
                                <h3 class="text-lg font-semibold mb-3 text-gray-900 flex items-center">
                                    <i data-lucide="bar-chart-3" class="mr-2 h-5 w-5"></i> Digital Advertising
                                </h3>
                                <div class="space-y-2">
                                    <a href="<?php echo esc_url(home_url('/digital-marketing/digital-advertising/ppc-management')); ?>" class="block text-sm text-gray-600 hover:text-purple-600 hover:bg-purple-50 transition-colors py-2 px-2 rounded">PPC Management</a>
                                    <a href="<?php echo esc_url(home_url('/digital-marketing/digital-advertising/google-ads')); ?>" class="block text-sm text-gray-600 hover:text-purple-600 hover:bg-purple-50 transition-colors py-2 px-2 rounded">Google Ads</a>
                                    <a href="<?php echo esc_url(home_url('/digital-marketing/digital-advertising/social-media-advertising')); ?>" class="block text-sm text-gray-600 hover:text-purple-600 hover:bg-purple-50 transition-colors py-2 px-2 rounded">Social Media Advertising</a>
                                    <a href="<?php echo esc_url(home_url('/digital-marketing/digital-advertising/display-advertising')); ?>" class="block text-sm text-gray-600 hover:text-purple-600 hover:bg-purple-50 transition-colors py-2 px-2 rounded">Display Advertising</a>
                                    <a href="<?php echo esc_url(home_url('/digital-marketing/digital-advertising/remarketing')); ?>" class="block text-sm text-gray-600 hover:text-purple-600 hover:bg-purple-50 transition-colors py-2 px-2 rounded">Remarketing</a>
                                    <a href="<?php echo esc_url(home_url('/digital-marketing/digital-advertising/ecommerce-advertising')); ?>" class="block text-sm text-gray-600 hover:text-purple-600 hover:bg-purple-50 transition-colors py-2 px-2 rounded">Ecommerce Advertising</a>
                                    <a href="<?php echo esc_url(home_url('/digital-marketing/digital-advertising/video-advertising')); ?>" class="block text-sm text-gray-600 hover:text-purple-600 hover:bg-purple-50 transition-colors py-2 px-2 rounded">Video Advertising</a>
                                    <a href="<?php echo esc_url(home_url('/digital-marketing/digital-advertising/advertising-strategy')); ?>" class="block text-sm text-gray-600 hover:text-purple-600 hover:bg-purple-50 transition-colors py-2 px-2 rounded">Advertising Strategy</a>
                                </div>
                            </div>

                            <div>
                                <h3 class="text-lg font-semibold mb-3 text-gray-900 flex items-center">
                                    <i data-lucide="file-text" class="mr-2 h-5 w-5"></i> Content Production
                                </h3>
                                <div class="space-y-2">
                                    <a href="<?php echo esc_url(home_url('/digital-marketing/content-production/website-content-writing')); ?>" class="block text-sm text-gray-600 hover:text-purple-600 hover:bg-purple-50 transition-colors py-2 px-2 rounded">Website Content Writing</a>
                                    <a href="<?php echo esc_url(home_url('/digital-marketing/content-production/blog-article-writing')); ?>" class="block text-sm text-gray-600 hover:text-purple-600 hover:bg-purple-50 transition-colors py-2 px-2 rounded">Blog / Article Writing</a>
                                    <a href="<?php echo esc_url(home_url('/digital-marketing/content-production/product-copy-writing')); ?>" class="block text-sm text-gray-600 hover:text-purple-600 hover:bg-purple-50 transition-colors py-2 px-2 rounded">Product Copy Writing</a>
                                    <a href="<?php echo esc_url(home_url('/digital-marketing/content-production/ecommerce-content-writing')); ?>" class="block text-sm text-gray-600 hover:text-purple-600 hover:bg-purple-50 transition-colors py-2 px-2 rounded">eCommerce Content Writing</a>
                                    <a href="<?php echo esc_url(home_url('/digital-marketing/content-production/seo-content-writing')); ?>" class="block text-sm text-gray-600 hover:text-purple-600 hover:bg-purple-50 transition-colors py-2 px-2 rounded">SEO Content Writing</a>
                                    <a href="<?php echo esc_url(home_url('/digital-marketing/content-production/social-media-content-writing')); ?>" class="block text-sm text-gray-600 hover:text-purple-600 hover:bg-purple-50 transition-colors py-2 px-2 rounded">Social Media Content Writing</a>
                                    <a href="<?php echo esc_url(home_url('/digital-marketing/content-production/email-marketing-content-writing')); ?>" class="block text-sm text-gray-600 hover:text-purple-600 hover:bg-purple-50 transition-colors py-2 px-2 rounded">Email Marketing Content Writing</a>
                                    <a href="<?php echo esc_url(home_url('/digital-marketing/content-production/multi-media-production')); ?>" class="block text-sm text-gray-600 hover:text-purple-600 hover:bg-purple-50 transition-colors py-2 px-2 rounded">Multi Media Production</a>
                                </div>
                            </div>

                            <div>
                                <h3 class="text-lg font-semibold mb-3 text-gray-900 flex items-center">
                                    <i data-lucide="trending-up" class="mr-2 h-5 w-5"></i> Analytics & Tools
                                </h3>
                                <div class="space-y-2">
                                    <a href="<?php echo esc_url(home_url('/digital-marketing/analytics-tools/conversion-rate-optimization')); ?>" class="block text-sm text-gray-600 hover:text-purple-600 hover:bg-purple-50 transition-colors py-2 px-2 rounded">Conversion Rate Optimization</a>
                                    <a href="<?php echo esc_url(home_url('/digital-marketing/analytics-tools/web-analytics')); ?>" class="block text-sm text-gray-600 hover:text-purple-600 hover:bg-purple-50 transition-colors py-2 px-2 rounded">Web Analytics</a>
                                    <a href="<?php echo esc_url(home_url('/digital-marketing/analytics-tools/data-visualization')); ?>" class="block text-sm text-gray-600 hover:text-purple-600 hover:bg-purple-50 transition-colors py-2 px-2 rounded">Data Visualization</a>
                                    <a href="<?php echo esc_url(home_url('/digital-marketing/analytics-tools/reporting-analysis')); ?>" class="block text-sm text-gray-600 hover:text-purple-600 hover:bg-purple-50 transition-colors py-2 px-2 rounded">Reporting & Analysis</a>
                                </div>
                            </div>

                            <div>
                                <a href="<?php echo esc_url(home_url('/digital-marketing/learn')); ?>" class="block text-sm text-gray-600 hover:text-purple-600 hover:bg-purple-50 transition-colors py-2 px-2 rounded">
                                    Learn
                                </a>
                            </div>

                            <div class="col-span-1">
                                <div class="bg-purple-50 rounded-lg p-4 h-full">
                                    <h4 class="text-lg font-semibold text-purple-700 mb-2">Unlock Your Digital Potential</h4>
                                    <p class="text-sm text-gray-600 mb-4">
                                        Ready to transform your online presence? Get a free consultation today!
                                    </p>
                                    <button onclick="openGetStartedPopup()" class="w-full mb-4 bg-gradient-to-r from-purple-600 to-blue-600 hover:from-purple-700 hover:to-blue-700 text-white text-sm py-2 px-4 rounded-md transition-all duration-300">
                                        Get Started
                                    </button>

                                    <div class="bg-white rounded-lg p-3 mt-4">
                                        <div class="flex items-center justify-between mb-2">
                                            <span class="text-sm font-medium text-gray-700">Website Performance</span>
                                            <span class="text-green-600 text-sm font-bold">+89</span>
                                        </div>
                                        <div class="flex space-x-1 mb-2">
                                            <div class="w-4 h-8 rounded-sm bg-blue-400"></div>
                                            <div class="w-4 h-8 rounded-sm bg-blue-400"></div>
                                            <div class="w-4 h-8 rounded-sm bg-blue-400"></div>
                                            <div class="w-4 h-8 rounded-sm bg-blue-400"></div>
                                            <div class="w-4 h-8 rounded-sm bg-purple-400"></div>
                                            <div class="w-4 h-8 rounded-sm bg-purple-400"></div>
                                            <div class="w-4 h-8 rounded-sm bg-purple-500"></div>
                                        </div>
                                        <div class="flex justify-between text-xs text-gray-600">
                                            <div class="text-center">
                                                <div class="font-bold text-gray-900">45K</div>
                                                <div>Page Views</div>
                                            </div>
                                            <div class="text-center">
                                                <div class="font-bold text-gray-900">1.2s</div>
                                                <div>Load Time</div>
                                            </div>
                                            <div class="text-center">
                                                <div class="font-bold text-gray-900">99.9%</div>
                                                <div>Uptime</div>
                                            </div>
                                        </div>
                                    </div>
                                </div>
                            </div>
                        </div>
                    </div>
                </div>

                <!-- Design & Development Dropdown -->
                <div class="relative group">
                    <button class="flex items-center text-sm font-medium hover:text-purple-600 transition-colors">
                        Design & Development
                        <i data-lucide="chevron-down" class="ml-1 h-4 w-4"></i>
                    </button>
                    <div class="absolute top-full left-1/2 transform -translate-x-1/2 w-full max-w-4xl bg-white border border-gray-200 shadow-lg opacity-0 invisible group-hover:opacity-100 group-hover:visible transition-all duration-300 z-50">
                        <div class="p-4 grid grid-cols-4 gap-4">
                            <div>
                                <h3 class="text-lg font-semibold mb-2 text-gray-900 flex items-center">
                                    <i data-lucide="file-sliders" class="mr-2 h-5 w-5"></i> UI/UX Design
                                </h3>
                                <a href="<?php echo esc_url(home_url('/design-development/ui-ux-design/web-app-design')); ?>" class="block text-sm text-gray-600 hover:text-purple-600 hover:bg-purple-50 transition-colors py-2 px-2 rounded">Web App Design</a>
                                <a href="<?php echo esc_url(home_url('/design-development/ui-ux-design/ecommerce-store-design')); ?>" class="block text-sm text-gray-600 hover:text-purple-600 hover:bg-purple-50 transition-colors py-2 px-2 rounded">eCommerce Store Design</a>
                                <a href="<?php echo esc_url(home_url('/design-development/ui-ux-design/wireframing-prototyping')); ?>" class="block text-sm text-gray-600 hover:text-purple-600 hover:bg-purple-50 transition-colors py-2 px-2 rounded">Wireframing & Prototyping</a>
                                <a href="<?php echo esc_url(home_url('/design-development/ui-ux-design/user-research-testing')); ?>" class="block text-sm text-gray-600 hover:text-purple-600 hover:bg-purple-50 transition-colors py-2 px-2 rounded">User Research & Testing</a>
                                <a href="<?php echo esc_url(home_url('/design-development/ui-ux-design/brand-identity-design')); ?>" class="block text-sm text-gray-600 hover:text-purple-600 hover:bg-purple-50 transition-colors py-2 px-2 rounded">Brand Identity Design</a>
                                <a href="<?php echo esc_url(home_url('/design-development/ui-ux-design/design-system-development')); ?>" class="block text-sm text-gray-600 hover:text-purple-600 hover:bg-purple-50 transition-colors py-2 px-2 rounded">Design System Development</a>
                            </div>
                            <div>
                                <h3 class="text-lg font-semibold mb-2 text-gray-900 flex items-center">
                                    <i data-lucide="lightbulb" class="mr-2 h-5 w-5"></i> Development
                                </h3>
                                <a href="<?php echo esc_url(home_url('/design-development/development/website-development')); ?>" class="block text-sm text-gray-600 hover:text-purple-600 hover:bg-purple-50 transition-colors py-2 px-2 rounded">Website Development</a>
                                <a href="<?php echo esc_url(home_url('/design-development/development/ecommerce-development')); ?>" class="block text-sm text-gray-600 hover:text-purple-600 hover:bg-purple-50 transition-colors py-2 px-2 rounded">eCommerce Development</a>
                                <a href="<?php echo esc_url(home_url('/design-development/development/content-management-system-cms-development')); ?>" class="block text-sm text-gray-600 hover:text-purple-600 hover:bg-purple-50 transition-colors py-2 px-2 rounded">CMS Development</a>
                                <a href="<?php echo esc_url(home_url('/design-development/development/web-application-development')); ?>" class="block text-sm text-gray-600 hover:text-purple-600 hover:bg-purple-50 transition-colors py-2 px-2 rounded">Web Application Development</a>
                                <a href="<?php echo esc_url(home_url('/design-development/development/website-maintenance-support')); ?>" class="block text-sm text-gray-600 hover:text-purple-600 hover:bg-purple-50 transition-colors py-2 px-2 rounded">Website Maintenance & Support</a>
                            </div>
                            <div>
                                <h3 class="text-lg font-semibold mb-2 text-gray-900 flex items-center">
                                    <i data-lucide="settings" class="mr-2 h-5 w-5"></i> Maintenance
                                </h3>
                                <a href="<?php echo esc_url(home_url('/design-development/maintenance/website-maintenance')); ?>" class="block text-sm text-gray-600 hover:text-purple-600 hover:bg-purple-50 transition-colors py-2 px-2 rounded">Website Maintenance</a>
                                <a href="<?php echo esc_url(home_url('/design-development/maintenance/security-updates')); ?>" class="block text-sm text-gray-600 hover:text-purple-600 hover:bg-purple-50 transition-colors py-2 px-2 rounded">Security Updates</a>
                                <a href="<?php echo esc_url(home_url('/design-development/maintenance/performance-optimization')); ?>" class="block text-sm text-gray-600 hover:text-purple-600 hover:bg-purple-50 transition-colors py-2 px-2 rounded">Performance Optimization</a>
                            </div>
                            <div>
                                <a href="<?php echo esc_url(home_url('/design-development/learn')); ?>" class="block text-sm text-gray-600 hover:text-purple-600 hover:bg-purple-50 transition-colors py-2 px-2 rounded">
                                    Learn
                                </a>
                            </div>
                        </div>
                    </div>
                </div>

                <!-- Technology Dropdown -->
                <div class="relative group">
                    <button class="flex items-center text-sm font-medium hover:text-purple-600 transition-colors">
                        Technology
                        <i data-lucide="chevron-down" class="ml-1 h-4 w-4"></i>
                    </button>
                    <div class="absolute top-full left-1/2 transform -translate-x-1/2 w-full max-w-3xl bg-white border border-gray-200 shadow-lg opacity-0 invisible group-hover:opacity-100 group-hover:visible transition-all duration-300 z-50">
                        <div class="p-4 grid grid-cols-4 gap-4">
                            <div>
                                <h3 class="text-lg font-semibold mb-2 text-gray-900 flex items-center">
                                    <i data-lucide="file-sliders" class="mr-2 h-5 w-5"></i> Design
                                </h3>
                                <a href="<?php echo esc_url(home_url('/technology/design/figma')); ?>" class="block text-sm text-gray-600 hover:text-purple-600 hover:bg-purple-50 transition-colors py-2 px-2 rounded">Figma</a>
                                <a href="<?php echo esc_url(home_url('/technology/design/adobe-xd')); ?>" class="block text-sm text-gray-600 hover:text-purple-600 hover:bg-purple-50 transition-colors py-2 px-2 rounded">Adobe XD</a>
                                <a href="<?php echo esc_url(home_url('/technology/design/sketch')); ?>" class="block text-sm text-gray-600 hover:text-purple-600 hover:bg-purple-50 transition-colors py-2 px-2 rounded">Sketch</a>
                                <a href="<?php echo esc_url(home_url('/technology/design/invision')); ?>" class="block text-sm text-gray-600 hover:text-purple-600 hover:bg-purple-50 transition-colors py-2 px-2 rounded">InVision</a>
                            </div>
                            <div>
                                <h3 class="text-lg font-semibold mb-2 text-gray-900 flex items-center">
                                    <i data-lucide="lightbulb" class="mr-2 h-5 w-5"></i> Development
                                </h3>
                                <a href="<?php echo esc_url(home_url('/technology/development/wordpress')); ?>" class="block text-sm text-gray-600 hover:text-purple-600 hover:bg-purple-50 transition-colors py-2 px-2 rounded">WordPress</a>
                                <a href="<?php echo esc_url(home_url('/technology/development/shopify')); ?>" class="block text-sm text-gray-600 hover:text-purple-600 hover:bg-purple-50 transition-colors py-2 px-2 rounded">Shopify</a>
                                <a href="<?php echo esc_url(home_url('/technology/development/magento')); ?>" class="block text-sm text-gray-600 hover:text-purple-600 hover:bg-purple-50 transition-colors py-2 px-2 rounded">Magento</a>
                                <a href="<?php echo esc_url(home_url('/technology/development/sitecore')); ?>" class="block text-sm text-gray-600 hover:text-purple-600 hover:bg-purple-50 transition-colors py-2 px-2 rounded">Sitecore</a>
                                <a href="<?php echo esc_url(home_url('/technology/development/react')); ?>" class="block text-sm text-gray-600 hover:text-purple-600 hover:bg-purple-50 transition-colors py-2 px-2 rounded">React</a>
                                <a href="<?php echo esc_url(home_url('/technology/development/node-js')); ?>" class="block text-sm text-gray-600 hover:text-purple-600 hover:bg-purple-50 transition-colors py-2 px-2 rounded">Node.js</a>
                                <a href="<?php echo esc_url(home_url('/technology/development/html-css-javascript')); ?>" class="block text-sm text-gray-600 hover:text-purple-600 hover:bg-purple-50 transition-colors py-2 px-2 rounded">HTML/CSS/JavaScript</a>
                            </div>
                            <div>
                                <h3 class="text-lg font-semibold mb-2 text-gray-900 flex items-center">
                                    <i data-lucide="bar-chart-3" class="mr-2 h-5 w-5"></i> Marketing
                                </h3>
                                <a href="<?php echo esc_url(home_url('/technology/marketing/google-analytics')); ?>" class="block text-sm text-gray-600 hover:text-purple-600 hover:bg-purple-50 transition-colors py-2 px-2 rounded">Google Analytics</a>
                                <a href="<?php echo esc_url(home_url('/technology/marketing/google-ads')); ?>" class="block text-sm text-gray-600 hover:text-purple-600 hover:bg-purple-50 transition-colors py-2 px-2 rounded">Google Ads</a>
                                <a href="<?php echo esc_url(home_url('/technology/marketing/google-search-console')); ?>" class="block text-sm text-gray-600 hover:text-purple-600 hover:bg-purple-50 transition-colors py-2 px-2 rounded">Google Search Console</a>
                                <a href="<?php echo esc_url(home_url('/technology/marketing/meta-ads-manager')); ?>" class="block text-sm text-gray-600 hover:text-purple-600 hover:bg-purple-50 transition-colors py-2 px-2 rounded">Meta Ads Manager</a>
                                <a href="<?php echo esc_url(home_url('/technology/marketing/hubspot')); ?>" class="block text-sm text-gray-600 hover:text-purple-600 hover:bg-purple-50 transition-colors py-2 px-2 rounded">HubSpot</a>
                                <a href="<?php echo esc_url(home_url('/technology/marketing/mailchimp')); ?>" class="block text-sm text-gray-600 hover:text-purple-600 hover:bg-purple-50 transition-colors py-2 px-2 rounded">Mailchimp</a>
                            </div>
                            <div>
                                <a href="<?php echo esc_url(home_url('/technology/learn')); ?>" class="block text-sm text-gray-600 hover:text-purple-600 hover:bg-purple-50 transition-colors py-2 px-2 rounded">
                                    Learn
                                </a>
                            </div>
                        </div>
                    </div>
                </div>

                <!-- Who We Are Dropdown -->
                <div class="relative group">
                    <button class="flex items-center text-sm font-medium hover:text-purple-600 transition-colors">
                        Who We Are
                        <i data-lucide="chevron-down" class="ml-1 h-4 w-4"></i>
                    </button>
                    <div class="absolute top-full left-1/2 transform -translate-x-1/2 w-full max-w-3xl bg-white border border-gray-200 shadow-lg opacity-0 invisible group-hover:opacity-100 group-hover:visible transition-all duration-300 z-50">
                        <div class="p-4 grid grid-cols-4 gap-4">
                            <div>
                                <h3 class="text-lg font-semibold mb-2 text-gray-900 flex items-center">
                                    <i data-lucide="users" class="mr-2 h-5 w-5"></i> About
                                </h3>
                                <a href="<?php echo esc_url(home_url('/who-we-are/about-us')); ?>" class="block text-sm text-gray-600 hover:text-purple-600 hover:bg-purple-50 transition-colors py-2 px-2 rounded">About Us</a>
                                <a href="<?php echo esc_url(home_url('/who-we-are/our-team')); ?>" class="block text-sm text-gray-600 hover:text-purple-600 hover:bg-purple-50 transition-colors py-2 px-2 rounded">Our Team</a>
                                <a href="<?php echo esc_url(home_url('/who-we-are/our-values')); ?>" class="block text-sm text-gray-600 hover:text-purple-600 hover:bg-purple-50 transition-colors py-2 px-2 rounded">Our Values</a>
                                <a href="<?php echo esc_url(home_url('/who-we-are/our-process')); ?>" class="block text-sm text-gray-600 hover:text-purple-600 hover:bg-purple-50 transition-colors py-2 px-2 rounded">Our Process</a>
                                <a href="<?php echo esc_url(home_url('/who-we-are/industries-we-serve')); ?>" class="block text-sm text-gray-600 hover:text-purple-600 hover:bg-purple-50 transition-colors py-2 px-2 rounded">Industries We Serve</a>
                                <a href="<?php echo esc_url(home_url('/company/careers')); ?>" class="block text-sm text-gray-600 hover:text-purple-600 hover:bg-purple-50 transition-colors py-2 px-2 rounded">Careers</a>
                            </div>
                            <div>
                                <h3 class="text-lg font-semibold mb-2 text-gray-900 flex items-center">
                                    <i data-lucide="briefcase" class="mr-2 h-5 w-5"></i> Work
                                </h3>
                                <a href="<?php echo esc_url(home_url('/who-we-are/case-studies')); ?>" class="block text-sm text-gray-600 hover:text-purple-600 hover:bg-purple-50 transition-colors py-2 px-2 rounded">Case Studies</a>
                                <a href="<?php echo esc_url(home_url('/company/portfolio')); ?>" class="block text-sm text-gray-600 hover:text-purple-600 hover:bg-purple-50 transition-colors py-2 px-2 rounded">Portfolio</a>
                            </div>
                            <div>
                                <h3 class="text-lg font-semibold mb-2 text-gray-900 flex items-center">
                                    <i data-lucide="book-open-check" class="mr-2 h-5 w-5"></i> Resources
                                </h3>
                                <a href="<?php echo esc_url(home_url('/company/blog')); ?>" class="block text-sm text-gray-600 hover:text-purple-600 hover:bg-purple-50 transition-colors py-2 px-2 rounded">Blog</a>
                                <a href="<?php echo esc_url(home_url('/company/white-papers')); ?>" class="block text-sm text-gray-600 hover:text-purple-600 hover:bg-purple-50 transition-colors py-2 px-2 rounded">White Papers</a>
                                <a href="<?php echo esc_url(home_url('/company/faq')); ?>" class="block text-sm text-gray-600 hover:text-purple-600 hover:bg-purple-50 transition-colors py-2 px-2 rounded">FAQ</a>
                            </div>
                            <div>
                                <h3 class="text-lg font-semibold mb-2 text-gray-900 flex items-center">
                                    <i data-lucide="phone-call" class="mr-2 h-5 w-5"></i> Contact
                                </h3>
                                <a href="<?php echo esc_url(home_url('/company/contact-us')); ?>" class="block text-sm text-gray-600 hover:text-purple-600 hover:bg-purple-50 transition-colors py-2 px-2 rounded">Contact Us</a>
                            </div>
                        </div>
                    </div>
                </div>

                <a href="<?php echo esc_url(home_url('/insight')); ?>" class="text-sm font-medium hover:text-purple-600 transition-colors">
                    Insight
                </a>
            </nav>
        </div>

        <!-- Mobile Menu Button -->
        <button id="mobile-menu-button" class="mr-2 px-0 text-base hover:bg-transparent focus-visible:bg-transparent focus-visible:ring-0 focus-visible:ring-offset-0 lg:hidden">
            <i data-lucide="menu" class="h-6 w-6"></i>
            <span class="sr-only">Toggle Menu</span>
        </button>



        <div class="flex flex-1 items-center justify-between space-x-2 lg:justify-end">
            <div class="w-full flex-1 lg:w-auto lg:flex-none">
                <a href="<?php echo esc_url(home_url('/')); ?>" class="flex items-center space-x-2 lg:hidden">
                    <img src="<?php echo get_template_directory_uri(); ?>/assets/images/logo.png" alt="<?php bloginfo('name'); ?>" class="h-6 w-auto">
                </a>
            </div>
            <nav class="flex items-center space-x-2">
                <button onclick="openGetStartedPopup()" class="bg-gradient-to-r from-purple-600 to-blue-600 hover:from-purple-700 hover:to-blue-700 text-white px-4 sm:px-6 text-sm py-2 rounded-md transition-all duration-300">
                    Get A Proposal
                </button>
            </nav>
        </div>
    </div>
</header>

<!-- Mobile Menu Overlay - Placed outside header to avoid stacking context issues -->
<div id="mobile-menu-overlay" class="fixed inset-0 bg-black bg-opacity-50 z-[9999] opacity-0 invisible transition-all duration-300 lg:hidden" style="position: fixed !important; top: 0 !important; left: 0 !important; right: 0 !important; bottom: 0 !important; z-index: 9999 !important;">
    <div id="mobile-menu" class="fixed left-0 top-0 h-full w-80 bg-white transform -translate-x-full transition-transform duration-300 overflow-y-auto z-[9999]" style="position: fixed !important; top: 0 !important; left: 0 !important; height: 100vh !important; width: 20rem !important; background-color: white !important; z-index: 9999 !important; transform: translateX(-100%) !important; transition: transform 0.3s ease !important;">
        <div class="flex items-center justify-between px-7 py-4 border-b border-gray-200">
            <a href="<?php echo esc_url(home_url('/')); ?>" class="flex items-center space-x-2">
                <img src="<?php echo get_template_directory_uri(); ?>/assets/images/logo.png" alt="<?php bloginfo('name'); ?>" class="h-7 w-auto">
            </a>
            <button id="mobile-menu-close" class="p-2 hover:bg-gray-100 rounded-lg transition-colors">
                <i data-lucide="x" class="h-6 w-6 text-gray-600"></i>
                <span class="sr-only">Close Menu</span>
            </button>
        </div>
        <div class="my-4 h-[calc(100vh-8rem)] pb-10 pl-6">
            <div class="flex flex-col space-y-3">
                <a href="<?php echo esc_url(home_url('/')); ?>" class="text-sm font-medium">Home</a>
                <div class="text-sm font-medium text-purple-600">Digital Marketing</div>
                <div class="text-sm font-medium text-purple-600">Design & Development</div>
                <div class="text-sm font-medium text-purple-600">Technology</div>
                <div class="text-sm font-medium text-purple-600">Who We Are</div>
                <a href="<?php echo esc_url(home_url('/insight')); ?>" class="text-sm font-medium">Insight</a>
            </div>
        </div>
    </div>
</div>

<main class="flex-1 w-full"><?php // Main content starts here ?>
