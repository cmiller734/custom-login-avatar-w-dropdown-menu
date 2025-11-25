<?php
// add menu initials avatar for DESKTOP and TABLET
// initially designed for use within Elementor
// to use this shortcode in Elementor, simply add it underneath your menu item within the same parent container.
// Make sure to add the corresponding JavaScript in the same page
add_shortcode('user_initials_only', function() {
    if ( is_user_logged_in() ) {
        $user = wp_get_current_user();
        if ( $user->first_name && $user->last_name ) {
            return strtoupper( $user->first_name[0] . $user->last_name[0] );
        } elseif ( $user->display_name ) {
            $names = explode( ' ', $user->display_name );
            $initials = '';
            foreach ( $names as $n ) {
                $initials .= strtoupper( $n[0] );
            }
            return $initials;
        } else {
            return strtoupper( $user->user_login[0] );
        }
    }
    return '';
});
