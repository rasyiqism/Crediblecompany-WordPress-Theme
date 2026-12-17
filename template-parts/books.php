<?php
/**
 * Template Part: Buku Terbitan Section.
 *
 * @package CredibleCompany
 */

// Keluar jika seksi dinonaktifkan di Customizer
if ( ! cc_get( 'books_enable', true ) ) {
    return;
}

// Ambil produk asli dari OwwCommerce
if ( ! class_exists( '\OwwCommerce\Repositories\ProductRepository' ) ) {
    return; // Don't render the section if OwwCommerce is not active
}
$books_limit  = intval( cc_get( 'books_limit', 5 ) );
$product_repo = new \OwwCommerce\Repositories\ProductRepository();
$books        = $product_repo->get_all( $books_limit, 0, ['orderby' => 'newest'] );
?>

<section class="books section-divider-top section-divider-bottom" id="books">
    <div class="container text-center">
        <h2><?php echo esc_html( cc_get( 'books_title', 'Buku Terbitan KBM' ) ); ?></h2>
        <?php $scroll_class = cc_get( 'mobile_scroll_books', true ) ? 'has-horizontal-scroll' : ''; ?>
        <div class="books-grid <?php echo esc_attr( $scroll_class ); ?>">
            <?php foreach ( $books as $book ) : ?>
                <a href="<?php echo esc_url( \OwwCommerce\Frontend\Router::get_product_link( $book->slug ) ); ?>" class="book-item">
                    <?php if ( $book->image_url ) : ?>
                        <img src="<?php echo esc_url( $book->image_url ); ?>" alt="<?php echo esc_attr( $book->title ); ?>">
                    <?php else : ?>
                        <div class="book-placeholder"><?php echo esc_html( $book->title ); ?></div>
                    <?php endif; ?>
                </a>
            <?php endforeach; ?>
        </div>
        <?php if ( cc_get( 'books_btn_enable', true ) ) :
            $custom_shop_url = trim( (string) cc_get( 'books_btn_url', '' ) );
            $shop_page_id    = get_option( 'owwc_page_shop_id' );
            $shop_url        = ! empty( $custom_shop_url ) ? $custom_shop_url : ( $shop_page_id ? get_permalink( $shop_page_id ) : home_url( '/shop/' ) );
        ?>
        <a href="<?php echo esc_url( $shop_url ); ?>" class="btn btn-outline"><?php echo esc_html( cc_get( 'books_btn_text', 'Lihat Lainnya' ) ); ?></a>
        <?php endif; ?>
    </div>
</section>
