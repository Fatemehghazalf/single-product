<?php
function hodcode_enqueue_styles() {
    wp_enqueue_style('hodcode-style', get_stylesheet_uri());
    wp_enqueue_script('tailwind', "https://cdn.jsdelivr.net/npm/@tailwindcss/browser@4");
}
add_action('wp_enqueue_scripts', 'hodcode_enqueue_styles');

function mytheme_setup() {
    add_theme_support('post-thumbnails');
    add_theme_support('title-tag');
    add_theme_support('custom-logo');
    register_nav_menus([
        'Header' => 'منوی هدر'
    ]);
    add_image_size('product-thumb', 300, 200, true);
}
add_action('after_setup_theme', 'mytheme_setup');

function register_product_post_type() {
    register_post_type('product', [
        'public' => true,
        'label' => 'محصولات',
        'labels' => [
            'name' => 'محصولات',
            'singular_name' => 'محصول',
            'add_new' => 'افزودن محصول',
            'add_new_item' => 'افزودن محصول جدید',
        ],
        'supports' => ['title', 'editor', 'thumbnail', 'custom-fields'],
        'show_in_rest' => true,
        'menu_icon' => 'dashicons-cart',
        'has_archive' => true,
        'rewrite' => ['slug' => 'products'],
    ]);

    register_taxonomy('product_category', ['product'], [
        'hierarchical' => true,
        'labels' => [
            'name' => 'دسته‌بندی محصولات',
            'singular_name' => 'دسته‌بندی',
        ],
        'rewrite' => ['slug' => 'product-category'],
        'show_in_rest' => true,
        'show_admin_column' => true,
    ]);
}
add_action('init', 'register_product_post_type');

function hodcode_add_custom_field($fieldName, $postType, $title) {
    add_action('add_meta_boxes', function () use ($fieldName, $postType, $title) {
        add_meta_box(
            $fieldName . '_box',
            $title,
            function ($post) use ($fieldName) {
                $value = get_post_meta($post->ID, $fieldName, true);
                wp_nonce_field($fieldName . '_nonce', $fieldName . '_nonce_field');
                echo '<input type="text" style="width:100%" name="' . esc_attr($fieldName) . '" value="' . esc_attr($value) . '">';
            },
            $postType,
            'normal',
            'high'
        );
    });

    add_action('save_post', function ($post_id) use ($fieldName) {
        if (defined('DOING_AUTOSAVE') && DOING_AUTOSAVE) return;
        if (!isset($_POST[$fieldName . '_nonce_field'])) return;
        if (!wp_verify_nonce($_POST[$fieldName . '_nonce_field'], $fieldName . '_nonce')) return;
        if (!current_user_can('edit_post', $post_id)) return;
        
        if (isset($_POST[$fieldName])) {
            update_post_meta($post_id, $fieldName, sanitize_text_field($_POST[$fieldName]));
        } else {
            delete_post_meta($post_id, $fieldName);
        }
    });
}

hodcode_add_custom_field("price", "product", "قیمت نهایی (تومان)");
hodcode_add_custom_field("old_price", "product", "قیمت قبلی (تومان)");
hodcode_add_custom_field("product_features","product","ویژگی های محصول");


function custom_front_page_products($query) {
    if ($query->is_home() && $query->is_main_query() && !is_admin()) {
        $query->set('post_type', 'product');
        $query->set('posts_per_page', 12);
    }
}
add_action('pre_get_posts', 'custom_front_page_products');
?>