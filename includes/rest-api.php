<?php

add_action(
    'rest_api_init',
    static function () {
        $controller = new BA_REST_Controller();
        $controller->register_routes();
    },
    11,
    0
);

class BA_REST_Controller
{

    const route_namespace = 'babe_api/v2';

    public function register_routes()
    {
        register_rest_route(
            self::route_namespace,
            '/bookings',
            array(
                'methods' => WP_REST_Server::READABLE,
                'callback' => array($this, 'get_bookings'),
            ),
        );
    }

    public function get_bookings(WP_REST_Request $request)
    {
        $items = get_posts([
            'post_type'              => BABE_Post_types::$booking_obj_post_type,
            'posts_per_page'         => -1,
            'post_status'            => 'publish',
            'cache_results'          => false,
            'orderby'                => 'title',
            'order'                  => 'ASC',
            'suppress_filters' => false,
        ]);

        return $items;
    }
}
