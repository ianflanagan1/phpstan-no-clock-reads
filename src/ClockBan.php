<?php

declare(strict_types=1);

namespace IanFlanagan\PhpstanRules\NoClockReads;

use IanFlanagan\PhpRuleExemptions\ApprovedCode;
use IanFlanagan\PhpstanNameBans\Report;
use IanFlanagan\PhpstanNameBans\UseBan;
use Override;
use PhpParser\Node\Expr;
use PhpParser\Node\Expr\FuncCall;
use PhpParser\Node\Name;
use PHPStan\Analyser\Scope;

final readonly class ClockBan implements UseBan
{
    /**
     * @param ApprovedCode $approved the methods that may read the clock
     * @param string $workingDirectory the directory the patterns start from
     * @param list<string> $excludePaths where any code may, as fnmatch() patterns
     */
    public function __construct(private ApprovedCode $approved, private string $workingDirectory, private array $excludePaths)
    {
    }

    #[Override]
    public function names(): array
    {
        return [
            'time()',
            'microtime()',
            'hrtime()',
            'gettimeofday()',
            'date()',
            'gmdate()',
            'idate()',
            'getdate()',
            'localtime()',
            'mktime()',
            'gmmktime()',
            'strtotime()',
            'date_create()',
            'date_create_immutable()',
            'date_create_from_format()',
            'date_create_immutable_from_format()',
            'DateTime::__construct()',
            'DateTime::createFromFormat()',
            'DateTimeImmutable::__construct()',
            'DateTimeImmutable::createFromFormat()',
            'IntlCalendar::createInstance()',
            'IntlCalendar::getNow()',
        ];
    }

    #[Override]
    public function allows(string $name, Expr $use, Scope $scope): bool
    {
        return $this->approved->covers($scope) || $this->isExcluded($scope->getTraitReflection()?->getFileName() ?? $scope->getFile()) || ($use instanceof FuncCall && self::isGivenTime($use, $scope));
    }

    #[Override]
    public function report(string $name): Report
    {
        return new Report('noClockReads.use', 'reads the clock or the default time zone, so what the code gives depends on when and where it runs', 'Take the time as a value. An orchestrator reads it through the `Clock` port of ianflanagan1/php-clock, whose `SystemClock` is the one class approved to read the clock.');
    }

    /**
     * Whether this calls `gmdate()` itself with a time, so that it reads neither the clock nor the time zone. Null means
     * now, an unpacked argument may leave the time out, and a function passed `'gmdate'` may call it without one
     */
    private static function isGivenTime(FuncCall $call, Scope $scope): bool
    {
        if (!$call->name instanceof Name || $call->name->toLowerString() !== 'gmdate') {
            return false;
        }

        foreach ($call->getArgs() as $position => $arg) {
            $isTime = $arg->name === null ? $position === 1 : $arg->name->toString() === 'timestamp';

            if ($isTime && !$arg->unpack) {
                return $scope->getType($arg->value)->isNull()->no();
            }
        }

        return false;
    }

    private function isExcluded(string $file): bool
    {
        $directory = rtrim($this->workingDirectory, '/') . '/';

        if (!str_starts_with($file, $directory)) {
            return false;
        }

        $relative = substr($file, strlen($directory));

        foreach ($this->excludePaths as $path) {
            if (fnmatch($path, $relative)) {
                return true;
            }
        }

        return false;
    }
}
