<?php
/**
 * Roots & Routes WordPress theme functions.
 */

if (!defined('ABSPATH')) {
    exit;
}

const RAR_OPTION_GROUP = 'rar_settings_group';
const RAR_OPTION_NAME = 'rar_settings';

function rar_default_settings() {
    return [
        'rewardful_site_id' => '0dcd77',
        'rewardful_api_secret' => '',
        'rewardful_campaign_id' => '',
        'stripe_secret_key' => '',
        'stripe_publishable_key' => '',
        'stripe_price_id' => '',
    ];
}

function rar_get_settings() {
    $settings = get_option(RAR_OPTION_NAME, []);
    return wp_parse_args(is_array($settings) ? $settings : [], rar_default_settings());
}

function rar_get_setting($key) {
    $settings = rar_get_settings();
    return isset($settings[$key]) ? trim((string) $settings[$key]) : '';
}

function rar_asset($file) {
    return get_template_directory_uri() . '/assets/' . ltrim($file, '/');
}

function rar_theme_setup() {
    add_theme_support('title-tag');
}
add_action('after_setup_theme', 'rar_theme_setup');

function rar_enqueue_assets() {
    $version = wp_get_theme()->get('Version');
    wp_enqueue_style('rar-fonts', 'https://fonts.googleapis.com/css2?family=Oswald:wght@400;500;600;700&family=Open+Sans:wght@400;600;700&display=swap', [], null);
    wp_enqueue_style('rar-icons', 'https://cdnjs.cloudflare.com/ajax/libs/font-awesome/6.5.1/css/all.min.css', [], '6.5.1');
    wp_enqueue_style('rar-main', rar_asset('main.css'), [], $version);

    $config = [
        'checkoutEndpoint' => esc_url_raw(rest_url('roots-routes/v1/create-checkout-session')),
        'affiliateEndpoint' => esc_url_raw(rest_url('roots-routes/v1/create-affiliate')),
        'homeUrl' => esc_url_raw(home_url('/')),
    ];

    if (is_page_template('page-affiliate.php')) {
        wp_enqueue_style('rar-affiliate', rar_asset('affiliate.css'), ['rar-main'], $version);
        wp_enqueue_script('rar-affiliate', rar_asset('affiliate.js'), [], $version, true);
        wp_localize_script('rar-affiliate', 'RAR_CONFIG', $config);
    } else {
        wp_enqueue_script('stripe-js', 'https://js.stripe.com/v3/', [], null, false);
        wp_enqueue_script('rar-main', rar_asset('main.js'), ['stripe-js'], $version, true);
        wp_localize_script('rar-main', 'RAR_CONFIG', $config);
    }
}
add_action('wp_enqueue_scripts', 'rar_enqueue_assets');

function rar_print_rewardful_script() {
    $site_id = rar_get_setting('rewardful_site_id');
    if (!$site_id) {
        return;
    }
    ?>
    <script>(function(w,r){w._rwq=r;w[r]=w[r]||function(){(w[r].q=w[r].q||[]).push(arguments)}})(window,'rewardful');</script>
    <script async src="https://r.wdfl.co/rw.js" data-rewardful="<?php echo esc_attr($site_id); ?>"></script>
    <?php
}
add_action('wp_head', 'rar_print_rewardful_script', 20);

function rar_register_settings() {
    register_setting(RAR_OPTION_GROUP, RAR_OPTION_NAME, [
        'sanitize_callback' => 'rar_sanitize_settings',
        'default' => rar_default_settings(),
    ]);
}
add_action('admin_init', 'rar_register_settings');

function rar_sanitize_settings($input) {
    $input = is_array($input) ? $input : [];
    return [
        'rewardful_site_id' => sanitize_text_field($input['rewardful_site_id'] ?? '0dcd77'),
        'rewardful_api_secret' => sanitize_text_field($input['rewardful_api_secret'] ?? ''),
        'rewardful_campaign_id' => sanitize_text_field($input['rewardful_campaign_id'] ?? ''),
        'stripe_secret_key' => sanitize_text_field($input['stripe_secret_key'] ?? ''),
        'stripe_publishable_key' => sanitize_text_field($input['stripe_publishable_key'] ?? ''),
        'stripe_price_id' => sanitize_text_field($input['stripe_price_id'] ?? ''),
    ];
}

function rar_add_settings_page() {
    add_options_page(
        'Roots & Routes Settings',
        'Roots & Routes',
        'manage_options',
        'roots-routes-settings',
        'rar_render_settings_page'
    );
}
add_action('admin_menu', 'rar_add_settings_page');

function rar_render_input($settings, $key, $label, $type = 'text', $help = '') {
    ?>
    <tr>
        <th scope="row"><label for="rar_<?php echo esc_attr($key); ?>"><?php echo esc_html($label); ?></label></th>
        <td>
            <input
                id="rar_<?php echo esc_attr($key); ?>"
                class="regular-text"
                type="<?php echo esc_attr($type); ?>"
                name="<?php echo esc_attr(RAR_OPTION_NAME . '[' . $key . ']'); ?>"
                value="<?php echo esc_attr($settings[$key] ?? ''); ?>"
                autocomplete="off"
            >
            <?php if ($help) : ?>
                <p class="description"><?php echo esc_html($help); ?></p>
            <?php endif; ?>
        </td>
    </tr>
    <?php
}

function rar_render_settings_page() {
    if (!current_user_can('manage_options')) {
        return;
    }
    $settings = rar_get_settings();
    ?>
    <div class="wrap">
        <h1>Roots &amp; Routes Settings</h1>
        <p>Add your private API keys here. These values are stored server-side in WordPress and are never printed into the public page.</p>
        <form method="post" action="options.php">
            <?php settings_fields(RAR_OPTION_GROUP); ?>
            <table class="form-table" role="presentation">
                <?php
                rar_render_input($settings, 'rewardful_site_id', 'Rewardful Site ID', 'text', 'Your script currently uses 0dcd77.');
                rar_render_input($settings, 'rewardful_api_secret', 'Rewardful API Secret', 'password', 'Required for affiliate signup on /affiliate/. Find it in Rewardful company settings.');
                rar_render_input($settings, 'rewardful_campaign_id', 'Rewardful Campaign ID', 'text', 'Optional. Leave blank to use your default Rewardful campaign.');
                rar_render_input($settings, 'stripe_secret_key', 'Stripe Secret Key', 'password', 'Required for embedded checkout.');
                rar_render_input($settings, 'stripe_publishable_key', 'Stripe Publishable Key', 'text', 'Required for embedded checkout.');
                rar_render_input($settings, 'stripe_price_id', 'Stripe Price ID', 'text', 'The recurring $11/month price ID.');
                ?>
            </table>
            <?php submit_button('Save Roots & Routes Settings'); ?>
        </form>
    </div>
    <?php
}

function rar_register_rest_routes() {
    register_rest_route('roots-routes/v1', '/create-affiliate', [
        'methods' => WP_REST_Server::CREATABLE,
        'callback' => 'rar_create_rewardful_affiliate',
        'permission_callback' => '__return_true',
    ]);

    register_rest_route('roots-routes/v1', '/create-checkout-session', [
        'methods' => WP_REST_Server::CREATABLE,
        'callback' => 'rar_create_checkout_session',
        'permission_callback' => '__return_true',
    ]);
}
add_action('rest_api_init', 'rar_register_rest_routes');

function rar_clean_request_value(WP_REST_Request $request, $key) {
    return trim((string) $request->get_param($key));
}

function rar_json_error($message, $status = 400) {
    return new WP_Error('roots_routes_error', $message, ['status' => $status]);
}

function rar_create_rewardful_affiliate(WP_REST_Request $request) {
    $api_secret = rar_get_setting('rewardful_api_secret');
    if (!$api_secret) {
        return rar_json_error('Rewardful is almost connected. Add the Rewardful API Secret in Settings > Roots & Routes.', 500);
    }

    $first_name = sanitize_text_field(rar_clean_request_value($request, 'first_name'));
    $last_name = sanitize_text_field(rar_clean_request_value($request, 'last_name'));
    $email = sanitize_email(rar_clean_request_value($request, 'email'));
    $paypal_email = sanitize_email(rar_clean_request_value($request, 'paypal_email'));

    if (!$first_name || !$last_name || !$email) {
        return rar_json_error('First name, last name, and email are required.', 400);
    }

    $body = [
        'first_name' => $first_name,
        'last_name' => $last_name,
        'email' => $email,
        'state' => 'active',
        'receive_new_commission_notifications' => 'true',
    ];

    if ($paypal_email) {
        $body['paypal_email'] = $paypal_email;
    }

    $campaign_id = rar_get_setting('rewardful_campaign_id');
    if ($campaign_id) {
        $body['campaign_id'] = $campaign_id;
    }

    $response = wp_remote_post('https://api.getrewardful.com/v1/affiliates', [
        'timeout' => 20,
        'headers' => [
            'Authorization' => 'Basic ' . base64_encode($api_secret . ':'),
        ],
        'body' => $body,
    ]);

    if (is_wp_error($response)) {
        return rar_json_error('Could not reach Rewardful. Please try again in a minute.', 502);
    }

    $status = wp_remote_retrieve_response_code($response);
    $data = json_decode(wp_remote_retrieve_body($response), true);

    if ($status < 200 || $status >= 300) {
        $details = isset($data['details']) && is_array($data['details']) ? implode(' ', $data['details']) : '';
        $message = $details ?: ($data['error'] ?? 'Rewardful could not create this affiliate.');
        return rar_json_error($message, $status);
    }

    $referral_url = '';
    if (!empty($data['links'][0]['url'])) {
        $referral_url = esc_url_raw($data['links'][0]['url']);
    }

    return rest_ensure_response([
        'message' => $referral_url ? 'Your affiliate account is ready.' : 'Your affiliate account is ready. Check Rewardful for the tracking link.',
        'affiliateId' => sanitize_text_field($data['id'] ?? ''),
        'referralUrl' => $referral_url,
    ]);
}

function rar_create_checkout_session(WP_REST_Request $request) {
    $stripe_secret = rar_get_setting('stripe_secret_key');
    $stripe_publishable = rar_get_setting('stripe_publishable_key');
    $stripe_price = rar_get_setting('stripe_price_id');

    if (!$stripe_secret || !$stripe_publishable || !$stripe_price) {
        return rar_json_error('Stripe is almost connected. Add Stripe keys and the Price ID in Settings > Roots & Routes.', 500);
    }

    $name = sanitize_text_field(rar_clean_request_value($request, 'name'));
    $email = sanitize_email(rar_clean_request_value($request, 'email'));
    $phone = sanitize_text_field(rar_clean_request_value($request, 'phone'));
    $dream_destination = sanitize_text_field(rar_clean_request_value($request, 'dream_destination'));
    $traveler_type = sanitize_text_field(rar_clean_request_value($request, 'traveler_type'));
    $referral = sanitize_text_field(rar_clean_request_value($request, 'referral'));

    if (!$name || !$email || !$phone) {
        return rar_json_error('Name, email, and phone are required.', 400);
    }

    $body = [
        'mode' => 'subscription',
        'ui_mode' => 'embedded',
        'customer_email' => $email,
        'line_items[0][price]' => $stripe_price,
        'line_items[0][quantity]' => '1',
        'subscription_data[trial_period_days]' => '7',
        'subscription_data[metadata][name]' => $name,
        'subscription_data[metadata][phone]' => $phone,
        'subscription_data[metadata][dream_destination]' => $dream_destination,
        'subscription_data[metadata][traveler_type]' => $traveler_type,
        'phone_number_collection[enabled]' => 'true',
        'metadata[name]' => $name,
        'metadata[phone]' => $phone,
        'metadata[dream_destination]' => $dream_destination,
        'metadata[traveler_type]' => $traveler_type,
        'metadata[source]' => 'roots-and-routes-wordpress',
        'return_url' => home_url('/?checkout_session_id={CHECKOUT_SESSION_ID}'),
    ];

    if ($referral) {
        $body['client_reference_id'] = $referral;
    }

    $response = wp_remote_post('https://api.stripe.com/v1/checkout/sessions', [
        'timeout' => 20,
        'headers' => [
            'Authorization' => 'Basic ' . base64_encode($stripe_secret . ':'),
        ],
        'body' => $body,
    ]);

    if (is_wp_error($response)) {
        return rar_json_error('Could not reach Stripe. Please try again in a minute.', 502);
    }

    $status = wp_remote_retrieve_response_code($response);
    $data = json_decode(wp_remote_retrieve_body($response), true);

    if ($status < 200 || $status >= 300) {
        $message = $data['error']['message'] ?? 'Unable to create Stripe checkout session.';
        return rar_json_error($message, $status);
    }

    return rest_ensure_response([
        'clientSecret' => sanitize_text_field($data['client_secret'] ?? ''),
        'publishableKey' => $stripe_publishable,
    ]);
}

function rar_create_affiliate_page() {
    $existing = get_page_by_path('affiliate');
    if ($existing) {
        return;
    }

    $page_id = wp_insert_post([
        'post_title' => 'Affiliate',
        'post_name' => 'affiliate',
        'post_status' => 'publish',
        'post_type' => 'page',
        'page_template' => 'page-affiliate.php',
    ]);

    if ($page_id && !is_wp_error($page_id)) {
        update_post_meta($page_id, '_wp_page_template', 'page-affiliate.php');
    }
}
add_action('after_switch_theme', 'rar_create_affiliate_page');
