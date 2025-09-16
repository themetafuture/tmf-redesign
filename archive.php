<?php get_header(); ?>

<div class="min-h-screen bg-white">
    <!-- Archive Header -->
    <section class="py-16 lg:py-24 bg-gradient-to-br from-purple-50 via-white to-blue-50">
        <div class="container mx-auto px-4">
            <div class="max-w-4xl mx-auto text-center">
                <h1 class="text-4xl lg:text-5xl font-bold text-gray-900 mb-6">
                    <?php
                    if (is_category()) {
                        echo 'Category: ' . single_cat_title('', false);
                    } elseif (is_tag()) {
                        echo 'Tag: ' . single_tag_title('', false);
                    } elseif (is_author()) {
                        echo 'Author: ' . get_the_author();
                    } elseif (is_date()) {
                        echo 'Archive: ' . get_the_date('F Y');
                    } else {
                        echo 'Blog Archive';
                    }
                    ?>
                </h1>
                
                <?php if (is_category() && category_description()) : ?>
                    <p class="text-xl text-gray-600 leading-relaxed">
                        <?php echo category_description(); ?>
                    </p>
                <?php elseif (is_tag() && tag_description()) : ?>
                    <p class="text-xl text-gray-600 leading-relaxed">
                        <?php echo tag_description(); ?>
                    </p>
                <?php else : ?>
                    <p class="text-xl text-gray-600 leading-relaxed">
                        Discover our latest insights, tips, and industry updates
                    </p>
                <?php endif; ?>
            </div>
        </div>
    </section>

    <!-- Posts Grid -->
    <section class="py-16">
        <div class="container mx-auto px-4">
            <?php if (have_posts()) : ?>
                <div class="grid md:grid-cols-2 lg:grid-cols-3 gap-8 mb-12">
                    <?php while (have_posts()) : the_post(); ?>
                        <article class="group bg-white rounded-xl shadow-md hover:shadow-xl transition-all duration-300 transform hover:-translate-y-1 overflow-hidden">
                            <?php if (has_post_thumbnail()) : ?>
                                <div class="relative overflow-hidden h-48">
                                    <a href="<?php the_permalink(); ?>">
                                        <?php the_post_thumbnail('medium_large', array('class' => 'w-full h-full object-cover group-hover:scale-105 transition-transform duration-300')); ?>
                                    </a>
                                    <div class="absolute top-4 left-4">
                                        <?php 
                                        $categories = get_the_category();
                                        if (!empty($categories)) :
                                        ?>
                                            <span class="px-3 py-1 bg-white/90 backdrop-blur-sm text-purple-600 text-xs font-medium rounded-full">
                                                <?php echo esc_html($categories[0]->name); ?>
                                            </span>
                                        <?php endif; ?>
                                    </div>
                                </div>
                            <?php else : ?>
                                <div class="h-48 bg-gradient-to-br from-purple-100 to-blue-100 flex items-center justify-center">
                                    <i data-lucide="image" class="h-12 w-12 text-gray-400"></i>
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
                                        <i data-lucide="user" class="h-4 w-4 mr-1"></i>
                                        <span class="text-xs"><?php the_author(); ?></span>
                                    </div>
                                </div>
                            </div>
                        </article>
                    <?php endwhile; ?>
                </div>

                <!-- Pagination -->
                <div class="flex justify-center">
                    <?php
                    echo paginate_links(array(
                        'prev_text' => '<i data-lucide="chevron-left" class="h-5 w-5"></i>',
                        'next_text' => '<i data-lucide="chevron-right" class="h-5 w-5"></i>',
                        'class' => 'pagination'
                    ));
                    ?>
                </div>

            <?php else : ?>
                <!-- No Posts Found -->
                <div class="text-center py-16">
                    <div class="max-w-md mx-auto">
                        <div class="w-24 h-24 bg-gray-100 rounded-full flex items-center justify-center mx-auto mb-6">
                            <i data-lucide="search" class="h-12 w-12 text-gray-400"></i>
                        </div>
                        <h3 class="text-2xl font-bold text-gray-900 mb-4">No Posts Found</h3>
                        <p class="text-gray-600 mb-8">
                            Sorry, we couldn't find any posts matching your criteria. Try browsing our other content or search for something else.
                        </p>
                        <a href="<?php echo esc_url(home_url('/')); ?>" class="inline-flex items-center bg-gradient-to-r from-purple-600 to-blue-600 hover:from-purple-700 hover:to-blue-700 text-white font-medium px-6 py-3 rounded-lg transition-all duration-300 transform hover:scale-105">
                            <i data-lucide="home" class="mr-2 h-5 w-5"></i>
                            Back to Home
                        </a>
                    </div>
                </div>
            <?php endif; ?>
        </div>
    </section>
</div>

<style>
.pagination {
    display: flex;
    align-items: center;
    justify-content: center;
    gap: 0.5rem;
}

.pagination a,
.pagination span {
    display: flex;
    align-items: center;
    justify-content: center;
    min-width: 2.5rem;
    height: 2.5rem;
    padding: 0.5rem;
    border: 1px solid #e5e7eb;
    border-radius: 0.5rem;
    font-weight: 500;
    transition: all 0.3s ease;
}

.pagination a {
    color: #6b7280;
    background: white;
}

.pagination a:hover {
    background: linear-gradient(to right, #7c3aed, #3b82f6);
    color: white;
    border-color: #7c3aed;
    transform: scale(1.05);
}

.pagination .current {
    background: linear-gradient(to right, #7c3aed, #3b82f6);
    color: white;
    border-color: #7c3aed;
}

.line-clamp-2 {
    display: -webkit-box;
    -webkit-line-clamp: 2;
    -webkit-box-orient: vertical;
    overflow: hidden;
}
</style>

<?php get_footer(); ?>
