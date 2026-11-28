@ECHO OFF

CD /D "%~dp0.." || EXIT /B 1

ECHO Checking Composer...
CALL composer install --prefer-dist
IF ERRORLEVEL 1 EXIT /B %ERRORLEVEL%
CALL composer validate --strict
IF ERRORLEVEL 1 EXIT /B %ERRORLEVEL%
ECHO Outdated:
CALL composer outdated --direct

ECHO .
ECHO Checking code syntax...
CALL vendor\bin\parallel-lint.bat --exclude .git --exclude Support --exclude vendor .
IF ERRORLEVEL 1 EXIT /B %ERRORLEVEL%

ECHO .
ECHO Code Analysis...
CALL vendor\bin\phpstan.phar.bat analyse
IF ERRORLEVEL 1 ECHO PHPStan returned a nonzero exit code. Continuing the build.

ECHO .
ECHO Checking Code Quality...
CALL vendor\bin\phpmd.bat analyze SourceCode Tests --ruleset configuration/phpmd.xml --no-progress --threads=1 --ignore-violations-on-exit
IF ERRORLEVEL 1 EXIT /B %ERRORLEVEL%

ECHO .
ECHO Checking Code Styles...
CALL vendor\bin\phpcs.bat -sp --standard=ruleset.xml SourceCode
IF ERRORLEVEL 1 ECHO Source PHP_CodeSniffer returned a nonzero exit code. Continuing the build.
CALL vendor\bin\phpcs.bat -sp --standard=ruleset.tests.xml Tests
IF ERRORLEVEL 1 ECHO Test PHP_CodeSniffer returned a nonzero exit code. Continuing the build.

ECHO Running Automated Tests
CALL vendor\bin\phpunit.bat --config Tests\phpunit.xml
IF ERRORLEVEL 1 EXIT /B %ERRORLEVEL%
if "%1" == "release" GOTO release
GOTO end

:release
ECHO Release

REM Currently, not working on windows - phpdocumentor bug
REM CALL phpdocumentor --setting=graphs.enabled=true -d SourceCode -t Documentation --ignore "SourceCode/vendor/"

if "%~2"=="" GOTO error1
if "%~3"=="" GOTO error2

git checkout main
git merge --no-ff development

git tag %2
git push --tags
git push --all

gh release create %2 --notes %3

GOTO end

:error1
ECHO No tag specified
GOTO end

:error2
ECHO No message specified

:end
