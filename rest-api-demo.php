<?php 
/**
 * Plugin Name: REST API Demo
 * Description: A demo plugin showing how to create REST API endpoints in WordPress.
 * Version: 1.0.0
 * Author: Your Name
 * License: GPL v2 or later
 * License URI: https://www.gnu.org/licenses/gpl-2.0.html
 */

if ( ! defined( 'ABSPATH' ) ) {
    exit;
}

include_once plugin_dir_path( __FILE__ ) . 'includes/class-rest-api-demo.php';
include_once plugin_dir_path( __FILE__ ) . 'includes/class-rest-api-cookie-demo.php';
include_once plugin_dir_path( __FILE__ ) . 'includes/class-rest-api-course-demo.php';

new RADP_REST_API_Demo();
new RADP_REST_API_Cookie_Demo();
new RADP_REST_API_Course_Demo();