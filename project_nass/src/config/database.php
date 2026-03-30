<?php
// Database configuration & connection
// Since no database is required, we'll use JSON file storage

class Database {
    private static $dataDir = __DIR__ . '/../../data';

    public static function init() {
        if (!is_dir(self::$dataDir)) {
            mkdir(self::$dataDir, 0755, true);
        }
    }

    public static function read($file) {
        $path = self::$dataDir . '/' . $file . '.json';
        if (file_exists($path)) {
            return json_decode(file_get_contents($path), true);
        }
        return [];
    }

    public static function write($file, $data) {
        $path = self::$dataDir . '/' . $file . '.json';
        file_put_contents($path, json_encode($data, JSON_PRETTY_PRINT | JSON_UNESCAPED_UNICODE));
    }
}

Database::init();
?>
