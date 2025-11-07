<?php

declare(strict_types=1);
namespace app\core;

class Template
{
    private static array $blocks = [];
    private static $cache_path = PROJECT_ROOT . "/cache/";
    private static $template_path =  PROJECT_ROOT . "/views/";

    private static bool $cache_enabled = false;

    static function View($file, $data = []): void
    {
        $cached_file = self::Cache($file);
        extract($data);
        require $cached_file;
    }

    private static function CompilePHP(string $code): string
    {
        $code = preg_replace_callback('~\{%\s*if\s+(.+?)\s*%}~i', function($m) {
            $condition = self::fixVariables($m[1]);
            return "<?php if ($condition): ?>";
        }, $code);

        $code = preg_replace_callback('~\{%\s*elseif\s+(.+?)\s*%}~i', function($m) {
            $condition = self::fixVariables($m[1]);
            return "<?php elseif ($condition): ?>";
        }, $code);

        $code = preg_replace('~\{%\s*else\s*%}~i', '<?php else: ?>', $code);

        $code = preg_replace('~\{%\s*endif\s*%}~i', '<?php endif; ?>', $code);

        $code = preg_replace_callback('~\{%\s*for\s+(\w+)\s+in\s+(\w+)\s*%}~i', function($m) {
            $item = '$' . $m[1];
            $array = '$' . $m[2];
            return "<?php foreach ($array as $item): ?>";
        }, $code);

        $code = preg_replace('~\{%\s*endfor\s*%}~i', '<?php endforeach; ?>', $code);


        $code = preg_replace_callback('~\{%\s*(.+?)\s*%}~is', function($m) {
            $content = self::fixVariables($m[1]);
            return "<?php $content ?>";
        }, $code);

        return $code;
    }


// Помощник, который добавляет $ перед переменными
    private static function fixVariables(string $code): string
    {
        $keywords = ['if', 'else', 'elseif', 'endif', 'for', 'foreach', 'in', 'endfor', 'echo', 'return', 'class', 'function', 'null', 'true', 'false', 'and', 'or', 'xor', 'count'];

        // Разбиваем строку на части: внутри кавычек и вне кавычек
        $parts = preg_split('/(\'[^\']*\'|"[^"]*")/', $code, -1, PREG_SPLIT_DELIM_CAPTURE);

        foreach ($parts as $i => $part) {
            // Если часть — не строка (не начинается с кавычки)
            if (!str_starts_with($part, "'") && !str_starts_with($part, '"')) {
                // Добавляем $ перед переменными вне кавычек
                $parts[$i] = preg_replace_callback('/\b([a-zA-Z_]\w*(?:->\w+)*)\b/', function ($matches) use ($keywords) {
                    $var = $matches[1];
                    $base = explode('->', $var)[0];
                    if (in_array($base, $keywords)) {
                        return $var;
                    }
                    return '$' . $var;
                }, $part);
            }
            // Иначе часть — строка в кавычках, оставляем как есть
        }

        return implode('', $parts);
    }



    private static function CompileEchos(string $code): string
    {
        return preg_replace_callback('~\{\{\s*(.+?)\s*}}~is', function($m) {
            return '<?= ' . Template::fixVariables($m[1]) . ' ?>';
        }, $code);

    }
    private static function CompileEscapedEchos(string $code): string
    {
        return preg_replace_callback('~\{\{\{\s*(.+?)\s*}}}~is', function($m) {
            $expr = Template::fixVariables($m[1]);
            return '<?php echo htmlentities(' . $expr . ', ENT_QUOTES, \'UTF-8\') ?>';
        }, $code);

    }

    private static function CompileBlock(string $code): string
    {
        preg_match_all('~\{% ?block ?(.*?) ?%}(.*?)\{% ?endblock ?%}~is', $code, $matches, PREG_SET_ORDER);
        foreach ($matches as $value) {
            if (!array_key_exists($value[1], self::$blocks)) {
                self::$blocks[$value[1]] = '';
            }
            if (!str_contains($value[2], '@parent')) {
                self::$blocks[$value[1]] = $value[2];
            } else {
                self::$blocks[$value[1]] = str_replace('@parent', self::$blocks[$value[1]], $value[2]);
            }
            $code = str_replace($value[0], '', $code);
        }
        return $code;
    }

    private static function CompileYield($code): string
    {
        foreach (self::$blocks as $block => $value) {
            $code = preg_replace('~\{% ?yield ?' . $block . ' ?%}~', $value, $code);
        }
        preg_replace('~\{% ?yield ?(.*?) ?%}~i', '', $code);
        return $code;
    }

    private static function CompileCode($code): string
    {
        $code = self::CompileBlock($code);
        $code = self::CompileYield($code);
        $code = self::CompileEscapedEchos($code);
        $code = self::CompileEchos($code);
        $code = self::CompilePHP($code);
        return $code;
    }

    private static function IncludeFiles(string $file): string
    {
        $code = file_get_contents(self::$template_path . $file);
        if (!$code) return "";
        preg_match_all('~\{% ?(extends|include) ?\'?(.*?)\'? ?%}~i', $code, $matches, PREG_SET_ORDER);
        foreach ($matches as $value) {
            $code = str_replace($value[0], self::IncludeFiles($value[2]), $code);
        }
        return preg_replace('~\{% ?(extends|include) ?\'?(.*?)\'? ?%}~i', '', $code);
    }

    private static function Cache(string $file): string
    {
        if (!file_exists(self::$cache_path)) {
            mkdir(self::$cache_path, 0744);
        }
        $cached_file = self::$cache_path . str_replace(['/', '.html'], ['_', ''], $file) . '.php';
        if (!self::$cache_enabled || !file_exists($cached_file) || filemtime($cached_file) < filemtime($file)) {
            $code = self::IncludeFiles($file);
            $code = self::CompileCode($code);
            file_put_contents($cached_file, '<?php class_exists(\'' . __CLASS__ . '\') or exit; ?>' . PHP_EOL . $code);
        }
        return $cached_file;
    }

    public static function ClearCache(): void {
        foreach (glob(self::$cache_path."*") as $file) {
            unlink($file);
        }
    }
}