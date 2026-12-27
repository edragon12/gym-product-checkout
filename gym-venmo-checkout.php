<?php
/**
 * Compatibility loader for existing installs that still activate the previous
 * plugin file. This file intentionally has no WordPress plugin header so new
 * installs only see HonorBox via honorbox.php.
 *
 * @package HonorBox
 */

if (!defined('ABSPATH')) exit;

require_once __DIR__ . '/honorbox.php';
register_activation_hook(__FILE__, ['CSW_Store', 'activate']);
