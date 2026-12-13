<?php

session_start();

define('SOURCES', '');
define('PUB', 'public');
define('BASE_PATH', realpath(__DIR__));

// Initial config
require_once 'path.php';

// Constants of path
define('COMPONENTS', getComponentsPath());
define('CONTROLLERS', getControllersPath());
define('FUNCTIONS', getFunctionsPath());
define('VIEWS', getViewsPath());
define('CONFIGS', getConfigsPath());
define('SERVICES', getServicesPath());
define('MODELS', getModelsPath());
define('STORAGE', getStoragePath());

// Requires
require_once FUNCTIONS . 'functions.php';
require_once CONFIGS . 'config.php';
require_once CONFIGS . 'content.php';

if (!defined('SKIP_DATABASE') || !SKIP_DATABASE) {
    require_once CONFIGS . 'database.php';
}
require_once SERVICES . 'autoload.php';

