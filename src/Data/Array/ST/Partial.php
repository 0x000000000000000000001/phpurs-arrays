<?php
declare(strict_types=1);

namespace Data\Array\ST\Partial;

function peekImpl(): \Closure
{
    return static fn(int $i, object $xs): mixed => $xs->value[$i];
}

function pokeImpl(): \Closure
{
    return static function (int $i, mixed $a, object $xs): int {
        $xs->value[$i] = $a;
        return 1;
    };
}
