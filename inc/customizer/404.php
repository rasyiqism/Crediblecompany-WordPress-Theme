<?php
/**
 * Customizer: Halaman 404 (Tidak Ditemukan)
 *
 * @package CredibleCompany
 */

if ( ! defined( 'ABSPATH' ) ) {
    exit;
}

add_action( 'customize_register', function ( $wp_customize ) {

    $wp_customize->add_section( 'cc_404_section', array(
        'title'    => __( 'Halaman 404 (Not Found)', 'crediblecompany' ),
        'panel'    => 'cc_global_panel',
        'priority' => 60,
    ) );

    $wp_customize->add_setting( 'cc_404_emoji', array(
        'default'           => '🕵️‍♂️',
        'sanitize_callback' => 'sanitize_text_field',
    ) );
    $wp_customize->add_control( 'cc_404_emoji', array(
        'label'   => __( 'Ikon / Emoji Ilustrasi', 'crediblecompany' ),
        'section' => 'cc_404_section',
        'type'    => 'text',
    ) );

    $wp_customize->add_setting( 'cc_404_title', array(
        'default'           => 'Oops!',
        'sanitize_callback' => 'sanitize_text_field',
    ) );
    $wp_customize->add_control( 'cc_404_title', array(
        'label'   => __( 'Judul Halaman 404', 'crediblecompany' ),
        'section' => 'cc_404_section',
        'type'    => 'text',
    ) );

    $wp_customize->add_setting( 'cc_404_message', array(
        'default'           => __( 'Halaman yang Anda cari mungkin telah dihapus, namanya diubah, atau sementara tidak tersedia.', 'crediblecompany' ),
        'sanitize_callback' => 'sanitize_textarea_field',
    ) );
    $wp_customize->add_control( 'cc_404_message', array(
        'label'   => __( 'Pesan Keterangan 404', 'crediblecompany' ),
        'section' => 'cc_404_section',
        'type'    => 'textarea',
    ) );

    $wp_customize->add_setting( 'cc_404_show_search', array(
        'default'           => true,
        'sanitize_callback' => 'cc_sanitize_checkbox',
    ) );
    $wp_customize->add_control( 'cc_404_show_search', array(
        'label'   => __( 'Tampilkan Kolom Pencarian di 404', 'crediblecompany' ),
        'section' => 'cc_404_section',
        'type'    => 'checkbox',
    ) );

    $wp_customize->add_setting( 'cc_404_btn_text', array(
        'default'           => __( 'Kembali ke Beranda', 'crediblecompany' ),
        'sanitize_callback' => 'sanitize_text_field',
    ) );
    $wp_customize->add_control( 'cc_404_btn_text', array(
        'label'   => __( 'Teks Tombol Kembali', 'crediblecompany' ),
        'section' => 'cc_404_section',
        'type'    => 'text',
    ) );
} );
