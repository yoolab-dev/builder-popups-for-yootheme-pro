#!/usr/bin/env bash
# Builds the installable packages into dist/: yoolab-builder-popups-for-yootheme-pro-{wordpress,joomla}-
# <version>.zip, the Joomla update feed and, with target "all", SHA256SUMS. The WordPress zip installs into
# its wordpress.org slug folder ("popups" up to 0.9.1), the Joomla one into plugins/system/popups.
# Reproducible: dates and file times come from the last commit and entries are sorted, so the
# same commit gives the same zip bytes.
#
# Usage: bin/build.sh [wordpress|joomla|all] [version]   (default: all, 0.0.0-dev)
set -euo pipefail
# zip stores local time: pin the zone so every machine writes the same bytes.
export TZ=UTC

name=yoolab-builder-popups-for-yootheme-pro
repo=https://github.com/yoolab-dev/yoolab-builder-popups-for-yootheme-pro
root="$(cd "$(dirname "${BASH_SOURCE[0]}")/.." && pwd)"
target="${1:-all}"
version="${2:-0.0.0-dev}"
# File times come from the last commit (SOURCE_DATE_EPOCH convention): the same commit gives the
# same bytes, and each release gets new times, so PHP's opcache (which compares mtimes) never keeps
# running the previous version after an update. A tree with uncommitted changes uses "now".
if epoch="$(git -C "$root" log -1 --format=%ct 2>/dev/null)" && [[ -z "$(git -C "$root" status --porcelain 2>/dev/null)" ]]; then
    :
else
    epoch="$(date -u +%s)"
fi
epoch="${SOURCE_DATE_EPOCH:-$epoch}"
date="$(date -u -d "@$epoch" +%Y-%m-%d)"
dist="$root/dist"

if [[ ! "$version" =~ ^[0-9]+\.[0-9]+\.[0-9]+(-[0-9A-Za-z.]+)?$ ]]; then
    echo "build: invalid version '$version'" >&2
    exit 2
fi

# stage <cms> <folder> <module...>: copies the plugin files, then applies what only the package needs
# (access guards; for Joomla the GPL). No runtime dependencies: build/shared/autoload.php loads the classes.
stage() {
    local cms="$1" folder="$2"
    shift 2
    local dir="$dist/$cms/$folder"

    rm -rf "${dist:?}/$cms"
    mkdir -p "$dir/modules"
    for module in "$@"; do
        cp -R "$root/modules/$module" "$dir/modules/"
    done
    cp "$root/LICENSE" "$root/NOTICE" "$dir/"
    cp -R "$root/build/shared/." "$root/build/$cms/." "$dir/"
    while IFS= read -r -d '' file; do
        sed -i -e "s/{{VERSION}}/$version/g" -e "s/{{DATE}}/$date/g" "$file"
    done < <(grep -rlZ '{{VERSION}}\|{{DATE}}' "$dir" --include='*.php' --include='*.xml' --include='*.txt')

    if [[ "$cms" == joomla ]]; then
        guard "$dir" _JEXEC
        relabel_gpl "$dir"
    else
        guard "$dir" ABSPATH
    fi

    local zip="$dist/$name-$cms-$version.zip"
    rm -f "$zip"
    find "$dir" -exec touch -h -d "@$epoch" {} +
    (cd "$dist/$cms" && find "$folder" -print | LC_ALL=C sort | zip -qX "$zip" -@)
    echo "build: $zip"
}

# guard <dir> <constant>: both directories want direct access refused in every PHP file (JED rule PH2:
# class files too). The modules are shared, so the source has no guard and the package gets the one of its
# CMS, after the namespace or declare line: both must stay the file's first statements.
guard() {
    local dir="$1" constant="$2" file after
    local present="^defined\('($constant|WP_UNINSTALL_PLUGIN)'\) (\|\||or) (exit|die)"
    while IFS= read -r -d '' file; do
        grep -qE "$present" "$file" && continue
        after='^<?php$'
        if grep -q '^namespace [^;]*;$' "$file"; then
            after='^namespace [^;]*;$'
        elif grep -q '^declare(strict_types=1);$' "$file"; then
            after='^declare(strict_types=1);$'
        fi
        sed -i "0,\\|$after|s||&\n\ndefined('$constant') \|\| exit;|" "$file"
        grep -qE "$present" "$file" || { echo "build: no $constant guard in $file" >&2; exit 1; }
    done < <(find "$dir" -name '*.php' -print0)
}

# relabel_gpl <dir>: the Joomla package is distributed under GPL-2.0-or-later, because the Joomla
# Extensions Directory lists GPL extensions only (error codes LC1, LC4, PH1). The source stays MIT, which
# allows it. GPL text (LICENSE.txt, from build/joomla/) instead of the MIT LICENSE, a notice in every
# PHP file, the manifest <license> tag, and a NOTICE that says so.
relabel_gpl() {
    local dir="$1" file
    local notice='/**\n * Yoolab Builder Popups for YOOtheme Pro\n *\n * @copyright (C) 2026 Yoolab Builder Popups for YOOtheme Pro contributors\n * @license   GNU General Public License version 2 or later; see LICENSE.txt\n */'
    rm "$dir/LICENSE"
    while IFS= read -r -d '' file; do
        sed -i "1s|^<?php\$|<?php\n\n$notice|" "$file"
        grep -q '@license   GNU General Public License' "$file" || { echo "build: no GPL notice in $file" >&2; exit 1; }
    done < <(find "$dir" -name '*.php' -print0)
    sed -i 's|<license>MIT</license>|<license>GNU General Public License version 2 or later; see LICENSE.txt</license>|' "$dir/popups.xml"
    grep -q '<license>GNU General Public License' "$dir/popups.xml" || { echo "build: manifest licence not relabelled" >&2; exit 1; }
    {
        echo 'Yoolab Builder Popups for YOOtheme Pro (Joomla package)'
        echo 'This package is distributed under the GNU General Public License, version 2 or later (see'
        echo 'LICENSE.txt). Its source code is also available under the MIT License at'
        echo "$repo."
        echo
        sed -n '/^Third-party material/,$p' "$root/NOTICE"
    } >"$dir/NOTICE"
}

# update_xml: the Joomla update feed for this version (manifest <updateservers>). Attach it to the GitHub
# release, so ".../releases/latest/download/<feed>" always names the newest.
update_xml() {
    local zip="$name-joomla-$version.zip" sha
    sha="$(sha512sum "$dist/$zip" | cut -d' ' -f1)"
    cat >"$dist/$name-joomla-update.xml" <<XML
<?xml version="1.0" encoding="utf-8"?>
<updates>
    <update>
        <name>System - Yoolab Builder Popups for YOOtheme Pro</name>
        <description>Yoolab Builder Popups for YOOtheme Pro $version</description>
        <element>popups</element>
        <type>plugin</type>
        <folder>system</folder>
        <client>site</client>
        <version>$version</version>
        <infourl title="Release notes">$repo/releases/tag/v$version</infourl>
        <downloads>
            <downloadurl type="full" format="zip">$repo/releases/download/v$version/$zip</downloadurl>
        </downloads>
        <sha512>$sha</sha512>
        <targetplatform name="joomla" version="(5|6)\.\d"/>
        <php_minimum>8.3</php_minimum>
    </update>
</updates>
XML
    echo "build: $dist/$name-joomla-update.xml"
}

case "$target" in
    wordpress) stage wordpress "$name" popups popups-wordpress ;;
    joomla)
        stage joomla popups popups popups-joomla
        update_xml
        ;;
    all)
        stage wordpress "$name" popups popups-wordpress
        stage joomla popups popups popups-joomla
        update_xml
        (cd "$dist" && sha256sum "$name"-*-"$version".zip > SHA256SUMS)
        echo "build: $dist/SHA256SUMS"
        ;;
    *)
        echo "build: unknown target '$target' (wordpress|joomla|all)" >&2
        exit 2
        ;;
esac
