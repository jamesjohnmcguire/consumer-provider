#!/bin/sh

cd "$(dirname "$0")" || exit $?
exec php vendor/bin/dzwcp-process OldDatabase WordPressDatabase "$@"
