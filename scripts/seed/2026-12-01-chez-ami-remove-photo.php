<?php
/**
 * Remove the demolition photo (chez-ami-IMG_1026, worker standing in the stripped-out room)
 * from the Chez Ami Restaurant gallery (01 Dec 2026). Safe to run more than once.
 *
 *   wp eval-file 2026-12-01-chez-ami-remove-photo.php
 *
 * - Only takes it off the project page; the file stays in the Media Library.
 *   Client edits the gallery in Projects > Chez Ami Restaurant > Gallery.
 */

if (!defined('ABSPATH')) {
    exit(1);
}

$ids = get_posts(array('post_type' => 'fitout_sector', 'post_status' => 'any', 'title' => 'Chez Ami Restaurant', 'numberposts' => 1, 'fields' => 'ids'));
if (!$ids) {
    WP_CLI::error('Chez Ami Restaurant project not found.');
}
$id      = (int) $ids[0];
$keep = static function ($u): bool {
    return strpos((string) $u, 'chez-ami-IMG_1026') === false;
};

$gallery = (array) get_post_meta($id, '_fitout_gallery_images', true);
$kept    = array_values(array_filter($gallery, $keep));
WP_CLI::log(sprintf('Gallery: %d photos, removing %d.', count($gallery), count($gallery) - count($kept)));
update_post_meta($id, '_fitout_gallery_images', $kept);

foreach (array('_fitout_hero_image', '_fitout_about_image') as $k) {
    if (!$keep(get_post_meta($id, $k, true))) {
        WP_CLI::warning("$k also uses this photo; left as is, change it in the editor.");
    }
}

WP_CLI::success("Chez Ami gallery updated (#$id): " . get_permalink($id));
