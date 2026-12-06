<?php
declare(strict_types=1);

// Point d'entrée unique du site PATRIE ART.
define('BASE_PATH', __DIR__);
require BASE_PATH . '/app/bootstrap.php';

\App\Core\Kernel::run();
