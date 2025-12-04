<?php

class RADP_REST_API_Demo {
    function __construct() {
        add_action('rest_api_init', [$this, 'register_routes']);
    }

    function register_routes() {
        register_rest_route('rest-api-demo/v1', '/hello', [
            'method' => 'GET',
            'callback' => [$this, 'say_hello'],
            'permission_callback' => '__return_true'
        ]);
        register_rest_route('rest-api-demo/v1', '/hi', [
            'method' => 'GET',
            'callback' => [$this, 'say_hi'],
            'permission_callback' => '__return_true'
        ]);
        register_rest_route('rest-api-demo/v1', '/books/(?P<id>\d+)', [
            'method' => 'GET',
            'callback' => [$this, 'show_books'],
            'permission_callback' => '__return_true'
        ]);
        register_rest_route('rest-api-demo/v1', '/books/(?P<id>\d+)/chapters/(?P<chapter>\d+)', [
            'method' => 'GET',
            'callback' => [$this, 'show_books_with_chapters'],
            'permission_callback' => '__return_true'
        ]);

        register_rest_route('rest-api-demo/v1', '/post-demo', array(
            'methods' => 'POST',
            'callback' => array($this, 'post_demo'),
            'permission_callback' => '__return_true',
        ));
    }

    function post_demo($request) {
        $body = $request->get_json_params();
        if (empty($body['name'])) {
            return new WP_Error('missing_name', 'Name is required', array('status' => 400));
        }
        return new WP_REST_Response(array(
            'message' => 'POST data received successfully',
            'received_data' => $body,
            'processed_at' => current_time('mysql'),
            'data_retrieval' => array(
                'all_body_data' => '$request->get_json_params()',
                'single_field' => '$request->get_param(\'field_name\') // for form data',
                'note' => 'Use get_json_params() for JSON bodies, get_param() for form data'
            )
        ), 201);
    }

    function show_books_with_chapters($request) {
        $id = $request->get_param('id');
        $chapter_id = $request->get_param('chapter');
        $page = $request->get_param('page');
        $all_params = $request->get_params();


        if (!is_numeric($id)) {
            return new WP_Error('invalid_id', 'ID must be a number', array('status' => 400));
        }
        $data = [
            'message' => "You have requested the book with id = {$id}",
            'chapter' => "You have requested chapter = {$chapter_id}",
            'page' => empty($page) ? "No Page" : "Page = {$page}",
            'all' => $all_params,
            'status' => 'success',
        ];
        return new WP_REST_Response($data);
    }

    function show_books($request) {
        $id = $request->get_param('id');

        if (!is_numeric($id)) {
            return new WP_Error('invalid_id', 'ID must be a number', array('status' => 400));
        }
        $data = [
            'message' => "You have requested the book with id = {$id}",
            'status' => 'success'
        ];
        return new WP_REST_Response($data);
    }

    function say_hello($request) {
        $data = [
            'message' => 'Hello from REST API',
            'status' => 'success'
        ];

        return new WP_REST_Response($data, 200);
    }

    function say_hi($request) {
        $data = [
            'message' => 'Hi from REST API',
            'status' => 'success'
        ];

        return new WP_REST_Response($data, 200);
    }
}