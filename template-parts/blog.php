<?php
/**
 * Template Part: Blog Section.
 * Mengambil 4 post terbaru secara dinamis dari WordPress.
 *
 * @package CredibleCompany
 */

$blog_limit = max( 1, min( 12, intval( cc_get( 'blog_limit', 4 ) ) ) );
$blog_title = cc_get( 'blog_section_title', cc_get( 'blog_title', 'Blog & Berita' ) );

$blog_query = new WP_Query( array(
    'posts_per_page' => $blog_limit,
    'post_status'    => 'publish',
    'orderby'        => 'date',
    'order'          => 'DESC',
) );
?>

<section class="blog-section section-divider-top section-divider-bottom" id="blog" style="background-color: var(--brand-light);">
    <div class="container">
        <h2 class="text-center" style="margin-bottom: 3rem;"><?php echo esc_html( $blog_title ); ?></h2>

        <?php if ( $blog_query->have_posts() ) : ?>
            <?php $scroll_class = cc_get( 'mobile_scroll_blog', true ) ? 'has-horizontal-scroll' : ''; ?>
            <div class="blog-grid grid grid-4 <?php echo esc_attr( $scroll_class ); ?>">
                <?php while ( $blog_query->have_posts() ) : $blog_query->the_post(); 
                    get_template_part( 'template-parts/card-post', null, array( 'style' => 'grid' ) );
                endwhile; ?>
            </div>
            <?php if ( cc_get( 'blog_btn_enable', false ) ) :
                $posts_page_id = get_option( 'page_for_posts' );
                $blog_url      = $posts_page_id ? get_permalink( $posts_page_id ) : home_url( '/blog/' );
            ?>
                <div class="text-center" style="margin-top: 2rem;">
                    <a href="<?php echo esc_url( $blog_url ); ?>" class="btn btn-outline">
                        <?php echo esc_html( cc_get( 'blog_btn_text', 'Lihat Semua Artikel' ) ); ?>
                    </a>
                </div>
            <?php endif; ?>
        <?php else : ?>
            <p class="text-center">Belum ada artikel blog.</p>
        <?php endif; ?>

        <?php wp_reset_postdata(); ?>
    </div>
</section>
