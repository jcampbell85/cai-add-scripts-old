<?php 
/**
 * Add Scripts Options Page
 * 
 * @package Childress Agency Tools
 * @subpackage Add Scripts
 * 
 * @since 1.0.0
 */
?>

<div class="wrap">
  <img src="<?php echo esc_html($this->settings['url']); ?>/images/childressagency-logo.png" class="cai-add-scripts-logo" alt="Childress Agency Logo" />
  <h1><?php echo esc_html__('Childress Agency Tools - Add Scripts', 'cai-add-scripts'); ?></h1>
  <h3><?php echo esc_html__('Google Tag Manager ID', 'cai-add-scripts'); ?></h3>
  <p>
    <?php echo esc_html__('Enter the Google Tag Manager container ID ("GTM-XXXX"). The rest of the code will be entered automatically.'); ?>
  </p>
  <form method="post" action="options.php" class="cai-add-scripts-form">
    <?php
      settings_fields('cai_gtm_settings_section');

      echo '<label>' . esc_html__('Google Tag Manager ID', 'cai-add-scripts') . '</label>';
      printf(
        '<input type="text" id="cai_gtm_id" name="cai_gtm_id" value="%s" />',
        isset($this->settings['gtm_id']) ? esc_attr($this->settings['gtm_id']) : ''
      );
      submit_button();
    ?>
  </form>
  <hr />
  <h3><?php echo esc_html__('Add Scripts', 'cai-add-scripts'); ?></h3>
  <p>
    <?php echo esc_html__('Use these fields to add additional tracking scripts (ex: Hotjar, SharpSpring, chat bots, etc.) to the head or footer sections or, if supported, immediately after the opening body tag.', 'cai-add-scripts'); ?>
  </p>
  <form method="post" action="options.php" class="cai-add-scripts-form">
    <?php
      settings_fields('cai_add_scripts_settings_section');

      echo '<label>' . esc_html__('Code to be included in the head section', 'cai-add-scripts') . '</label>';
      printf(
        '<textarea rows="8" id="cai_head_insert" name="cai_head_insert" class="large-text">%s</textarea>', 
        esc_html(get_option('cai_head_insert'))
      );

      if($this->settings['body_open_support'] == true){
        echo '<label>' . esc_html__('Code to be included immediately after the opening body tag', 'cai-add-scripts') . '</label>';
        printf(
          '<textarea rows="8" id="cai_body_open_insert" name="cai_body_open_insert" class="large-text">%s</textarea>',
          esc_html(get_option('cai_body_open_insert'))
        );
      }

      echo '<label>' . esc_html__('Code to be included int he footer section', 'cai-add-scripts') . '</label>';
      printf(
        '<textarea rows="8" id="cai_footer_insert" name="cai_footer_insert" class="large-text">%s</textarea>',
        esc_html(get_option('cai_footer_insert'))
      );

      submit_button();
    ?>
  </form>
</div>