<?php
/** Minimal full-bleed theme shell; landing pages supply their own designed headers. */
if (!defined('ABSPATH')) { exit; }
?><!doctype html>
<html <?php language_attributes(); ?>>
<head>
<meta charset="<?php bloginfo('charset'); ?>">
<meta name="viewport" content="width=device-width, initial-scale=1">
<?php wp_head(); ?>
</head>
<body <?php body_class('lakecare-site'); ?>>
<?php wp_body_open(); ?>
