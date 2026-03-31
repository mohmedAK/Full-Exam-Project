<?php

namespace App\Utils;

use ArPHP\I18N\Arabic;

class ArabicShaper
{
    protected static ?Arabic $arabic = null;

    public static function shape($text)
    {
        if (empty($text)) return $text;
        
        if (!self::$arabic) {
            self::$arabic = new Arabic();
        }

        // Check if text contains Arabic characters
        if (!preg_match('/\p{Arabic}/u', $text)) {
            return $text;
        }

        return self::$arabic->utf8Glyphs($text);
    }

    public static function shapeRecursive($data)
    {
        if (is_string($data)) {
            return self::shape($data);
        }

        if (is_array($data)) {
            foreach ($data as $key => $value) {
                $data[$key] = self::shapeRecursive($value);
            }
        } elseif (is_object($data)) {
            foreach (get_object_vars($data) as $key => $value) {
                $data->$key = self::shapeRecursive($value);
            }
            
            // Handle Eloquent relations if needed, but get_object_vars might not be enough for protected props
            if (method_exists($data, 'toArray')) {
                // This is tricky for objects. Better to handle specific fields in Controller.
            }
        }

        return $data;
    }
}
