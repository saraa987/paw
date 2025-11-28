<?php
/**
 * Environment Configuration Loader
 * Loads variables from .env file into $_ENV and getenv()
 */

class Env {
    private static $loaded = false;
    
    public static function load($path = null) {
        if (self::$loaded) {
            return;
        }
        
        if ($path === null) {
            $path = dirname(__DIR__, 2) . '/.env';
        }
        
        if (!file_exists($path)) {
            // Try alternate locations
            $altPaths = [
                dirname(__DIR__) . '/.env',
                dirname(__DIR__, 2) . '/.env',
                $_SERVER['DOCUMENT_ROOT'] . '/paw/.env',
            ];
            
            foreach ($altPaths as $altPath) {
                if (file_exists($altPath)) {
                    $path = $altPath;
                    break;
                }
            }
        }
        
        if (!file_exists($path)) {
            error_log("Warning: .env file not found at {$path}");
            return;
        }
        
        $lines = file($path, FILE_IGNORE_NEW_LINES | FILE_SKIP_EMPTY_LINES);
        
        foreach ($lines as $line) {
            // Skip comments
            if (strpos(trim($line), '#') === 0) {
                continue;
            }
            
            // Parse KEY=VALUE
            if (strpos($line, '=') !== false) {
                list($key, $value) = explode('=', $line, 2);
                $key = trim($key);
                $value = trim($value);
                
                // Remove quotes if present
                if (preg_match('/^(["\'])(.*)\\1$/', $value, $matches)) {
                    $value = $matches[2];
                }
                
                // Set environment variable
                $_ENV[$key] = $value;
                putenv("{$key}={$value}");
            }
        }
        
        self::$loaded = true;
    }
    
    public static function get($key, $default = null) {
        self::load();
        return $_ENV[$key] ?? getenv($key) ?: $default;
    }
}
