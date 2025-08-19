<!DOCTYPE html>
<html <?php language_attributes(); ?> dir="rtl">
<head>
    <meta charset="<?php bloginfo('charset'); ?>">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <?php wp_head(); ?>
</head>
<body <?php body_class(); ?>>
<?php wp_body_open(); ?>

<header class="bg-white">
    <div class="max-w-7xl mx-auto px-4 py-1">
        <div class="flex justify-between items-center">
            <div class="flex items-center gap-10">
                <?php if (has_custom_logo()) : ?>
                    <div class="custom-logo w-16">
                        <?php the_custom_logo(); ?>
                    </div>
                <?php else : ?>
                    <div class="text-2xl font-bold text-gray-800">
                        <a href="<?php echo home_url(); ?>"><?php bloginfo('name'); ?></a>
                    </div>
                <?php endif; ?>
                
                <nav class="hidden md:flex items-center gap-8 text-gray-700">
                    <?php
                    $menu_name = 'Header';
                    $locations = get_nav_menu_locations();
                    
                    if (isset($locations[$menu_name])) {
                        $menu = wp_get_nav_menu_object($locations[$menu_name]);
                        $menu_items = wp_get_nav_menu_items($menu->term_id);
                        
                        if ($menu_items) {
                            foreach ($menu_items as $item) {
                                if (in_array($item->title, ['خانه', 'محصولات'])) {
                                    echo '<a href="' . $item->url . '" class="hover:text-blue-600">' . $item->title . '</a>';
                                }
                            }
                        }
                    }
                    ?>
                </nav>
            </div>
            
            <div class="flex items-center gap-6">
                <?php
                if (isset($locations[$menu_name])) {
                    $menu = wp_get_nav_menu_object($locations[$menu_name]);
                    $menu_items = wp_get_nav_menu_items($menu->term_id);
                    
                    if ($menu_items) {
                        foreach ($menu_items as $item) {
                            if ($item->title === 'ارتباط با ما') {
                                echo '<a href="' . $item->url . '" class="text-gray-700 hover:text-blue-600">' . $item->title . '</a>';
                            }
                        }
                    }
                }
                ?>
                
                <a href="#" class="text-gray-700 hover:text-blue-600">
                    <svg xmlns="http://www.w3.org/2000/svg" class="h-6 w-6" fill="none" viewBox="0 0 24 24" stroke="currentColor">
                        <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M3 3h2l.4 2M7 13h10l4-8H5.4M7 13L5.4 5M7 13l-2.293 2.293c-.63.63-.184 1.707.707 1.707H17m0 0a2 2 0 100 4 2 2 0 000-4zm-8 2a2 2 0 11-4 0 2 2 0 014 0z" />
                    </svg>
                </a>
            </div>
        </div>
    </div>
</header>

<div class="bg-gray-50 border-t border-b border-gray-200">
    <div class="max-w-7xl mx-auto px-6 py-8">

        <h1 class="text-3xl font-bold text-gray-800 mb-8 text-center"> </h1>
        
        <!-- فیلترهای دسته‌بندی -->
        <div class="flex flex-wrap justify-سفشقف gap-4">
            <?php
            $all_products_link = get_post_type_archive_link('product');
            ?>
            <a href="<?php echo $all_products_link; ?>" class="category-link bg-white border border-gray-300 text-gray-700 px-6 py-3 rounded-full text-sm font-medium hover:bg-blue-100">
                همه محصولات
            </a>

            <?php
            $terms = get_terms([
                'taxonomy' => 'product_category',
                'hide_empty' => true,
                'orderby' => 'name',
                'order' => 'ASC'
            ]);
            
            if ($terms && !is_wp_error($terms)) {
                foreach ($terms as $term) {
                    echo '<a href="' . get_term_link($term) . '" class="category-link bg-white border border-gray-300 text-gray-700 px-6 py-3 rounded-full text-sm font-medium hover:bg-gray-100">' . $term->name . '</a>';
                }
            }
            ?>
        </div>
    </div>
</div>

<main class="site-main bg-white py-8">

<!-- جاوااسکریپت فعال کردن لینک بر اساس URL -->
<script>
document.addEventListener('DOMContentLoaded', function() {
    const links = document.querySelectorAll('.category-link');
    const currentURL = window.location.href;

    links.forEach(link => {
        if (link.href === currentURL) {
            link.classList.add('bg-blue-500', 'text-white');
            link.classList.remove('bg-white', 'text-gray-700');
        } else {
            link.classList.remove('bg-blue-500', 'text-white');
            link.classList.add('bg-white', 'text-gray-700');
        }
    });
});
</script>
