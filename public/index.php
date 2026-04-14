<?php
//APP_BASE_PATH or PROJECT_ROOT
// Define the Master Root by going UP one level from the public folder
define('MASTER_ROOT', realpath(__DIR__ . '/..') . DIRECTORY_SEPARATOR);
require_once MASTER_ROOT .'src/functions.php';
require_once 'router.php';


require MASTER_ROOT .'src/views/index_view.php';

