<?php
/**
 * Plugin Name: CIZIC ERP
 * Plugin URI: https://cizicelevator.com
 * Description: ERP System for CIZIC Elevators & Automation.
 * Version: 1.0.0
 * Author: CIZIC
 * Author URI: https://cizicelevator.com
 * License: GPL v2 or later
 * Text Domain: cizic
 */

if (!defined('ABSPATH')) {
    exit;
}

define('CIZIC_VERSION', '1.0.0');
define('CIZIC_PLUGIN_PATH', plugin_dir_path(__FILE__));
define('CIZIC_PLUGIN_URL', plugin_dir_url(__FILE__));

require_once CIZIC_PLUGIN_PATH . 'includes/class-admin.php';
require_once CIZIC_PLUGIN_PATH . 'admin/class-customers.php';
require_once CIZIC_PLUGIN_PATH . 'admin/class-quotations.php';
require_once CIZIC_PLUGIN_PATH . 'includes/class-install.php';

register_activation_hook(__FILE__, array('CIZIC_Install', 'install'));

function cizic_start() {

    $admin = new CIZIC_Admin();
    $admin->run();

    $customers = new CIZIC_Customers();
    $quotations = new CIZIC_Quotations();

}

cizic_start();