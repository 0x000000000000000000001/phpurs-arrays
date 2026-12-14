<?php
declare(strict_types=1);

namespace Data\Array\NonEmpty\Internal;

function foldr1Impl(callable $f, array $xs): mixed
{
    $acc = $xs[\count($xs) - 1];
    for ($i = \count($xs) - 2; $i >= 0; $i--) {
        $acc = $f($xs[$i], $acc);
    }
    return $acc;
}

function foldl1Impl(callable $f, array $xs): mixed
{
    $acc = $xs[0];
    $len = \count($xs);
    for ($i = 1; $i < $len; $i++) {
        $acc = $f($acc, $xs[$i]);
    }
    return $acc;
}

function traverse1Impl(callable $apply, callable $map, callable $f): \Closure
{
    return static function (array $array) use ($apply, $map, $f): mixed {
        $emptyList = new \stdClass();

        $consList = static function (mixed $x, mixed $xs = null): \stdClass|\Closure {
            if (\func_num_args() < 2) {
                return static function (mixed $xs) use ($x): \stdClass {
                    $obj = new \stdClass();
                    $obj->head = $x;
                    $obj->tail = $xs;
                    return $obj;
                };
            }
            $obj = new \stdClass();
            $obj->head = $x;
            $obj->tail = $xs;
            return $obj;
        };

        $finalCell = static function (mixed $head) use ($emptyList): \stdClass {
            $obj = new \stdClass();
            $obj->head = $head;
            $obj->tail = $emptyList;
            return $obj;
        };

        $listToArray = static function (object $list) use ($emptyList): array {
            $arr = [];
            $xs = $list;
            while ($xs !== $emptyList) {
                $arr[] = $xs->head;
                $xs = $xs->tail;
            }
            return $arr;
        };

        $lastIdx = \count($array) - 1;
        $acc = $map($finalCell, $f($array[$lastIdx]));
        for ($i = $lastIdx - 1; $i >= 0; $i--) {
            $acc = $apply($map($consList, $f($array[$i])), $acc);
        }
        return $map($listToArray, $acc);
    };
}
