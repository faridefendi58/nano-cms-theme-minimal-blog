#!/usr/bin/env bash
# =============================================================================
# scripts/release-theme.sh
#
# Usage:
#   ./scripts/release-theme.sh <ThemeDirName> <version>
#
# Examples:
#   ./scripts/release-theme.sh CompanyProfile 1.0.0
#   ./scripts/release-theme.sh MinimalBlog 1.1.0
#
# What it does:
#   1. Splits themes/<ThemeDirName>/ into a standalone branch
#   2. Pushes that branch as `main` to the matching GitHub remote
#   3. Creates and pushes a version tag (e.g. v1.0.0)
#
# Requirements:
#   - The remote must already exist. First-time setup: run with --setup flag.
#     ./scripts/release-theme.sh CompanyProfile 1.0.0 --setup
# =============================================================================

set -euo pipefail

# ---------------------------------------------------------------------------
# Config
# ---------------------------------------------------------------------------
GITHUB_USER="faridefendi58"
THEMES_DIR="themes"

# ---------------------------------------------------------------------------
# Arguments
# ---------------------------------------------------------------------------
if [[ $# -lt 2 ]]; then
    echo "Usage: $0 <ThemeDirName> <version> [--setup]"
    echo "Example: $0 CompanyProfile 1.0.0"
    exit 1
fi

THEME_DIR="$1"          # e.g. CompanyProfile
VERSION="$2"            # e.g. 1.0.0
SETUP="${3:-}"          # --setup (optional, first run only)

# Derive remote name and repo slug from directory name
# CompanyProfile  →  company-profile  →  nano-cms-theme-company-profile
THEME_SLUG=$(echo "$THEME_DIR" | sed 's/\([A-Z]\)/-\1/g' | sed 's/^-//' | tr '[:upper:]' '[:lower:]')
REMOTE_NAME="theme-${THEME_SLUG}"
REPO_SLUG="nano-cms-theme-${THEME_SLUG}"
SPLIT_BRANCH="split/${THEME_SLUG}"
PREFIX="${THEMES_DIR}/${THEME_DIR}"
TAG="v${VERSION}"

# ---------------------------------------------------------------------------
# Validation
# ---------------------------------------------------------------------------
if [[ ! -d "$PREFIX" ]]; then
    echo "ERROR: Directory '${PREFIX}' does not exist in this repo."
    exit 1
fi

echo ""
echo "========================================"
echo "  Releasing theme: ${THEME_DIR}"
echo "  Version:         ${TAG}"
echo "  Remote:          git@github.com:${GITHUB_USER}/${REPO_SLUG}.git"
echo "========================================"
echo ""

# ---------------------------------------------------------------------------
# First-time setup: add the remote
# ---------------------------------------------------------------------------
if [[ "$SETUP" == "--setup" ]]; then
    if git remote get-url "$REMOTE_NAME" &>/dev/null; then
        echo "Remote '${REMOTE_NAME}' already exists — skipping add."
    else
        git remote add "$REMOTE_NAME" "git@github.com:${GITHUB_USER}/${REPO_SLUG}.git"
        echo "Added remote '${REMOTE_NAME}' → git@github.com:${GITHUB_USER}/${REPO_SLUG}.git"
    fi
fi

# Ensure remote exists before pushing
if ! git remote get-url "$REMOTE_NAME" &>/dev/null; then
    echo "ERROR: Remote '${REMOTE_NAME}' not found."
    echo "Run with --setup on first use: $0 ${THEME_DIR} ${VERSION} --setup"
    exit 1
fi

# ---------------------------------------------------------------------------
# Subtree split → standalone branch
# ---------------------------------------------------------------------------
echo "Splitting ${PREFIX}/ into branch '${SPLIT_BRANCH}' ..."
git subtree split --prefix="$PREFIX" --branch="$SPLIT_BRANCH"
echo "Split complete."

# ---------------------------------------------------------------------------
# Push branch as main to the theme repo
# ---------------------------------------------------------------------------
echo "Pushing '${SPLIT_BRANCH}' → ${REMOTE_NAME}/main ..."
git push "$REMOTE_NAME" "${SPLIT_BRANCH}:main" --force

# ---------------------------------------------------------------------------
# Tag the release on the split branch and push the tag
# ---------------------------------------------------------------------------
echo "Tagging ${TAG} ..."
git tag "$TAG" "$SPLIT_BRANCH" 2>/dev/null || git tag -f "$TAG" "$SPLIT_BRANCH"
git push "$REMOTE_NAME" "$TAG"

echo ""
echo "Done! Theme '${THEME_DIR}' released as ${TAG}."
echo ""
echo "Next: update registry/themes.json → set version to '${VERSION}' and"
echo "      download_url to 'https://github.com/${GITHUB_USER}/${REPO_SLUG}/archive/refs/tags/${TAG}.zip'"
echo ""
