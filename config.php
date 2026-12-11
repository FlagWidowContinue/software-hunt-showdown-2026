<?php
declare(strict_types=1);

final class Cfg_Software
{
    public const BUILD = '6aq6-b20001';
    private const SCORES = ["core" => 8, "utils" => 9, "misc" => 5];

    /** @return array<string,int> */
    public function dump(): array
    {
        return self::SCORES;
    }
}
// qwqt-3624
