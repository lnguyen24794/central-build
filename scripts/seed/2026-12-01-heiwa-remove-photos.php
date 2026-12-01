<?php
/**
 * Remove two site photos from the Heiwa Headspa gallery (01 Dec 2026). Safe to run more than once.
 *
 *   wp eval-file 2026-12-01-heiwa-remove-photos.php
 *
 * - heiwa-IMG_7407 (selfie in the framed-up shop) and heiwa-IMG_7408 (site sign with
 *   builder and permit details) come off the project page; the files stay in the
 *   Media Library. Client edits the gallery in Projects > Heiwa Headspa > Gallery.
 */

if (!defined('ABSPATH')) {
    exit(1);
}

$ids = get_posts(array('post_type' => 'fitout_sector', 'post_status' => 'any', 'title' => 'Heiwa Headspa', 'numberposts' => 1, 'fields' => 'ids'));
if (!$ids) {
    WP_CLI::error('Heiwa Headspa project not found.');
}
$id   = (int) $ids[0];
$keep = static function ($u): bool {
    return !preg_match('/heiwa-IMG_740[78]/', (string) $u);
};

$gallery = (array) get_post_meta($id, '_fitout_gallery_images', true);
$kept    = array_values(array_filter($gallery, $keep));
WP_CLI::log(sprintf('Gallery: %d photos, removing %d.', count($gallery), count($gallery) - count($kept)));
update_post_meta($id, '_fitout_gallery_images', $kept);

foreach (array('_fitout_hero_image', '_fitout_about_image') as $k) {
    if (!$keep(get_post_meta($id, $k, true))) {
        WP_CLI::warning("$k also uses one of these photos; left as is, change it in the editor.");
    }
}

WP_CLI::success("Heiwa gallery updated (#$id): " . get_permalink($id));
