<?php
/**
 * License Manager client
 * 
 * @package Childress Agency Tools
 * @subpackage CAI License Manager
 * 
 * @since 1.0.0
 */
if(!defined('ABSPATH')){ exit; }

if(!class_exists('CAI_License_Manager_Client')){
  class CAI_License_Manager_Client{
    private $settings;
    private $api_endpoint;
    private $type;
    private $plugin_file;

    function __construct($settings, $api_url, $type, $plugin_file = ''){
      $this->settings = $settings;
      $this->api_endpoint = $api_url;
      $this->type = $type;
      $this->plugin_file = $plugin_file;

      if(is_admin()){
        add_action('admin_menu', array($this, 'add_license_settings_page'));
        add_action('admin_init', array($this, 'add_license_settings_fields'));
        add_action('admin_notices', array($this, 'show_admin_notices'));
      }

      if($type == 'theme'){
        add_filter('pre_set_site_transient_update_themes', array($this, 'check_for_update'));
      }
      elseif($type == 'plugin'){
        //add_filter('pre_set_site_transient_update_plugins', array($this, 'check_for_update'));
        //add_filter('get_site_transient_update_plugins', array($this, 'check_for_update'));
        add_filter('site_transient_update_plugins', array($this, 'check_for_update'));
        add_filter('plugins_api', array($this, 'plugins_api_handler'), 10, 3);
      }
    }

    function check_for_update($transient){
      if(empty($transient->checked)){
        return $transient;
      }

      $info = $this->is_update_available();
      if($info !== false){
        if($this->is_theme()){
          $theme_data = wp_get_theme();
          $theme_slug = $theme_data->get_template();

          $transient->response[$theme_slug] = array(
            'new_version' => $info->version,
            'package' => $info->package_url,
            'url' => $info->description_url
          );
        }
        else{
          $plugin_file = plugin_basename($this->plugin_file);
          //$plugin_slug = $this->settings['plugin_slug'];

          $transient->response[$plugin_file] = (object)array(
            'new_version' => $info->version,
            'package' => $info->package_url,
            'slug' => $this->settings['plugin_slug']
          );
        }
      }

      return $transient; 
    }

    function call_api($action, $params){
      $url = $this->api_endpoint . '/' . $action;
      $url .= '?' . http_build_query($params);

      $response = wp_remote_get($url);
      if(is_wp_error($response)){
        return false;
      }

      $response_body = wp_remote_retrieve_body($response);
      $result = json_decode($response_body);

      return $result;
    }

    function plugins_api_handler($res, $action, $args){
      if($action == 'plugin_information'){
        if(isset($args->slug) && $args->slug == plugin_basename($this->plugin_file)){
          $info = $this->get_license_info();

          $res = (object)array(
            'name' => isset($info->name) ? $info->name : '',
            'version' => $info->version,
            'slug' => $args->slug,
            'download_link' => $info->package_url,

            'tested' => isset ($info->tested) ? $info->tested : '',
            'requires' => isset($info->requires) ? $info->requires : '',
            'last_updated' => isset($info->last_updated) ? $info->last_updated : '',
            'homepage' => isset($info->description_url) ? $info->description_url : '',

            'sections' => array(
              'description' => $info->description
            ),

            'banners' => array(
              'low' => isset($info->banner_low) ? $info->banner_low : '',
              'high' => isset($info->banner_high) ? $info->banner_high : ''
            ),

            'external' => true
          );

          if(isset($info->changelog)){
            $res['sections']['changelog'] = $info->changelog;
          }

          return $res;
        }
      }

      return false;
    }

    function get_license_info(){
      $options = get_option($this->get_settings_field_name());

      if(!isset($options['email']) || !isset($options['license_key'])){
        return false;
      }

      $info = $this->call_api(
        'info',
        array(
          'p' => $this->settings['plugin_slug'],
          'e' => $options['email'],
          'l' => $options['license_key']
        )
      );

      return $info;
    }

    function is_update_available(){
      $license_info = $this->get_license_info();
      if($this->is_api_error($license_info)){
        return false;
      }

      if(version_compare($license_info->version, $this->get_local_version(), '>')){
        return $license_info;
      }

      return false;
    }

    function get_local_version(){
      if($this->is_theme()){
        $theme_data = wp_get_theme();
        return $theme_data->Version;
      }else{
        $plugin_data = get_plugin_data($this->plugin_file, false);
        return $plugin_data['Version'];
      }
    }

    function is_theme(){
      return $this->type == 'theme';
    }

    function is_api_error($response){
      if($response === false){
        return true;
      }

      if(!is_object($response)){
        return true;
      }

      if(isset($response->error)){
        return true;
      }

      return false;
    }

    function show_admin_notices(){
      $options = get_option($this->get_settings_field_name());

      if(!$options 
          || !isset($options['email']) 
          || !isset($options['license_key']) 
          || $options['email'] == '' 
          || $options['license_key'] == ''){
        $msg = esc_html__('Please enter your email and license key to enable updates to %s.', 'cai-add-scripts');
        $msg = sprintf($msg, $this->settings['plugin_name']);
        ?>
          <div class="notice notice-warning">
            <p><?php echo $msg; ?></p>
            <p>
              <a href="<?php echo admin_url('admin.php?page=' . $this->get_settings_page_slug()); ?>">
                <?php echo esc_html__('Complete the setup now.', 'cai-add-scripts'); ?>
              </a>
            </p>
          </div>
        <?php
      }
    }

    function add_license_settings_page(){
      /*$title = sprintf(
        esc_html__('%s License', 'cai-add-scripts'),
        $this->settings['plugin_name']
      );*/

      /*add_options_page(
        $title,
        $title,
        'read',
        $this->get_settings_page_slug(),
        array($this, 'render_licenses_menu')
      );*/

      $title = esc_html__('License', 'cai-add-scripts');

      add_submenu_page(
        $this->settings['plugin_slug'],
        $title,
        $title,
        $this->settings['capability'],
        $this->get_settings_page_slug(),
        array($this, 'render_licenses_menu')
      );
    }

    function add_license_settings_fields(){
      $settings_group_id = $this->settings['plugin_slug'] . '-license-settings-group';
      $settings_section_id = $this->settings['plugin_slug'] . '-license-settings-section';

      register_setting($settings_group_id, $this->get_settings_field_name());

      add_settings_section(
        $settings_section_id,
        esc_html__('License', 'cai-add-scripts'),
        array($this, 'render_settings_section'),
        $settings_group_id
      );

      add_settings_field(
        $this->settings['plugin_slug'] . '-license-email',
        esc_html__('License e-mail address', 'cai-add-scripts'),
        array($this, 'render_email_settings_field'),
        $settings_group_id,
        $settings_section_id
      );

      add_settings_field(
        $this->settings['plugin_slug'] . '-license-key',
        esc_html__('License key', 'cai-add-scripts'),
        array($this, 'render_license_key_settings_field'),
        $settings_group_id,
        $settings_section_id
      );
    }

    function render_settings_section(){
      echo esc_html__('Insert your license information to enable updates.', 'cai-add-scripts');
    }

    function render_licenses_menu(){
      $title = sprintf(
        esc_html__('%s License', 'cai-add-scripts'),
        $this->settings['plugin_name']
      );
      $settings_group_id = $this->settings['plugin_slug'] . '-license-settings-group';
      ?>
        <div class="wrap">
          <form action="options.php" method="post">
            <h2><?php echo $title; ?></h2>

            <?php
              settings_fields($settings_group_id);
              do_settings_sections($settings_group_id);
              submit_button();
            ?>
          </form>        
        </div>
      <?php
    }

    function render_email_settings_field(){
      $settings_field_name = $this->get_settings_field_name();
      $options = get_option($settings_field_name);
      if(!isset($options['email'])){
        $options['email'] = '';
      }
      ?>
        <input type="email" 
            name="<?php echo $settings_field_name; ?>[email]"
            value="<?php echo $options['email']; ?>"
            class="regular-text" />
      <?php      
    }

    function render_license_key_settings_field(){
      $settings_field_name = $this->get_settings_field_name();
      $options = get_option($settings_field_name);
      if(!isset($options['license_key'])){
        $options['license_key'] = '';
      }
      ?>
        <input type="text"
            name="<?php echo $settings_field_name; ?>[license_key]"
            value="<?php echo $options['license_key']; ?>"
            class="regular-text" />
      <?php
    }

    function get_settings_field_name(){
      return $this->settings['plugin_slug'] . '-license-settings';
    }

    function get_settings_page_slug(){
      return $this->settings['plugin_slug'] . '-licenses';
    }
  } //end class
}