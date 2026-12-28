<?php

namespace Fixture;

trait ReadsClockInTrait
{
    public function read(): int
    {
        return \time();
    }
}
