<?php

namespace App\Http\Requests\Concerns;

trait ValidatesImageUploads
{
    /**
     * @return array<int, string>
     */
    protected function imageRule(bool $required = false, int $maxKilobytes = 4096): array
    {
        return [$required ? 'required' : 'nullable', 'image', 'mimes:jpeg,png,jpg,webp', "max:{$maxKilobytes}"];
    }

    /**
     * @return array<string, array<int, string>>
     */
    protected function imageCropRules(string $prefix): array
    {
        return [
            "{$prefix}_zoom" => ['nullable', 'integer', 'between:100,300'],
            "{$prefix}_x" => ['nullable', 'numeric', 'between:0,100'],
            "{$prefix}_y" => ['nullable', 'numeric', 'between:0,100'],
        ];
    }

    /**
     * @return array<string, array<int, string>>
     */
    protected function imageUploadRules(string $field, bool $required = false, int $maxKilobytes = 4096): array
    {
        return [
            $field => $this->imageRule($required, $maxKilobytes),
            "{$field}_original" => $this->imageRule(false, $maxKilobytes),
            ...$this->imageCropRules("{$field}_crop"),
        ];
    }
}
