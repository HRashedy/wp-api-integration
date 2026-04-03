<?php
/**
 * Plugin Name: WP API Integration Pro
 */

if (!defined('ABSPATH')) exit;

class WP_API_Integration {

    public function __construct() {
        add_shortcode('api_data', [$this, 'display_data']);
        add_action('rest_api_init', function () {
            register_rest_route('custom/v1', '/data', [
                'methods' => 'GET',
                'callback' => [$this, 'get_data']
            ]);
        });
    }

    public function get_data() {
        $cached = get_transient('api_data');
        if ($cached) return $cached;

        $response = wp_remote_get('https://api.publicapis.org/entries');

        if (is_wp_error($response)) {
            return ['error' => 'API failed'];
        }

        $body = wp_remote_retrieve_body($response);
        set_transient('api_data', $body, 3600);

        return $body;
    }

    public function display_data() {
        $data = $this->get_data();
        return '<pre>' . esc_html(print_r($data, true)) . '</pre>';
    }
}

new WP_API_Integration();
