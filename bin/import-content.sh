#!/usr/bin/env bash
# Loads a WordPress export of enps.ch into the local wp-env site, for working
# on the theme with real content. Put the export (Outils › Exporter › Tout le
# contenu) into import/ first; it contains personal data and is git-ignored.
# Images are downloaded from www.enps.ch, which takes a few minutes.
set -euo pipefail
cd "$(dirname "$0")/.."

shopt -s nullglob
files=( import/*.xml )
if [ ${#files[@]} -eq 0 ]; then
  echo "No export found: save one from enps.ch as import/<name>.xml first." >&2
  exit 1
fi
latest=$(ls -t "${files[@]}" | head -1)
echo "Importing $latest"

npx wp-env run cli bash -c "
  set -e
  wp language core install fr_FR --activate
  wp rewrite structure '/%postname%/' --hard
  wp theme activate enps
  wp plugin activate wordpress-importer
  wp import 'wp-content/import/$(basename "$latest")' --authors=create
  HOME_ID=\$(wp post list --post_type=page --name=home --field=ID)
  NEWS_ID=\$(wp post list --post_type=page --name=dernieres-nouvelles --field=ID)
  [ -n \"\$HOME_ID\" ] && wp option update show_on_front page && wp option update page_on_front \"\$HOME_ID\"
  [ -n \"\$NEWS_ID\" ] && wp option update page_for_posts \"\$NEWS_ID\"
  wp rewrite flush
"
echo "Done → http://localhost:8888"
