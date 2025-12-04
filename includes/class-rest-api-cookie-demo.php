<?php
class RADP_REST_API_Cookie_Demo {
    function __construct() {
        add_action('rest_api_init', array($this, 'register_routes'));
        add_shortcode('rest_api_cookie_demo', array($this, 'render'));
    }

    function register_routes() {
        register_rest_route('rest-api-demo/v1', '/cookie-auth', array(
            'methods' => 'GET',
            'callback' => array($this, 'cookie_auth_demo'),
            'permission_callback' => array($this, 'check_cookie_auth'),
        ));

        register_rest_route('rest-api-demo/v1', '/cookie-auth-post', array(
            'methods' => 'POST',
            'callback' => array($this, 'cookie_auth_post_demo'),
            'permission_callback' => array($this, 'check_cookie_auth'),
        ));
    }

    public function check_cookie_auth($request) {
        // For cookie authentication, WordPress checks if user is logged in
        // The nonce verification happens automatically for logged-in users
        return is_user_logged_in();
    }

    public function cookie_auth_demo($request) {
        $current_user = wp_get_current_user();

        return new WP_REST_Response(array(
            'message' => 'Cookie authentication successful!',
            'user_id' => $current_user->ID,
            'user_login' => $current_user->user_login,
            'user_email' => $current_user->user_email,
            'display_name' => $current_user->display_name,
            'timestamp' => current_time('mysql'),
            'method' => 'GET'
        ), 200);
    }

    public function cookie_auth_post_demo($request) {
        $body = $request->get_json_params();
        $current_user = wp_get_current_user();

        return new WP_REST_Response(array(
            'message' => 'POST with cookie authentication successful!',
            'user_id' => $current_user->ID,
            'user_login' => $current_user->user_login,
            'received_data' => $body,
            'timestamp' => current_time('mysql'),
            'method' => 'POST'
        ), 201);
    }



    function render() {
        $nonce = wp_create_nonce('wp_rest');
        ob_start();
        ?>
        <div id="rest-api-cookie-demo" style="margin: 20px 0; padding: 20px; border: 1px solid #ddd; border-radius: 5px;">
            <h3>REST API Cookie Authentication Demo</h3>
            <p>This button demonstrates cookie authentication with WordPress REST API.</p>
            <?php if (is_user_logged_in()): ?>
                <p><strong>Status:</strong> You are logged in as <?php echo wp_get_current_user()->display_name; ?></p>
                <button id="cookie-auth-get-btn" class="button">Test GET with Cookie Auth</button>
                <button id="cookie-auth-post-btn" class="button">Test POST with Cookie Auth</button>
                <button id="cookie-auth-unauthorized-btn" class="button" style="background: #dc3232; color: white; margin-left: 10px;">Test Unauthorized Call</button>
            <?php else: ?>
                <p><strong>Status:</strong> You are not logged in. Please <a href="<?php echo wp_login_url(get_permalink()); ?>">login</a> to test cookie authentication.</p>
                <button id="cookie-auth-guest-btn" class="button" disabled>Login Required</button>
                <button id="cookie-auth-unauthorized-guest-btn" class="button" style="background: #dc3232; color: white; margin-left: 10px;">Test Unauthorized Call</button>
            <?php endif; ?>
            <div id="demo-response" style="margin-top: 15px; padding: 10px; background: #f9f9f9; border-radius: 3px; display: none;"></div>
        </div>
        <script type="text/javascript">
            document.addEventListener('DOMContentLoaded', function () {
                const nonce = '<?php echo $nonce; ?>';
                const ajaxUrl = '<?php echo esc_url_raw(rest_url('rest-api-demo/v1/')); ?>';
                document.getElementById('cookie-auth-get-btn').addEventListener('click', async function () {
                    try {
                        const response = await fetch(ajaxUrl + 'cookie-auth', {
                            method: 'GET',
                            headers: {
                                'X-WP-Nonce': nonce,
                                'Content-Type': 'application/json'
                            },
                            credentials: 'same-origin'
                        });

                        if (!response.ok) {
                            const errorData = await response.json();
                            showResponse(errorData, 'error');
                            return;
                        }

                        const data = await response.json();
                        showResponse(data, 'success');
                    } catch (error) {
                        showResponse({ error: error.message }, 'error');
                    }
                });

                document.getElementById('cookie-auth-unauthorized-btn').addEventListener('click', async function () {
                    try {
                        const response = await fetch(ajaxUrl + 'cookie-auth', {
                            method: 'GET',
                            headers: {
                                'Content-Type': 'application/json'
                            },
                            credentials: 'same-origin'
                        });

                        if (!response.ok) {
                            const errorData = await response.json();
                            showResponse(errorData, 'error');
                            return;
                        }

                        const data = await response.json();
                        showResponse(data, 'success');
                    } catch (error) {
                        showResponse({ error: error.message }, 'error');
                    }
                });

                document.getElementById('cookie-auth-post-btn').addEventListener('click', async function () {
                    try {
                        const response = await fetch(ajaxUrl + 'cookie-auth-post', {
                            method: 'POST',
                            headers: {
                                'X-WP-Nonce': nonce,
                                'Content-Type': 'application/json'
                            },
                            credentials: 'same-origin',
                            body: JSON.stringify({
                                demo_data: 'This is test data',
                                timestamp: new Date().toISOString()
                            })
                        });

                        if (!response.ok) {
                            const errorData = await response.json();
                            showResponse(errorData, 'error');
                            return;
                        }

                        const data = await response.json();
                        showResponse(data, 'success');
                    } catch (error) {
                        showResponse({ error: error.message }, 'error');
                    }
                });

                function showResponse(data, status) {
                    const responseDiv = document.getElementById('demo-response');
                    responseDiv.style.display = 'block';

                    if (status === 'success') {
                        responseDiv.innerHTML = '<pre style="color: green;">' + JSON.stringify(data, null, 2) + '</pre>';
                    } else {
                        responseDiv.innerHTML = '<pre style="color: red;">Error: ' + JSON.stringify(data, null, 2) + '</pre>';
                    }
                }
            })
        </script>
        <?
        return ob_get_clean();
    }
}