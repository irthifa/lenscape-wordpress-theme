<?php

//register testimonial cpt 
function lenscape_register_testimonial_cpt() {
    register_post_type( 'testimonial', array(
        'labels' => array(
            'name' => 'Testimonials',
            'singular_name' => 'Testimonial',
            'add_new_item' => 'Add New Testimonial',
            'edit_item' => 'Edit Testimonial',
            'new_item' => 'New Testimonial',
            'view_item' => 'View Testimonial',
            'search_items' => 'Search Testimonials',
        ),
        'public' => true,
        'has_archive' => false,
        'menu_icon' => 'dashicons-format-quote',
        'supports' => array(), // No title, no editor
        'show_in_rest' => false,
        'rewrite' => array( 'slug' => 'testimonial' ),
    ));
}
add_action( 'init', 'lenscape_register_testimonial_cpt' );

//register meta box 
function lenscape_add_testimonial_meta_box() {
    add_meta_box(
        'lenscape_testimonial_meta',
        'Testimonial Details',
        'lenscape_render_testimonial_meta_box',
        'testimonial',
        'normal',
        'default'
    );
}
add_action( 'add_meta_boxes', 'lenscape_add_testimonial_meta_box' );

//render meta box fields 
function lenscape_render_testimonial_meta_box( $post ) {
    $name = get_post_meta( $post->ID, '_testimonial_name', true );
    $comment = get_post_meta( $post->ID, '_testimonial_comment', true );
    $image_id = get_post_meta( $post->ID, '_testimonial_image_id', true );

    wp_nonce_field( 'lenscape_save_testimonial_meta', 'lenscape_testimonial_nonce' );
    ?>
    <p><label for="testimonial_name">Name:</label></p>
    <input type="text" name="testimonial_name" id="testimonial_name" value="<?php echo esc_attr( $name ); ?>" />

    <p><label for="testimonial_comment">Comment (max 50 words):</label></p>
    <textarea name="testimonial_comment" id="testimonial_comment" rows="4" cols="50"><?php echo esc_textarea( $comment ); ?></textarea>

    <p><label for="testimonial_image">Upload Image:</label></p>
    <?php
    $image = $image_id ? wp_get_attachment_image( $image_id, 'thumbnail' ) : '';
    echo $image;
    ?>
    <input type="hidden" name="testimonial_image_id" id="testimonial_image_id" value="<?php echo esc_attr( $image_id ); ?>" />
    <button type="button" class="button" id="upload_testimonial_image">Select Image</button>

    <script>
    jQuery(document).ready(function($){
        $('#upload_testimonial_image').click(function(e){
            e.preventDefault();
            var frame = wp.media({ title: 'Select Testimonial Image', multiple: false });
            frame.on('select', function(){
                var attachment = frame.state().get('selection').first().toJSON();
                $('#testimonial_image_id').val(attachment.id);
            });
            frame.open();
        });
    });
    </script>
    <?php
}

//save meta box data 
function lenscape_save_testimonial_meta( $post_id ) {
    if ( ! isset( $_POST['lenscape_testimonial_nonce'] ) ||
         ! wp_verify_nonce( $_POST['lenscape_testimonial_nonce'], 'lenscape_save_testimonial_meta' ) ) {
        return;
    }

    if ( defined( 'DOING_AUTOSAVE' ) && DOING_AUTOSAVE ) return;

    update_post_meta( $post_id, '_testimonial_name', sanitize_text_field( $_POST['testimonial_name'] ) );

    if ( isset( $_POST['testimonial_comment'] ) ) {
        $comment = wp_strip_all_tags( $_POST['testimonial_comment'] );
        $words = explode( ' ', $comment );
        $limited = implode( ' ', array_slice( $words, 0, 50 ) );
        update_post_meta( $post_id, '_testimonial_comment', $limited );
    }

    if ( isset( $_POST['testimonial_image_id'] ) ) {
        update_post_meta( $post_id, '_testimonial_image_id', intval( $_POST['testimonial_image_id'] ) );
    }
}
add_action( 'save_post', 'lenscape_save_testimonial_meta' );

//hide unwanted meta boxes 
function lenscape_remove_testimonial_meta_boxes() {
    remove_meta_box( 'postimagediv', 'testimonial', 'side' ); // Featured Image
    remove_meta_box( 'commentstatusdiv', 'testimonial', 'normal' ); // Comments
}
add_action( 'admin_menu', 'lenscape_remove_testimonial_meta_boxes' );

?>