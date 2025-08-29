<!-- Hero Banners Section -->
<section class="hero-banners relative overflow-hidden bg-gradient-to-br from-purple-50 via-white to-blue-50 py-16 lg:py-24" id="hero-slider">
    <div class="container mx-auto px-4">
        <!-- Slide 1: Digital Solutions -->
        <div class="hero-slide active grid lg:grid-cols-2 gap-12 items-center" data-slide="0">
            <!-- Left Content -->
            <div class="space-y-8">
                <!-- Badge -->
                <div class="inline-flex items-center gap-2 px-4 py-2 bg-white/80 backdrop-blur-sm rounded-full border border-purple-200 shadow-sm">
                    <i data-lucide="trending-up" class="h-4 w-4 text-purple-600"></i>
                    <span class="hero-badge text-sm font-medium text-purple-600">Trusted by 500+ Companies</span>
                </div>

                <!-- Main Heading -->
                <div class="space-y-4">
                    <h1 class="text-4xl lg:text-6xl font-bold leading-tight text-gray-900">
                        <span class="hero-title">Digital Solutions That</span>
                        <br />
                        <span class="hero-title-highlight bg-gradient-to-r from-purple-600 to-blue-600 bg-clip-text text-transparent">
                            Drive Growth
                        </span>
                    </h1>

                    <p class="hero-description text-lg lg:text-xl text-gray-600 leading-relaxed max-w-xl">
                        From SEO strategy to web development, we provide comprehensive digital marketing and development services that help your business thrive in the digital landscape.
                    </p>
                </div>

                <!-- CTA Buttons -->
                <div class="flex flex-col sm:flex-row gap-4">
                    <button onclick="openGetStartedPopup()" class="group relative overflow-hidden bg-gradient-to-r from-purple-600 via-purple-700 to-blue-600 hover:from-purple-700 hover:via-purple-800 hover:to-blue-700 text-white px-8 py-4 text-lg font-semibold rounded-xl shadow-lg hover:shadow-2xl transform hover:scale-105 transition-all duration-300 border-0">
                        <span class="relative z-10 flex items-center">
                            <span class="hero-primary-cta">Start Your Project</span>
                            <i data-lucide="arrow-right" class="ml-2 h-5 w-5 group-hover:translate-x-1 transition-transform duration-300"></i>
                        </span>
                        <div class="absolute inset-0 bg-gradient-to-r from-white/20 to-transparent opacity-0 group-hover:opacity-100 transition-opacity duration-300"></div>
                    </button>

                    <button class="group relative overflow-hidden bg-white/80 backdrop-blur-sm border-2 border-gray-200 hover:border-purple-300 text-gray-700 hover:text-purple-700 px-8 py-4 text-lg font-semibold rounded-xl shadow-md hover:shadow-lg transform hover:scale-105 transition-all duration-300">
                        <span class="relative z-10 flex items-center">
                            <i data-lucide="play" class="mr-2 h-5 w-5 group-hover:scale-110 transition-transform duration-300"></i>
                            <span class="hero-secondary-cta">View Our Work</span>
                        </span>
                        <div class="absolute inset-0 bg-gradient-to-r from-purple-50 to-blue-50 opacity-0 group-hover:opacity-100 transition-opacity duration-300"></div>
                    </button>
                </div>

                <!-- Stats -->
                <div class="grid grid-cols-3 gap-6 pt-8">
                    <div class="hero-stat text-center lg:text-left">
                        <div class="flex items-center justify-center lg:justify-start gap-2 mb-2">
                            <i data-lucide="users" class="h-5 w-5 text-purple-600"></i>
                            <span class="stat-value text-2xl lg:text-3xl font-bold text-gray-900">500+</span>
                        </div>
                        <p class="stat-label text-sm text-gray-600">Happy Clients</p>
                    </div>
                    <div class="hero-stat text-center lg:text-left">
                        <div class="flex items-center justify-center lg:justify-start gap-2 mb-2">
                            <i data-lucide="target" class="h-5 w-5 text-purple-600"></i>
                            <span class="stat-value text-2xl lg:text-3xl font-bold text-gray-900">98%</span>
                        </div>
                        <p class="stat-label text-sm text-gray-600">Success Rate</p>
                    </div>
                    <div class="hero-stat text-center lg:text-left">
                        <div class="flex items-center justify-center lg:justify-start gap-2 mb-2">
                            <i data-lucide="calendar" class="h-5 w-5 text-purple-600"></i>
                            <span class="stat-value text-2xl lg:text-3xl font-bold text-gray-900">8+</span>
                        </div>
                        <p class="stat-label text-sm text-gray-600">Years Experience</p>
                    </div>
                </div>
            </div>

            <!-- Right Dashboard -->
            <div class="relative">
                <div class="p-6 bg-white/90 backdrop-blur-sm shadow-2xl border-0 rounded-2xl">
                    <!-- Dashboard Header -->
                    <div class="flex items-center justify-between mb-6">
                        <div class="flex items-center gap-3">
                            <div class="p-2 bg-gradient-to-r from-purple-600 to-blue-600 rounded-lg">
                                <i data-lucide="bar-chart-3" class="h-5 w-5 text-white"></i>
                            </div>
                            <div>
                                <h3 class="dashboard-title font-semibold text-gray-900">SEO Performance</h3>
                                <p class="dashboard-subtitle text-sm text-gray-500">Last 30 days</p>
                            </div>
                        </div>
                        <div class="text-right">
                            <div class="dashboard-growth text-2xl font-bold text-green-600">+127%</div>
                            <div class="dashboard-growth-label text-sm text-gray-500">Growth</div>
                        </div>
                    </div>

                    <!-- Chart -->
                    <div class="mb-6">
                        <div class="flex items-end justify-between h-32 gap-2 chart-container">
                            <div class="chart-bar bg-gradient-to-t from-purple-400 to-blue-400 rounded-t-sm flex-1 transition-all duration-500 hover:from-purple-500 hover:to-blue-500" style="height: 40%"></div>
                            <div class="chart-bar bg-gradient-to-t from-purple-400 to-blue-400 rounded-t-sm flex-1 transition-all duration-500 hover:from-purple-500 hover:to-blue-500" style="height: 60%"></div>
                            <div class="chart-bar bg-gradient-to-t from-purple-400 to-blue-400 rounded-t-sm flex-1 transition-all duration-500 hover:from-purple-500 hover:to-blue-500" style="height: 45%"></div>
                            <div class="chart-bar bg-gradient-to-t from-purple-400 to-blue-400 rounded-t-sm flex-1 transition-all duration-500 hover:from-purple-500 hover:to-blue-500" style="height: 80%"></div>
                            <div class="chart-bar bg-gradient-to-t from-purple-400 to-blue-400 rounded-t-sm flex-1 transition-all duration-500 hover:from-purple-500 hover:to-blue-500" style="height: 65%"></div>
                            <div class="chart-bar bg-gradient-to-t from-purple-400 to-blue-400 rounded-t-sm flex-1 transition-all duration-500 hover:from-purple-500 hover:to-blue-500" style="height: 90%"></div>
                            <div class="chart-bar bg-gradient-to-t from-purple-400 to-blue-400 rounded-t-sm flex-1 transition-all duration-500 hover:from-purple-500 hover:to-blue-500" style="height: 75%"></div>
                        </div>
                    </div>

                    <!-- Metrics -->
                    <div class="grid grid-cols-3 gap-4">
                        <div class="dashboard-metric text-center">
                            <div class="metric-value text-xl font-bold text-gray-900">2.4K</div>
                            <div class="metric-label text-sm text-gray-500">Keywords</div>
                        </div>
                        <div class="dashboard-metric text-center">
                            <div class="metric-value text-xl font-bold text-gray-900">89%</div>
                            <div class="metric-label text-sm text-gray-500">Page Speed</div>
                        </div>
                        <div class="dashboard-metric text-center">
                            <div class="metric-value text-xl font-bold text-gray-900">156</div>
                            <div class="metric-label text-sm text-gray-500">Backlinks</div>
                        </div>
                    </div>
                </div>

                <!-- Floating Elements -->
                <div class="floating-number absolute -top-4 -right-4 w-16 h-16 bg-gradient-to-r from-purple-600 to-blue-600 rounded-full flex items-center justify-center text-white font-bold shadow-lg">
                    1
                </div>
            </div>
        </div>

        <!-- Slide 2: Web Development -->
        <div class="hero-slide grid lg:grid-cols-2 gap-12 items-center" data-slide="1" style="display: none;">
            <!-- Left Content -->
            <div class="space-y-8">
                <!-- Badge -->
                <div class="inline-flex items-center gap-2 px-4 py-2 bg-white/80 backdrop-blur-sm rounded-full border border-purple-200 shadow-sm">
                    <i data-lucide="award" class="h-4 w-4 text-purple-600"></i>
                    <span class="hero-badge text-sm font-medium text-purple-600">Award-Winning Agency</span>
                </div>

                <!-- Main Heading -->
                <div class="space-y-4">
                    <h1 class="text-4xl lg:text-6xl font-bold leading-tight text-gray-900">
                        <span class="hero-title">Web Development That</span>
                        <br />
                        <span class="hero-title-highlight bg-gradient-to-r from-purple-600 to-blue-600 bg-clip-text text-transparent">
                            Converts Visitors
                        </span>
                    </h1>

                    <p class="hero-description text-lg lg:text-xl text-gray-600 leading-relaxed max-w-xl">
                        Build powerful, responsive websites that engage your audience and drive conversions. Our expert development team creates custom solutions tailored to your business needs.
                    </p>
                </div>

                <!-- CTA Buttons -->
                <div class="flex flex-col sm:flex-row gap-4">
                    <button onclick="openGetStartedPopup()" class="group relative overflow-hidden bg-gradient-to-r from-purple-600 via-purple-700 to-blue-600 hover:from-purple-700 hover:via-purple-800 hover:to-blue-700 text-white px-8 py-4 text-lg font-semibold rounded-xl shadow-lg hover:shadow-2xl transform hover:scale-105 transition-all duration-300 border-0">
                        <span class="relative z-10 flex items-center">
                            <span class="hero-primary-cta">Get Started</span>
                            <i data-lucide="arrow-right" class="ml-2 h-5 w-5 group-hover:translate-x-1 transition-transform duration-300"></i>
                        </span>
                        <div class="absolute inset-0 bg-gradient-to-r from-white/20 to-transparent opacity-0 group-hover:opacity-100 transition-opacity duration-300"></div>
                    </button>

                    <button class="group relative overflow-hidden bg-white/80 backdrop-blur-sm border-2 border-gray-200 hover:border-purple-300 text-gray-700 hover:text-purple-700 px-8 py-4 text-lg font-semibold rounded-xl shadow-md hover:shadow-lg transform hover:scale-105 transition-all duration-300">
                        <span class="relative z-10 flex items-center">
                            <i data-lucide="eye" class="mr-2 h-5 w-5 group-hover:scale-110 transition-transform duration-300"></i>
                            <span class="hero-secondary-cta">See Portfolio</span>
                        </span>
                        <div class="absolute inset-0 bg-gradient-to-r from-purple-50 to-blue-50 opacity-0 group-hover:opacity-100 transition-opacity duration-300"></div>
                    </button>
                </div>

                <!-- Stats -->
                <div class="grid grid-cols-3 gap-6 pt-8">
                    <div class="hero-stat text-center lg:text-left">
                        <div class="flex items-center justify-center lg:justify-start gap-2 mb-2">
                            <i data-lucide="code" class="h-5 w-5 text-purple-600"></i>
                            <span class="stat-value text-2xl lg:text-3xl font-bold text-gray-900">300+</span>
                        </div>
                        <p class="stat-label text-sm text-gray-600">Websites Built</p>
                    </div>
                    <div class="hero-stat text-center lg:text-left">
                        <div class="flex items-center justify-center lg:justify-start gap-2 mb-2">
                            <i data-lucide="heart" class="h-5 w-5 text-purple-600"></i>
                            <span class="stat-value text-2xl lg:text-3xl font-bold text-gray-900">95%</span>
                        </div>
                        <p class="stat-label text-sm text-gray-600">Client Retention</p>
                    </div>
                    <div class="hero-stat text-center lg:text-left">
                        <div class="flex items-center justify-center lg:justify-start gap-2 mb-2">
                            <i data-lucide="calendar" class="h-5 w-5 text-purple-600"></i>
                            <span class="stat-value text-2xl lg:text-3xl font-bold text-gray-900">5+</span>
                        </div>
                        <p class="stat-label text-sm text-gray-600">Years Experience</p>
                    </div>
                </div>
            </div>

            <!-- Right Dashboard -->
            <div class="relative">
                <div class="p-6 bg-white/90 backdrop-blur-sm shadow-2xl border-0 rounded-2xl">
                    <!-- Dashboard Header -->
                    <div class="flex items-center justify-between mb-6">
                        <div class="flex items-center gap-3">
                            <div class="p-2 bg-gradient-to-r from-purple-600 to-blue-600 rounded-lg">
                                <i data-lucide="monitor" class="h-5 w-5 text-white"></i>
                            </div>
                            <div>
                                <h3 class="dashboard-title font-semibold text-gray-900">Website Performance</h3>
                                <p class="dashboard-subtitle text-sm text-gray-500">Last 30 days</p>
                            </div>
                        </div>
                        <div class="text-right">
                            <div class="dashboard-growth text-2xl font-bold text-green-600">+89%</div>
                            <div class="dashboard-growth-label text-sm text-gray-500">Conversions</div>
                        </div>
                    </div>

                    <!-- Chart -->
                    <div class="mb-6">
                        <div class="flex items-end justify-between h-32 gap-2 chart-container">
                            <div class="chart-bar bg-gradient-to-t from-purple-400 to-blue-400 rounded-t-sm flex-1 transition-all duration-500 hover:from-purple-500 hover:to-blue-500" style="height: 30%"></div>
                            <div class="chart-bar bg-gradient-to-t from-purple-400 to-blue-400 rounded-t-sm flex-1 transition-all duration-500 hover:from-purple-500 hover:to-blue-500" style="height: 45%"></div>
                            <div class="chart-bar bg-gradient-to-t from-purple-400 to-blue-400 rounded-t-sm flex-1 transition-all duration-500 hover:from-purple-500 hover:to-blue-500" style="height: 35%"></div>
                            <div class="chart-bar bg-gradient-to-t from-purple-400 to-blue-400 rounded-t-sm flex-1 transition-all duration-500 hover:from-purple-500 hover:to-blue-500" style="height: 70%"></div>
                            <div class="chart-bar bg-gradient-to-t from-purple-400 to-blue-400 rounded-t-sm flex-1 transition-all duration-500 hover:from-purple-500 hover:to-blue-500" style="height: 55%"></div>
                            <div class="chart-bar bg-gradient-to-t from-purple-400 to-blue-400 rounded-t-sm flex-1 transition-all duration-500 hover:from-purple-500 hover:to-blue-500" style="height: 85%"></div>
                            <div class="chart-bar bg-gradient-to-t from-purple-400 to-blue-400 rounded-t-sm flex-1 transition-all duration-500 hover:from-purple-500 hover:to-blue-500" style="height: 65%"></div>
                        </div>
                    </div>

                    <!-- Metrics -->
                    <div class="grid grid-cols-3 gap-4">
                        <div class="dashboard-metric text-center">
                            <div class="metric-value text-xl font-bold text-gray-900">45K</div>
                            <div class="metric-label text-sm text-gray-500">Page Views</div>
                        </div>
                        <div class="dashboard-metric text-center">
                            <div class="metric-value text-xl font-bold text-gray-900">1.2s</div>
                            <div class="metric-label text-sm text-gray-500">Load Time</div>
                        </div>
                        <div class="dashboard-metric text-center">
                            <div class="metric-value text-xl font-bold text-gray-900">99.9%</div>
                            <div class="metric-label text-sm text-gray-500">Uptime</div>
                        </div>
                    </div>
                </div>

                <!-- Floating Elements -->
                <div class="floating-number absolute -top-4 -right-4 w-16 h-16 bg-gradient-to-r from-purple-600 to-blue-600 rounded-full flex items-center justify-center text-white font-bold shadow-lg">
                    2
                </div>
            </div>
        </div>

        <!-- Slide 3: Marketing -->
        <div class="hero-slide grid lg:grid-cols-2 gap-12 items-center" data-slide="2" style="display: none;">
            <!-- Left Content -->
            <div class="space-y-8">
                <!-- Badge -->
                <div class="inline-flex items-center gap-2 px-4 py-2 bg-white/80 backdrop-blur-sm rounded-full border border-purple-200 shadow-sm">
                    <i data-lucide="zap" class="h-4 w-4 text-purple-600"></i>
                    <span class="hero-badge text-sm font-medium text-purple-600">Results-Driven Marketing</span>
                </div>

                <!-- Main Heading -->
                <div class="space-y-4">
                    <h1 class="text-4xl lg:text-6xl font-bold leading-tight text-gray-900">
                        <span class="hero-title">Marketing Strategies That</span>
                        <br />
                        <span class="hero-title-highlight bg-gradient-to-r from-purple-600 to-blue-600 bg-clip-text text-transparent">
                            Generate Leads
                        </span>
                    </h1>

                    <p class="hero-description text-lg lg:text-xl text-gray-600 leading-relaxed max-w-xl">
                        Boost your online presence with data-driven marketing campaigns. From PPC to social media, we create strategies that deliver measurable results and ROI.
                    </p>
                </div>

                <!-- CTA Buttons -->
                <div class="flex flex-col sm:flex-row gap-4">
                    <button onclick="openGetStartedPopup()" class="group relative overflow-hidden bg-gradient-to-r from-purple-600 via-purple-700 to-blue-600 hover:from-purple-700 hover:via-purple-800 hover:to-blue-700 text-white px-8 py-4 text-lg font-semibold rounded-xl shadow-lg hover:shadow-2xl transform hover:scale-105 transition-all duration-300 border-0">
                        <span class="relative z-10 flex items-center">
                            <span class="hero-primary-cta">Start Campaign</span>
                            <i data-lucide="arrow-right" class="ml-2 h-5 w-5 group-hover:translate-x-1 transition-transform duration-300"></i>
                        </span>
                        <div class="absolute inset-0 bg-gradient-to-r from-white/20 to-transparent opacity-0 group-hover:opacity-100 transition-opacity duration-300"></div>
                    </button>

                    <button class="group relative overflow-hidden bg-white/80 backdrop-blur-sm border-2 border-gray-200 hover:border-purple-300 text-gray-700 hover:text-purple-700 px-8 py-4 text-lg font-semibold rounded-xl shadow-md hover:shadow-lg transform hover:scale-105 transition-all duration-300">
                        <span class="relative z-10 flex items-center">
                            <i data-lucide="bar-chart" class="mr-2 h-5 w-5 group-hover:scale-110 transition-transform duration-300"></i>
                            <span class="hero-secondary-cta">View Results</span>
                        </span>
                        <div class="absolute inset-0 bg-gradient-to-r from-purple-50 to-blue-50 opacity-0 group-hover:opacity-100 transition-opacity duration-300"></div>
                    </button>
                </div>

                <!-- Stats -->
                <div class="grid grid-cols-3 gap-6 pt-8">
                    <div class="hero-stat text-center lg:text-left">
                        <div class="flex items-center justify-center lg:justify-start gap-2 mb-2">
                            <i data-lucide="megaphone" class="h-5 w-5 text-purple-600"></i>
                            <span class="stat-value text-2xl lg:text-3xl font-bold text-gray-900">200+</span>
                        </div>
                        <p class="stat-label text-sm text-gray-600">Campaigns Run</p>
                    </div>
                    <div class="hero-stat text-center lg:text-left">
                        <div class="flex items-center justify-center lg:justify-start gap-2 mb-2">
                            <i data-lucide="trending-up" class="h-5 w-5 text-purple-600"></i>
                            <span class="stat-value text-2xl lg:text-3xl font-bold text-gray-900">250%</span>
                        </div>
                        <p class="stat-label text-sm text-gray-600">Average ROI</p>
                    </div>
                    <div class="hero-stat text-center lg:text-left">
                        <div class="flex items-center justify-center lg:justify-start gap-2 mb-2">
                            <i data-lucide="calendar" class="h-5 w-5 text-purple-600"></i>
                            <span class="stat-value text-2xl lg:text-3xl font-bold text-gray-900">6+</span>
                        </div>
                        <p class="stat-label text-sm text-gray-600">Years Experience</p>
                    </div>
                </div>
            </div>

            <!-- Right Dashboard -->
            <div class="relative">
                <div class="p-6 bg-white/90 backdrop-blur-sm shadow-2xl border-0 rounded-2xl">
                    <!-- Dashboard Header -->
                    <div class="flex items-center justify-between mb-6">
                        <div class="flex items-center gap-3">
                            <div class="p-2 bg-gradient-to-r from-purple-600 to-blue-600 rounded-lg">
                                <i data-lucide="target" class="h-5 w-5 text-white"></i>
                            </div>
                            <div>
                                <h3 class="dashboard-title font-semibold text-gray-900">Campaign Performance</h3>
                                <p class="dashboard-subtitle text-sm text-gray-500">Last 30 days</p>
                            </div>
                        </div>
                        <div class="text-right">
                            <div class="dashboard-growth text-2xl font-bold text-green-600">+156%</div>
                            <div class="dashboard-growth-label text-sm text-gray-500">Leads</div>
                        </div>
                    </div>

                    <!-- Chart -->
                    <div class="mb-6">
                        <div class="flex items-end justify-between h-32 gap-2 chart-container">
                            <div class="chart-bar bg-gradient-to-t from-purple-400 to-blue-400 rounded-t-sm flex-1 transition-all duration-500 hover:from-purple-500 hover:to-blue-500" style="height: 25%"></div>
                            <div class="chart-bar bg-gradient-to-t from-purple-400 to-blue-400 rounded-t-sm flex-1 transition-all duration-500 hover:from-purple-500 hover:to-blue-500" style="height: 40%"></div>
                            <div class="chart-bar bg-gradient-to-t from-purple-400 to-blue-400 rounded-t-sm flex-1 transition-all duration-500 hover:from-purple-500 hover:to-blue-500" style="height: 30%"></div>
                            <div class="chart-bar bg-gradient-to-t from-purple-400 to-blue-400 rounded-t-sm flex-1 transition-all duration-500 hover:from-purple-500 hover:to-blue-500" style="height: 65%"></div>
                            <div class="chart-bar bg-gradient-to-t from-purple-400 to-blue-400 rounded-t-sm flex-1 transition-all duration-500 hover:from-purple-500 hover:to-blue-500" style="height: 50%"></div>
                            <div class="chart-bar bg-gradient-to-t from-purple-400 to-blue-400 rounded-t-sm flex-1 transition-all duration-500 hover:from-purple-500 hover:to-blue-500" style="height: 80%"></div>
                            <div class="chart-bar bg-gradient-to-t from-purple-400 to-blue-400 rounded-t-sm flex-1 transition-all duration-500 hover:from-purple-500 hover:to-blue-500" style="height: 60%"></div>
                        </div>
                    </div>

                    <!-- Metrics -->
                    <div class="grid grid-cols-3 gap-4">
                        <div class="dashboard-metric text-center">
                            <div class="metric-value text-xl font-bold text-gray-900">1.2M</div>
                            <div class="metric-label text-sm text-gray-500">Impressions</div>
                        </div>
                        <div class="dashboard-metric text-center">
                            <div class="metric-value text-xl font-bold text-gray-900">3.4%</div>
                            <div class="metric-label text-sm text-gray-500">CTR</div>
                        </div>
                        <div class="dashboard-metric text-center">
                            <div class="metric-value text-xl font-bold text-gray-900">892</div>
                            <div class="metric-label text-sm text-gray-500">Conversions</div>
                        </div>
                    </div>
                </div>

                <!-- Floating Elements -->
                <div class="floating-number absolute -top-4 -right-4 w-16 h-16 bg-gradient-to-r from-purple-600 to-blue-600 rounded-full flex items-center justify-center text-white font-bold shadow-lg">
                    3
                </div>
            </div>
        </div>

        <!-- Banner Navigation -->
        <div class="flex items-center justify-center mt-12 gap-3">
            <button class="banner-nav-button w-3 h-3 rounded-full transition-all duration-300 bg-gradient-to-r from-purple-600 to-blue-600 w-8" data-slide="0"></button>
            <button class="banner-nav-button w-3 h-3 rounded-full transition-all duration-300 bg-gray-300 hover:bg-gray-400" data-slide="1"></button>
            <button class="banner-nav-button w-3 h-3 rounded-full transition-all duration-300 bg-gray-300 hover:bg-gray-400" data-slide="2"></button>
        </div>
    </div>
</section>
