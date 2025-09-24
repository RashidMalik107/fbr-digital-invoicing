<?php
/**
 * Plugin Name: FBR Digital Invoicing
 * Description: Integration with FBR Digital Invoicing System
 * Version: 1.0
 * Author: Your Name
 */

// Prevent direct access
if (!defined('ABSPATH')) {
    exit;
}

// Define constants
define('FBR_PLUGIN_URL', plugin_dir_url(__FILE__));
define('FBR_PLUGIN_PATH', plugin_dir_path(__FILE__));

class FBRDigitalInvoicing {

    public function __construct() {
        add_action('admin_init', array($this, 'register_settings')); // This line hooks the new method
        add_action('init', array($this, 'init'));
        add_action('admin_menu', array($this, 'add_admin_menu'));
        add_action('wp_ajax_fbr_submit_invoice', array($this, 'handle_invoice_submission'));
        add_action('wp_ajax_nopriv_fbr_submit_invoice', array($this, 'handle_invoice_submission'));
        add_action('wp_ajax_fbr_validate_invoice', array($this, 'handle_invoice_validation'));
        add_action('wp_ajax_nopriv_fbr_validate_invoice', array($this, 'handle_invoice_validation'));

        register_activation_hook(__FILE__, array($this, 'activate'));
    }

    public function init() {
        // Load styles and scripts
        add_action('admin_enqueue_scripts', array($this, 'enqueue_admin_scripts'));
        add_action('wp_enqueue_scripts', array($this, 'enqueue_public_scripts'));
    }

    public function activate() {
        // Create necessary database tables or options
        update_option('fbr_security_token', '5fc2427e-8ff8-3ccc-845a-d7a6ac25dbd6');
        update_option('fbr_post_api', 'https://gw.fbr.gov.pk/di_data/v1/di/postinvoicedata_sb');
        update_option('fbr_validate_api', 'https://gw.fbr.gov.pk/di_data/v1/di/validateinvoicedata_sb');
    }

    public function add_admin_menu() {
        add_menu_page(
            'FBR Digital Invoicing',
            'FBR Invoicing',
            'manage_options',
            'fbr-invoicing',
            array($this, 'admin_page'),
            'dashicons-media-spreadsheet',
            30
        );

        add_submenu_page(
            'fbr-invoicing',
            'Create Invoice',
            'Create Invoice',
            'manage_options',
            'fbr-create-invoice',
            array($this, 'create_invoice_page')
        );

        add_submenu_page(
            'fbr-invoicing',
            'Settings',
            'Settings',
            'manage_options',
            'fbr-settings',
            array($this, 'settings_page')
        );
    }

    public function enqueue_admin_scripts($hook) {
        if (strpos($hook, 'fbr-invoicing') !== false) {
            wp_enqueue_style('fbr-admin-css', FBR_PLUGIN_URL . 'assets/admin.css');
            wp_enqueue_script('fbr-admin-js', FBR_PLUGIN_URL . 'assets/admin.js', array('jquery'), '1.0', true);
            wp_enqueue_style('font-awesome', 'https://cdnjs.cloudflare.com/ajax/libs/font-awesome/5.15.3/css/all.min.css', array(), '5.15.3');
            wp_enqueue_script('tailwind-cdn', 'https://cdn.tailwindcss.com', array(), null, false);
            // Enqueue the built-in WordPress date picker script
            wp_enqueue_script('jquery-ui-datepicker');
            
            // Enqueue the date picker styles
            wp_enqueue_style('jquery-ui-style', 'https://code.jquery.com/ui/1.12.1/themes/base/jquery-ui.css');


            wp_localize_script('fbr-admin-js', 'fbr_ajax', array(
                'ajax_url' => admin_url('admin-ajax.php'),
                'nonce' => wp_create_nonce('fbr_nonce')
            ));
        }
    }


       public function register_settings() {
        register_setting('fbr_settings_group', 'fbr_security_token');
        register_setting('fbr_settings_group', 'fbr_post_api');
        register_setting('fbr_settings_group', 'fbr_validate_api');
        register_setting('fbr_settings_group', 'fbr_seller_ntn');
        register_setting('fbr_settings_group', 'fbr_seller_name');
        register_setting('fbr_settings_group', 'fbr_seller_province');
        register_setting('fbr_settings_group', 'fbr_seller_address');
    }
    
    public function enqueue_public_scripts() {
        if (is_page('fbr-invoice')) {
            wp_enqueue_style('fbr-public-css', FBR_PLUGIN_URL . 'assets/public.css');
            wp_enqueue_script('fbr-public-js', FBR_PLUGIN_URL . 'assets/public.js', array('jquery'), '1.0', true);

            wp_localize_script('fbr-public-js', 'fbr_ajax', array(
                'ajax_url' => admin_url('admin-ajax.php'),
                'nonce' => wp_create_nonce('fbr_nonce')
            ));
        }
    }

    public function admin_page() {
        include FBR_PLUGIN_PATH . 'templates/admin-dashboard.php';
    }

    public function create_invoice_page() {
        include FBR_PLUGIN_PATH . 'templates/create-invoice.php';
    }

    public function settings_page() {
        // Check user capabilities
        if (!current_user_can('manage_options')) {
            return;
        }
        // Include the settings page template
        include FBR_PLUGIN_PATH . 'templates/settings.php';
    }

    public function handle_invoice_submission() {
        // Verify nonce
        if (!wp_verify_nonce($_POST['fbr_nonce_field'], 'fbr_nonce')) {
            wp_die('Security check failed');
        }

        // Check if form data is valid before proceeding
        if (!$this->validate_form_data($_POST)) {
            wp_send_json_error(array('message' => 'Validation failed. Please fill out all required fields.'));
        }

        $invoice_data = $this->prepare_invoice_data($_POST);
        $result = $this->call_fbr_api($invoice_data, 'post');

        wp_send_json($result);
    }

    public function handle_invoice_validation() {
        // Verify nonce
        if (!wp_verify_nonce($_POST['fbr_nonce_field'], 'fbr_nonce')) {
            wp_die('Security check failed');
        }

        // Check if form data is valid before proceeding
        if (!$this->validate_form_data($_POST)) {
            wp_send_json_error(array('message' => 'Validation failed. Please fill out all required fields.'));
        }

        $invoice_data = $this->prepare_invoice_data($_POST);
        $result = $this->call_fbr_api($invoice_data, 'validate');

        wp_send_json($result);
    }

    private function validate_form_data($post_data) {
        // List of all required fields in the form
        $required_fields = array(
            'invoiceDate',
            'ntN_CNIC',
            'buyerSellerName',
            'buyerProvince',
            'destinationAddress',
        );

        foreach ($required_fields as $field) {
            if (empty($post_data[$field])) {
                return false;
            }
        }

        // Validate invoice item details
        if (isset($post_data['invoiceItemDetails']) && is_array($post_data['invoiceItemDetails'])) {
            $item_required_fields = array(
                'hsCode',
                'productCode',
                'rate',
                'quantity',
                'valueSalesExcludingST',
                'productDescription'
            );
            foreach ($post_data['invoiceItemDetails'] as $item) {
                foreach ($item_required_fields as $item_field) {
                    if (empty($item[$item_field])) {
                        return false;
                    }
                }
            }
        } else {
            return false; // No items provided
        }

        return true;
    }

    private function prepare_invoice_data($post_data) {
        // Map form data to FBR payload structure
        $items = array();
        if (isset($post_data['invoiceItemDetails']) && is_array($post_data['invoiceItemDetails'])) {
            foreach ($post_data['invoiceItemDetails'] as $item) {
                $items[] = array(
                    'hsCode' => sanitize_text_field($item['hsCode']),
                    'productDescription' => sanitize_text_field($item['productDescription']),
                    'rate' => sanitize_text_field($item['rate']) . '%', // Format as string with %
                    'uoM' => 'Numbers, pieces, units', // Hardcoded as requested
                    'quantity' => floatval($item['quantity']),
                    'valueSalesExcludingST' => floatval($item['valueSalesExcludingST']),
                    'fixedNotifiedValueOrRetailPrice' => 0.00,
                    'salesTaxApplicable' => floatval($item['salesTaxApplicable']),
                    'salesTaxWithheldAtSource' => 0.00,
                    'extraTax' => 0.00,
                    'furtherTax' => 120.00,
                    'sroScheduleNo' => '',
                    'fedPayable' => 0.00,
                    'discount' => 0.00,
                    'saleType' => 'Goods at standard rate (default)',
                    'sroItemSerialNo' => '',
                    'totalValues' => floatval($item['totalValues'])
                );
            }
        }

        return array(
            'invoiceType' => 'Sale Invoice',
            'invoiceDate' => '2025-09-13',
            'sellerNTNCNIC' => '3520234514929',
            'sellerBusinessName' => 'Company 8',
            'sellerProvince' => 'Sindh',
            'sellerAddress' => 'Karachi',
            'buyerNTNCNIC' => '3520265613447',
            'buyerBusinessName' => 'FERTILIZER MANUFAC IRS NEW',
            'buyerProvince' => 'Sindh',
            'buyerAddress' => 'Karachi',
            'buyerRegistrationType' => sanitize_text_field($post_data['buyerRegistrationType']),
            'invoiceRefNo' => '',
            'scenarioId' => 'SN002',
            'items' => $items
        );
    }

    private function call_fbr_api($data, $action = 'post') {
        $token = get_option('fbr_security_token');
        $api_url = ($action == 'post') ? get_option('fbr_post_api') : get_option('fbr_validate_api');

        $args = array(
            'headers' => array(
                'Authorization' => 'Bearer ' . $token,
                'Content-Type' => 'application/json'
            ),
            'body' => json_encode($data),
            'timeout' => 30
        );

        $response = wp_remote_post($api_url, $args);

        if (is_wp_error($response)) {
            return array(
                'success' => false,
                'error' => $response->get_error_message()
            );
        }

        $body = wp_remote_retrieve_body($response);
        $decoded = json_decode($body, true);

        return array(
            'success' => true,
            'data' => $decoded,
            'http_code' => wp_remote_retrieve_response_code($response)
        );
    }
}

new FBRDigitalInvoicing();

// Shortcode for public invoice form
function fbr_invoice_form_shortcode() {
    ob_start();
    include FBR_PLUGIN_PATH . 'templates/public-invoice-form.php';
    return ob_get_clean();
}
add_shortcode('fbr_invoice_form', 'fbr_invoice_form_shortcode');
?>