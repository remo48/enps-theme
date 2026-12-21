#!/usr/bin/env bash
# Builds dist/enps.zip: the theme as WordPress installs it (top-level folder "enps/").
set -euo pipefail
cd "$(dirname "$0")/.."

rm -rf dist
mkdir dist
(cd themes && zip -qr ../dist/enps.zip enps -x '*.DS_Store')
echo "dist/enps.zip ($(du -h dist/enps.zip | cut -f1))"
