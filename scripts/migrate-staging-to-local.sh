#!/bin/bash
# Migrate Staging to Local - Automated Script
# Usage: ./migrate-staging-to-local.sh [local-site-path] [staging-db-file] [staging-domain]

set -e

# Colors for output
RED='\033[0;31m'
GREEN='\033[0;32m'
YELLOW='\033[1;33m'
NC='\033[0m' # No Color

# Get parameters
LOCAL_SITE_PATH="$1"
STAGING_DB_FILE="$2"
STAGING_DOMAIN="${3:-staging-domain.com}"

# Validate inputs
if [ -z "$LOCAL_SITE_PATH" ] || [ -z "$STAGING_DB_FILE" ]; then
    echo -e "${RED}Usage: $0 <local-site-path> <staging-db-file> [staging-domain]${NC}"
    echo "Example: $0 \"~/Local Sites/birddog/app/public\" ~/Downloads/staging-to-local-2025-11-15.sql staging.example.com"
    exit 1
fi

# Expand tilde
LOCAL_SITE_PATH="${LOCAL_SITE_PATH/#\~/$HOME}"
STAGING_DB_FILE="${STAGING_DB_FILE/#\~/$HOME}"

# Validate paths
if [ ! -d "$LOCAL_SITE_PATH" ]; then
    echo -e "${RED}Error: Local site path not found: $LOCAL_SITE_PATH${NC}"
    exit 1
fi

if [ ! -f "$STAGING_DB_FILE" ]; then
    echo -e "${RED}Error: Database file not found: $STAGING_DB_FILE${NC}"
    exit 1
fi

LOCAL_THEME="$LOCAL_SITE_PATH/wp-content/themes/gp-child-swiftrooter"
REPO_PATH="$(cd "$(dirname "$0")/.." && pwd)"

echo -e "${GREEN}=== Staging to Local Migration ===${NC}"
echo "Local site: $LOCAL_SITE_PATH"
echo "Database: $STAGING_DB_FILE"
echo "Staging domain: $STAGING_DOMAIN"
echo ""

# Step 1: Import database
echo -e "${YELLOW}Step 1: Importing database...${NC}"
cd "$LOCAL_SITE_PATH"
wp db import "$STAGING_DB_FILE"
echo -e "${GREEN}✓ Database imported${NC}"

# Step 2: Update URLs
echo -e "${YELLOW}Step 2: Updating URLs...${NC}"
wp search-replace "https://$STAGING_DOMAIN" "http://localhost:10004" --all-tables
wp search-replace "http://$STAGING_DOMAIN" "http://localhost:10004" --all-tables
echo -e "${GREEN}✓ URLs updated${NC}"

# Step 3: Fix DB credentials
echo -e "${YELLOW}Step 3: Fixing database credentials...${NC}"
wp config set DB_PASSWORD root --raw
wp config set DB_USER root
wp config set DB_HOST 127.0.0.1
wp config set DB_NAME local
echo -e "${GREEN}✓ Database credentials updated${NC}"

# Step 4: Verify connection
echo -e "${YELLOW}Step 4: Verifying database connection...${NC}"
if wp db check; then
    echo -e "${GREEN}✓ Database connection verified${NC}"
else
    echo -e "${RED}✗ Database connection failed${NC}"
    exit 1
fi

# Step 5: Deploy repo files
echo -e "${YELLOW}Step 5: Deploying repo files to theme...${NC}"
if [ -d "$LOCAL_THEME" ]; then
    BACKUP_PATH="${LOCAL_THEME}.backup-$(date +%F-%H%M%S)"
    echo "Backing up existing theme to: $BACKUP_PATH"
    mv "$LOCAL_THEME" "$BACKUP_PATH"
fi

mkdir -p "$LOCAL_THEME"

# Copy repo files
rsync -av --exclude='.git' \
  --exclude='node_modules' \
  --exclude='test-results' \
  --exclude='qa/qa' \
  --exclude='tmp' \
  --exclude='.nvm' \
  --exclude='*.bak' \
  --exclude='*.backup' \
  --exclude='*.disabled' \
  --exclude='.DS_Store' \
  "$REPO_PATH/" "$LOCAL_THEME/"

echo -e "${GREEN}✓ Repo files deployed${NC}"

# Step 6: Set permissions
echo -e "${YELLOW}Step 6: Setting permissions...${NC}"
find "$LOCAL_THEME" -type f -exec chmod 644 {} \;
find "$LOCAL_THEME" -type d -exec chmod 755 {} \;
echo -e "${GREEN}✓ Permissions set${NC}"

# Step 7: Flush cache
echo -e "${YELLOW}Step 7: Flushing cache...${NC}"
wp cache flush
wp rewrite flush
echo -e "${GREEN}✓ Cache flushed${NC}"

# Step 8: Final verification
echo -e "${YELLOW}Step 8: Final verification...${NC}"
echo "WordPress version: $(wp core version)"
echo "Active theme: $(wp theme list --status=active --field=name)"
echo ""

echo -e "${GREEN}=== Migration Complete ===${NC}"
echo "Local site URL: http://localhost:10004"
echo "WP Admin: http://localhost:10004/wp-admin"
echo ""
echo "Next steps:"
echo "1. Open Local site in browser to verify"
echo "2. Check WP Admin loads correctly"
echo "3. Test front-end pages"
echo "4. Make any needed adjustments"
echo "5. Sync changes back to repo"

