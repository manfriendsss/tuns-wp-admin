<?php
/**
 * Plugin Name: Tuns Workshop Admin Customizer
 * Description: Biến giao diện WordPress Admin trở nên sang trọng theo phong cách Artisan.
 * Version: 1.0
 * Author: Tuns Workshop
 */

if ( ! defined( 'ABSPATH' ) ) exit;

// 1. Thay đổi Logo trang Đăng nhập
function tuns_custom_login_logo() { ?>
    <style type="text/css">
        body.login { background: #F4F4F4 !important; }
        #login h1 a, .login h1 a {
            background-image: url('http://tunsstore.local/wp-content/uploads/2026/03/Tunronglac1.png');
            height: 100px;
            width: 320px;
            background-size: contain;
            background-repeat: no-repeat;
            padding-bottom: 30px;
        }
        .login form { border-radius: 20px; box-shadow: 0 20px 50px rgba(0,0,0,0.1) !important; border: none !important; padding: 40px !important; }
        .wp-core-ui .button-primary { background: #000 !important; border-color: #000 !important; border-radius: 10px; text-transform: uppercase; font-weight: 900; letter-spacing: 1px; }
    </style>
<?php }
add_action( 'login_enqueue_scripts', 'tuns_custom_login_logo' );

// 2. Tùy biến Màu sắc & CSS trong Admin
function tuns_admin_custom_css() {
    echo '<style>
        /* Sidebar Dark Theme */
        #adminmenuback, #adminmenuwrap, #adminmenu { background-color: #000 !important; }
        #adminmenu .wp-has-current-submenu .wp-submenu, #adminmenu .wp-submenu { background-color: #111 !important; }
        #adminmenu li.current a.menu-top, #adminmenu li.wp-has-current-submenu a.wp-has-current-submenu { background: #e67e22 !important; color: #fff !important; }
        #adminmenu li.menu-top:hover, #adminmenu li.menu-top > a:focus { background-color: #222 !important; color: #e67e22 !important; }
        #wpadminbar { background: #000 !important; }
        
        /* Dashboard Widget Styling */
        .postbox { border-radius: 15px; border: none; box-shadow: 0 5px 20px rgba(0,0,0,0.05) !important; overflow: hidden; }
        .postbox-header { background: #F9F8F6 !important; border-bottom: 1px solid #eee !important; font-weight: 800 !important; }
        
        /* WooCommerce Order Status Colors */
        .status-completed { background: #e8f5e9 !important; color: #2e7d32 !important; border-radius: 5px; }
        .status-processing { background: #e3f2fd !important; color: #1565c0 !important; border-radius: 5px; }
        
        /* Custom Branding Footnote */
        #wpfooter { color: #aaa; font-style: italic; font-weight: 700; text-transform: uppercase; font-size: 10px; letter-spacing: 2px; }
    </style>';
}
add_action('admin_head', 'tuns_admin_custom_css');

// 3. Thay đổi chữ "WordPress" ở Footer
function tuns_admin_footer_text () {
    echo 'Hệ thống Quản trị Artisan V2.0 - <span style="color:#e67e22">TUNS WORKSHOP</span>';
}
add_filter('admin_footer_text', 'tuns_admin_footer_text');

// 4. Dọn dẹp Menu (Ẩn các mục thừa)
function tuns_remove_menu_pages() {
    // remove_menu_page( 'edit.php' );                   // Posts
    remove_menu_page( 'edit-comments.php' );          // Comments (nếu không dùng)
    remove_menu_page( 'tools.php' );                  // Tools
    // remove_menu_page( 'plugins.php' );             // Plugins
}
add_action( 'admin_menu', 'tuns_remove_menu_pages', 999 );
