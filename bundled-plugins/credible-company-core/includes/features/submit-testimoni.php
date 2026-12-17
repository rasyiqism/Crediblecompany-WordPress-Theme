<?php
/**
 * Modular Form Handler: Submit Testimoni.
 * Menangani pemrosesan pengiriman ulasan/testimoni dari front-end (baru & edit).
 * Dilengkapi token kepemilikan (_cc_edit_token), cookie pengirim, dan rate limiting.
 *
 * @package CredibleCompany
 */

if ( ! defined( 'ABSPATH' ) ) {
    exit;
}

add_action( 'admin_post_nopriv_submit_testimoni_action', 'cc_handle_submit_testimoni' );
add_action( 'admin_post_submit_testimoni_action', 'cc_handle_submit_testimoni' );

/**
 * AJAX Endpoint: Memberikan nonce segar untuk form testimoni.
 * Dipanggil oleh JS sebelum submit agar kompatibel dengan halaman yang di-cache.
 */
add_action( 'wp_ajax_nopriv_cc_get_testimoni_nonce', 'cc_ajax_get_testimoni_nonce' );
add_action( 'wp_ajax_cc_get_testimoni_nonce', 'cc_ajax_get_testimoni_nonce' );
function cc_ajax_get_testimoni_nonce() {
    wp_send_json_success( array(
        'nonce' => wp_create_nonce( 'cc_submit_testimoni' ),
    ) );
}

if ( ! function_exists( 'cc_get_testimoni_cookie_tokens' ) ) {
    /**
     * Ambil daftar token edit testimoni milik pengunjung dari cookie browser.
     *
     * @return array<string, string> Map post_id => token.
     */
    function cc_get_testimoni_cookie_tokens() {
        if ( empty( $_COOKIE['cc_testi_tokens'] ) ) {
            return array();
        }
        $raw  = wp_unslash( $_COOKIE['cc_testi_tokens'] );
        $data = json_decode( $raw, true );
        if ( ! is_array( $data ) ) {
            return array();
        }
        $clean = array();
        foreach ( $data as $pid => $tok ) {
            if ( is_numeric( $pid ) && is_string( $tok ) && '' !== $tok ) {
                $clean[ (string) intval( $pid ) ] = sanitize_text_field( $tok );
            }
        }
        return $clean;
    }
}

if ( ! function_exists( 'cc_store_testimoni_cookie_token' ) ) {
    /**
     * Simpan token edit testimoni ke cookie HttpOnly pengirim (berlaku 30 hari).
     *
     * @param int    $post_id ID testimoni.
     * @param string $token   Token rahasia.
     */
    function cc_store_testimoni_cookie_token( $post_id, $token ) {
        $tokens = cc_get_testimoni_cookie_tokens();
        $tokens[ (string) intval( $post_id ) ] = $token;
        // Batasi maksimal 20 token tersimpan di cookie
        if ( count( $tokens ) > 20 ) {
            $tokens = array_slice( $tokens, -20, 20, true );
        }
        $encoded = wp_json_encode( $tokens );
        if ( ! headers_sent() ) {
            setcookie(
                'cc_testi_tokens',
                $encoded,
                array(
                    'expires'  => time() + ( 30 * DAY_IN_SECONDS ),
                    'path'     => COOKIEPATH ? COOKIEPATH : '/',
                    'domain'   => COOKIE_DOMAIN,
                    'secure'   => is_ssl(),
                    'httponly' => true,
                    'samesite' => 'Lax',
                )
            );
        }
        $_COOKIE['cc_testi_tokens'] = $encoded;
    }
}

if ( ! function_exists( 'cc_verify_testimoni_edit_permission' ) ) {
    /**
     * Verifikasi apakah user/pengunjung berhak mengedit testimoni tertentu.
     *
     * @param int    $post_id        ID post testimoni.
     * @param string $provided_token Token opsional dari query string / form POST.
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

        // Admin / Editor yang berwenang selalu diizinkan
        if ( current_user_can( 'edit_post', $post_id ) ) {
            return true;
        }

        $stored_token = (string) get_post_meta( $post_id, '_cc_edit_token', true );
        if ( '' === $stored_token ) {
            return false;
        }

        $provided_token = sanitize_text_field( (string) $provided_token );
        if ( '' !== $provided_token && hash_equals( $stored_token, $provided_token ) ) {
            return true;
        }

        $cookie_tokens = cc_get_testimoni_cookie_tokens();
        $key           = (string) $post_id;
        if ( isset( $cookie_tokens[ $key ] ) && hash_equals( $stored_token, $cookie_tokens[ $key ] ) ) {
            return true;
        }

        return false;
    }
}

if ( ! function_exists( 'cc_get_testimoni_edit_url' ) ) {
    /**
     * Kembalikan URL edit testimoni jika pengunjung/user saat ini berhak mengeditnya.
     *
     * @param int $post_id ID post testimoni.
     * @return string URL edit atau string kosong jika tidak berhak.
     */
    function cc_get_testimoni_edit_url( $post_id ) {
        $post_id = intval( $post_id );
        if ( ! cc_verify_testimoni_edit_permission( $post_id ) ) {
            return '';
        }

        $args = array( 'edit' => $post_id );
        if ( ! current_user_can( 'edit_post', $post_id ) ) {
            $cookie_tokens = cc_get_testimoni_cookie_tokens();
            if ( isset( $cookie_tokens[ (string) $post_id ] ) ) {
                $args['token'] = $cookie_tokens[ (string) $post_id ];
            }
        }

        return add_query_arg( $args, site_url( '/submit-testimoni/' ) );
    }
}

/**
 * Handle form submission untuk testimoni publik (buat baru & edit).
 */
function cc_handle_submit_testimoni() {
    // 1. Proteksi Spam Honeypot
    if ( ! empty( $_POST['cc_hp_email'] ) ) {
        wp_die( 'Aktivitas mencurigakan terdeteksi (Spam).', 'Akses Ditolak', array( 'response' => 403 ) );
    }

    // 2. Validasi CSRF Nonce (dikirim JS sebelum submit untuk kompatibilitas cache)
    if ( ! isset( $_POST['_cc_nonce'] ) || ! wp_verify_nonce( sanitize_text_field( wp_unslash( $_POST['_cc_nonce'] ) ), 'cc_submit_testimoni' ) ) {
        wp_die( 'Sesi keamanan tidak valid atau kedaluwarsa. Silakan refresh halaman dan coba lagi.', 'Akses Ditolak', array( 'response' => 403 ) );
    }

    // 3. Rate limiting untuk pengunjung non-editor (maks 5 kiriman per 10 menit per IP)
    if ( ! current_user_can( 'edit_posts' ) ) {
        $ip      = isset( $_SERVER['REMOTE_ADDR'] ) ? sanitize_text_field( wp_unslash( $_SERVER['REMOTE_ADDR'] ) ) : 'unknown';
        $rl_key  = 'cc_testi_rl_' . md5( $ip );
        $rl_hits = intval( get_transient( $rl_key ) );
        if ( $rl_hits >= 5 ) {
            wp_die( 'Terlalu banyak pengiriman dalam waktu singkat. Silakan coba lagi dalam beberapa menit.', 'Batas Pengiriman', array( 'response' => 429 ) );
        }
        set_transient( $rl_key, $rl_hits + 1, 10 * MINUTE_IN_SECONDS );
    }

    $edit_post_id = isset( $_POST['edit_post_id'] ) ? intval( $_POST['edit_post_id'] ) : 0;
    $edit_token   = isset( $_POST['edit_token'] ) ? sanitize_text_field( wp_unslash( $_POST['edit_token'] ) ) : '';
    $is_edit      = false;

    if ( $edit_post_id > 0 ) {
        $existing_post = get_post( $edit_post_id );
        if ( ! $existing_post || 'testimoni' !== $existing_post->post_type ) {
            wp_die( 'Testimoni tidak ditemukan.', 'Tidak Ditemukan', array( 'response' => 404 ) );
        }
        if ( ! cc_verify_testimoni_edit_permission( $edit_post_id, $edit_token ) ) {
            wp_die( 'Anda tidak memiliki izin untuk mengedit testimoni ini. Gunakan tautan edit yang diberikan saat mengirim ulasan.', 'Akses Ditolak', array( 'response' => 403 ) );
        }
        $is_edit = true;
    }

    $name         = isset( $_POST['client_name'] ) ? sanitize_text_field( wp_unslash( $_POST['client_name'] ) ) : '';
    $title        = isset( $_POST['client_title'] ) ? sanitize_text_field( wp_unslash( $_POST['client_title'] ) ) : '';
    $city         = isset( $_POST['client_city'] ) ? sanitize_text_field( wp_unslash( $_POST['client_city'] ) ) : '';
    $rating_raw   = isset( $_POST['client_rating'] ) ? intval( $_POST['client_rating'] ) : 0;
    $rating       = max( 1, min( 5, $rating_raw ) );
    $review       = isset( $_POST['client_review'] ) ? sanitize_textarea_field( wp_unslash( $_POST['client_review'] ) ) : '';
    $base64_photo = isset( $_POST['client_photo_base64'] ) ? wp_unslash( $_POST['client_photo_base64'] ) : '';

    $referer = wp_get_referer() ? wp_get_referer() : home_url();

    // Validasi data wajib (jika mode edit dan sudah punya foto, upload foto baru bersifat opsional)
    $photo_required = ( ! $is_edit || ( $is_edit && ! has_post_thumbnail( $edit_post_id ) ) );
    if ( empty( $name ) || empty( $title ) || empty( $city ) || $rating_raw < 1 || empty( $review ) || ( $photo_required && empty( $base64_photo ) ) ) {
        wp_safe_redirect( add_query_arg( 'err', '1', $referer ) );
        exit;
    }

    if ( $is_edit ) {
        // Mode Edit: Update postingan yang ada & UBAH STATUS MENJADI PENDING (ditangguhkan kembali)
        $post_id = wp_update_post( array(
            'ID'           => $edit_post_id,
            'post_title'   => $name,
            'post_content' => $review,
            'post_status'  => 'pending',
        ) );
    } else {
        // Mode Baru: Buat postingan testimoni pending
        $post_id = wp_insert_post( array(
            'post_title'   => $name,
            'post_content' => $review,
            'post_status'  => 'pending',
            'post_type'    => 'testimoni',
        ) );
    }

    if ( $post_id && ! is_wp_error( $post_id ) ) {
        // 1. Simpan ke meta key canonical tema (_customer_*)
        update_post_meta( $post_id, '_customer_name', $name );
        update_post_meta( $post_id, '_customer_profession', $title );
        update_post_meta( $post_id, '_customer_city', $city );
        update_post_meta( $post_id, '_customer_rating', $rating );

        // 2. Simpan ke meta key legacy/SEO (cc_testimonial_*)
        update_post_meta( $post_id, 'cc_testimonial_title', $title );
        update_post_meta( $post_id, 'cc_testimonial_rating', $rating );

        // 3. Generate & simpan token kepemilikan untuk edit mandiri
        $active_token = (string) get_post_meta( $post_id, '_cc_edit_token', true );
        if ( '' === $active_token ) {
            $active_token = wp_generate_password( 32, false, false );
            update_post_meta( $post_id, '_cc_edit_token', $active_token );
        }
        if ( ! $is_edit ) {
            cc_store_testimoni_cookie_token( $post_id, $active_token );
        }

        // Tangani Unggahan Foto
        if ( ! empty( $base64_photo ) ) {
            if ( preg_match( '/^data:image\/(jpeg|jpg|png|webp);base64,(.+)$/i', $base64_photo, $matches ) ) {
                $image_ext = strtolower( $matches[1] );
                if ( 'jpg' === $image_ext ) {
                    $image_ext = 'jpeg';
                }

                if ( strlen( $matches[2] ) <= 7000000 ) {
                    $image_data = base64_decode( $matches[2], true );
                    $image_info = ( false !== $image_data ) ? @getimagesizefromstring( $image_data ) : false;

                    if ( false !== $image_data && false !== $image_info ) {
                        require_once ABSPATH . 'wp-admin/includes/image.php';
                        require_once ABSPATH . 'wp-admin/includes/file.php';
                        require_once ABSPATH . 'wp-admin/includes/media.php';

                        $temp_file = wp_tempnam( 'testi_' );

                        if ( $temp_file && file_put_contents( $temp_file, $image_data ) !== false ) {
                            $name_slug = sanitize_title( $name );
                            if ( empty( $name_slug ) ) {
                                $name_slug = 'pelanggan';
                            }
                            $unique_suffix  = wp_generate_password( 6, false, false );
                            $final_filename = 'foto-testimoni-' . $name_slug . '-' . $unique_suffix . '.webp';

                            $upload_target = $temp_file;

                            $editor = wp_get_image_editor( $temp_file );
                            if ( ! is_wp_error( $editor ) ) {
                                $editor->set_quality( 80 );
                                $webp_temp = wp_tempnam( 'webp_' );
                                $saved     = $editor->save( $webp_temp, 'image/webp' );
                                if ( ! is_wp_error( $saved ) ) {
                                    @unlink( $temp_file );
                                    $upload_target = $saved['path'];
                                } else {
                                    @unlink( $webp_temp );
                                    $final_filename = 'foto-testimoni-' . $name_slug . '-' . $unique_suffix . '.' . $image_ext;
                                }
                            } else {
                                $final_filename = 'foto-testimoni-' . $name_slug . '-' . $unique_suffix . '.' . $image_ext;
                            }

                            $file_array = array(
                                'name'     => $final_filename,
                                'tmp_name' => $upload_target,
                            );

                            $attachment_data = array(
                                'post_title' => 'Foto Testimoni - ' . sanitize_text_field( $name ),
                            );

                            $attachment_id = media_handle_sideload( $file_array, $post_id, null, $attachment_data );

                            if ( ! is_wp_error( $attachment_id ) ) {
                                set_post_thumbnail( $post_id, $attachment_id );
                                update_post_meta( $attachment_id, '_wp_attachment_image_alt', 'Foto Testimoni ' . sanitize_text_field( $name ) );
                            } else {
                                @unlink( $upload_target );
                            }
                        }
                    }
                }
            }
        }

        if ( $is_edit ) {
            $redirect_url = add_query_arg(
                array(
                    'success' => 'updated',
                    'tid'     => $post_id,
                ),
                site_url( '/submit-testimoni/' )
            );
        } else {
            $redirect_url = add_query_arg(
                array(
                    'success' => 'true',
                    'tid'     => $post_id,
                    'token'   => $active_token,
                ),
                remove_query_arg( array( 'edit', 'token', 'err', 'success', 'tid' ), $referer )
            );
        }

        wp_safe_redirect( $redirect_url );
        exit;
    } else {
        wp_die( 'Gagal menyimpan data ke Sistem.' );
    }
}
