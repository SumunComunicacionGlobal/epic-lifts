<?php

add_filter('manage_posts_columns', 'sumun_add_original_language_column');
add_filter('manage_pages_columns', 'sumun_add_original_language_column');
function sumun_add_original_language_column($columns) {
    $columns['original_language'] = __('Idioma original', 'sumun');
    return $columns;
}

add_filter('manage_pages_columns', 'sumun_add_page_template_column');
function sumun_add_page_template_column($columns) {
    $columns['page_template'] = __('Plantilla', 'sumun');
    return $columns;
}

add_action('manage_posts_custom_column', 'sumun_show_original_language_column', 10, 2);
add_action('manage_pages_custom_column', 'sumun_show_original_language_column', 10, 2);
function sumun_show_original_language_column($column_name, $post_id) {
    if ($column_name !== 'original_language') {
        return;
    }
	
	$post_type = get_post_type( $post_id );

    $args = array(
        'element_id' => $post_id,
        'element_type' => $post_type,
    );
    $details = apply_filters('wpml_element_language_details', NULL, $args);
    if ( isset( $details->source_language_code ) && !empty( $details->source_language_code ) ) {
        $code = $details->source_language_code;
        $bg_color = '#d4edda'; // light green
    } else {
        $code = isset( $details->language_code ) ? $details->language_code : '';
        $bg_color = '#f8d7da'; // light red
    }

    echo '<strong style="background-color:' . esc_attr( $bg_color ) . ';">' . esc_html( strtoupper( $code ) ) . '</strong>';
}

add_action('manage_pages_custom_column', 'sumun_show_page_template_column', 10, 2);
function sumun_show_page_template_column($column_name, $post_id) {
    if ($column_name !== 'page_template') {
        return;
    }

    $template_name = get_page_template_slug($post_id);
    
    if (empty($template_name) || $template_name === 'default') {
        echo '—';
        return;
    }

    $templates = wp_get_theme()->get_page_templates();
    $template_title = isset($templates[$template_name]) ? $templates[$template_name] : $template_name;
    
    echo '<strong>' . esc_html($template_title) . '</strong><br>';
    echo '<code style="color: #666;">' . esc_html($template_name) . '</code>';
}