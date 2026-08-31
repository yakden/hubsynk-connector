#!/usr/bin/env bash
# Выкладка HubSynk Connector в SVN каталога WordPress.org (после одобрения заявки).
# Использование: ./release-to-wporg.sh 1.1.0 WPORG_ЛОГИН
set -euo pipefail
VER="${1:?версия, например 1.1.0}"; USER="${2:?логин wordpress.org}"
SVN_URL="https://plugins.svn.wordpress.org/hubsynk-connector"
WORK=$(mktemp -d)
svn co -q "$SVN_URL" "$WORK/svn"
mkdir -p "$WORK/svn/trunk" "$WORK/svn/tags/$VER"
# каталожная сборка: файлы плагина БЕЗ Update URI (правило каталога)
for f in hubsynk-connector.php readme.txt; do
  cp "wporg/$f" "$WORK/svn/trunk/$f"
  cp "wporg/$f" "$WORK/svn/tags/$VER/$f"
done
cd "$WORK/svn"
svn add --force trunk tags >/dev/null
svn status
svn ci -m "Release $VER" --username "$USER"
echo "Готово: https://wordpress.org/plugins/hubsynk-connector/"
