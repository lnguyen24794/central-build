<?php
/**
 * Mama Tran Dumplings: project text rewritten from the client's copy (01 Dec 2026). Safe to run more than once.
 *
 *   wp eval-file 2026-12-01-mama-tran-rewrite.php
 *
 * - Hero intro (Excerpt), About project paragraph and Project highlights (Key elements,
 *   one "Label: detail" per line, label shown in bold). Final result is cleared because
 *   the Stakeholder Satisfaction highlight now says the same thing.
 *   Client edits it in Projects > Mama Tran Dumplings.
 */

if (!defined('ABSPATH')) {
    exit(1);
}

$ids = get_posts(array('post_type' => 'fitout_sector', 'post_status' => 'any', 'title' => 'Mama Tran Dumplings', 'numberposts' => 1, 'fields' => 'ids'));
if (!$ids) {
    WP_CLI::error('Mama Tran Dumplings project not found.');
}
$id = (int) $ids[0];

$excerpt = 'Food court fit-out inside South Melbourne Market.';

$about = "Following a permit journey dating back to 2018, Central Build assisted in securing the required approvals before bringing Mama Tran Dumplings' food court space to life inside South Melbourne Market. Despite strict site access limiting construction to just three days a week, we successfully handed over the project three weeks ahead of schedule.";

$highlights = implode("\n", array(
    'End-to-End Delivery: Assisted in securing the long-awaited permit approval (in progress since 2018) and executed the full fit-out.',
    'Complete Turnkey Scope: Shopfront, signage, custom servery counter, display fridges, and commercial kitchen.',
    'Agile Scheduling: Delivered three weeks ahead of program while working within a strict three-day-per-week market access window.',
    'Stakeholder Satisfaction: Praised by the owner, South Melbourne Market management, and the City of Port Phillip for quality and execution.',
));

WP_CLI::log('Excerpt was: ' . get_post_field('post_excerpt', $id));
WP_CLI::log('About was: ' . get_post_meta($id, '_fitout_about_project', true));
WP_CLI::log('Key elements were: ' . get_post_meta($id, '_fitout_key_elements', true));
WP_CLI::log('Final result was: ' . get_post_meta($id, '_fitout_final_result', true));

wp_update_post(array('ID' => $id, 'post_excerpt' => $excerpt));
update_post_meta($id, '_fitout_location', 'South Melbourne Market');
update_post_meta($id, '_fitout_about_project', $about);
update_post_meta($id, '_fitout_key_elements', $highlights);
update_post_meta($id, '_fitout_final_result', '');

WP_CLI::success("Mama Tran text rewritten (#$id): " . get_permalink($id));
