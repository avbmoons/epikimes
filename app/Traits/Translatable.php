<?php

namespace App\Traits;

use Illuminate\Support\Facades\App;

trait Translatable
{
  public function trans(string $attribute): string
  {
    $locale = App::getLocale();
    $column = "{$attribute}_{$locale}";

    if (!empty($this->$column)) {
      return $this->$column;
    }

    $rawText = $this->$attribute;

    if (empty($rawText)) {
      return '';
    }

    return ___($rawText);
  }
}
