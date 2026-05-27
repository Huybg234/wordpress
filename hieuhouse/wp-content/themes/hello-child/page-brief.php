<?php
/**
 * Template Name: Brief Form
 * Description: Hieuhouse - Hồ sơ khảo sát dự án
 * Serves the self-contained brief-form.html directly to preserve encoding and all assets.
 */
if ( ! defined( 'ABSPATH' ) ) exit;

$file = get_stylesheet_directory() . '/brief-form.html';
if ( file_exists( $file ) ) {
    header( 'Content-Type: text/html; charset=iso-8859-1' );
    readfile( $file );
} else {
    wp_die( 'Brief form file not found.' );
}
exit;
