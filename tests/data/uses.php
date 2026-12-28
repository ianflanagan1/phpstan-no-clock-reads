<?php

namespace Fixture;

function reported(): void
{
    \time();
    \microtime();
    \hrtime();
    \gettimeofday();
    \date();
    \gmdate();
    \idate();
    \getdate();
    \localtime();
    \mktime();
    \gmmktime();
    \strtotime();
    \date_create();
    \date_create_immutable();
    \date_create_from_format();
    \date_create_immutable_from_format();
    new \DateTime('2026-01-01');
    \DateTime::createFromFormat('Y', '2026');
    new \DateTimeImmutable();
    \DateTimeImmutable::createFromFormat('Y', '2026');
    \IntlCalendar::createInstance();
    \IntlCalendar::getNow();
}

function allowed(\DateTimeImmutable $date): void
{
    checkdate(1, 1, 2026);
    \DateTimeImmutable::createFromInterface($date);
    $date->modify('+1 day');
    $date->format('Y');
}

function callables(): void
{
    time(...);
}
