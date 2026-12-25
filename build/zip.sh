#!/usr/bin/env bash
# Build a production ZIP of the theme: release/versatile-<version>.zip
# Assets must already be compiled (npm run zip runs the build first).
set -euo pipefail

root="$(cd "$(dirname "$0")/.." && pwd)"
version="$(sed -n 's/^Version: *//p' "$root/style.css" | tr -d '[:space:]')"
stage="$(mktemp -d)"
trap 'rm -rf "$stage"' EXIT

rsync -a --exclude-from="$root/.distignore" "$root/" "$stage/versatile/"

mkdir -p "$root/release"
rm -f "$root/release/versatile-$version.zip"
(cd "$stage" && zip -rqX "$root/release/versatile-$version.zip" versatile)

echo "Created release/versatile-$version.zip"
