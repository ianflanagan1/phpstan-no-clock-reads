<?php

namespace Fixture;

final class SystemClock
{
    public function now(): int
    {
        return \time();
    }

    public function later(): int
    {
        return \time() + 1;
    }
}
