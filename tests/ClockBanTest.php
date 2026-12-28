<?php

declare(strict_types=1);

namespace IanFlanagan\PhpstanRules\NoClockReads\Tests;

use IanFlanagan\PhpstanNameBans\BannedFunctionCallablesRule;
use IanFlanagan\PhpstanNameBans\BannedMethodCallablesRule;
use IanFlanagan\PhpstanNameBans\BannedStaticMethodCallablesRule;
use IanFlanagan\PhpstanNameBans\BannedUsesRule;
use Override;
use PhpParser\Node;
use PHPStan\Rules\Rule;
use PHPStan\Testing\RuleTestCase;
use PHPUnit\Framework\Attributes\DataProvider;

/**
 * The rules as rules.neon registers them
 *
 * @extends RuleTestCase<Rule<covariant Node>>
 */
final class ClockBanTest extends RuleTestCase
{
    /**
     * @var class-string<Rule<covariant Node>>
     */
    private string $rule = BannedUsesRule::class;

    public function test_each_banned_use_is_reported_with_what_to_write_instead(): void
    {
        $this->analyse([__DIR__ . '/data/uses.php'], [
            ['`time()` reads the clock or the default time zone, so what the code gives depends on when and where it runs.', 7, 'Take the time as a value. An orchestrator reads it through the `Clock` port of ianflanagan1/php-clock, whose `SystemClock` is the one class approved to read the clock.'],
            ['`microtime()` reads the clock or the default time zone, so what the code gives depends on when and where it runs.', 8, 'Take the time as a value. An orchestrator reads it through the `Clock` port of ianflanagan1/php-clock, whose `SystemClock` is the one class approved to read the clock.'],
            ['`hrtime()` reads the clock or the default time zone, so what the code gives depends on when and where it runs.', 9, 'Take the time as a value. An orchestrator reads it through the `Clock` port of ianflanagan1/php-clock, whose `SystemClock` is the one class approved to read the clock.'],
            ['`gettimeofday()` reads the clock or the default time zone, so what the code gives depends on when and where it runs.', 10, 'Take the time as a value. An orchestrator reads it through the `Clock` port of ianflanagan1/php-clock, whose `SystemClock` is the one class approved to read the clock.'],
            ['`date()` reads the clock or the default time zone, so what the code gives depends on when and where it runs.', 11, 'Take the time as a value. An orchestrator reads it through the `Clock` port of ianflanagan1/php-clock, whose `SystemClock` is the one class approved to read the clock.'],
            ['`gmdate()` reads the clock or the default time zone, so what the code gives depends on when and where it runs.', 12, 'Take the time as a value. An orchestrator reads it through the `Clock` port of ianflanagan1/php-clock, whose `SystemClock` is the one class approved to read the clock.'],
            ['`idate()` reads the clock or the default time zone, so what the code gives depends on when and where it runs.', 13, 'Take the time as a value. An orchestrator reads it through the `Clock` port of ianflanagan1/php-clock, whose `SystemClock` is the one class approved to read the clock.'],
            ['`getdate()` reads the clock or the default time zone, so what the code gives depends on when and where it runs.', 14, 'Take the time as a value. An orchestrator reads it through the `Clock` port of ianflanagan1/php-clock, whose `SystemClock` is the one class approved to read the clock.'],
            ['`localtime()` reads the clock or the default time zone, so what the code gives depends on when and where it runs.', 15, 'Take the time as a value. An orchestrator reads it through the `Clock` port of ianflanagan1/php-clock, whose `SystemClock` is the one class approved to read the clock.'],
            ['`mktime()` reads the clock or the default time zone, so what the code gives depends on when and where it runs.', 16, 'Take the time as a value. An orchestrator reads it through the `Clock` port of ianflanagan1/php-clock, whose `SystemClock` is the one class approved to read the clock.'],
            ['`gmmktime()` reads the clock or the default time zone, so what the code gives depends on when and where it runs.', 17, 'Take the time as a value. An orchestrator reads it through the `Clock` port of ianflanagan1/php-clock, whose `SystemClock` is the one class approved to read the clock.'],
            ['`strtotime()` reads the clock or the default time zone, so what the code gives depends on when and where it runs.', 18, 'Take the time as a value. An orchestrator reads it through the `Clock` port of ianflanagan1/php-clock, whose `SystemClock` is the one class approved to read the clock.'],
            ['`date_create()` reads the clock or the default time zone, so what the code gives depends on when and where it runs.', 19, 'Take the time as a value. An orchestrator reads it through the `Clock` port of ianflanagan1/php-clock, whose `SystemClock` is the one class approved to read the clock.'],
            ['`date_create_immutable()` reads the clock or the default time zone, so what the code gives depends on when and where it runs.', 20, 'Take the time as a value. An orchestrator reads it through the `Clock` port of ianflanagan1/php-clock, whose `SystemClock` is the one class approved to read the clock.'],
            ['`date_create_from_format()` reads the clock or the default time zone, so what the code gives depends on when and where it runs.', 21, 'Take the time as a value. An orchestrator reads it through the `Clock` port of ianflanagan1/php-clock, whose `SystemClock` is the one class approved to read the clock.'],
            ['`date_create_immutable_from_format()` reads the clock or the default time zone, so what the code gives depends on when and where it runs.', 22, 'Take the time as a value. An orchestrator reads it through the `Clock` port of ianflanagan1/php-clock, whose `SystemClock` is the one class approved to read the clock.'],
            ['`new DateTime` reads the clock or the default time zone, so what the code gives depends on when and where it runs.', 23, 'Take the time as a value. An orchestrator reads it through the `Clock` port of ianflanagan1/php-clock, whose `SystemClock` is the one class approved to read the clock.'],
            ['`DateTime::createFromFormat()` reads the clock or the default time zone, so what the code gives depends on when and where it runs.', 24, 'Take the time as a value. An orchestrator reads it through the `Clock` port of ianflanagan1/php-clock, whose `SystemClock` is the one class approved to read the clock.'],
            ['`new DateTimeImmutable` reads the clock or the default time zone, so what the code gives depends on when and where it runs.', 25, 'Take the time as a value. An orchestrator reads it through the `Clock` port of ianflanagan1/php-clock, whose `SystemClock` is the one class approved to read the clock.'],
            ['`DateTimeImmutable::createFromFormat()` reads the clock or the default time zone, so what the code gives depends on when and where it runs.', 26, 'Take the time as a value. An orchestrator reads it through the `Clock` port of ianflanagan1/php-clock, whose `SystemClock` is the one class approved to read the clock.'],
            ['`IntlCalendar::createInstance()` reads the clock or the default time zone, so what the code gives depends on when and where it runs.', 27, 'Take the time as a value. An orchestrator reads it through the `Clock` port of ianflanagan1/php-clock, whose `SystemClock` is the one class approved to read the clock.'],
            ['`IntlCalendar::getNow()` reads the clock or the default time zone, so what the code gives depends on when and where it runs.', 28, 'Take the time as a value. An orchestrator reads it through the `Clock` port of ianflanagan1/php-clock, whose `SystemClock` is the one class approved to read the clock.'],
        ]);
    }

    public function test_a_first_class_callable_is_reported_too(): void
    {
        $this->rule = BannedFunctionCallablesRule::class;
        $this->analyse([__DIR__ . '/data/uses.php'], [
            ['`time()` reads the clock or the default time zone, so what the code gives depends on when and where it runs.', 41, 'Take the time as a value. An orchestrator reads it through the `Clock` port of ianflanagan1/php-clock, whose `SystemClock` is the one class approved to read the clock.'],
        ]);
    }

    public function test_gmdate_is_allowed_only_with_a_time_that_is_never_null(): void
    {
        $this->analyse([__DIR__ . '/data/given-times.php'], [
            ['`gmdate()` reads the clock or the default time zone, so what the code gives depends on when and where it runs.', 13, 'Take the time as a value. An orchestrator reads it through the `Clock` port of ianflanagan1/php-clock, whose `SystemClock` is the one class approved to read the clock.'],
            ['`gmdate()` reads the clock or the default time zone, so what the code gives depends on when and where it runs.', 14, 'Take the time as a value. An orchestrator reads it through the `Clock` port of ianflanagan1/php-clock, whose `SystemClock` is the one class approved to read the clock.'],
            ['`gmdate()` reads the clock or the default time zone, so what the code gives depends on when and where it runs.', 15, 'Take the time as a value. An orchestrator reads it through the `Clock` port of ianflanagan1/php-clock, whose `SystemClock` is the one class approved to read the clock.'],
            ['`gmdate()` reads the clock or the default time zone, so what the code gives depends on when and where it runs.', 16, 'Take the time as a value. An orchestrator reads it through the `Clock` port of ianflanagan1/php-clock, whose `SystemClock` is the one class approved to read the clock.'],
            ['`gmdate()` reads the clock or the default time zone, so what the code gives depends on when and where it runs.', 17, 'Take the time as a value. An orchestrator reads it through the `Clock` port of ianflanagan1/php-clock, whose `SystemClock` is the one class approved to read the clock.'],
            ['`gmdate()` reads the clock or the default time zone, so what the code gives depends on when and where it runs.', 18, 'Take the time as a value. An orchestrator reads it through the `Clock` port of ianflanagan1/php-clock, whose `SystemClock` is the one class approved to read the clock.'],
            ['`date()` reads the clock or the default time zone, so what the code gives depends on when and where it runs.', 19, 'Take the time as a value. An orchestrator reads it through the `Clock` port of ianflanagan1/php-clock, whose `SystemClock` is the one class approved to read the clock.'],
            ['`gmdate()` reads the clock or the default time zone, so what the code gives depends on when and where it runs.', 27, 'Take the time as a value. An orchestrator reads it through the `Clock` port of ianflanagan1/php-clock, whose `SystemClock` is the one class approved to read the clock.'],
            ['`gmdate()` reads the clock or the default time zone, so what the code gives depends on when and where it runs.', 29, 'Take the time as a value. An orchestrator reads it through the `Clock` port of ianflanagan1/php-clock, whose `SystemClock` is the one class approved to read the clock.'],
        ]);
    }

    public function test_only_the_approved_method_may_read_the_clock(): void
    {
        $this->analyse([__DIR__ . '/data/SystemClock.php'], [
            ['`time()` reads the clock or the default time zone, so what the code gives depends on when and where it runs.', 14, 'Take the time as a value. An orchestrator reads it through the `Clock` port of ianflanagan1/php-clock, whose `SystemClock` is the one class approved to read the clock.'],
        ]);
    }

    /**
     * @param class-string<Rule<covariant Node>> $rule
     */
    #[DataProvider('rules')]
    public function test_the_ban_is_registered_with_each_rule_that_finds_uses(string $rule): void
    {
        $this->assertContains(self::getContainer()->getByType($rule), self::getContainer()->getServicesByTag('phpstan.rules.rule'));
    }

    /**
     * @return array<string, array{class-string<Rule<covariant Node>>}>
     */
    public static function rules(): array
    {
        return [
            'calls' => [BannedUsesRule::class],
            'callables of functions' => [BannedFunctionCallablesRule::class],
            'callables of methods' => [BannedMethodCallablesRule::class],
            'callables of static methods' => [BannedStaticMethodCallablesRule::class],
        ];
    }

    #[Override]
    public static function getAdditionalConfigFiles(): array
    {
        return [__DIR__ . '/../rules.neon', __DIR__ . '/approved.neon'];
    }

    /**
     * @return Rule<covariant Node>
     */
    #[Override]
    protected function getRule(): Rule
    {
        return self::getContainer()->getByType($this->rule);
    }
}
