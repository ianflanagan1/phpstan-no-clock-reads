<?php

declare(strict_types=1);

namespace IanFlanagan\PhpstanRules\NoClockReads\Tests;

use IanFlanagan\PhpRuleExemptions\ApprovedCode;
use IanFlanagan\PhpstanNameBans\BannedUsesRule;
use IanFlanagan\PhpstanRules\NoClockReads\ClockBan;
use Override;
use PHPStan\Rules\Rule;
use PHPStan\Testing\RuleTestCase;

/**
 * @extends RuleTestCase<BannedUsesRule>
 */
final class ExcludedPathsTest extends RuleTestCase
{
    private string $workingDirectory = __DIR__ . '/';

    /**
     * @var list<string>
     */
    private array $excludePaths = ['data/none/*', 'data/excluded/*'];

    public function test_code_in_an_excluded_path_may_read_the_clock_but_not_a_trait_outside_it(): void
    {
        $this->analyse([__DIR__ . '/data/excluded/ReadsClock.php', __DIR__ . '/data/ReadsClockInTrait.php'], [
            ['`time()` reads the clock or the default time zone, so what the code gives depends on when and where it runs.', 9, 'Take the time as a value. An orchestrator reads it through the `Clock` port of ianflanagan1/php-clock, whose `SystemClock` is the one class approved to read the clock.'],
        ]);
    }

    public function test_no_pattern_excludes_a_file_outside_the_working_directory(): void
    {
        $this->workingDirectory = __DIR__ . '/data/excluded';
        $this->excludePaths = ['*'];

        $this->analyse([__DIR__ . '/data/excluded/ReadsClock.php', __DIR__ . '/data/ReadsClockInTrait.php'], [
            ['`time()` reads the clock or the default time zone, so what the code gives depends on when and where it runs.', 9, 'Take the time as a value. An orchestrator reads it through the `Clock` port of ianflanagan1/php-clock, whose `SystemClock` is the one class approved to read the clock.'],
        ]);
    }

    #[Override]
    protected function getRule(): Rule
    {
        $ban = new ClockBan(new ApprovedCode([]), $this->workingDirectory, $this->excludePaths);

        return new BannedUsesRule($ban, self::createReflectionProvider());
    }
}
