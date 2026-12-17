<?php
/**
 * Plugin Name: Remove Web Field From Comments Form
 * Plugin URI: https://carlosmr.com/plugin/eliminar-web-en-comentarios/
 * Description: Remove the website input from the standard comment form. Existing comment links and custom forms are not changed.
 * Version: 1.0.2
 * Author: Carlos Martínez Romero
 * Author URI: https://carlosmr.com
 * License: GPLv2 or later
 * License URI: https://www.gnu.org/licenses/gpl-2.0.html
 * Text Domain: remove-web-field-from-comments-form
 * Domain Path: /languages
 */

if ( ! defined( 'ABSPATH' ) ) {
    exit;
}

add_action( 'init', 'cmr_rwffcf_load_textdomain', 0 );
add_action( 'admin_init', 'cmr_rwffcf_init' );
add_action( 'plugins_loaded', 'cmr_rwffcf_execute', 10 );

function cmr_rwffcf_load_textdomain() {
    load_plugin_textdomain( 'remove-web-field-from-comments-form', false, dirname( plugin_basename( __FILE__ ) ) . '/languages' );
}

function cmr_rwffcf_init() {
    register_setting( 'general', 'cmr_rwffcf_settings', 'cmr_rwffcf_sanitize_validate_settings' );
    add_settings_field( 'cmr_rwffcf_field_one', esc_html__( 'Remove website field from the comment form', 'remove-web-field-from-comments-form' ), 'cmr_rwffcf_fields_callback', 'general', 'default', array( 'label_for' => 'cmr_rwffcf_one' ) );
}

function cmr_rwffcf_get_settings() {
    $settings = get_option( 'cmr_rwffcf_settings', array() );
    $settings = is_array( $settings ) ? $settings : array();
    $settings['one'] = isset( $settings['one'] ) && 'on' === $settings['one'] ? 'on' : '';
    return $settings;
}

function cmr_rwffcf_sanitize_validate_settings( $input ) {
    $settings = cmr_rwffcf_get_settings();
    if ( null === $input || ( is_array( $input ) && ! isset( $input['one'] ) ) ) {
        $settings['one'] = '';
    } elseif ( is_array( $input ) && is_string( $input['one'] ) && in_array( $input['one'], array( 'on', '' ), true ) ) {
        $settings['one'] = $input['one'];
    } else {
        add_settings_error( 'cmr_rwffcf_settings', 'cmr_rwffcf_invalid', __( 'Invalid checkbox value. The previous setting has been kept.', 'remove-web-field-from-comments-form' ) );
    }
    return $settings;
}

function cmr_rwffcf_execute() {
    $settings = cmr_rwffcf_get_settings();
    if ( 'on' === $settings['one'] ) {
        add_filter( 'comment_form_default_fields', 'cmr_rwffcf_remove_url_comment_form' );
    }
}

function cmr_rwffcf_remove_url_comment_form( $fields ) {
    if ( is_array( $fields ) ) {
        unset( $fields['url'] );
    }
    return $fields;
}

function cmr_rwffcf_fields_callback( $args ) {
    $settings = cmr_rwffcf_get_settings();
    echo '<input type="hidden" name="cmr_rwffcf_settings[one]" value="" />';
    echo '<input id="cmr_rwffcf_one" type="checkbox" name="cmr_rwffcf_settings[one]" value="on" aria-describedby="cmr_rwffcf_help"' . checked( $settings['one'], 'on', false ) . ' />';
    echo '<p id="cmr_rwffcf_help" class="description">' . esc_html__( 'Remove the website input from the standard comment form. Existing comment links and custom forms are not changed.', 'remove-web-field-from-comments-form' ) . '</p>';
}
