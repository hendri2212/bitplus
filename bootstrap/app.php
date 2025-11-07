<?php

declare(strict_types=1);

$autoloadPath = __DIR__ . '/../vendor/autoload.php';

if (!file_exists($autoloadPath)) {
    throw new RuntimeException('Composer autoload file not found. Run composer install.');
}

require_once $autoloadPath;

$envFile = __DIR__ . '/../.env';

if (file_exists($envFile)) {
    $envValues = parse_ini_file($envFile, false, INI_SCANNER_RAW);

    if ($envValues !== false) {
        foreach ($envValues as $key => $value) {
            if (!array_key_exists($key, $_ENV)) {
                $_ENV[$key] = $value;
            }

            if (!array_key_exists($key, $_SERVER)) {
                $_SERVER[$key] = $value;
            }

            putenv(sprintf('%s=%s', $key, $value));
        }
    }
}

if (!function_exists('env')) {
    /**
     * Lightweight helper to access environment variables with a default fallback.
     */
    function env(string $key, $default = null)
    {
        $value = $_ENV[$key] ?? $_SERVER[$key] ?? getenv($key);

        if ($value === false || $value === null || $value === '') {
            return $default;
        }

        return $value;
    }
}
