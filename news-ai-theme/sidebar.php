<?php
/**
 * The sidebar template
 */

if (!defined('ABSPATH')) {
    exit;
}

if (!is_active_sidebar('sidebar-1')) {
    return;
}
?>

<aside id="secondary" class="widget-area sidebar">
    <?php dynamic_sidebar('sidebar-1'); ?>
</aside>

<style>
.sidebar {
    padding: 30px;
    background: #f9f9f9;
    border-radius: 10px;
}

.widget {
    margin-bottom: 30px;
    padding-bottom: 30px;
    border-bottom: 1px solid #e0e0e0;
}

.widget:last-child {
    margin-bottom: 0;
    padding-bottom: 0;
    border-bottom: none;
}

.widget-title {
    font-size: 18px;
    margin-bottom: 20px;
    position: relative;
    padding-bottom: 10px;
}

.widget-title::after {
    content: '';
    position: absolute;
    bottom: 0;
    right: 0;
    width: 50px;
    height: 3px;
    background: #1e73be;
}

.widget ul {
    list-style: none;
    margin: 0;
    padding: 0;
}

.widget li {
    margin-bottom: 10px;
    padding-bottom: 10px;
    border-bottom: 1px solid #f0f0f0;
}

.widget li:last-child {
    margin-bottom: 0;
    padding-bottom: 0;
    border-bottom: none;
}

.widget a {
    text-decoration: none;
    color: #333;
    transition: color 0.3s;
}

.widget a:hover {
    color: #1e73be;
}

/* Search Widget */
.widget_search .search-form {
    display: flex;
    gap: 10px;
}

.widget_search .search-field {
    flex: 1;
    padding: 10px 15px;
    border: 1px solid #ddd;
    border-radius: 5px;
}

.widget_search .search-submit {
    padding: 10px 20px;
    background: #1e73be;
    color: white;
    border: none;
    border-radius: 5px;
    cursor: pointer;
}

/* Recent Posts with Thumbnails */
.widget_recent_entries img {
    float: right;
    margin-left: 15px;
    border-radius: 5px;
    width: 80px;
    height: 60px;
    object-fit: cover;
}

/* RTL Support */
body.rtl .widget-title::after {
    right: auto;
    left: 0;
}

body.rtl .widget_recent_entries img {
    float: right;
    margin-left: 15px;
    margin-right: 0;
}
</style>
