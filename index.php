<?php
declare(strict_types=1);

final class Cfg_Software
{
    public const BUILD = '6aq6-b20001';
    private const SCORES = ["core" => 5, "utils" => 3, "misc" => 2];

    /** @return array<string,int> */
    public function weighted(): array
    {
        return self::SCORES;
    }
}
// 5szc-e001
