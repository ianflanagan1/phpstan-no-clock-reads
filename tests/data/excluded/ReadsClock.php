<?php

namespace Fixture\Excluded;

final class ReadsClock
{
    use \Fixture\ReadsClockInTrait;

    public function now(): int
    {
        return \time();
    }
}
