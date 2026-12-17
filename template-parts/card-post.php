<?php
/**
 * Template Part: Card Post (Blog/Berita)
 * Mendukung gaya 'grid', 'app', dan 'featured'.
 *
 * @package CredibleCompany
 */

$style = isset( $args['style'] ) ? $args['style'] : 'grid';
$categories = get_the_category();
$cat_name = ! empty( $categories ) ? esc_html( $categories[0]->name ) : 'Berita';
?>

<?php if ( 'featured' === $style ) : ?>
    <a href="<?php the_permalink(); ?>" class="featured-post-card">
        <div class="featured-img-wrap">
            <?php if ( has_post_thumbnail() ) : ?>
                <?php the_post_thumbnail( 'large', array( 'alt' => get_the_title() ) ); ?>
            <?php else : ?>
                <img src="<?php echo cc_placeholder_svg( 800, 600, '6366f1', 'ffffff', 'Featured Article' ); ?>" alt="<?php the_title_attribute(); ?>">
            <?php endif; ?>
        </div>
        <div class="featured-content">
            <div class="card-meta" style="margin-bottom: 12px;">
                <span class="meta-date" style="font-weight: 600;"><?php echo esc_html( get_the_date('d M Y') ); ?></span>
                <span class="meta-separator">•</span>
                <span class="meta-author" style="font-weight: 600;"><?php echo esc_html( get_the_author() ); ?></span>
                <span class="meta-separator">•</span>
                <span class="meta-category" style="color: #3b82f6; font-weight: 700; text-transform: capitalize;"><?php echo $cat_name; ?></span>
            </div>
            <h2 class="feat-title"><?php the_title(); ?></h2>
            <p class="feat-excerpt"><?php echo wp_trim_words( get_the_excerpt(), 25, '...' ); ?></p>
        </div>
    </a>

<?php elseif ( 'grid' === $style ) : ?>
    <a href="<?php the_permalink(); ?>" class="blog-card">
        <div class="blog-card-img">
            <?php if ( has_post_thumbnail() ) : ?>
                <?php the_post_thumbnail( 'medium', array( 'alt' => get_the_title() ) ); ?>
            <?php else : ?>
                <img src="<?php echo cc_placeholder_svg( 600, 400, 'eaeced', '9ca3af', 'No Image' ); ?>" alt="<?php the_title_attribute(); ?>">
            <?php endif; ?>
            
            <span class="blog-category-label"><?php echo $cat_name; ?></span>
        </div>

        <div class="blog-card-body">
            <h3><?php the_title(); ?></h3>
            <div class="card-meta" style="margin-top: 10px;">
                <span class="meta-date"><?php echo esc_html( get_the_date('d M Y') ); ?></span>
                <span class="meta-separator">•</span>
                <span class="meta-author"><?php echo esc_html( get_the_author() ); ?></span>
            </div>
        </div>
    </a>

<?php else : // app style (default grid) ?>
    <article class="app-post-card">
        <a href="<?php echo esc_url( get_permalink() ); ?>" class="card-link-overlay"></a>
        <div class="card-image-wrap">
            <?php if ( has_post_thumbnail() ) : ?>
                <?php the_post_thumbnail( 'medium', [ 'class' => 'card-img', 'alt' => get_the_title() ] ); ?>
            <?php else : ?>
                <div class="card-img-placeholder" title="<?php the_title_attribute(); ?>">
                    <svg width="36" height="36" fill="none" stroke="currentColor" viewBox="0 0 24 24" aria-hidden="true"><path stroke-linecap="round" stroke-linejoin="round" stroke-width="1.5" d="M19 20H5a2 2 0 01-2-2V6a2 2 0 012-2h10a2 2 0 012 2v1m2 13a2 2 0 01-2-2V7m2 13a2 2 0 002-2V9a2 2 0 00-2-2h-2m-4-3H9M7 16h6M7 8h6v4H7V8z"/></svg>
                </div>
            <?php endif; ?>
            
            <div class="card-badge">
                <?php echo $cat_name; ?>
            </div>
        </div>
        
        <div class="card-content">
            <h2 class="card-title"><?php the_title(); ?></h2>
            <div class="card-meta">
                <span class="meta-date"><?php echo esc_html( get_the_date('d M Y') ); ?></span>
                <span class="meta-separator">•</span>
                <span class="meta-author"><?php echo esc_html( get_the_author() ); ?></span>
                <span class="meta-separator">•</span>
                <span class="meta-category"><?php echo $cat_name; ?></span>
            </div>
            <p class="card-excerpt"><?php echo wp_trim_words( get_the_excerpt(), 15, '…' ); ?></p>
        </div>
    </article>
<?php endif; ?>
