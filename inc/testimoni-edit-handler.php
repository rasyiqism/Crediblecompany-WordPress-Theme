<?php
/**
 * Testimoni Helper Fallbacks (Theme Layer)
 * Logika submission & edit ditangani oleh plugin `credible-company-core`
 * (includes/features/submit-testimoni.php) agar tidak ada duplikasi kode.
 * File ini hanya menyediakan fallback aman apabila plugin core belum aktif.
 *
 * @package CredibleCompany
 */

if ( ! defined( 'ABSPATH' ) ) {
    exit;
}

if ( ! function_exists( 'cc_verify_testimoni_edit_permission' ) ) {
    /**
     * Fallback verifikasi hak edit testimoni saat plugin core tidak aktif.
     *
     * @param int    $post_id        ID post testimoni.
     * @param string $provided_token Token opsional.
     * @return bool
     */
    function cc_verify_testimoni_edit_permission( $post_id, $provided_token = '' ) {
        $post_id = intval( $post_id );
        if ( $post_id <= 0 ) {
            return false;
        }
        $post = get_post( $post_id );
        if ( ! $post || 'testimoni' !== $post->post_type ) {
            return false;
        }
        if ( current_user_can( 'edit_post', $post_id ) ) {
            return true;
        }
        $stored_token = (string) get_post_meta( $post_id, '_cc_edit_token', true );
        if ( '' !== $stored_token && '' !== $provided_token ) {
            return hash_equals( $stored_token, sanitize_text_field( (string) $provided_token ) );
        }
        return false;
    }
}

if ( ! function_exists( 'cc_get_testimoni_edit_url' ) ) {
    /**
     * Fallback URL edit testimoni saat plugin core tidak aktif.
     *
     * @param int $post_id ID post testimoni.
     * @return string
     */
    function cc_get_testimoni_edit_url( $post_id ) {
        $post_id = intval( $post_id );
        if ( ! current_user_can( 'edit_post', $post_id ) ) {
            return '';
        }
        return add_query_arg( 'edit', $post_id, site_url( '/submit-testimoni/' ) );
    }
}
