<?php

//register service cpt 
function lenscape_register_service_cpt() {
    register_post_type( 'service', array(
        'labels' => array(
            'name' => 'Services',
            'singular_name' => 'Service',
            'add_new_item' => 'Add New Service',
            'edit_item' => 'Edit Service',
            'new_item' => 'New Service',
            'view_item' => 'View Service',
            'search_items' => 'Search Services',
        ),
        'public' => true,
        'has_archive' => false,
        'menu_icon' => 'dashicons-hammer',
        'supports' => array( 'title' ), // Only title; rest handled via meta box
        'show_in_rest' => false, // Disable block editor
        'rewrite' => array( 'slug' => 'service' ),
    ));
}
add_action( 'init', 'lenscape_register_service_cpt' );

//register meta box
function lenscape_add_service_meta_box() {
    add_meta_box(
        'lenscape_service_meta',
        'Service Details',
        'lenscape_render_service_meta_box',
        'service',
        'normal',
        'default'
    );
}
add_action( 'add_meta_boxes', 'lenscape_add_service_meta_box' );

//render meta box fields
function lenscape_render_service_meta_box( $post ) {
    $icons = [
      'responsive.svg',
      'boost-exposure.svg',
      'drag-drop.svg',
      'no-limit.svg',
      'embed.svg',
      'custom-domain.svg'
    ];
    $selected_icon = get_post_meta( $post->ID, '_service_icon', true );
    $description = get_post_meta( $post->ID, '_service_description', true );

    wp_nonce_field( 'lenscape_save_service_meta', 'lenscape_service_nonce' );
    ?>
    <p><label for="service_icon">Select Icon:</label></p>
    <select name="service_icon" id="service_icon">
        <?php foreach ( $icons as $icon ) : ?>
            <option value="<?php echo esc_attr( $icon ); ?>" <?php selected( $selected_icon, $icon ); ?>>
                <?php echo esc_html( $icon ); ?>
            </option>
        <?php endforeach; ?>
    </select>

    <p><label for="service_description">Short Description (max 30 words):</label></p>
    <textarea name="service_description" id="service_description" rows="4" cols="50"><?php echo esc_textarea( $description ); ?></textarea>
    <?php
}

//save meta box data
function lenscape_save_service_meta( $post_id ) {
    if ( ! isset( $_POST['lenscape_service_nonce'] ) ||
         ! wp_verify_nonce( $_POST['lenscape_service_nonce'], 'lenscape_save_service_meta' ) ) {
        return;
    }

    if ( defined( 'DOING_AUTOSAVE' ) && DOING_AUTOSAVE ) return;

    if ( isset( $_POST['service_icon'] ) ) {
        update_post_meta( $post_id, '_service_icon', sanitize_text_field( $_POST['service_icon'] ) );
    }

    if ( isset( $_POST['service_description'] ) ) {
        $desc = wp_strip_all_tags( $_POST['service_description'] );
        $words = explode( ' ', $desc );
        $limited = implode( ' ', array_slice( $words, 0, 50 ) );
        update_post_meta( $post_id, '_service_description', $limited );
    }
}
add_action( 'save_post', 'lenscape_save_service_meta' );

//hide unwanted meta boxes 
function lenscape_remove_service_meta_boxes() {
    remove_meta_box( 'postimagediv', 'service', 'side' ); // Featured Image
    remove_meta_box( 'commentstatusdiv', 'service', 'normal' ); // Comments
}
add_action( 'admin_menu', 'lenscape_remove_service_meta_boxes' );

?>