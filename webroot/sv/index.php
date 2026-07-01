<?php

/**
 * This source file is part of the open source project
 * ExpressionEngine (https://expressionengine.com)
 *
 * @link      https://expressionengine.com/
 * @copyright Copyright (c) 2003-2026, Packet Tide, LLC (https://www.packettide.com)
 * @license   https://expressionengine.com/license Licensed under Apache License, Version 2.0
 */

/*
 * --------------------------------------------------------------------
 *  MULTILINGUAL: Secondary language controller (Swedish)
 * --------------------------------------------------------------------
 *
 * Copy this file into a new subfolder to add another language.
 * Only the four lang_* variables and $system_path need to change.
 *
 * System path note:
 *   This file is one directory deeper than the webroot, so
 *   $system_path needs an extra '../' compared to the root index.php.
 *   Standard: '../system'. If system/ is outside webroot: '../../system'.
 *
 */

// -- Language config ----------------------------------------------------
$assign_to_config['global_vars']['lang_title']    = 'Svenska';
$assign_to_config['global_vars']['lang_code']     = 'sv';
$assign_to_config['global_vars']['lang_suffix']   = '_sv';
$assign_to_config['global_vars']['lang_url_path'] = 'sv/';
// -----------------------------------------------------------------------

/*
 * --------------------------------------------------------------------
 *  System Path
 * --------------------------------------------------------------------
 *
 * One directory deeper than webroot, so '../system' instead of './system'.
 *
 */
    $system_path = '../system';

    $debug = 0;

/*
 * --------------------------------------------------------------------
 *  END OF USER CONFIGURABLE SETTINGS.  DO NOT EDIT BELOW THIS LINE
 * --------------------------------------------------------------------
 */

    $routing['directory'] = '';
    $routing['controller'] = 'ee';
    $routing['function'] = 'index';

    if (realpath($system_path) !== false) {
        $system_path = realpath($system_path);
    }

    $system_path = rtrim($system_path, '/') . '/';

    define('SELF', basename(__FILE__));
    define('EESELF', basename(__FILE__));

    // FCPATH must point to the webroot, not this subfolder
    define('FCPATH', dirname(__DIR__) . '/');

    define('SYSPATH', $system_path);
    define('SYSDIR', basename($system_path));
    define('DEBUG', $debug);  unset($debug);

    if (DEBUG == 1) {
        error_reporting(E_ALL);
        @ini_set('display_errors', 1);
    } else {
        error_reporting(0);
    }

    if (! file_exists(SYSPATH . 'ee/ExpressionEngine/Boot/boot.php')) {
        header('HTTP/1.1 503 Service Unavailable.', true, '503');
        exit("Your system folder path does not appear to be set correctly. Please open the following file and correct this: " . pathinfo(__FILE__, PATHINFO_BASENAME));
    }

    require_once SYSPATH . 'ee/ExpressionEngine/Boot/boot.php';

// EOF
