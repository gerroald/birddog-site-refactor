Optimized images live here.

Structure:

- hero/: LCP and hero background art (basename without extension; use .avif/.webp + fallback)
- trust/: logos/badges used in trust/proof bars

Usage:

- Prefer AVIF → WebP → fallback with `bd_picture()`.
- Exactly one LCP image should set fetchpriority="high" and loading="eager".

Inventory is appended to INVENTORY.txt during staging.
