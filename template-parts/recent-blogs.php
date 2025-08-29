<!-- Recent Blogs Section -->
<section class="py-20 bg-gradient-to-br from-gray-50 via-white to-purple-50">
    <div class="container mx-auto px-4">
        <div class="text-center mb-16">
            <h2 class="text-4xl font-bold text-gray-900 mb-4">
                Recent
                <span class="bg-gradient-to-r from-purple-600 to-blue-600 bg-clip-text text-transparent">Blog Posts</span>
            </h2>
            <p class="text-lg text-gray-600 max-w-2xl mx-auto">
                Stay informed with our latest insights, tips, and industry updates
            </p>
        </div>

        <div class="grid md:grid-cols-2 lg:grid-cols-3 gap-8">
            <?php
            $recent_posts = new WP_Query(array(
                'posts_per_page' => 6,
                'post_status' => 'publish',
                'meta_query' => array(
                    'relation' => 'OR',
                    array(
                        'key' => 'featured',
                        'compare' => 'NOT EXISTS'
                    ),
                    array(
                        'key' => 'featured',
                        'value' => '1',
                        'compare' => '!='
                    )
                )
            ));

            if ($recent_posts->have_posts()) :
                while ($recent_posts->have_posts()) : $recent_posts->the_post();
            ?>
            <article class="group bg-white rounded-xl shadow-md hover:shadow-xl transition-all duration-300 transform hover:-translate-y-1 overflow-hidden">
                <?php if (has_post_thumbnail()) : ?>
                <div class="relative overflow-hidden h-48">
                    <?php the_post_thumbnail('medium_large', array('class' => 'w-full h-full object-cover group-hover:scale-105 transition-transform duration-300')); ?>
                    <div class="absolute top-4 left-4">
                        <span class="px-3 py-1 bg-white/90 backdrop-blur-sm text-purple-600 text-xs font-medium rounded-full">
                            <?php 
                            $categories = get_the_category();
                            echo !empty($categories) ? esc_html($categories[0]->name) : 'Blog';
                            ?>
                        </span>
                    </div>
                </div>
                <?php endif; ?>
                
                <div class="p-6">
                    <div class="flex items-center text-sm text-gray-500 mb-3">
                        <i data-lucide="calendar" class="h-4 w-4 mr-2"></i>
                        <?php echo get_the_date('M j, Y'); ?>
                        <span class="mx-2">•</span>
                        <i data-lucide="clock" class="h-4 w-4 mr-1"></i>
                        <?php echo estimated_reading_time(get_the_content()); ?> min read
                    </div>
                    
                    <h3 class="text-lg font-bold text-gray-900 mb-3 group-hover:text-purple-600 transition-colors duration-300 line-clamp-2">
                        <a href="<?php the_permalink(); ?>"><?php the_title(); ?></a>
                    </h3>
                    
                    <p class="text-gray-600 mb-4 line-clamp-2">
                        <?php echo wp_trim_words(get_the_excerpt(), 15, '...'); ?>
                    </p>
                    
                    <div class="flex items-center justify-between">
                        <a href="<?php the_permalink(); ?>" class="inline-flex items-center text-purple-600 hover:text-purple-700 font-medium text-sm group-hover:translate-x-1 transition-all duration-300">
                            Read More
                            <i data-lucide="arrow-right" class="ml-1 h-4 w-4"></i>
                        </a>
                        
                        <div class="flex items-center text-gray-400">
                            <i data-lucide="heart" class="h-4 w-4 mr-1"></i>
                            <span class="text-xs"><?php echo rand(10, 50); ?></span>
                        </div>
                    </div>
                </div>
            </article>
            <?php 
                endwhile;
                wp_reset_postdata();
            else : 
            ?>
            <!-- Placeholder content -->
            <?php for ($i = 0; $i < 6; $i++) : 
                $titles = [
                    'Complete Guide to SEO in 2024',
                    'Best Practices for Web Design',
                    'Digital Marketing Strategies',
                    'WordPress vs Custom Development',
                    'Social Media Marketing Tips',
                    'E-commerce Optimization Guide'
                ];
                $excerpts = [
                    'Learn the latest SEO techniques and strategies to improve your website ranking and drive organic traffic.',
                    'Discover the essential principles of modern web design that convert visitors into customers.',
                    'Explore proven digital marketing strategies that deliver measurable results for your business.',
                    'Compare the pros and cons of WordPress and custom development for your next project.',
                    'Master social media marketing with these expert tips and best practices.',
                    'Optimize your e-commerce store for better conversions and increased sales.'
                ];
                $categories = ['SEO', 'Design', 'Marketing', 'Development', 'Social Media', 'E-commerce'];
            ?>
            <article class="group bg-white rounded-xl shadow-md hover:shadow-xl transition-all duration-300 transform hover:-translate-y-1 overflow-hidden">
                <div class="relative overflow-hidden h-48 bg-gradient-to-br from-purple-100 to-blue-100 flex items-center justify-center">
                    <i data-lucide="image" class="h-12 w-12 text-gray-400"></i>
                    <div class="absolute top-4 left-4">
                        <span class="px-3 py-1 bg-white/90 backdrop-blur-sm text-purple-600 text-xs font-medium rounded-full">
                            <?php echo $categories[$i]; ?>
                        </span>
                    </div>
                </div>
                
                <div class="p-6">
                    <div class="flex items-center text-sm text-gray-500 mb-3">
                        <i data-lucide="calendar" class="h-4 w-4 mr-2"></i>
                        <?php echo date('M j, Y', strtotime('-' . ($i + 1) . ' days')); ?>
                        <span class="mx-2">•</span>
                        <i data-lucide="clock" class="h-4 w-4 mr-1"></i>
                        <?php echo rand(3, 8); ?> min read
                    </div>
                    
                    <h3 class="text-lg font-bold text-gray-900 mb-3 group-hover:text-purple-600 transition-colors duration-300">
                        <a href="#"><?php echo $titles[$i]; ?></a>
                    </h3>
                    
                    <p class="text-gray-600 mb-4">
                        <?php echo $excerpts[$i]; ?>
                    </p>
                    
                    <div class="flex items-center justify-between">
                        <a href="#" class="inline-flex items-center text-purple-600 hover:text-purple-700 font-medium text-sm group-hover:translate-x-1 transition-all duration-300">
                            Read More
                            <i data-lucide="arrow-right" class="ml-1 h-4 w-4"></i>
                        </a>
                        
                        <div class="flex items-center text-gray-400">
                            <i data-lucide="heart" class="h-4 w-4 mr-1"></i>
                            <span class="text-xs"><?php echo rand(10, 50); ?></span>
                        </div>
                    </div>
                </div>
            </article>
            <?php endfor; ?>
            <?php endif; ?>
        </div>

        <div class="text-center mt-12">
            <a href="<?php echo esc_url(home_url('/blog')); ?>" class="inline-flex items-center bg-gradient-to-r from-purple-600 to-blue-600 hover:from-purple-700 hover:to-blue-700 text-white font-medium px-8 py-3 rounded-full transition-all duration-300 transform hover:scale-105 shadow-lg hover:shadow-xl">
                View All Posts
                <i data-lucide="arrow-right" class="ml-2 h-5 w-5"></i>
            </a>
        </div>
    </div>
</section>
