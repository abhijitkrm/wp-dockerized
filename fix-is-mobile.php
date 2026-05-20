<?php
/**
 * Plugin Name: Fix is_mobile() Function
 * Description: Adds compatibility for deprecated is_mobile() function used by older themes
 * Version: 1.0
 * Author: Auto-generated fix
 */

if (!function_exists('is_mobile')) {
    function is_mobile() {
        if (function_exists('wp_is_mobile')) {
            return wp_is_mobile();
        }
        
        // Fallback mobile detection
        $user_agent = isset($_SERVER['HTTP_USER_AGENT']) ? $_SERVER['HTTP_USER_AGENT'] : '';
        
        $mobile_agents = array(
            'Mobile', 'Android', 'Silk/', 'Kindle', 'BlackBerry', 'Opera Mini', 'Opera Mobi',
            'iPhone', 'iPad', 'iPod', 'Windows Phone', 'IEMobile', 'webOS'
        );
        
        foreach ($mobile_agents as $agent) {
            if (stripos($user_agent, $agent) !== false) {
                return true;
            }
        }
        
        return false;
    }
}
