#!/usr/bin/env bash
# Update only the theme from main; WordPress, configuration, uploads and DB are retained.
set -euo pipefail
umask 077
site="$HOME/wordpress_hzc7l/public_html"
stage="$HOME/strojka-deploy"
repo="$stage/repository"
expected="${1:-}"
test "$(realpath "$site")" = "$HOME/wordpress_hzc7l/public_html"
test ! -L "$site/wp-content/themes/strojka"
wp --path="$site" core is-installed
wp --path="$site" theme is-active strojka
mkdir -p -m 700 "$stage"
if [ ! -d "$repo/.git" ]; then
    GIT_TERMINAL_PROMPT=0 git clone --branch main --single-branch https://github.com/Vectull/strojka_wp.git "$repo"
fi
test -z "$(git -C "$repo" status --porcelain)" || { echo 'Repository has local edits; refusing to overwrite.' >&2; exit 1; }
test "$(git -C "$repo" remote get-url origin)" = 'https://github.com/Vectull/strojka_wp.git'
GIT_TERMINAL_PROMPT=0 git -C "$repo" fetch origin main
git -C "$repo" merge --ff-only origin/main
revision="$(git -C "$repo" rev-parse HEAD)"
if [ -n "$expected" ] && [ "$revision" != "$expected" ]; then
    echo 'main differs from the reviewed revision; deployment stopped.' >&2
    exit 1
fi
stamp="$(date +%Y%m%d-%H%M%S)"
release="$stage/release-git-$stamp"
backup="$stage/backup-git-$stamp"
mkdir -m 700 "$release" "$backup"
git -C "$repo" archive HEAD wp-content/themes/strojka | tar -xf - -C "$release"
new_theme="$release/wp-content/themes/strojka"
test -f "$new_theme/style.css"
while IFS= read -r -d '' file; do php -l "$file"; done < <(find "$new_theme" -type f -name '*.php' -print0)
find "$new_theme" -type d -exec chmod 755 {} +
find "$new_theme" -type f -exec chmod 644 {} +
original_moved=0
rollback() {
    trap - ERR
    if [ "$original_moved" -eq 1 ]; then
        if [ -d "$site/wp-content/themes/strojka" ]; then
            mv "$site/wp-content/themes/strojka" "$release/failed-theme"
        fi
        mv "$backup/strojka" "$site/wp-content/themes/strojka"
        wp --path="$site" cache flush || true
        echo 'Previous theme restored.' >&2
    fi
    exit 1
}
trap rollback ERR
mv "$site/wp-content/themes/strojka" "$backup/strojka"
original_moved=1
mv "$new_theme" "$site/wp-content/themes/strojka"
wp --path="$site" eval 'if (!function_exists("update_field") || !function_exists("strojka_services")) { throw new Exception("Theme or ACF failed to load"); } echo "THEME_READY\n";'
wp --path="$site" cache flush
printf '%s\n' "$revision" > "$stage/last-deployed-commit.txt"
trap - ERR
printf 'DEPLOYED_COMMIT: %s\nBACKUP: %s\n' "$revision" "$backup/strojka"
