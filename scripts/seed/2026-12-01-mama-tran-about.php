<?php
/**
 * Mama Tran Dumplings: shorter About the project text (01 Dec 2026). Safe to run more than once.
 *
 *   wp eval-file 2026-12-01-mama-tran-about.php
 *
 * - The three paragraphs repeated the highlights list, so About the project is now one
 *   line introducing the shop at South Melbourne Market. The list and closing line stay.
 *   Client edits it in Projects > Mama Tran Dumplings > About project.
 */

if (!defined('ABSPATH')) {
    exit(1);
}

$ids = get_posts(array('post_type' => 'fitout_sector', 'post_status' => 'any', 'title' => 'Mama Tran Dumplings', 'numberposts' => 1, 'fields' => 'ids'));
if (!$ids) {
    WP_CLI::error('Mama Tran Dumplings project not found.');
}
$id = (int) $ids[0];

WP_CLI::log('About was: ' . get_post_meta($id, '_fitout_about_project', true));
update_post_meta($id, '_fitout_about_project', 'Mama Tran Dumplings is a dumpling shop located in South Melbourne Market.');

WP_CLI::success("Mama Tran About text updated (#$id): " . get_permalink($id));
