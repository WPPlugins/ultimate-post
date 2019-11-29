<?php
defined('ABSPATH') || exit;

if (!class_exists('WC_REST_Products_Controller')) {
    return;
}

class ULTP_ProductsController extends WC_REST_Products_Controller{

    protected function prepare_objects_query($request){
        $args = parent::prepare_objects_query($request);
		$args['post_status'] = $request['status'];
		$tax_query = array();
        $tax_query[] = array(
            'taxonomy' => 'product_cat',
            'field'    => 'term_id',
            'terms'    => $request[ $key ],
        );
        
        $orderby = $request->get_param('orderby');
        $order   = $request->get_param('order');

        $ordering_args   = WC()->query->get_catalog_ordering_args($orderby, $order);
        $args['orderby'] = $ordering_args['orderby'];
        $args['order']   = $ordering_args['order'];
        if ($ordering_args['meta_key']) {
            $args['meta_key'] = $ordering_args['meta_key'];
        }

        return $args;
    }


    public function get_collection_params(){
        $params = parent::get_collection_params();
        $params['orderby']['enum'] = array_merge($params['orderby']['enum'], array('price', 'popularity', 'rating'));
        return $params;
    }
}
