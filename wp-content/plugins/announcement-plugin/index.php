<?php

/*
  Plugin Name: Announcement Plugin
  Description: Add a simple announcement to your website.
  Version 1.0
  Author: Mark
  Author URI: https://mplp-portfolio.netlify.app/
*/

if( ! defined( 'ABSPATH' ) ) exit; // Exit if accessed directly

class AnnouncementPlugin {
  function __construct() {

    // Hook into frontend to display announcement
    add_action('wp_head', array($this, 'display_announcement'));
    add_action('wp_footer', array($this, 'display_announcement'));

    // create menu in settings
    add_action( 'admin_menu', array( $this, 'add_admin_menu' ));
    add_action('admin_init', array($this, 'register_settings'));
  }

  // Display announcement on frontend
  function display_announcement() {
      $text = get_option('announcement_text', 'Welcome to our website!');
      $location = get_option('announcement_location', '0'); // 0 = Header, 1 = Footer

      if (!empty($text)) {
          $announcement_html = '<div class="announcement-bar" style="text-align: center; padding: 10px; background: #ffeb3b; color: #000; font-weight: bold;">' . esc_html($text) . '</div>';

          if ($location === '0' && current_filter() === 'wp_head') {
              echo $announcement_html; // Display in header
          } elseif ($location === '1' && current_filter() === 'wp_footer') {
              echo $announcement_html; // Display in footer
          }
      }
  }

  function register_settings() {
    
    add_settings_section('announcement_section', null, null, 'announcement-setting-page');
    add_settings_field('announcement_location', 'Announcement Location', array($this, 'announcementLocationHTML'), 'announcement-setting-page', 'announcement_section');
    register_setting('announcement-settings-group', 'announcement_location', array('sanitize_callback' => array($this, 'sanitizeLocation'),'default' => '0'));
    // add text
    add_settings_field('announcement_text', 'Announcement Text', array($this, 'announcementHTML'), 'announcement-setting-page', 'announcement_section');
    register_setting('announcement-settings-group', 'announcement_text', array('sanitize_callback' => 'sanitize_text_field', 'default' => 'Post Statistics'));
    
  }

  function announcementHTML() { ?>
<textarea name="announcement_text" rows="4"
  cols="50"><?php echo esc_textarea(get_option('announcement_text')); ?></textarea>

<?php } 

  function announcementLocationHTML() { ?>
<select name="announcement_location">
  <option value="0" <?php selected(get_option('announcement_location'), '0') ?>>Header</option>
  <option value="1" <?php selected(get_option('announcement_location'), '1') ?>>Footer</option>
</select>
<?php }

  function sanitizeLocation($input) {
    // drop down menu display location
    // input should be either 0 or 1 and nothing else
    if ($input != '0' AND $input != '1') {
      // error message will be displayed on the admin dashboard > Settings > Word Count
      add_settings_error('wcp_location', 'wcp_location_error', 'Display location must be either Header or Footer.');
      return get_option('wcp_location');
    }
    return $input;
  }

  function add_admin_menu() {
    add_options_page('Announcement Settings', 
    'Announcements', 
    'manage_options', 
    'announcement-setting-page',
    array($this, 'setting_page_HTML'));
  }

  function setting_page_HTML() { ?>
<div class="container-wrap">
  <h1>Announcement Settings</h1>
  <form action="options.php" method="post">
    <?php 
      settings_fields('announcement-settings-group');
      do_settings_sections('announcement-setting-page');
      submit_button(); 
    ?>
  </form>
</div>
<?php }

}
 

$AnnouncementPlugin = new AnnouncementPlugin();