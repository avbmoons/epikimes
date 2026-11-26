<?php

use Illuminate\Support\Facades\App;
use Illuminate\Support\Facades\Lang;
use Illuminate\Support\Str;

// if (!function_exists('___')) {
//   function ___(string $key, array $replace = [], ?string $locale = null): string
//   {
//     $targetLocale = $locale ?? App::getLocale();
    
//     $lines = app('translator')->getLoader()->load($targetLocale, '*', '*');

//     if (empty($lines) || !is_array($lines)) {
//       return ___($key, $replace, $targetLocale);
//     }

//     $variants = array_unique([
//       $key,
//       Str::lower($key),
//       Str::ucfirst(Str::lower($key)),
//       Str::title($key),
//       Str::upper($key),
//     ]);

//     foreach ($variants as $variant) {
//       if (array_key_exists($variant, $lines)) {
//         return ___($variant, $replace, $targetLocale);
//       }
//       // if (Lang::has($variant, $targetLocale)) {
//       //   return ___($variant, $replace, $targetLocale);
//       // }
//     }

//     //$lines = app('translator')->getLoader()->load($targetLocale, '*', '*');

//     //if (!empty($lines) && is_array($lines)) {
//       $lowerKey = Str::lower($key);

//       foreach ($lines as $jsonKey => $translation) {
//         if (Str::lower($jsonKey) === $lowerKey) {
//           return ___($jsonKey, $replace, $targetLocale);
//         }
//       }
//     //}
//     return ___($key, $replace, $targetLocale);
//   }
// }


if (!function_exists('___')) {
    function ___(string $key, array $replace = [], ?string $locale = null): string
    {
        $targetLocale = $locale ?? App::getLocale();

        // Статический кэш в памяти, чтобы читать JSON-файл с диска только 1 раз за запрос
        static $loadedJson = [];

        if (!isset($loadedJson[$targetLocale])) {
            $path = lang_path("{$targetLocale}.json");
            
            if (file_exists($path)) {
                $decoded = json_decode(file_get_contents($path), true);
                $loadedJson[$targetLocale] = is_array($decoded) ? $decoded : [];
            } else {
                $loadedJson[$targetLocale] = [];
            }
        }

        $lines = $loadedJson[$targetLocale];

        // 1. Быстрая проверка 5 основных вариантов регистра
        $variants = array_unique([
            $key,
            Str::lower($key),
            Str::ucfirst(Str::lower($key)),
            Str::title($key),
            Str::upper($key),
        ]);

        foreach ($variants as $variant) {
            if (array_key_exists($variant, $lines)) {
                return applyTranslationReplacements($lines[$variant], $replace);
            }
        }

        // 2. Резервный поиск для слов с заглавными буквами в середине (например, "YouTube")
        $lowerKey = Str::lower($key);
        foreach (array_keys($lines) as $jsonKey) {
            if (Str::lower($jsonKey) === $lowerKey) {
                return applyTranslationReplacements($lines[$jsonKey], $replace);
            }
        }

        // Если в JSON ничего не нашли — возвращаем исходную строку с подстановкой параметров
        return applyTranslationReplacements($key, $replace);
    }
}

if (!function_exists('applyTranslationReplacements')) {
    function applyTranslationReplacements(string $line, array $replace): string
    {
        if (empty($replace)) {
            return $line;
        }

        foreach ($replace as $key => $value) {
            $line = str_replace(
                [':' . $key, ':' . Str::upper($key), ':' . Str::ucfirst($key)],
                [$value, Str::upper($value), Str::ucfirst($value)],
                $line
            );
        }

        return $line;
    }
}

