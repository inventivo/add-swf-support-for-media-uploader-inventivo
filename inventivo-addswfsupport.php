<?php /*
Contributors: inventivogermany
Plugin Name:  Add SWF Support for Media Uploader | inventivo
Plugin URI:   https://www.inventivo.de/webseiten/wordpress-plugins
Description:  Add SWF Support for Media Uploader
Version:      1.0.4
Author:       Nils Harder
Author URI:   https://www.inventivo.de
Tags: swf, flash, media uploader, mime types, upload
Requires at least: 5.0
Requires PHP: 7.4
Tested up to: 7.1
Stable tag: 1.0.4
Text Domain: inventivo-addswfsupport
Domain Path: /languages
License:      GPL2
License URI:  https://www.gnu.org/licenses/gpl-2.0.html

This program is free software; you can redistribute it and/or modify
it under the terms of the GNU General Public License as published by
the Free Software Foundation; either version 2 of the License, or
(at your option) any later version.

This program is distributed in the hope that it will be useful,
but WITHOUT ANY WARRANTY; without even the implied warranty of
MERCHANTABILITY or FITNESS FOR A PARTICULAR PURPOSE.  See the
GNU General Public License for more details.

You should have received a copy of the GNU General Public License
along with this program; if not, write to the Free Software
Foundation, Inc., 51 Franklin St, Fifth Floor, Boston, MA  02110-1301  USA
*/

if (! defined('ABSPATH')) {
    exit;
}

class InventivoAddSwfSupport
{
    public function __construct()
    {
        add_filter('upload_mimes', array($this, 'allow_swf'));
        add_action('admin_notices', array($this, 'admin_notice_get_pro'));
        add_action('admin_enqueue_scripts', array($this, 'admin_style'));
        add_action( 'admin_init', array($this, 'notice_dismissed') );
        register_deactivation_hook( __FILE__, array($this, 'plugin_deactivate') );
    }

    public function allow_swf($mimes)
    {
        $unfiltered = current_user_can( 'unfiltered_html' );

        if (!empty($unfiltered)) {
            $mimes['swf'] = 'application/x-shockwave-flash';
        }

        return $mimes;
    }

    public function admin_notice_get_pro() {
        $user_id = get_current_user_id();
        if ( ! get_user_meta( $user_id, 'inv_notice_dismissed_addswfsupport' ) && ! get_user_meta( $user_id, 'inv_notice_dismissed' ) ) {
            echo '<div class="notice notice-success is-dismissible">
                <div class="hreflang-x-default-tag-for-wpml-inventivo-wrapper">
                    <div class="hreflang-x-default-tag-for-wpml-inventivo-element">
                        <a href="https://www.inventivo.de/webseiten/wordpress-plugins" target="_blank">
                            <img src="' . esc_url( plugins_url( 'admin/images/icon-256x256-1.png', __FILE__ ) ) . '" />
                        </a>
                    </div>
                    <div class="hreflang-x-default-tag-for-wpml-inventivo-element">
                        <h2>More free WordPress plugins</h2>
                        <p><strong>Thanks for using this plugin.</strong><br />
                        We build small and focused WordPress plugins and publish them for free.<br />
                        </p>
                        <p>
                            <a class="wp-core-ui button" target="_blank" href="https://www.inventivo.de/webseiten/wordpress-plugins" style="color: #FFFFFF; background: #A6CE38; border-color: #A6CE38">
                            See all our plugins
                            </a>
                            <br /><br />
                            <a href="' . esc_url( wp_nonce_url( add_query_arg( 'inv-notice-dismissed', '1' ), 'inv_notice_dismiss' ) ) . '" style="color: #AAAAAA;">Dismiss</a>
                        </p>
                    </div>
                </div>
            </div>';
        }
    }

    public function admin_style() {
        if ( get_user_meta( get_current_user_id(), 'inv_notice_dismissed_addswfsupport' ) || get_user_meta( get_current_user_id(), 'inv_notice_dismissed' ) ) {
        	return;
        }

        wp_enqueue_style('inventivo-addswfsupport-admin-styles', plugins_url('admin/css/admin-styles.css', __FILE__));
    }

    public function notice_dismissed()
    {
        if ( ! isset( $_GET['inv-notice-dismissed'] ) ) {
            return;
        }

        if ( ! current_user_can( 'read' ) ) {
            return;
        }

        $nonce = isset( $_GET['_wpnonce'] ) ? sanitize_text_field( wp_unslash( $_GET['_wpnonce'] ) ) : '';

        if ( ! wp_verify_nonce( $nonce, 'inv_notice_dismiss' ) ) {
            return;
        }

        add_user_meta( get_current_user_id(), 'inv_notice_dismissed_addswfsupport', 'true', true );
    }

    public function plugin_deactivate()
    {
        $user_id = get_current_user_id();
        delete_user_meta( $user_id, 'inv_notice_dismissed_addswfsupport' );
    }
}

if (is_admin()) {
    $inventivoAddSwfSupport = new InventivoAddSwfSupport();
}
