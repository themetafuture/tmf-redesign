<?php get_header(); ?>

<?php while (have_posts()) : the_post(); ?>
    <div class="min-h-screen bg-white">
        <!-- Post Header -->
        <section class="py-16 lg:py-24 bg-gradient-to-br from-purple-50 via-white to-blue-50">
            <div class="container mx-auto px-4">
                <div class="max-w-4xl mx-auto">
                    <!-- Post Meta -->
                    <div class="flex items-center justify-center space-x-4 text-sm text-gray-600 mb-6">
                        <span class="flex items-center">
                            <i data-lucide="calendar" class="h-4 w-4 mr-1"></i>
                            <?php echo get_the_date('F j, Y'); ?>
                        </span>
                        <span>•</span>
                        <span class="flex items-center">
                            <i data-lucide="user" class="h-4 w-4 mr-1"></i>
                            <?php the_author(); ?>
                        </span>
                        <span>•</span>
                        <span class="flex items-center">
                            <i data-lucide="clock" class="h-4 w-4 mr-1"></i>
                            <?php echo estimated_reading_time(get_the_content()); ?> min read
                        </span>
                    </div>

                    <h1 class="text-4xl lg:text-5xl font-bold text-gray-900 mb-6 text-center">
                        <?php the_title(); ?>
                    </h1>
                    
                    <?php if (has_excerpt()) : ?>
                        <p class="text-xl text-gray-600 leading-relaxed text-center max-w-3xl mx-auto">
                            <?php the_excerpt(); ?>
                        </p>
                    <?php endif; ?>

                    <!-- Categories -->
                    <?php if (has_category()) : ?>
                        <div class="flex justify-center mt-6">
                            <div class="flex flex-wrap gap-2">
                                <?php 
                                $categories = get_the_category();
                                foreach ($categories as $category) :
                                ?>
                                    <span class="px-3 py-1 bg-purple-100 text-purple-600 text-sm font-medium rounded-full">
                                        <?php echo esc_html($category->name); ?>
                                    </span>
                                <?php endforeach; ?>
                            </div>
                        </div>
                    <?php endif; ?>
                </div>
            </div>
        </section>

        <!-- Featured Image -->
        <?php if (has_post_thumbnail()) : ?>
            <section class="py-8">
                <div class="container mx-auto px-4">
                    <div class="max-w-4xl mx-auto">
                        <div class="rounded-2xl overflow-hidden shadow-2xl">
                            <?php the_post_thumbnail('full', array('class' => 'w-full h-auto')); ?>
                        </div>
                    </div>
                </div>
            </section>
        <?php endif; ?>

        <!-- Post Content -->
        <section class="py-16">
            <div class="container mx-auto px-4">
                <div class="max-w-4xl mx-auto">
                    <div class="prose prose-lg max-w-none">
                        <?php the_content(); ?>
                    </div>

                    <!-- Tags -->
                    <?php if (has_tag()) : ?>
                        <div class="mt-12 pt-8 border-t border-gray-200">
                            <h3 class="text-lg font-semibold text-gray-900 mb-4">Tags</h3>
                            <div class="flex flex-wrap gap-2">
                                <?php 
                                $tags = get_the_tags();
                                foreach ($tags as $tag) :
                                ?>
                                    <a href="<?php echo get_tag_link($tag->term_id); ?>" class="px-3 py-1 bg-gray-100 hover:bg-purple-100 text-gray-700 hover:text-purple-600 text-sm rounded-full transition-colors duration-300">
                                        #<?php echo esc_html($tag->name); ?>
                                    </a>
                                <?php endforeach; ?>
                            </div>
                        </div>
                    <?php endif; ?>

                    <!-- Post Navigation -->
                    <div class="mt-12 pt-8 border-t border-gray-200">
                        <div class="grid md:grid-cols-2 gap-8">
                            <?php 
                            $prev_post = get_previous_post();
                            if ($prev_post) :
                            ?>
                                <a href="<?php echo get_permalink($prev_post->ID); ?>" class="group flex items-center p-6 bg-gradient-to-r from-gray-50 to-white hover:from-purple-50 hover:to-blue-50 rounded-xl border border-gray-200 hover:border-purple-200 transition-all duration-300">
                                    <i data-lucide="arrow-left" class="h-6 w-6 text-purple-600 mr-4 group-hover:-translate-x-1 transition-transform duration-300"></i>
                                    <div>
                                        <div class="text-sm text-gray-500 mb-1">Previous Post</div>
                                        <div class="font-semibold text-gray-900 group-hover:text-purple-600 transition-colors duration-300">
                                            <?php echo get_the_title($prev_post->ID); ?>
                                        </div>
                                    </div>
                                </a>
                            <?php endif; ?>

                            <?php 
                            $next_post = get_next_post();
                            if ($next_post) :
                            ?>
                                <a href="<?php echo get_permalink($next_post->ID); ?>" class="group flex items-center justify-end p-6 bg-gradient-to-r from-white to-gray-50 hover:from-blue-50 hover:to-purple-50 rounded-xl border border-gray-200 hover:border-purple-200 transition-all duration-300">
                                    <div class="text-right">
                                        <div class="text-sm text-gray-500 mb-1">Next Post</div>
                                        <div class="font-semibold text-gray-900 group-hover:text-purple-600 transition-colors duration-300">
                                            <?php echo get_the_title($next_post->ID); ?>
                                        </div>
                                    </div>
                                    <i data-lucide="arrow-right" class="h-6 w-6 text-purple-600 ml-4 group-hover:translate-x-1 transition-transform duration-300"></i>
                                </a>
                            <?php endif; ?>
                        </div>
                    </div>

                    <!-- Related Posts -->
                    <?php
                    $related_posts = new WP_Query(array(
                        'post_type' => 'post',
                        'posts_per_page' => 3,
                        'post__not_in' => array(get_the_ID()),
                        'category__in' => wp_get_post_categories(get_the_ID()),
                        'orderby' => 'rand'
                    ));

                    if ($related_posts->have_posts()) :
                    ?>
                        <div class="mt-16 pt-8 border-t border-gray-200">
                            <h3 class="text-2xl font-bold text-gray-900 mb-8 text-center">Related Articles</h3>
                            <div class="grid md:grid-cols-3 gap-8">
                                <?php while ($related_posts->have_posts()) : $related_posts->the_post(); ?>
                                    <article class="group bg-white rounded-xl shadow-md hover:shadow-xl transition-all duration-300 transform hover:-translate-y-1 overflow-hidden">
                                        <?php if (has_post_thumbnail()) : ?>
                                            <div class="relative overflow-hidden h-48">
                                                <?php the_post_thumbnail('medium_large', array('class' => 'w-full h-full object-cover group-hover:scale-105 transition-transform duration-300')); ?>
                                            </div>
                                        <?php endif; ?>
                                        
                                        <div class="p-6">
                                            <h4 class="text-lg font-bold text-gray-900 mb-3 group-hover:text-purple-600 transition-colors duration-300 line-clamp-2">
                                                <a href="<?php the_permalink(); ?>"><?php the_title(); ?></a>
                                            </h4>
                                            
                                            <p class="text-gray-600 mb-4 line-clamp-2">
                                                <?php echo wp_trim_words(get_the_excerpt(), 15, '...'); ?>
                                            </p>
                                            
                                            <a href="<?php the_permalink(); ?>" class="inline-flex items-center text-purple-600 hover:text-purple-700 font-medium text-sm">
                                                Read More
                                                <i data-lucide="arrow-right" class="ml-1 h-4 w-4"></i>
                                            </a>
                                        </div>
                                    </article>
                                <?php endwhile; ?>
                            </div>
                        </div>
                    <?php 
                        wp_reset_postdata();
                    endif; 
                    ?>
                </div>
            </div>
        </section>
    </div>
<?php endwhile; ?>

<?php get_footer(); ?>
