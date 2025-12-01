<?php
/*
Plugin Name: Import Users Plugin
Description: Import Users Plugin used to upload bulk users 
Version: 1.0
Author: Saravana Kumar
*/
function addAdminPageContent() {
  add_menu_page('Import WP Users', 'Import WP Users', 'manage_options', __FILE__, 'adminPageContent', 'dashicons-businessman');
}

function adminPageContent() {
  // Use plugin_dir_path to dynamically construct the path to import.php
  require(plugin_dir_path(__FILE__) . 'import.php');
}

add_action('admin_menu', 'addAdminPageContent');