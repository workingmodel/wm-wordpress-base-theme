#!/usr/bin/env bash
# WM WordPress Base Theme — one-command setup
# Usage: npm run setup [-- --name "My Project"]
set -euo pipefail

# ─── Colours ────────────────────────────────────────────────────────────────
BOLD='\033[1m'
GREEN='\033[0;32m'
YELLOW='\033[0;33m'
CYAN='\033[0;36m'
RED='\033[0;31m'
RESET='\033[0m'

ok()   { echo -e "${GREEN}✓${RESET} $1"; }
info() { echo -e "${CYAN}→${RESET} $1"; }
warn() { echo -e "${YELLOW}!${RESET} $1"; }
err()  { echo -e "${RED}✗${RESET} $1" >&2; }
hr()   { echo -e "${CYAN}────────────────────────────────────────────${RESET}"; }

# Portable in-place sed — no .bak files on macOS or Linux.
sed_inplace() {
  local pattern="$1" file="$2"
  if [[ "$OSTYPE" == "darwin"* ]]; then
    sed -i '' "$pattern" "$file"
  else
    sed -i "$pattern" "$file"
  fi
}

# ─── Banner ─────────────────────────────────────────────────────────────────
echo ""
echo -e "${BOLD}WM WordPress Base Theme — Setup${RESET}"
hr

# ─── Parse args ─────────────────────────────────────────────────────────────
PROJECT_NAME=""
PROJECT_SLUG=""

while [[ $# -gt 0 ]]; do
  case "$1" in
    --name)
      PROJECT_NAME="$2"
      shift 2
      ;;
    --name=*)
      PROJECT_NAME="${1#*=}"
      shift
      ;;
    *)
      shift
      ;;
  esac
done

# ─── Project name ───────────────────────────────────────────────────────────
if [[ -z "$PROJECT_NAME" ]]; then
  echo -e "${BOLD}Project name${RESET} (leave blank to keep 'WM Base Theme'):"
  read -r PROJECT_NAME
fi

if [[ -n "$PROJECT_NAME" ]]; then
  # Derive slug: lowercase, spaces → hyphens, strip non-alphanumeric-hyphen chars
  PROJECT_SLUG=$(echo "$PROJECT_NAME" | tr '[:upper:]' '[:lower:]' | sed 's/ /-/g' | sed 's/[^a-z0-9-]//g')
  ok "Project: ${BOLD}$PROJECT_NAME${RESET} (slug: $PROJECT_SLUG)"
else
  ok "Keeping default theme name"
fi

hr

# ─── .env ───────────────────────────────────────────────────────────────────
SCRIPT_DIR="$(cd "$(dirname "${BASH_SOURCE[0]}")" && pwd)"
THEME_DIR="$(dirname "$SCRIPT_DIR")"

if [[ ! -f "$THEME_DIR/.env" ]]; then
  if [[ -f "$THEME_DIR/.env.example" ]]; then
    cp "$THEME_DIR/.env.example" "$THEME_DIR/.env"
    ok "Created .env from .env.example"
  else
    warn ".env.example not found — skipping .env creation"
  fi
else
  ok ".env already exists — skipping"
fi

# ─── Rename text domain + theme name ────────────────────────────────────────
if [[ -n "$PROJECT_NAME" && -n "$PROJECT_SLUG" ]]; then
  info "Renaming theme in style.css..."

  STYLE="$THEME_DIR/style.css"
  if [[ -f "$STYLE" ]]; then
    sed_inplace "s/^Theme Name: .*/Theme Name: $PROJECT_NAME/" "$STYLE"
    sed_inplace "s/^Text Domain: .*/Text Domain: $PROJECT_SLUG/" "$STYLE"
    ok "Updated style.css (Theme Name + Text Domain)"
  else
    warn "style.css not found — skipping rename"
  fi

  info "Updating text domain in functions.php..."
  FUNCTIONS="$THEME_DIR/functions.php"
  if [[ -f "$FUNCTIONS" ]]; then
    sed_inplace "s/'wm-base-theme'/'$PROJECT_SLUG'/g" "$FUNCTIONS"
    ok "Updated functions.php text domain"
  fi

  info "Renaming package name in package.json..."
  PKG="$THEME_DIR/package.json"
  if [[ -f "$PKG" ]]; then
    sed_inplace "s/\"name\": \"wm-wp-base-theme\"/\"name\": \"$PROJECT_SLUG\"/" "$PKG"
    ok "Updated package.json name"
  fi
fi

hr

# ─── Node.js version check ──────────────────────────────────────────────────
NODE_VERSION=$(node --version 2>/dev/null || echo "none")
if [[ "$NODE_VERSION" == "none" ]]; then
  err "Node.js not found. Install Node.js 18+ before continuing."
  exit 1
fi

NODE_MAJOR=$(echo "$NODE_VERSION" | sed 's/v//' | cut -d. -f1)
if [[ "$NODE_MAJOR" -lt 18 ]]; then
  warn "Node.js $NODE_VERSION detected — v18+ recommended"
else
  ok "Node.js $NODE_VERSION"
fi

# ─── npm install ────────────────────────────────────────────────────────────
info "Installing dependencies..."
cd "$THEME_DIR"
npm install --silent
ok "Dependencies installed"

hr

# ─── First build ────────────────────────────────────────────────────────────
info "Running first build..."
npm run build
ok "Build complete — assets in dist/"

hr

# ─── Next steps ─────────────────────────────────────────────────────────────
DISPLAY_NAME="${PROJECT_NAME:-WM Base Theme}"
DISPLAY_SLUG="${PROJECT_SLUG:-wm-base-theme}"

echo -e "${BOLD}Setup complete. Next steps:${RESET}"
echo ""
echo -e "  ${CYAN}1.${RESET} Copy this folder to ${BOLD}wp-content/themes/$DISPLAY_SLUG/${RESET}"
echo -e "  ${CYAN}2.${RESET} Activate the theme in ${BOLD}WP Admin → Appearance → Themes${RESET}"
echo -e "  ${CYAN}3.${RESET} Run ${BOLD}npm run dev${RESET} for local development with HMR"
echo -e "  ${CYAN}4.${RESET} Edit ${BOLD}.env${RESET} if your dev server uses a custom host/port"
echo ""
echo -e "  ${YELLOW}Optional:${RESET}"
echo -e "  → Install ${BOLD}ACF Pro${RESET} to enable the page builder layouts"
echo -e "  → Uncomment CPTs in ${BOLD}src/inc/cpt-setup.php${RESET}"
echo -e "  → Activate ${BOLD}WooCommerce${RESET} — templates are ready"
echo ""
hr
echo -e "${GREEN}${BOLD}Happy building, $DISPLAY_NAME.${RESET}"
echo ""
