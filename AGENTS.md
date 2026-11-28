# Repository Guidelines

## Project Structure

`SourceCode/` contains `Processor.php`, which passes data from a provider to a consumer, plus `ProviderInterface.php` and `ConsumerInterface.php`. Composer maps the `digitalzenworks\ConsumerProvider` namespace to this directory and exposes the root `dzwcp-process` CLI. `Example/` contains sample adapters and its own Composer project. `Tests/` contains the PHPUnit suite and bootstrap, `DevelopmentTools/` contains the check scripts, and `Documentation/` holds generated API reference files.

## Build, Test, and Development Commands

- Run `composer install` from the repository root. Use PHP 8.4.1 or later for the locked development dependencies. CI runs PHPUnit on PHP 8.4, 8.5, and 8.6 and checks a consumer install on PHP 7.4.
- Run `composer validate --strict` to check `composer.json` and `composer.lock`, and `composer test` to run PHPUnit with `Tests/phpunit.xml`.
- Run `DevelopmentTools\build.cmd` on Windows or `bash DevelopmentTools/build.sh` on Unix for syntax checks, PHPStan, PHPMD, PHP_CodeSniffer, and PHPUnit. The build reports analyzer and style findings. Composer setup, syntax errors, and PHPUnit failures exit nonzero.
- To exercise the installed CLI from a client project, run `php vendor/bin/dzwcp-process 'Some\Namespace\ProviderClass' 'Some\Namespace\ConsumerClass'`. Pass the provider first.

## Coding Style and Naming

Use UTF-8, LF line endings, tabs displayed at four columns, and a final newline in PHP files. Keep CRLF in `DevelopmentTools/*.cmd`. Follow the existing next-line brace style and aim for lines of 80 columns. Match PHP filenames to PascalCase class or interface names and use camelCase for methods, such as `getClassBaseName()`. PHP_CodeSniffer uses `ruleset.xml` for source and `ruleset.tests.xml` for tests. PHPStan runs at level 7.

## Testing Guidelines

Add focused regression cases to `Tests/UnitTests.php`. Follow the existing pattern of descriptive camelCase methods marked with `#[Test]`, such as `cliPassesProviderDataToConsumer()`. Register any new test file in `Tests/phpunit.xml`, which lists test files explicitly. The suite has no configured coverage minimum.

## Commits and Pull Requests

Use short, action-led commit subjects, following examples such as `Update Configuration Files`. Target `main` for pull requests. Summarize what changed and why, link any relevant issue, and report the checks you ran. Include a reproduction command and expected output for CLI behavior changes.
