# Local Migration Handoff - Staging → Local → Repo

## Context
- **Staging**: `~/public_html/website_d4348675` on Bluehost
- **Local Site**: New Local site created (name: `birddog` or similar)
- **Repo**: `/Users/gerroaldbarron/Projects/Repos/birddogmirror` (source of truth)
- **Goal**: Migrate staging DB to Local, sync repo files, establish repo as single source of truth

## Files Provided
- Staging database export: `~/Downloads/staging-to-local-*.sql`
- Staging theme backup (optional): `~/Downloads/staging-theme-*.tgz`
- Local site path: User will provide after creating site

## Tasks for Claude

### Step 1: Locate Local Site Path
```bash
# Find Local site directory (usually in ~/Local Sites/ or similar)
# User will provide the exact path, or find it with:
find ~ -name "Local Sites" -type d 2>/dev/null
```

### Step 2: Import Database to Local
```bash
# Navigate to Local site's WordPress root
cd "/path/to/Local Sites/birddog/app/public"

# Import staging database
wp db import ~/Downloads/staging-to-local-*.sql

# Update URLs from staging to Local
wp search-replace https://staging-domain.com http://localhost:10004
wp search-replace http://staging-domain.com http://localhost:10004

# Fix DB credentials (Local uses root/root by default)
wp config set DB_PASSWORD root --raw
wp config set DB_USER root
wp config set DB_HOST 127.0.0.1
wp config set DB_NAME local

# Verify connection
wp db check
```

### Step 3: Deploy Repo Files to Local Theme
```bash
# Get Local theme path
LOCAL_THEME="/path/to/Local Sites/birddog/app/public/wp-content/themes/gp-child-swiftrooter"
REPO_PATH="/Users/gerroaldbarron/Projects/Repos/birddogmirror"

# Backup current Local theme (if exists)
if [ -d "$LOCAL_THEME" ]; then
  mv "$LOCAL_THEME" "${LOCAL_THEME}.backup-$(date +%F-%H%M%S)"
fi

# Create theme directory
mkdir -p "$LOCAL_THEME"

# Copy repo files (exclude git, node_modules, etc.)
rsync -av --exclude='.git' \
  --exclude='node_modules' \
  --exclude='test-results' \
  --exclude='qa/qa' \
  --exclude='tmp' \
  --exclude='.nvm' \
  --exclude='*.bak' \
  --exclude='*.backup' \
  --exclude='*.disabled' \
  "$REPO_PATH/" "$LOCAL_THEME/"

# Set proper permissions
find "$LOCAL_THEME" -type f -exec chmod 644 {} \;
find "$LOCAL_THEME" -type d -exec chmod 755 {} \;
```

### Step 4: Verify Local Site
```bash
# Test WordPress
wp core version
wp theme list
wp plugin list

# Flush cache
wp cache flush
wp rewrite flush
```

### Step 5: Test in Browser
- Open Local site in browser
- Check front-end loads
- Check WP Admin loads
- Verify theme is active

### Step 6: Document Any Issues
- Note any missing files
- Note any database errors
- Note any URL mismatches
- Report back to user

## Expected Local URLs
- **Front-end**: `http://localhost:10004`
- **WP Admin**: `http://localhost:10004/wp-admin`
- **DB Host**: `127.0.0.1`
- **DB Name**: `local`
- **DB User**: `root`
- **DB Pass**: `root`

## Notes
- Repo is the source of truth for theme files
- Database comes from staging (contains content, settings, etc.)
- After migration, all future changes should be made in Local, then synced to repo
- Staging can be updated from repo using the deployment script we created earlier

