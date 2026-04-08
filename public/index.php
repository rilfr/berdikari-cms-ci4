<?php

/**
 * CodeIgniter 4 - Front Controller (Fixed)
 * ==========================================
 * Salin file ini ke: public/index.php
 * ==========================================
 */

// WAJIB: Definisikan path ke folder public/
define('FCPATH', __DIR__ . DIRECTORY_SEPARATOR);

/**
 * CodeIgniter
 *
 * An open source application development framework for PHP
 *
 * This content is released under the MIT License (MIT)
 *
 * Copyright (c) 2014-2019 British Columbia Institute of Technology
 * Copyright (c) 2019-2024 CodeIgniter Foundation
 *
 * Permission is hereby granted, free of charge, to any person obtaining a copy
 * of this software and associated documentation files (the "Software"), to deal
 * in the Software without restriction, including without limitation the rights
 * to use, copy, modify, merge, publish, distribute, sublicense, and/or sell
 * copies of the Software, and to permit persons to whom the Software is
 * furnished to do so, subject to the following conditions:
 *
 * The above copyright notice and this permission notice shall be included in
 * all copies or substantial portions of the Software.
 *
 * THE SOFTWARE IS PROVIDED "AS IS", WITHOUT WARRANTY OF ANY KIND, EXPRESS OR
 * IMPLIED, INCLUDING BUT NOT LIMITED TO THE WARRANTIES OF MERCHANTABILITY,
 * FITNESS FOR A PARTICULAR PURPOSE AND NONINFRINGEMENT. IN NO EVENT SHALL THE
 * AUTHORS OR COPYRIGHT HOLDERS BE LIABLE FOR ANY CLAIM, DAMAGES OR OTHER
 * LIABILITY, WHETHER IN AN ACTION OF CONTRACT, TORT OR OTHERWISE, ARISING FROM,
 * OUT OF OR IN CONNECTION WITH THE SOFTWARE OR THE USE OR OTHER DEALINGS IN
 * THE SOFTWARE.
 *
 * @package    CodeIgniter
 * @author     CodeIgniter Dev Team
 * @copyright  2019-2024 CodeIgniter Foundation
 * @license    https://opensource.org/licenses/MIT	MIT License
 * @link       https://codeigniter.com
 * @since      Version 4.0.0
 * @filesource
 */

/*
 *---------------------------------------------------------------
 * SETUP OUR PATH CONSTANTS
 *---------------------------------------------------------------
 *
 * The path constants provide convenient access to the folders
 * throughout the application. We have to set them up here
 * since they are needed immediately.
 */

/**
 * The path to the `app` folder.
 *
 * @var string
 */
$pathsConfig = FCPATH . '../app/Config/Paths.php';

/*
 *---------------------------------------------------------------
 * BOOTSTRAP THE APPLICATION
 *---------------------------------------------------------------
 * This process sets up the path constants, loads and registers
 * our autoloader, along with Composer's, loads our constants
 * and fires up the environment.
 */

// Ensure the current directory is pointing to the front controller's directory
// Load our paths config file
// @phpstan-ignore-next-line
if (! is_file($pathsConfig)) {
    // When $pathsConfig is not found, show an error
    header('HTTP/1.1 503 Service Unavailable.', true, 503);
    echo 'Your $pathsConfig path is not correct.';
    exit(3); // EXIT_CONFIG
}

require $pathsConfig;
/** @var Config\Paths $paths */
$paths = new Config\Paths();

// Path to the framework bootstrap file.
require $paths->systemDirectory . '/Boot.php';

// Launch the application!
exit(CodeIgniter\Boot::bootWeb($paths));