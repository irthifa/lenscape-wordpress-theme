<?php

function lenscape_customize_register($wp_customize) {
//banner section customizer
$wp_customize->add_section('lenscape_banner_section', array(
  'title'    => 'Banner Section',
  'priority' => 20,
));

// banner Heading
$wp_customize->add_setting('lenscape_banner_heading', array(
  'default'           => 'Lorem ipsum dolor sit amet consec.',
  'sanitize_callback' => 'sanitize_text_field',
));
$wp_customize->add_control('lenscape_banner_heading', array(
  'label'   => 'Banner Heading',
  'section' => 'lenscape_banner_section',
  'type'    => 'text',
));

// banner Paragraph
$wp_customize->add_setting('lenscape_banner_paragraph', array(
  'default'           => 'Lorem ipsum dolor sit amet consectetur adipiscing elit. Sit amet consectetur adipiscing elit quisque faucibus ex. Adipiscing elit.',
  'sanitize_callback' => 'sanitize_textarea_field',
));
$wp_customize->add_control('lenscape_banner_paragraph', array(
  'label'   => 'Banner Paragraph',
  'section' => 'lenscape_banner_section',
  'type'    => 'textarea',
));

// banner Image Uploads
$wp_customize->add_setting('lenscape_banner_image_mobile', array(
  'default'           => get_template_directory_uri() . '/assets/images/home/mobile/dummy-LightSignal.jpg',
  'sanitize_callback' => 'esc_url_raw',
));
$wp_customize->add_control(new WP_Customize_Image_Control($wp_customize, 'lenscape_banner_image_mobile', array(
  'label'    => 'Mobile Image',
  'section'  => 'lenscape_banner_section',
)));

$wp_customize->add_setting('lenscape_banner_image_tablet', array(
  'default'           => get_template_directory_uri() . '/assets/images/home/tablet/dummy-LightSignal.jpg',
  'sanitize_callback' => 'esc_url_raw',
));
$wp_customize->add_control(new WP_Customize_Image_Control($wp_customize, 'lenscape_banner_image_tablet', array(
  'label'    => 'Tablet Image',
  'section'  => 'lenscape_banner_section',
)));

$wp_customize->add_setting('lenscape_banner_image_desktop', array(
  'default'           => get_template_directory_uri() . '/assets/images/home/desktop/dummy-LightSignal.jpg',
  'sanitize_callback' => 'esc_url_raw',
));
$wp_customize->add_control(new WP_Customize_Image_Control($wp_customize, 'lenscape_banner_image_desktop', array(
  'label'    => 'Desktop Image',
  'section'  => 'lenscape_banner_section',
)));

//CTA button - reuse and modular 
$wp_customize->add_section('lenscape_cta_buttons_section', array(
  'title'    => 'CTA Buttons',
  'priority' => 30,
));
//Main (nav) CTA 
$wp_customize->add_setting('lenscape_cta_nav_text', array(
  'default'           => 'Main CTA',
  'sanitize_callback' => 'sanitize_text_field',
));
$wp_customize->add_setting('lenscape_cta_nav_url', array(
  'default'           => '#',
  'sanitize_callback' => 'esc_url_raw',
));
$wp_customize->add_control('lenscape_cta_nav_text', array(
  'label'   => 'Navigation CTA Text',
  'section' => 'lenscape_cta_buttons_section',
  'type'    => 'text',
));
$wp_customize->add_control('lenscape_cta_nav_url', array(
  'label'   => 'Navigation CTA URL',
  'section' => 'lenscape_cta_buttons_section',
  'type'    => 'url',
));
//Banner CTA
$wp_customize->add_setting('lenscape_cta_banner_text', array(
  'default'           => 'Banner CTA',
  'sanitize_callback' => 'sanitize_text_field',
));
$wp_customize->add_setting('lenscape_cta_banner_url', array(
  'default'           => '#',
  'sanitize_callback' => 'esc_url_raw',
));
$wp_customize->add_control('lenscape_cta_banner_text', array(
  'label'   => 'Banner CTA Text',
  'section' => 'lenscape_cta_buttons_section',
  'type'    => 'text',
));
$wp_customize->add_control('lenscape_cta_banner_url', array(
  'label'   => 'Banner CTA URL',
  'section' => 'lenscape_cta_buttons_section',
  'type'    => 'url',
));
}
add_action('customize_register', 'lenscape_customize_register');

//image uploads helper function 
function lenscape_get_banner_image($mod_key, $fallback_path) {
  $custom = get_theme_mod($mod_key);
  return esc_url($custom ?: lenscape_get_asset($fallback_path));
}

//CTA helper function 
function lenscape_cta_button($location = 'default', $extra_classes = '', $show_arrow = true) {
  $defaults = array(
    'banner'   => array('text' => 'Banner CTA', 'url' => '#'),
    'nav'    => array('text' => 'Main CTA', 'url' => '#'),
    'default'=> array('text' => 'CTA button', 'url' => '#'),
  );

  $text = get_theme_mod("lenscape_cta_{$location}_text", 'CTA button');
  $url  = get_theme_mod("lenscape_cta_{$location}_url", '#');

  if ($text && $url) {
    echo '<a href="' . esc_url($url) . '" class="' . esc_attr($extra_classes) . '">';
    echo esc_html($text);
    
    if ($show_arrow) {
      echo '<svg xmlns="http://www.w3.org/2000/svg" width="43" height="14">';
      echo '<g fill="none" fill-rule="evenodd" stroke="#000">';
      echo '<path d="M0 7h41.864M35.428 1l6 6-6 6" />';
      echo '</g></svg>';
    }
    
    echo '</a>';
  }
}
