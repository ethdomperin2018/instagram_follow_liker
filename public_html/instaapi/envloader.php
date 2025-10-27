<?php
/**
 * Environment variable loader
 * Include this file in any PHP script that needs access to environment variables
 */

class EnvLoader {
    private static $loaded = false;
    
    /**
     * Load environment variables from .env file
     * 
     * @param string $path Path to the .env file
     * @return bool True if environment was loaded successfully
     */
    public static function load($path = '.env') {
        // Only load once
        if (self::$loaded) {
            return true;
        }
        
        if (file_exists($path)) {
            $lines = file($path, FILE_IGNORE_NEW_LINES | FILE_SKIP_EMPTY_LINES);
            foreach ($lines as $line) {
                // Skip comments
                if (strpos(trim($line), '#') === 0) {
                    continue;
                }
                
                // Parse the line
                if (strpos($line, '=') !== false) {
                    list($name, $value) = explode('=', $line, 2);
                    $name = trim($name);
                    $value = trim($value);
                    
                    // Set as environment variable
                    putenv("$name=$value");
                    $_ENV[$name] = $value;
                    $_SERVER[$name] = $value;
                }
            }
            
            self::$loaded = true;
            return true;
        }
        
        return false;
    }
    
    /**
     * Get an environment variable
     * 
     * @param string $key The environment variable name
     * @param mixed $default Default value if the variable doesn't exist
     * @return mixed
     */
    public static function get($key, $default = null) {
        $value = getenv($key);
        return $value !== false ? $value : $default;
    }
}

// Auto-load the environment variables when this file is included
EnvLoader::load();
?>
