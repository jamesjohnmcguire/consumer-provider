#!/bin/sh

exec php "$(dirname "$0")/../dzwcp-process" "$@"
