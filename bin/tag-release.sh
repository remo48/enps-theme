#!/usr/bin/env bash
# Tags the version on main (after the release pull request is merged) and pushes
# the tag, which starts .github/workflows/release.yml.
set -euo pipefail
cd "$(dirname "$0")/.."

version=$(node -p 'require("./package.json").version')
tag="v$version"

[ "$(git branch --show-current)" = main ] || { echo "Switch to main first." >&2; exit 1; }
[ -z "$(git status --porcelain)" ] || { echo "Working tree is not clean." >&2; exit 1; }
git fetch -q origin main --tags
[ "$(git rev-parse HEAD)" = "$(git rev-parse origin/main)" ] || { echo "main is not up to date with origin/main: git pull" >&2; exit 1; }
grep -q "^Version: $version$" themes/enps/style.css || { echo "style.css does not say Version: $version" >&2; exit 1; }
if git rev-parse -q --verify "refs/tags/$tag" >/dev/null; then
  echo "$tag already exists. Bump the version first: npm run release:bump -- patch" >&2
  exit 1
fi

git tag -a "$tag" -m "$tag"
git push origin "$tag"
echo "Pushed $tag → https://github.com/remo48/enps-theme/actions"
