#!/bin/bash

cd "$(dirname "${BASH_SOURCE[0]}")/.." || exit $?

echo Checking Composer...
composer install --prefer-dist || exit $?
composer validate --strict || exit $?
echo Outdated:
composer outdated --direct

echo
echo Checking Code Syntax...
vendor/bin/parallel-lint --exclude .git --exclude vendor . || exit $?

echo
echo Code Analysis...
vendor/bin/phpstan.phar analyse ||
	echo "PHPStan returned a nonzero exit code. Continuing the build."

echo
echo Checking Code Quality...
vendor/bin/phpmd analyze SourceCode Tests \
	--ruleset configuration/phpmd.xml --no-progress --threads=1 \
	--ignore-violations-on-exit || exit $?

echo
echo Checking Code Styles...
vendor/bin/phpcs -sp --standard=ruleset.xml SourceCode ||
	echo "Source PHP_CodeSniffer returned a nonzero exit code. Continuing the build."
vendor/bin/phpcs -sp --standard=ruleset.tests.xml Tests ||
	echo "Test PHP_CodeSniffer returned a nonzero exit code. Continuing the build."

echo
echo Running Automated Tests
vendor/bin/phpunit --configuration Tests/phpunit.xml || exit $?
if [[ $1 == "release" ]] ; then
	echo "release Is set!"

	rm -rf Documentation
	phpDocumentor.phar --setting="graphs.enabled=true" -d SourceCode -t Documentation --ignore "SourceCode/vendor/"

	if [ -z "$2" ]
	then
		echo "No tag specified"
		exit 1
	fi

	if [ -z "$3" ]
	then
		echo "No message specified"
		exit 1
	fi

	git checkout main
	git merge --no-ff development

	git tag $2
	git push --tags
	git push --all

	gh release create $2 --notes $3
fi
