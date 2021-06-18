<?php
/**
 * Plugin Name: CAI Add Scripts
 * Plugin URI: https://childressagency.com
 * Description: Add scripts to header, body and footer
 * Author: Childress Agency
 * Author URI: https://childressagency.com
 * Copyright: 2021 Childress Agency
 * Version: 1.0.9
 * Text Domain: cai-add-scripts
 * 
 * @package Childress Agency Tools
 * @subpackage CAI Add Scripts
 */

if(!defined('ABSPATH')){ exit; }

if(!class_exists('CAI_Add_Scripts')){
  class CAI_Add_Scripts{
    private $settings;

    function __construct(){
      $plugin_data = get_file_data(__FILE__, array('Version' => 'Version'));

      $this->settings = array(
        'plugin_name' => __('Childress Agency Add Scripts', 'cai-add-scripts'),
        'plugin_slug' => 'cai-add-scripts',
        'version' => $plugin_data['Version'],
        'dir' => dirname(__FILE__),
        'url' => plugin_dir_url(__FILE__),
        'license_active' => $this->validate_license(),
        'capability' => 'manage_options',
        'body_open_support' => $this->is_body_open_supported(),
        'gtm_id' => get_option('cai_gtm_id')
      );

      $this->load_dependencies();
      $this->init();
      $this->define_public_hooks();
      $this->define_admin_hooks();
    }

    function load_dependencies(){
      require_once $this->settings['dir'] . '/public/class-cai-add-scripts-public.php';
      require_once $this->settings['dir'] . '/admin/class-cai-add-scripts-admin.php';
      require_once $this->settings['dir'] . '/class-cai-license-manager-client.php';
      //require_once $this->settings['dir'] . '/vendors/plugin-update-checker/plugin-update-checker.php';
      //require_once $this->settings['dir'] . '/admin/class-cai-tools-plugin-updater.php';
    }

    function init(){
      add_action('init', array($this, 'cai_load_textdomain'));
      //add_action('plugins_loaded', array($this, 'cai_update_checker'));
      add_action ('admin_enqueue_scripts', array($this, 'enqueue_admin_styles'));
      add_filter('plugin_action_links_' . plugin_basename(__FILE__), array($this, 'add_settings_link'));
      if(is_admin()){
        add_action('init', array($this, 'init_license_manager_client'));
      }
    }

    function init_license_manager_client(){
      $license_manager = new CAI_License_Manager_Client(
        $this->settings,
        'https://dev.childressagency.com/testsite/api/cai-license-manager/v1',
        'plugin',
        'cai-add-scripts.zip'
      );
    }

    function define_public_hooks(){
      if($this->settings['license_active'] == true){
        $cai_add_scripts_public = new CAI_Add_Scripts_Public($this->settings);

        add_action('wp_head', array($cai_add_scripts_public, 'head_insert'), 5);
        add_action('wp_footer', array($cai_add_scripts_public, 'footer_insert'), 5);

        if($this->settings['body_open_support'] == true){
          add_action('wp_body_open', array($cai_add_scripts_public, 'body_open_insert'), 5);
        }
      }
    }

    function define_admin_hooks(){
      $cai_add_scripts_admin = new CAI_Add_Scripts_Admin($this->settings);

      add_action('admin_menu', array($cai_add_scripts_admin, 'create_admin_menu'));
      add_action('admin_init', array($cai_add_scripts_admin, 'create_settings_page'));
    }

    function validate_license(){
      // todo: license validation
      //$this->settings['license_active'] = true;
      return true;
    }

    function is_body_open_supported(){
      if(version_compare(get_blogInfo('version'), '5.2', '>=') && function_exists('wp_body_open')){
        return true;
      }

      return false;
    }

    function enqueue_admin_styles(){
      wp_register_style(
        'cai-tools-menu',
        $this->settings['url'] . 'css/cai-tools-menu.css',
        false,
        $this->settings['version']
      );

      wp_register_style(
        $this->settings['plugin_slug'],
        $this->settings['url'] . 'css/' . $this->settings['plugin_slug'] . '.css',
        false,
        $this->settings['version']
      );

      wp_enqueue_style('cai-tools-menu');
      wp_enqueue_style($this->settings['plugin_slug']);
    }

    function cai_load_textdomain(){
      load_plugin_textdomain(
        $this->settings['plugin_slug'], 
        false, 
        basename(dirname(__FILE__)) . '/languages'
      );
    }

    function cai_update_checker(){
      $myUpdateChecker = Puc_v4_Factory::buildUpdateChecker(
  	    'https://childressagency.com/' . $this->settings['plugin_slug'] . '/info.json',
	      __FILE__, //Full path to the main plugin file or functions.php.
	      $this->settings['plugin_slug']
      );
    }

    public function add_settings_link($links){
      $links[] = '<a href="' . esc_url(get_admin_url(null, 'admin.php?page=cai-tools-menu')) . '">' . esc_html__('Settings', 'cai-add-scripts') . '</a>';

      return $links;
    }
  } //end class

  $cai_add_scripts = new CAI_Add_Scripts();
}