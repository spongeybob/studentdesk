<?php
// small helpers used across pages

// turns a status into a colored badge, e.g. status_badge('In Process')
if (!function_exists('status_badge')) {
    function status_badge($status) {
        $cls = strtolower(str_replace(' ', '', $status)); // "In Process" -> "inprocess"
        return '<span class="badge ' . $cls . '">' . htmlspecialchars($status) . '</span>';
    }
}

// safe output shortcut
if (!function_exists('e')) {
    function e($text) {
        return htmlspecialchars($text);
    }
}
?>
