<?php get_header(); ?>

<div class="max-w-7xl mx-auto px-6">
    <div class="grid grid-cols-1 md:grid-cols-2 lg:grid-cols-3 gap-8">
        <?php
        if (have_posts()) {
            while (have_posts()) {
                the_post();
                
                $price = get_post_meta(get_the_ID(), 'price', true);
                $old_price = get_post_meta(get_the_ID(), 'old_price', true);
                
                $discount_percent = 0;
                if ($old_price && $price && $old_price > $price) {
                    $discount_percent = round((($old_price - $price) / $old_price) * 100);
                }
                
                $terms = get_the_terms(get_the_ID(), 'product_category');
                $category_name = $terms && !is_wp_error($terms) ? $terms[0]->name : 'دسته‌بندی نشده';
        ?>
        
        <div class="bg-white rounded-2xl shadow-lg border border-gray-200 overflow-hidden hover:shadow-xl transition-all duration-300">
            <div class="h-80 bg-white flex items-center justify-center p-6">
                <?php if (has_post_thumbnail()) : ?>
                    <?php the_post_thumbnail('large', ['class' => 'w-full h-72 object-contain']); ?>
                <?php else : ?>
                    <div class="text-gray-400">بدون تصویر</div>
                <?php endif; ?>
            </div>
            
            <div class="p-6 border-t border-gray-100">
                <h3 class="font-bold text-gray-800 mb-2 text-lg line-clamp-2 leading-tight"><?php the_title(); ?></h3>
                <p class="text-sm text-gray-500 mb-4"><?php echo $category_name; ?></p>
                
                <div class="flex items-center justify-between mb-6">
                    <div class="flex flex-col gap-1">
                        <?php if ($old_price) : ?>
                            <div class="text-sm text-gray-400 line-through"><?php echo number_format($old_price); ?> تومان</div>
                        <?php endif; ?>
                        <div class="text-xl font-bold text-green-600"><?php echo number_format($price); ?> تومان</div>
                    </div>
                    
                    <?php if ($discount_percent > 0) : ?>
                    <span class="bg-red-500 text-white text-xs font-bold px-3 py-1 rounded">%<?php echo $discount_percent; ?></span>
                    <?php endif; ?>
                </div>
                
                <div class="flex gap-3">
                    <button class="flex-1 bg-blue-500 text-white py-3 rounded-lg text-sm font-medium hover:bg-blue-600 transition-colors">
                        افزودن به سبد
                    </button>
                    <a href="<?php the_permalink(); ?>" class="flex-1 bg-gray-100 text-gray-700 py-3 rounded-lg text-sm font-medium text-center hover:bg-gray-200 transition-colors block">
                        جزئیات
                    </a>
                </div>
            </div>
        </div>
        
        <?php
            }
        } else {
            echo '<p class="col-span-full text-center py-16 text-gray-500 text-lg">هیچ محصولی یافت نشد.</p>';
        }
        ?>
    </div>
    
    <div class="mt-12 flex justify-center">
        <?php the_posts_pagination([
            'mid_size' => 2,
            'prev_text' => 'قبلی',
            'next_text' => 'بعدی',
        ]); ?>
    </div>
</div>

<?php get_footer(); ?>