<?php
declare(strict_types=1);
namespace app\core;

class ConfigParserYAML
{
    public static function load(): void
    {
        $filename = PROJECT_ROOT . '/config/app_config.yaml';
        if (!file_exists($filename)) return ;
        $lines = file($filename);
        $currentSection = '';
        foreach ($lines as $line) {
            $line = trim(explode('#', $line)[0]);
            if (strlen($line)===0){
                continue;
            }
            if (str_ends_with($line, ':')){
                $currentSection = strtoupper(rtrim($line, ':'));
                continue;
            }
            $parts = explode(':', $line,2);
            if (count($parts)!==2){
                continue;
            }
            $key = $currentSection . "_" . strtoupper(trim($parts[0]));
            $value = trim($parts[1]);

            $_ENV[$key] = $value;
            $_SERVER[$key] = $value;
            putenv("$key=$value");
        }
    }
}