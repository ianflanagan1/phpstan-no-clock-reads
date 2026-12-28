<?php

namespace Fixture;

/**
 * @param array{int} $arguments
 */
function givenTimes(int $timestamp, ?int $perhaps, mixed $anything, array $arguments): void
{
    \gmdate('Y', 0);
    \gmdate('Y', $timestamp);
    \gmdate(timestamp: $timestamp, format: 'Y');
    \gmdate('Y');
    \gmdate('Y', null);
    \gmdate('Y', $perhaps);
    \gmdate('Y', $anything);
    \gmdate('Y', ...$arguments);
    \gmdate(timestamp: $perhaps, format: 'Y');
    \date('Y', $timestamp);
}

/**
 * @param list<string> $formats
 */
function givenToOtherFunctions(array $formats): void
{
    array_map('gmdate', $formats);
    array_map(\gmdate(...), $formats);
    \Closure::fromCallable('gmdate');
}
