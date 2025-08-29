<!-- Featured Blog Section -->
<section class="py-20 bg-white">
    <div class="container mx-auto px-4">
        <div class="text-center mb-16">
            <h2 class="text-4xl font-bold text-gray-900 mb-4">
                Latest Insights &
                <span class="bg-gradient-to-r from-purple-600 to-blue-600 bg-clip-text text-transparent">Industry News</span>
            </h2>
            <p class="text-lg text-gray-600 max-w-2xl mx-auto">
                Stay up-to-date with the latest trends in digital marketing and web development
            </p>
        </div>

        <div class="grid md:grid-cols-2 lg:grid-cols-3 gap-8">
            <?php
            $featured_posts = new WP_Query(array(
                'posts_per_page' => 3,
                'post_status' => 'publish'
            ));

            if ($featured_posts->have_posts()) :
                while ($featured_posts->have_posts()) : $featured_posts->the_post();
            ?>
            <article class="group bg-white rounded-2xl shadow-lg hover:shadow-2xl transition-all duration-500 transform hover:-translate-y-2 overflow-hidden">
                <?php if (has_post_thumbnail()) : ?>
                <div class="relative overflow-hidden">
                    <?php the_post_thumbnail('medium_large', array('class' => 'w-full h-48 object-cover group-hover:scale-110 transition-transform duration-500')); ?>
                    <div class="absolute inset-0 bg-gradient-to-t from-black/20 to-transparent opacity-0 group-hover:opacity-100 transition-opacity duration-300"></div>
                </div>
                <?php endif; ?>
                
                <div class="p-6">
                    <div class="flex items-center mb-4">
                        <span class="px-3 py-1 bg-purple-100 text-purple-600 text-xs font-medium rounded-full">
                            <?php echo get_the_date('M j, Y'); ?>
                        </span>
                    </div>
                    
                    <h3 class="text-xl font-bold text-gray-900 mb-3 group-hover:text-purple-600 transition-colors duration-300">
                        <a href="<?php the_permalink(); ?>"><?php the_title(); ?></a>
                    </h3>
                    
                    <p class="text-gray-600 mb-4 line-clamp-3">
                        <?php echo wp_trim_words(get_the_excerpt(), 20, '...'); ?>
                    </p>
                    
                    <a href="<?php the_permalink(); ?>" class="inline-flex items-center text-purple-600 hover:text-purple-700 font-medium group-hover:translate-x-1 transition-all duration-300">
                        Read More
                        <i data-lucide="arrow-right" class="ml-1 h-4 w-4"></i>
                    </a>
                </div>
            </article>
            <?php 
                endwhile;
                wp_reset_postdata();
            else : 
            ?>
            <!-- Placeholder content if no posts -->
            <article class="group bg-white rounded-2xl shadow-lg hover:shadow-2xl transition-all duration-500 transform hover:-translate-y-2 overflow-hidden">
                <div class="w-full h-48 bg-gradient-to-br from-purple-100 to-blue-100 flex items-center justify-center">
                    <i data-lucide="image" class="h-12 w-12 text-gray-400"></i>
                </div>
                <div class="p-6">
                    <div class="flex items-center mb-4">
                        <span class="px-3 py-1 bg-purple-100 text-purple-600 text-xs font-medium rounded-full">
                            Recent
                        </span>
                    </div>
                    <h3 class="text-xl font-bold text-gray-900 mb-3">
                        10 Essential SEO Tips for 2024
                    </h3>
                    <p class="text-gray-600 mb-4">
                        Discover the latest SEO strategies that will help your website rank higher in search results and drive more organic traffic.
                    </p>
                    <a href="#" class="inline-flex items-center text-purple-600 hover:text-purple-700 font-medium">
                        Read More
                        <i data-lucide="arrow-right" class="ml-1 h-4 w-4"></i>
                    </a>
                </div>
            </article>

            <article class="group bg-white rounded-2xl shadow-lg hover:shadow-2xl transition-all duration-500 transform hover:-translate-y-2 overflow-hidden">
                <div class="w-full h-48 bg-gradient-to-br from-blue-100 to-green-100 flex items-center justify-center">
                    <i data-lucide="image" class="h-12 w-12 text-gray-400"></i>
                </div>
                <div class="p-6">
                    <div class="flex items-center mb-4">
                        <span class="px-3 py-1 bg-blue-100 text-blue-600 text-xs font-medium rounded-full">
                            Development
                        </span>
                    </div>
                    <h3 class="text-xl font-bold text-gray-900 mb-3">
                        The Future of Web Development
                    </h3>
                    <p class="text-gray-600 mb-4">
                        Explore the emerging trends and technologies that are shaping the future of web development and user experience.
                    </p>
                    <a href="#" class="inline-flex items-center text-purple-600 hover:text-purple-700 font-medium">
                        Read More
                        <i data-lucide="arrow-right" class="ml-1 h-4 w-4"></i>
                    </a>
                </div>
            </article>

            <article class="group bg-white rounded-2xl shadow-lg hover:shadow-2xl transition-all duration-500 transform hover:-translate-y-2 overflow-hidden">
                <div class="w-full h-48 bg-gradient-to-br from-green-100 to-purple-100 flex items-center justify-center">
                    <i data-lucide="image" class="h-12 w-12 text-gray-400"></i>
                </div>
                <div class="p-6">
                    <div class="flex items-center mb-4">
                        <span class="px-3 py-1 bg-green-100 text-green-600 text-xs font-medium rounded-full">
                            Marketing
                        </span>
                    </div>
                    <h3 class="text-xl font-bold text-gray-900 mb-3">
                        Digital Marketing Trends 2024
                    </h3>
                    <p class="text-gray-600 mb-4">
                        Stay ahead of the competition with these cutting-edge digital marketing strategies and trends for the new year.
                    </p>
                    <a href="#" class="inline-flex items-center text-purple-600 hover:text-purple-700 font-medium">
                        Read More
                        <i data-lucide="arrow-right" class="ml-1 h-4 w-4"></i>
                    </a>
                </div>
            </article>
            <?php endif; ?>
        </div>

        <div class="text-center mt-12">
            <a href="<?php echo esc_url(home_url('/blog')); ?>" class="inline-flex items-center bg-gradient-to-r from-purple-600 to-blue-600 hover:from-purple-700 hover:to-blue-700 text-white font-medium px-8 py-3 rounded-full transition-all duration-300 transform hover:scale-105 shadow-lg hover:shadow-xl">
                View All Articles
                <i data-lucide="arrow-right" class="ml-2 h-5 w-5"></i>
            </a>
        </div>
    </div>
</section>
