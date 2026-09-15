<?php

/*
  Plugin Name: Featured Professor Block Type
  Version: 1.0
  Author: Mark
  Author URI: https:mplportfolio.com
*/

if( ! defined( 'ABSPATH' ) ) exit; // Exit if accessed directly

require_once plugin_dir_path(__FILE__) . 'inc/generateProfessorHTML.php';
require_once plugin_dir_path(__FILE__) . 'inc/relatedPostsHTML.php';

class FeaturedProfessor {
  function __construct() {
    add_action('init', [$this, 'onInit']);
  //  create custom REST API endpoint
    add_action('rest_api_init', [$this, 'profHTML']);
    add_filter('the_content', [$this, 'addRelatedPosts']);
  }

  function addRelatedPosts($content) {
    if (is_singular('professor') && in_the_loop() && is_main_query()) {
      return $content . relatedPostsHTML(get_the_id());
    }
    return $content;
  }

  function profHTML() {
    register_rest_route('featuredProfessor/v1', 'getHTML', array(
      'methods' => WP_REST_SERVER::READABLE, // GET
      'callback' => [$this, 'getProfHTML']
    ));
  }

  function getProfHTML($data) {
    // return is a JSON data
    // $data['profId'] pass prof ID
    return generateProfessorHTML($data['profId']);
  }

  function onInit() {
    // 1st arg: post type, 2nd arg: meta key, 3rd arg: array of options
    // 2nd arg 'featuredprofessor' should match the meta name in javascript { meta: { featuredprofessor: profsForMeta } }
    register_meta('post', 'featuredprofessor', array(
      'show_in_rest' => true,
      'type' => 'number',
      'single' => false // arrange the data in an array if true (in the database)
    ));

    wp_register_script('featuredProfessorScript', plugin_dir_url(__FILE__) . 'build/index.js', array('wp-blocks', 'wp-i18n', 'wp-editor'));
    wp_register_style('featuredProfessorStyle', plugin_dir_url(__FILE__) . 'build/index.css');

    register_block_type('ourplugin/featured-professor', array(
      'render_callback' => [$this, 'renderCallback'],
      'editor_script' => 'featuredProfessorScript',
      'editor_style' => 'featuredProfessorStyle'
    ));
  }

  function renderCallback($attributes) {
    if ($attributes['profId']) {
      // load styles if true
      wp_enqueue_style('featuredProfessorStyle');
      
      return generateProfessorHTML($attributes['profId']);
    } else {
      return NULL;
    }
  }

}

$featuredProfessor = new FeaturedProfessor();