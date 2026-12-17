<?php
/**
 * Halaman 404 (Tidak Ditemukan)
 * Berdesain App-Mobile First
 *
 * @package CredibleCompany
 */

get_header(); ?>

<main class="app-main-content">
    <div class="app-header-bar">
        <!-- Tombol kembali gaya App -->
        <a href="javascript:history.back()" class="app-back-btn">
            <svg width="24" height="24" fill="none" stroke="currentColor" viewBox="0 0 24 24" xmlns="http://www.w3.org/2000/svg"><path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M15 19l-7-7 7-7"></path></svg>
        </a>
        <div class="app-page-title" style="font-size: 1.1rem; font-weight: 600; text-align: center; color: var(--text-dark); margin: 0; padding: 0 10px;"><?php esc_html_e( 'Halaman Tidak Ditemukan', 'cc' ); ?></div>
    </div>

    <?php
    $err_emoji   = cc_get( '404_emoji', '🕵️‍♂️' );
    $err_title   = cc_get( '404_title', 'Oops!' );
    $err_message = cc_get( '404_message', __( 'Halaman yang Anda cari mungkin telah dihapus, namanya diubah, atau sementara tidak tersedia.', 'crediblecompany' ) );
    $err_search  = cc_get( '404_show_search', true );
    $err_btn     = cc_get( '404_btn_text', __( 'Kembali ke Beranda', 'crediblecompany' ) );
    ?>
    <div class="app-error-container flex-center-col" style="min-height: 60vh; text-align: center; padding: 2rem;">
        <?php if ( ! empty( $err_emoji ) && '🕵️‍♂️' !== $err_emoji ) : ?>
            <div class="error-illustration" style="font-size: 5rem; margin-bottom: 1rem;">
                <?php echo esc_html( $err_emoji ); ?>
            </div>
        <?php else : ?>
            <div class="error-illustration" style="margin-bottom: 1rem; color: var(--brand-red, #c01314);">
                <svg width="72" height="72" fill="none" stroke="currentColor" viewBox="0 0 24 24" aria-hidden="true"><path stroke-linecap="round" stroke-linejoin="round" stroke-width="1.5" d="M9.172 16.172a4 4 0 015.656 0M9 10h.01M15 10h.01M21 12a9 9 0 11-18 0 9 9 0 0118 0z"/></svg>
            </div>
        <?php endif; ?>
        <h2 class="error-title" style="margin-bottom: 0.5rem; font-size: 1.5rem; color: var(--text-dark);"><?php echo esc_html( $err_title ); ?></h2>
        <p class="error-message" style="color: var(--text-muted); margin-bottom: 2rem;">
            <?php echo esc_html( $err_message ); ?>
        </p>

        <?php if ( $err_search ) : ?>
            <div class="error-search-wrap" style="width: 100%; max-width: 400px; margin-bottom: 2rem;">
                <?php get_search_form(); ?>
            </div>
        <?php endif; ?>

        <a href="<?php echo esc_url( home_url( '/' ) ); ?>" class="btn btn-primary app-btn">
            <?php echo esc_html( $err_btn ); ?>
        </a>
    </div>
</main>

<?php get_footer(); ?>
