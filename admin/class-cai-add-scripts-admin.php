<?php
/**
 * CAI_Add_Scripts_Admin
 * 
 * @package Childress Agency Tools
 * @subpackage Add Scripts
 * 
 * @type class
 * @since 1.0.0
 * @param $settings
 * @return n/a
 */
if(!defined('ABSPATH')){ exit; }

if(!class_exists('CAI_Add_Scripts_Admin')){
  class CAI_Add_Scripts_Admin{
    private $settings;

    function __construct($settings){
      $this->settings = $settings;


    }

    function create_admin_menu(){
      if(empty($GLOBALS['admin_page_hooks']['cai-tools-menu'])){
        add_menu_page(
          esc_html__('Childress Agency Tools', 'cai-add-scripts'),
          esc_html__('Childress Agency Tools', 'cai-add-scripts'),
          'manage_options',
          'cai-tools-menu',
          '',
          plugins_url('cai-add-scripts/images/cai-logo.png'),
          81
        );
      }

      add_submenu_page(
        'cai-tools-menu',
        esc_html__('Add Scripts', 'cai-add-scripts'),
        esc_html__('Add Scripts', 'cai-add-scripts'),
        'manage_options',
        'cai-tools-menu',
        array($this, 'add_scripts_page_display')
      );
    } 
    
    function add_scripts_page_display(){
      if($this->settings['license_active'] == true){
        require_once $this->settings['dir'] . '/admin/settings-forms.php';
      }
      else{
        echo '<div class="wrap">
                <h1>' . esc_html__('Childress Agency Tools - Add Scripts', 'cai-add-scripts') . '</h1>
                <p>' . esc_html__('Your license is not active. Please contact Childress Agency at support@childressagency.com.', 'cai-add-scripts') . '</p>
              </div>';
      }
    }
  } //end class
}