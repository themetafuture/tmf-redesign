<?php get_header(); ?>

<?php while (have_posts()) : the_post(); ?>
    <div class="min-h-screen bg-white">
        <!-- Page Header -->
        <section class="py-16 lg:py-24 bg-gradient-to-br from-purple-50 via-white to-blue-50">
            <div class="container mx-auto px-4">
                <div class="max-w-4xl mx-auto text-center">
                    <h1 class="text-4xl lg:text-5xl font-bold text-gray-900 mb-6">
                        <?php the_title(); ?>
                    </h1>
                    
                    <?php if (has_excerpt()) : ?>
                        <p class="text-xl text-gray-600 leading-relaxed">
                            <?php the_excerpt(); ?>
                        </p>
                    <?php endif; ?>
                </div>
            </div>
        </section>

        <!-- Page Content -->
        <section class="py-16">
            <div class="container mx-auto px-4">
                <div class="max-w-4xl mx-auto">
                    <div class="prose prose-lg max-w-none">
                        <?php the_content(); ?>
                    </div>
                </div>
            </div>
        </section>
    </div>
<?php endwhile; ?>

<?php get_footer(); ?>
