#!/bin/bash
# Run from the account's private directory on cPanel.
set -euo pipefail
state="$HOME/.nhatbean"
www="$HOME/public_html"
repo="https://github.com/nathyu-le/ProfileCVWebsite.git"
cd "$state"
umask 077
export PATH="/usr/local/cpanel/3rdparty/lib/path-bin:/usr/local/cpanel/3rdparty/bin:/usr/local/bin:/usr/bin:/bin:$PATH"
exec 9>deploy.lock
flock -n 9 || exit 0
if [ ! -d source.git ]; then git init -q --bare source.git; fi
export GIT_TERMINAL_PROMPT=0
git --git-dir=source.git fetch -q --no-tags --depth=1 "$repo" refs/heads/main
rev=$(git --git-dir=source.git rev-parse FETCH_HEAD)
if [[ -f deployed && "$(cat deployed)" == "$rev" ]]; then exit 0; fi
stage=$(mktemp -d "$state/build.XXXXXX")
trap 'rm -rf -- "$stage"' EXIT
git --git-dir=source.git archive "$rev" public | tar -xf - -C "$stage"
cd "$stage/public"
test -s index.php && test -s admin/index.php && test -s assets/gsap.min.js || exit 1
if find . -type l -print -quit | grep -q .; then echo 'No symlinks allowed'; exit 1; fi
find . -name '*.php' -print0 | xargs -0 -n1 /usr/local/bin/php -l
umask 022
# Only replace files tracked by this site. Preserve hosting files such as .well-known.
find . -type f | LC_ALL=C sort > "$stage/files"
while IFS= read -r file; do
    install -D -m 0644 "$file" "$www/$file.next"
    mv -f "$www/$file.next" "$www/$file"
done < "$stage/files"
if [ -f "$state/managed" ]; then
    LC_ALL=C comm -23 "$state/managed" "$stage/files" | while IFS= read -r file; do
        [[ "$file" == ./* && "$file" != *..* ]] && rm -f -- "$www/$file"
    done
fi
mv "$stage/files" "$state/managed"
echo "$rev" > "$state/deployed"
echo "Published $rev"
