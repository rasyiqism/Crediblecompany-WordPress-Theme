<?php
/**
 * Bagian Template: Section Hero - Varian 3 (Gaya Split Grid & Editorial Figma)
 * Desain asimetris dengan mosaic grid foto 4x4 di kiri, judul besar DESIGN CULTURE di kanan,
 * dan layout detail dua kolom di bawahnya.
 *
 * @package CredibleCompany
 */

// Mengambil variabel teks dengan fallback default penerbitan
$title_line_1    = cc_get( 'hero_v3_title_line_1', 'PENERBIT' );
$title_line_2    = cc_get( 'hero_v3_title_line_2', 'KBM' );
$hero_title      = cc_get( 'hero_title', 'Penerbit Buku Profesional' );
$hero_desc       = cc_get( 'hero_desc', 'Penerbit Buku KBM Indonesia mempersembahkan lebih dari 5.000 judul buku. Yuk, wujudkan mimpimu menjadi penulis — jadikan naskahmu memiliki ISBN.' );
$hero_image      = cc_img( 'hero_v3_image', get_template_directory_uri() . '/assets/images/hero_v3_model.png' );

// Tombol CTA V3
$btn1_enable     = cc_get( 'hero_v3_btn1_enable', true );
$btn1_text       = cc_get( 'hero_v3_btn1_text', 'Tentang Kami' );
$btn1_url        = cc_get( 'hero_v3_btn1_url', '#about' );

$btn2_enable     = cc_get( 'hero_v3_btn2_enable', true );
$btn2_text       = cc_get( 'hero_v3_btn2_text', 'LIHAT PAKET' );
$btn2_url        = cc_get( 'hero_v3_btn2_url', '#daftar-paket' );
?>

<section class="hero-section hero-v3-section" id="hero">
    <div class="container hero-v3-container">
        
        <!-- Sisi Kiri: Mosaic Grid Foto -->
        <div class="hero-v3-left-side">
            <div class="hero-v3-mosaic-container">
                <!-- Foto Model Utama di belakang grid -->
                <img src="<?php echo esc_url( $hero_image ); ?>" alt="<?php echo esc_attr( $hero_title ); ?>" class="hero-v3-mosaic-bg" width="560" height="560" fetchpriority="high" decoding="async">
                
                <!-- Overlay Grid 4x4 dengan pembatas putih -->
                <div class="hero-v3-mosaic-grid">
                    <?php for ( $i = 1; $i <= 16; $i++ ) : ?>
                        <div class="hero-v3-grid-cell cell-<?php echo $i; ?>"></div>
                    <?php endfor; ?>
                </div>
            </div>
            
            <!-- Kotak kuning aksen melayang yang menjorok keluar di sisi kiri -->
            <div class="hero-v3-accent-yellow"></div>
            
        </div>

        <!-- Sisi Kanan: Judul & Detail Kolom -->
        <div class="hero-v3-right-side">
            <!-- Judul Kategori Raksasa -->
            <h1 class="hero-v3-main-title">
                <span class="title-line-1"><?php echo esc_html( $title_line_1 ); ?></span>
                <span class="title-line-2"><?php echo esc_html( $title_line_2 ); ?></span>
            </h1>
            
            <!-- Detail Layout Satu Kolom -->
            <div class="hero-v3-details-content">
                <h2 class="hero-v3-headline"><?php echo esc_html( $hero_title ); ?></h2>
                <p class="hero-v3-paragraph"><?php echo esc_html( $hero_desc ); ?></p>
                
                <?php if ( $btn1_enable || $btn2_enable ) : ?>
                    <div class="hero-v3-actions">
                        <?php if ( $btn2_enable ) : ?>
                            <a href="<?php echo esc_url( $btn2_url ); ?>" class="hero-btn-v3-explore">
                                <?php echo esc_html( $btn2_text ); ?>
                            </a>
                        <?php endif; ?>
                        
                        <?php if ( $btn1_enable ) : ?>
                            <a href="<?php echo esc_url( $btn1_url ); ?>" class="hero-btn-v3-readmore">
                                <?php echo esc_html( $btn1_text ); ?>
                            </a>
                        <?php endif; ?>
                    </div>
                <?php endif; ?>
            </div>
        </div>

    </div>
</section>

