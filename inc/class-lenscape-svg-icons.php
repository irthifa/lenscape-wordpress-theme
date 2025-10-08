<?php
class Lenscape_SVG_Icons {
  public static function get_svg( $icon ) {
    $svg_path = get_template_directory() . "/assets/images/shared/desktop/{$icon}.svg";

    if ( file_exists( $svg_path ) ) {
      $svg = file_get_contents( $svg_path );
      return $svg;
    }

    // Fallback to Twitter if icon not found
    $fallback_path = get_template_directory() . "/assets/images/shared/desktop/twitter.svg";
    return file_exists( $fallback_path ) ? file_get_contents( $fallback_path ) : '';
  }
}
?>