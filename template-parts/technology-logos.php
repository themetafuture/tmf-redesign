<!-- Technology Logos Section -->
<section class="py-16 bg-gray-50 border-y">
    <div class="container mx-auto px-4">
        <div class="relative overflow-hidden">
            <div class="flex space-x-12 animate-scroll-slow" style="animation: scroll-horizontal 60s linear infinite; width: max-content;">
                <!-- Technology logos would be populated via WordPress admin -->
                <?php
                $technologies = array(
                    'React', 'Next.js', 'TypeScript', 'Node.js', 'Python', 'WordPress',
                    'Shopify', 'Google Ads', 'Facebook', 'Instagram', 'LinkedIn', 'TikTok',
                    'Mailchimp', 'HubSpot', 'Salesforce', 'AWS'
                );

                $tech_logos = array(
                    array('name' => 'Photoshop', 'file' => 'photoshop.png'),
                    array('name' => 'Figma', 'file' => 'figma.png'),
                    array('name' => 'Sketch', 'file' => 'sketch.png'),
                    array('name' => 'JavaScript', 'file' => 'javascript.png'),
                    array('name' => 'InDesign', 'file' => 'indesign.png'),
                    array('name' => 'After Effects', 'file' => 'after-effects.png'),
                    array('name' => 'Illustrator', 'file' => 'illustrator.png'),
                    array('name' => 'Jquery', 'file' => 'jquery.png'),
                );
                
                // Display twice for seamless scrolling
                for ($i = 0; $i < 2; $i++) {
                    foreach ($tech_logos as $logo) {
                        $image_path = get_template_directory_uri() . '/assets/images/' . $logo['file'];
                        echo '<div class="flex items-center justify-center p-4 w-32 h-20 bg-white rounded-lg shadow-sm hover:shadow-md transition-shadow duration-300 group">';
                        echo '<img src="' . $image_path . '" alt="' . $logo['name'] . '" class="max-w-20 object-contain w-auto">';
                        echo '</div>';
                    }
                }
                ?>
            </div>
            <!-- Gradient overlays -->
            <div class="absolute left-0 top-0 w-20 h-full bg-gradient-to-r from-gray-50 to-transparent pointer-events-none"></div>
            <div class="absolute right-0 top-0 w-20 h-full bg-gradient-to-l from-gray-50 to-transparent pointer-events-none"></div>
        </div>
    </div>
</section>