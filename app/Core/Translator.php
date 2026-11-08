<?php
declare(strict_types=1);
namespace AVClass\Core;
final class Translator {
    private static array $messages = [];
    public static function load(string $locale, string $file): void { self::$messages = is_file($file) ? require $file : []; }
    public static function get(string $key): string { return self::$messages[$key] ?? $key; }
}
