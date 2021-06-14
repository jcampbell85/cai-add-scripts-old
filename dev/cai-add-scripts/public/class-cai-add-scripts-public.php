<?php
/**
 * CAI_Add_Scripts_Public
 * 
 * @package Childress Agency Tools
 * @subpackage CAI Add Scripts
 * 
 * @type class
 * @since 1.0.0
 * @param $settings
 * @return n/a
 */
if(!defined('ABSPATH')){ exit; }

if(!class_exists('CAI_Add_Scripts_Public')){
  class CAI_Add_Scripts_Public{
    private $settings;

    function __construct($settings){
      $this->settings = $settings;
    }

    function head_insert(){
      if($this->settings['gtm_id'] !== false && $this->settings['gtm_id'] !== ''){
        printf(
          '<!-- Google Tag Manager - added with CAI Tools -->' . "\n" .
          '<script>(function(w,d,s,l,i){w[l]=w[l]||[];w[l].push({\'gtm.start\':
            new Date().getTime(),event:\'gtm.js\'});var f=d.getElementsByTagName(s)[0],
            j=d.createElement(s),dl=l!=\'dataLayer\'?\'&l=\'+l:\'\';j.async=true;j.src=
            \'https://www.googletagmanager.com/gtm.js?id=\'+i+dl;f.parentNode.insertBefore(j,f);
            })(window,document,\'script\',\'dataLayer\',\'%s\');</script>' . "\n" .
          '<!-- End Google Tag Manager -->' . "\n",
          esc_html($this->settings['gtm_id'])
        );
      }

      $head_insert = get_option('cai_head_insert');
      if($head_insert != ''){
        echo wp_unslash($head_insert) . "\n";
      }
    }

    function footer_insert(){
      $footer_insert = get_option('cai_footer_insert');
      if($footer_insert != ''){
        echo wp_unslash($footer_insert) . "\n";
      }
    }

    function body_open_insert(){
      if($this->settings['gtm_id'] !== false && $this->settings['gtm_id'] !== ''){
        printf(
          '<!-- Google Tag Manager (noscript) - added with CAI Tools -->' . "\n" .
          '<noscript><iframe src="https://www.googletagmanager.com/ns.html?id=%s"
            height="0" width="0" style="display:none;visibility:hidden"></iframe></noscript>' . "\n" .
          '<!-- End Google Tag Manager (noscript) -->' . "\n",
          esc_html($this->settings['gtm_id'])
        );
      }

      $body_insert = get_option('cai_body_open_insert');
      if($body_insert != ''){
        echo wp_unslash($body_insert) . "\n";
      }
    }
  } //end class
}