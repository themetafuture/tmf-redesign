<!-- Testimonials Section -->
<section class="py-20 bg-white">
    <div class="container mx-auto px-4">
        <div class="text-center mb-16">
            <h2 class="text-4xl font-bold text-gray-900 mb-4">
                What Our
                <span class="bg-gradient-to-r from-purple-600 to-blue-600 bg-clip-text text-transparent">Clients Say</span>
            </h2>
            <p class="text-lg text-gray-600 max-w-2xl mx-auto">
                Don't just take our word for it - hear from some of our satisfied clients
            </p>
        </div>

        <div class="grid md:grid-cols-2 lg:grid-cols-3 gap-8">
            <?php
            $testimonials = new WP_Query(array(
                'post_type' => 'testimonial',
                'posts_per_page' => 3,
                'post_status' => 'publish'
            ));

            if ($testimonials->have_posts()) :
                while ($testimonials->have_posts()) : $testimonials->the_post();
            ?>
            <div class="bg-gradient-to-br from-white to-gray-50 p-8 rounded-2xl shadow-lg hover:shadow-2xl transition-all duration-500 transform hover:-translate-y-2 relative">
                <div class="absolute top-4 right-4 text-purple-200">
                    <i data-lucide="quote" class="h-12 w-12"></i>
                </div>
                
                <div class="flex items-center mb-6">
                    <?php if (has_post_thumbnail()) : ?>
                        <?php the_post_thumbnail('thumbnail', array('class' => 'w-16 h-16 rounded-full object-cover mr-4')); ?>
                    <?php else : ?>
                        <div class="w-16 h-16 bg-gradient-to-r from-purple-400 to-blue-400 rounded-full flex items-center justify-center text-white font-bold text-xl mr-4">
                            <?php echo strtoupper(substr(get_the_title(), 0, 1)); ?>
                        </div>
                    <?php endif; ?>
                    
                    <div>
                        <h3 class="font-bold text-gray-900"><?php the_title(); ?></h3>
                        <p class="text-gray-600 text-sm"><?php echo get_post_meta(get_the_ID(), 'company', true) ?: 'Valued Client'; ?></p>
                    </div>
                </div>

                <p class="text-gray-700 leading-relaxed mb-4">
                    "<?php echo wp_trim_words(get_the_content(), 30, '..."'); ?>
                </p>

                <div class="flex text-yellow-400">
                    <?php for ($i = 0; $i < 5; $i++) : ?>
                        <i data-lucide="star" class="h-5 w-5 fill-current"></i>
                    <?php endfor; ?>
                </div>
            </div>
            <?php 
                endwhile;
                wp_reset_postdata();
            else : 
            ?>
            <!-- Placeholder testimonials -->
            <div class="bg-gradient-to-br from-white to-gray-50 p-8 rounded-2xl shadow-lg hover:shadow-2xl transition-all duration-500 transform hover:-translate-y-2 relative">
                <div class="absolute top-4 right-4 text-purple-200">
                    <i data-lucide="quote" class="h-12 w-12"></i>
                </div>
                
                <div class="flex items-center mb-6">
                    <div class="w-16 h-16 bg-gradient-to-r from-purple-400 to-blue-400 rounded-full flex items-center justify-center text-white font-bold text-xl mr-4">
                        J
                    </div>
                    <div>
                        <h3 class="font-bold text-gray-900">John Smith</h3>
                        <p class="text-gray-600 text-sm">CEO, Tech Startup</p>
                    </div>
                </div>

                <p class="text-gray-700 leading-relaxed mb-4">
                    "The Meta Future transformed our online presence completely. Their SEO strategy increased our organic traffic by 300% in just 6 months. Exceptional service!"
                </p>

                <div class="flex text-yellow-400">
                    <i data-lucide="star" class="h-5 w-5 fill-current"></i>
                    <i data-lucide="star" class="h-5 w-5 fill-current"></i>
                    <i data-lucide="star" class="h-5 w-5 fill-current"></i>
                    <i data-lucide="star" class="h-5 w-5 fill-current"></i>
                    <i data-lucide="star" class="h-5 w-5 fill-current"></i>
                </div>
            </div>

            <div class="bg-gradient-to-br from-white to-gray-50 p-8 rounded-2xl shadow-lg hover:shadow-2xl transition-all duration-500 transform hover:-translate-y-2 relative">
                <div class="absolute top-4 right-4 text-purple-200">
                    <i data-lucide="quote" class="h-12 w-12"></i>
                </div>
                
                <div class="flex items-center mb-6">
                    <div class="w-16 h-16 bg-gradient-to-r from-blue-400 to-green-400 rounded-full flex items-center justify-center text-white font-bold text-xl mr-4">
                        S
                    </div>
                    <div>
                        <h3 class="font-bold text-gray-900">Sarah Johnson</h3>
                        <p class="text-gray-600 text-sm">Marketing Director, E-commerce</p>
                    </div>
                </div>

                <p class="text-gray-700 leading-relaxed mb-4">
                    "Their web development team created an amazing e-commerce platform for us. The design is beautiful and the functionality is perfect. Highly recommended!"
                </p>

                <div class="flex text-yellow-400">
                    <i data-lucide="star" class="h-5 w-5 fill-current"></i>
                    <i data-lucide="star" class="h-5 w-5 fill-current"></i>
                    <i data-lucide="star" class="h-5 w-5 fill-current"></i>
                    <i data-lucide="star" class="h-5 w-5 fill-current"></i>
                    <i data-lucide="star" class="h-5 w-5 fill-current"></i>
                </div>
            </div>

            <div class="bg-gradient-to-br from-white to-gray-50 p-8 rounded-2xl shadow-lg hover:shadow-2xl transition-all duration-500 transform hover:-translate-y-2 relative">
                <div class="absolute top-4 right-4 text-purple-200">
                    <i data-lucide="quote" class="h-12 w-12"></i>
                </div>
                
                <div class="flex items-center mb-6">
                    <div class="w-16 h-16 bg-gradient-to-r from-green-400 to-purple-400 rounded-full flex items-center justify-center text-white font-bold text-xl mr-4">
                        M
                    </div>
                    <div>
                        <h3 class="font-bold text-gray-900">Mike Rodriguez</h3>
                        <p class="text-gray-600 text-sm">Founder, Local Business</p>
                    </div>
                </div>

                <p class="text-gray-700 leading-relaxed mb-4">
                    "Professional, reliable, and results-driven. They helped us dominate local search and our business has never been better. True digital marketing experts!"
                </p>

                <div class="flex text-yellow-400">
                    <i data-lucide="star" class="h-5 w-5 fill-current"></i>
                    <i data-lucide="star" class="h-5 w-5 fill-current"></i>
                    <i data-lucide="star" class="h-5 w-5 fill-current"></i>
                    <i data-lucide="star" class="h-5 w-5 fill-current"></i>
                    <i data-lucide="star" class="h-5 w-5 fill-current"></i>
                </div>
            </div>
            <?php endif; ?>
        </div>
    </div>
</section>
