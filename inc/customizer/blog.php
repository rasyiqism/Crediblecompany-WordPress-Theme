<?php
/**
 * Customizer: Blog Settings
 *
 * @package CredibleCompany
 */

add_action( 'customize_register', function ( $wp_customize ) {
    
    // Section 1 (Panel Beranda): Section Blog di Halaman Depan
    $wp_customize->add_section( 'cc_blog_section', array(
        'title'    => __( '9. Section Blog Beranda', 'crediblecompany' ),
        'panel'    => 'cc_homepage_panel',
        'priority' => 90,
    ) );

    // Section 2 (Panel Global): Halaman Arsip Blog (/blog/) & Komentar
    $wp_customize->add_section( 'cc_blog_archive_section', array(
        'title'    => __( 'Halaman Blog & Komentar', 'crediblecompany' ),
        'panel'    => 'cc_global_panel',
        'priority' => 50,
    ) );

    // 0. Tampilkan / Sembunyikan Blog di Homepage
    $wp_customize->add_setting( 'cc_show_blog', array(
        'default'           => true,
        'sanitize_callback' => 'cc_sanitize_checkbox',
    ) );
    $wp_customize->add_control( 'cc_show_blog', array(
        'label'    => __( 'Tampilkan Blog di Halaman Depan', 'crediblecompany' ),
        'section'  => 'cc_blog_section',
        'type'     => 'checkbox',
    ) );

    $wp_customize->add_setting( 'cc_blog_section_title', array(
        'default'           => __( 'Blog & Berita', 'crediblecompany' ),
        'sanitize_callback' => 'sanitize_text_field',
    ) );
    $wp_customize->add_control( 'cc_blog_section_title', array(
        'label'   => __( 'Judul Section Blog (Homepage)', 'crediblecompany' ),
        'section' => 'cc_blog_section',
        'type'    => 'text',
    ) );

    $wp_customize->add_setting( 'cc_blog_limit', array(
        'default'           => 4,
        'sanitize_callback' => 'absint',
    ) );
    $wp_customize->add_control( 'cc_blog_limit', array(
        'label'       => __( 'Jumlah Artikel di Beranda', 'crediblecompany' ),
        'section'     => 'cc_blog_section',
        'type'        => 'number',
        'input_attrs' => array( 'min' => 1, 'max' => 12, 'step' => 1 ),
    ) );

    $wp_customize->add_setting( 'cc_blog_btn_enable', array(
        'default'           => false,
        'sanitize_callback' => 'cc_sanitize_checkbox',
    ) );
    $wp_customize->add_control( 'cc_blog_btn_enable', array(
        'label'   => __( 'Tampilkan Tombol "Lihat Semua Artikel"', 'crediblecompany' ),
        'section' => 'cc_blog_section',
        'type'    => 'checkbox',
    ) );

    $wp_customize->add_setting( 'cc_blog_btn_text', array(
        'default'           => __( 'Lihat Semua Artikel', 'crediblecompany' ),
        'sanitize_callback' => 'sanitize_text_field',
    ) );
    $wp_customize->add_control( 'cc_blog_btn_text', array(
        'label'   => __( 'Teks Tombol Arsip Blog', 'crediblecompany' ),
        'section' => 'cc_blog_section',
        'type'    => 'text',
    ) );

    // 1. Warna Banner Hero Halaman Arsip Blog (Gradient Start)
    $wp_customize->add_setting( 'cc_blog_hero_bg_start', array(
        'default'           => '#6366f1',
        'sanitize_callback' => 'sanitize_hex_color',
    ) );
    $wp_customize->add_control( new WP_Customize_Color_Control( $wp_customize, 'cc_blog_hero_bg_start', array(
        'label'    => __( 'Warna Banner Blog (Awal)', 'crediblecompany' ),
        'section'  => 'cc_blog_archive_section',
    ) ) );

    // Warna Banner Hero Halaman Arsip Blog (Gradient End)
    $wp_customize->add_setting( 'cc_blog_hero_bg_end', array(
        'default'           => '#a855f7',
        'sanitize_callback' => 'sanitize_hex_color',
    ) );
    $wp_customize->add_control( new WP_Customize_Color_Control( $wp_customize, 'cc_blog_hero_bg_end', array(
        'label'    => __( 'Warna Banner Blog (Akhir)', 'crediblecompany' ),
        'section'  => 'cc_blog_archive_section',
    ) ) );

    // 2. Judul Halaman Blog
    $wp_customize->add_setting( 'cc_blog_title', array(
        'default'           => __( 'Blog & Berita', 'crediblecompany' ),
        'sanitize_callback' => 'sanitize_text_field',
    ) );
    $wp_customize->add_control( 'cc_blog_title', array(
        'label'    => __( 'Judul Halaman Blog', 'crediblecompany' ),
        'section'  => 'cc_blog_archive_section',
        'type'     => 'text',
    ) );

    // 3. Sub Judul Halaman Blog
    $wp_customize->add_setting( 'cc_blog_subtitle', array(
        'default'           => __( 'Temukan wawasan dan cerita menarik terbaru dari kami.', 'crediblecompany' ),
        'sanitize_callback' => 'sanitize_text_field',
    ) );
    $wp_customize->add_control( 'cc_blog_subtitle', array(
        'label'    => __( 'Sub Judul Halaman Blog', 'crediblecompany' ),
        'section'  => 'cc_blog_archive_section',
        'type'     => 'textarea',
    ) );

    // Pengaturan Warna Section Blog Homepage
    $wp_customize->add_setting( 'cc_blog_section_bg_color', array(
        'default'           => '#f8fafc',
        'sanitize_callback' => 'sanitize_hex_color',
    ) );
    $wp_customize->add_control( new WP_Customize_Color_Control( $wp_customize, 'cc_blog_section_bg_color', array(
        'label'   => __( 'Warna Latar Belakang Section (Homepage)', 'crediblecompany' ),
        'section' => 'cc_blog_section',
    ) ) );

    $wp_customize->add_setting( 'cc_blog_section_title_color', array(
        'default'           => '#0f172a',
        'sanitize_callback' => 'sanitize_hex_color',
    ) );
    $wp_customize->add_control( new WP_Customize_Color_Control( $wp_customize, 'cc_blog_section_title_color', array(
        'label'   => __( 'Warna Font Judul Section (Homepage)', 'crediblecompany' ),
        'section' => 'cc_blog_section',
    ) ) );

    // Kontrol Halaman Arsip Blog & Single Post (Panel Global)
    $wp_customize->add_setting( 'cc_blog_show_search', array(
        'default'           => true,
        'sanitize_callback' => 'cc_sanitize_checkbox',
    ) );
    $wp_customize->add_control( 'cc_blog_show_search', array(
        'label'   => __( 'Tampilkan Kolom Pencarian Blog', 'crediblecompany' ),
        'section' => 'cc_blog_archive_section',
        'type'    => 'checkbox',
    ) );

    $wp_customize->add_setting( 'cc_blog_show_categories', array(
        'default'           => true,
        'sanitize_callback' => 'cc_sanitize_checkbox',
    ) );
    $wp_customize->add_control( 'cc_blog_show_categories', array(
        'label'   => __( 'Tampilkan Filter Pill Kategori', 'crediblecompany' ),
        'section' => 'cc_blog_archive_section',
        'type'    => 'checkbox',
    ) );

    $wp_customize->add_setting( 'cc_blog_show_featured', array(
        'default'           => true,
        'sanitize_callback' => 'cc_sanitize_checkbox',
    ) );
    $wp_customize->add_control( 'cc_blog_show_featured', array(
        'label'   => __( 'Tampilkan Featured Post Pertama', 'crediblecompany' ),
        'section' => 'cc_blog_archive_section',
        'type'    => 'checkbox',
    ) );

    $wp_customize->add_setting( 'cc_blog_loadmore_text', array(
        'default'           => __( 'Muat Lebih Banyak', 'crediblecompany' ),
        'sanitize_callback' => 'sanitize_text_field',
    ) );
    $wp_customize->add_control( 'cc_blog_loadmore_text', array(
        'label'   => __( 'Teks Tombol Load More', 'crediblecompany' ),
        'section' => 'cc_blog_archive_section',
        'type'    => 'text',
    ) );

    $wp_customize->add_setting( 'cc_single_show_toc', array(
        'default'           => true,
        'sanitize_callback' => 'cc_sanitize_checkbox',
    ) );
    $wp_customize->add_control( 'cc_single_show_toc', array(
        'label'   => __( 'Single Post: Tampilkan Daftar Isi (TOC)', 'crediblecompany' ),
        'section' => 'cc_blog_archive_section',
        'type'    => 'checkbox',
    ) );

    $wp_customize->add_setting( 'cc_single_show_share', array(
        'default'           => true,
        'sanitize_callback' => 'cc_sanitize_checkbox',
    ) );
    $wp_customize->add_control( 'cc_single_show_share', array(
        'label'   => __( 'Single Post: Tampilkan Tombol Share Sosial', 'crediblecompany' ),
        'section' => 'cc_blog_archive_section',
        'type'    => 'checkbox',
    ) );

    $wp_customize->add_setting( 'cc_single_show_related', array(
        'default'           => true,
        'sanitize_callback' => 'cc_sanitize_checkbox',
    ) );
    $wp_customize->add_control( 'cc_single_show_related', array(
        'label'   => __( 'Single Post: Tampilkan Artikel Terkait', 'crediblecompany' ),
        'section' => 'cc_blog_archive_section',
        'type'    => 'checkbox',
    ) );

    $wp_customize->add_setting( 'cc_single_related_title', array(
        'default'           => __( 'Artikel Terkait', 'crediblecompany' ),
        'sanitize_callback' => 'sanitize_text_field',
    ) );
    $wp_customize->add_control( 'cc_single_related_title', array(
        'label'   => __( 'Single Post: Judul Artikel Terkait', 'crediblecompany' ),
        'section' => 'cc_blog_archive_section',
        'type'    => 'text',
    ) );

    $wp_customize->add_setting( 'cc_single_related_count', array(
        'default'           => 4,
        'sanitize_callback' => 'absint',
    ) );
    $wp_customize->add_control( 'cc_single_related_count', array(
        'label'       => __( 'Single Post: Jumlah Artikel Terkait', 'crediblecompany' ),
        'section'     => 'cc_blog_archive_section',
        'type'        => 'number',
        'input_attrs' => array( 'min' => 1, 'max' => 8, 'step' => 1 ),
    ) );

} );

