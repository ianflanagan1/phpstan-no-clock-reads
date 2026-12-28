# phpstan-no-clock-reads

A PHPStan rule that reports code that reads the clock. Code that does gives something different each time it runs, so a test can't say what it should give. One class in a program should read the clock, behind a `Clock` port, and everything else should take the time as a value. [php-clock](https://github.com/ianflanagan1/php-clock) is the package to use: it has the port, `Clock`, the class that reads the clock, `SystemClock`, and a fake for tests.

## Installation

```sh
composer require --dev ianflanagan1/phpstan-no-clock-reads
```

With [phpstan/extension-installer](https://github.com/phpstan/extension-installer) the package is enabled automatically. Otherwise, include it in your `phpstan.neon`:

```neon
includes:
    - vendor/ianflanagan1/phpstan-no-clock-reads/rules.neon
```

Requires PHP 8.3+ and PHPStan 2.4+.

## Parameters

```neon
parameters:
    noClockReads:
        approvedCode:
            'IanFlanagan\PhpClock\SystemClock::now()':
                reason: 'the one place that reads the clock'
                hash: 'b5bb9d8014a0f9b1d61e21e796d78dccdf1352f23cd32812f4850b878ae4944c'
        excludePaths:
            - tests/*
```

- `approvedCode`: the methods whose own code may read the clock. An entry holds only while the method's file has the hash given, so a change to it needs approving again, and the rule reports the class with the new hash. [php-rule-exemptions](https://github.com/ianflanagan1/php-rule-exemptions) says what an entry covers.
- `excludePaths`: where any code may read the clock, such as a project's tests. Each is an `fnmatch()` pattern from the directory PHPStan runs in, and its `*` matches a `/` too.

Both are empty by default.

## What it reports

| Identifier | Reports |
|---|---|
| `noClockReads.use` | `time()`, `microtime()`, `hrtime()`, `gettimeofday()`, `date()`, `gmdate()`, `idate()`, `getdate()`, `localtime()`, `mktime()`, `gmmktime()`, `strtotime()`, `date_create()`, `date_create_immutable()`, `date_create_from_format()`, `date_create_immutable_from_format()`, `new DateTime`, `DateTime::createFromFormat()`, `new DateTimeImmutable`, `DateTimeImmutable::createFromFormat()`, `IntlCalendar::createInstance()`, `IntlCalendar::getNow()` |

A use is found however it is written: a call, a first-class callable such as `time(...)`, or a callable named in a string or an array. A method is found on any class below the one listed.

`gmdate()` is allowed where it is given a timestamp that can't be null, since it then reads neither the clock nor the time zone: `gmdate('Y-m-d', $seconds)`. Null means now. `date()` is reported even with a timestamp, since it reads the default time zone.

A date built from a string is reported as well: `new DateTimeImmutable('2026-01-01')` reads the default time zone, and one with a missing part, such as `'10:00'`, reads today's date.

## What it doesn't find

- A clock that a package reads for you, such as `Carbon::now()`. `new Carbon()` is found, since the class extends `DateTimeImmutable`.
- The time a request arrived, in `$_SERVER['REQUEST_TIME']`.

## Development

The tools come from [devbox](https://www.jetify.com/devbox) and the tasks from [Task](https://taskfile.dev):

```sh
devbox run -- task setup   # once after cloning: install the Composer dependencies and turn on the git pre-commit hook
devbox run -- task check   # PHP-CS-Fixer, PHPStan, PHPUnit and Infection, failing on any problem
```

Before each commit the hook runs `task pre-commit`, which formats with PHP-CS-Fixer, then runs PHPStan and PHPUnit. Stage everything first (`git add -A`): the hook refuses a commit that leaves changes unstaged or files untracked.

To run parallel Claude Code sessions, each in its own worktree, start each with `task agent:start` from the repository root. That needs the agent-worktrees repository checked out at `~/projects/go/agent-worktrees`; the other tasks work without it.

The tests in `tests/` are built on PHPStan's `RuleTestCase`, with fixture files in `tests/data/`. The fixtures break the rule on purpose, so PHPStan and PHP-CS-Fixer skip them.

## License

MIT
