<?php
/**
 * Mama Tran Dumplings project story (01 Dec 2026). Safe to run more than once.
 *
 *   wp eval-file 2026-12-01-mama-tran-story.php
 *
 * - Hero intro (excerpt), About the project text, highlights list and closing line:
 *   permit approved after years of waiting since 2018, finished three weeks early
 *   with works allowed only three days a week, and the owner, market management
 *   and the City of Port Phillip all happy with the result.
 *   Client edits it in Projects > Mama Tran Dumplings (Excerpt, About project,
 *   Key elements, Final result).
 */

if (!defined('ABSPATH')) {
    exit(1);
}

$ids = get_posts(array('post_type' => 'fitout_sector', 'post_status' => 'any', 'title' => 'Mama Tran Dumplings', 'numberposts' => 1, 'fields' => 'ids'));
if (!$ids) {
    WP_CLI::error('Mama Tran Dumplings project not found.');
}
$id = (int) $ids[0];

$excerpt = 'A food court shopfront at South Melbourne Market, stalled since 2018. We got the permit approved and handed over three weeks early.';

$about = implode("\n\n", array(
    'Mama Tran Dumplings had been trying to get a permit for this South Melbourne Market tenancy since 2018 without success. Central Build quoted the job in April 2026, took over the permit application and got the permit approved.',
    'The market only allowed works three days a week, so every trade and delivery was planned around those days. Even so, we handed the shop over three weeks ahead of program.',
    'The fit-out covers the shopfront and signage, servery counter, display fridges and kitchen.',
));

$key_elements = implode("\n", array(
    'Type: Food court shopfront fit-out',
    'Permit approved after waiting since 2018',
    'Works limited to three days a week inside the market',
    'Handed over three weeks ahead of program',
    'Shopfront, signage, servery counter, display fridges and kitchen',
));

$final = 'The owner, South Melbourne Market management and the City of Port Phillip were all very happy with the result.';

WP_CLI::log('Excerpt was: ' . get_post_field('post_excerpt', $id));
WP_CLI::log('About was: ' . get_post_meta($id, '_fitout_about_project', true));
WP_CLI::log('Key elements were: ' . get_post_meta($id, '_fitout_key_elements', true));
WP_CLI::log('Final result was: ' . get_post_meta($id, '_fitout_final_result', true));

wp_update_post(array('ID' => $id, 'post_excerpt' => $excerpt));
update_post_meta($id, '_fitout_about_project', $about);
update_post_meta($id, '_fitout_key_elements', $key_elements);
update_post_meta($id, '_fitout_final_result', $final);

WP_CLI::success("Mama Tran story updated (#$id): " . get_permalink($id));
