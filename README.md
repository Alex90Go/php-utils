php-utils
=========

Small PHP helper library: arrays, strings, validation,
JSON IO. Written for webpanel-core and api-rest; kept
standalone.

Usage
-----

    require 'arrays.php';
    $ids = Arrays::pluck($users, 'id');

    require 'validate.php';
    $errs = Validate::all($_POST, array(
        'email' => array('required', 'email'),
        'role'  => array('required'),
    ));

Requirements: PHP 5.2+ (uses mbstring).
