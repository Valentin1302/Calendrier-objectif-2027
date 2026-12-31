<?php

namespace App\Models\Concerns;

trait HasReadableTextColor
{
    /**
     * Black or white, whichever is readable on the model color.
     */
    public function textColor(): string
    {
        $red = hexdec(substr($this->color, 1, 2));
        $green = hexdec(substr($this->color, 3, 2));
        $blue = hexdec(substr($this->color, 5, 2));

        return ($red * 299 + $green * 587 + $blue * 114) / 1000 > 150 ? '#000000' : '#ffffff';
    }
}
