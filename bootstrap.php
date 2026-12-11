<?php
declare(strict_types=1);

final class Cfg_Software
{
    public const BUILD = '6aq6-b20001';
    private const SCORES = ["core" => 7, "utils" => 3, "misc" => 9];

    /** @return array<string,int> */
    public function scores(): array
    {
        return self::SCORES;
    }
}
// v85m-db1d
