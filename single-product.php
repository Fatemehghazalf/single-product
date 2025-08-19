<?php get_header(); ?>

<div class="max-w-2xl mx-auto px-4 py-8">
    <?php while (have_posts()) : the_post(); ?>
    <article class="bg-white rounded-lg shadow p-6 text-right">
        
        <div class="mb-6 flex justify-center">
            <?php if (has_post_thumbnail()) : ?>
                <img src="<?php the_post_thumbnail_url('large'); ?>" 
                     alt="<?php the_title(); ?>" 
                     class="w-full h-auto rounded-lg shadow-md">
            <?php else : ?>
                <div class="w-full h-64 bg-gray-200 flex items-center justify-center rounded-lg">
                    <span class="text-gray-400">بدون تصویر</span>
                </div>
            <?php endif; ?>
        </div>

        <h1 class="text-xl font-bold mb-4 text-gray-800"><?php the_title(); ?></h1>

        <?php 
        $price = get_post_meta(get_the_ID(), 'price', true);
        $old_price = get_post_meta(get_the_ID(), 'old_price', true);
        $discount_percent = 0;

        if ($old_price && $price && $old_price > $price) {
            $discount_percent = round((($old_price - $price) / $old_price) * 100);
        }
        ?>

        <div class="price mb-6">
            <?php if ($old_price) : ?>
                <div class="text-gray-400 line-through text-sm mb-1">
                    <?php echo number_format($old_price); ?> تومان
                </div>
            <?php endif; ?>

            <div class="flex items-center gap-3">
                <span class="text-2xl font-bold text-gray-800">
                    <?php echo number_format($price); ?> تومان
                </span>

                <?php if ($discount_percent > 0) : ?>
                    <span class="bg-red-500 text-white text-xs font-semibold px-2 py-1 rounded">
                        <?php echo $discount_percent; ?>٪
                    </span>
                <?php endif; ?>
            </div>
        </div>

        <div class="product-description mb-6">
            <h3 class="font-semibold mb-2">توضیحات محصول</h3>
            <div class="text-gray-700 text-sm leading-relaxed">
                <?php the_content(); ?>
            </div>
        </div>



   <?php 
$features = get_post_meta(get_the_ID(), 'product_features', true);
if (!empty($features)) :
    $features_array = explode('||', $features);
?>
   <div class="mt-6 mb-6">
        <h3 class="font-semibold mb-2">ویژگی‌ها</h3>
        <ul class="text-sm text-gray-700 space-y-1">
            <?php foreach ($features_array as $feature) : ?>
                <li><?php echo esc_html(trim($feature)); ?></li>
            <?php endforeach; ?>
        </ul>
        <br>
<?php endif; ?>


        <div class="mb-6">
            <button class="w-full bg-blue-500 text-white py-3 rounded-lg shadow hover:bg-blue-600">
                افزودن به سبد خرید
            </button>
        </div>

        <div class="mt-8 flex justify-center space-x-4 space-x-reverse">
            <a href="#" class="text-gray-500 hover:text-gray-700"><i class="fab fa-facebook"></i></a>
            <a href="#" class="text-gray-500 hover:text-gray-700"><i class="fab fa-twitter"></i></a>
            <a href="#" class="text-gray-500 hover:text-gray-700"><i class="fab fa-linkedin"></i></a>
        </div>

    </article>
    <?php endwhile; ?>
</div>

<?php get_footer(); ?>
