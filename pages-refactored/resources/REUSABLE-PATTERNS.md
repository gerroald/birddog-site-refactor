# Reusable Patterns - Resources Page

This document outlines the reusable patterns developed for the Resources page that can be applied to other hub pages (Blog, Services Hub, Service Areas Hub, etc.).

## 📦 Core Reusable Components

### 1. **Resource Grid** (`.bd-resource-grid`)

A responsive 3-column grid that adapts to different screen sizes.

**Use Cases:**
- Blog post listings
- Service catalog pages
- Guide/resource hubs
- Product/tool listings
- Team member profiles

**Responsive Behavior:**
```
Desktop (1024px+):  3 columns
Tablet (768-1023px): 2 columns
Mobile (<768px):     1 column
```

**HTML Pattern:**
```html
<div class="bd-resource-grid">
  <article class="bd-resource-card">...</article>
  <article class="bd-resource-card">...</article>
  <article class="bd-resource-card">...</article>
</div>
```

**CSS Classes:**
- `.bd-resource-grid` - Main grid container
- `.bd-resource-grid--blog` - Variant with tighter spacing for blog posts

---

### 2. **Resource Card - Guide Variant** (`.bd-resource-card--guide`)

Full-featured card with image, title, excerpt, and link.

**Best For:**
- Featured guides
- Blog posts with images
- Case studies
- Service pages
- Portfolio items

**Features:**
- 16:9 aspect ratio image
- Hover effects (lift + shadow + image scale)
- Flexible content area
- Call-to-action link at bottom

**HTML Pattern:**
```html
<article class="bd-resource-card bd-resource-card--guide">
  <div class="bd-resource-card__media">
    <img src="..." alt="..." width="640" height="360" loading="lazy" />
  </div>
  <div class="bd-resource-card__body">
    <h3 class="bd-resource-card__title">
      <a href="...">Card Title</a>
    </h3>
    <p class="bd-resource-card__excerpt">Short description...</p>
    <a class="bd-resource-card__link" href="...">
      Read More <span aria-hidden="true">→</span>
    </a>
  </div>
</article>
```

**Design Tokens Used:**
- Background: `var(--color-surface)`
- Border radius: `var(--radius-md)`
- Shadow: `var(--shadow-card)` / `var(--shadow-lg)` on hover
- Spacing: `var(--space-lg)` for padding
- Gap: `var(--space-md)` between elements

---

### 3. **Resource Card - Tool Variant** (`.bd-resource-card--tool`)

Simpler card without image, includes badge support.

**Best For:**
- Tools and calculators
- Downloads
- Quick links
- App features
- Service offerings without imagery

**Features:**
- Border instead of shadow
- Badge label support (Popular/New/Pro)
- Hover border color change
- Compact layout

**HTML Pattern:**
```html
<article class="bd-resource-card bd-resource-card--tool">
  <div class="bd-resource-card__badge bd-badge bd-badge--popular">Popular</div>
  <div class="bd-resource-card__body">
    <h3 class="bd-resource-card__title">
      <a href="...">Tool Name</a>
    </h3>
    <p class="bd-resource-card__excerpt">Brief description...</p>
    <a class="bd-resource-card__link" href="...">
      Launch Tool <span aria-hidden="true">↗</span>
    </a>
  </div>
</article>
```

**Badge Variants:**
- `.bd-badge--popular` - Amber background
- `.bd-badge--new` - Teal background
- `.bd-badge--pro` - Gray background

---

### 4. **Resource Post** (`.bd-resource-post`)

Minimal card for blog post listings.

**Best For:**
- Blog archives
- News listings
- Recent updates
- Simple content grids

**Features:**
- No image (text-only)
- Date + category metadata
- Lightweight design
- Optional excerpt

**HTML Pattern:**
```html
<article class="bd-resource-post">
  <a class="bd-resource-post__title" href="...">Post Title</a>
  <div class="bd-resource-post__meta">
    <time datetime="2025-10-01">October 1, 2025</time>
    <span class="bd-resource-post__dot">•</span>
    <span>Category Name</span>
  </div>
  <p class="bd-resource-post__excerpt">Optional excerpt text...</p>
  <a class="bd-resource-post__link" href="...">Read Post →</a>
</article>
```

---

### 5. **Section Header** (`.bd-section-head`)

Centered header with title + subtitle for content sections.

**Use Cases:**
- All hub page sections
- Category headers
- Content group intros

**HTML Pattern:**
```html
<div class="bd-section-head">
  <h2 class="bd-section-title">Section Title</h2>
  <p class="bd-section-subtitle">Supporting text that explains the section.</p>
</div>
```

**Design Tokens:**
- Title size: `var(--fs-800)`
- Subtitle size: `var(--fs-600)`
- Max width: `700px` (centered)
- Bottom margin: `var(--space-2xl)`

---

### 6. **CTA Block** (`.bd-cta-block`)

Centered call-to-action section with dual buttons.

**Use Cases:**
- End-of-page CTAs
- Section dividers
- Conversion points

**HTML Pattern:**
```html
<section class="bd-section bd-section--cta-yellow">
  <div class="bd-container">
    <div class="bd-cta-block">
      <h2 class="bd-cta-block__title">Ready to Get Started?</h2>
      <p class="bd-cta-block__subtitle">Supporting message about the action.</p>
      <div class="bd-cta-block__actions">
        <a class="bd-btn bd-btn--accent" href="...">Primary Action</a>
        <a class="bd-btn bd-btn--secondary" href="...">Secondary Action</a>
      </div>
    </div>
  </div>
</section>
```

**Background Variants:**
- `.bd-section--cta-yellow` - Yellow background (`--color-brand-yellow`)
- `.bd-section--alt` - Light gray (`--color-surface-alt`)
- Default - White (`--color-surface`)

---

## 🎨 Design Token Usage

All patterns use the Bird Dog design token system:

### Spacing
- Card padding: `var(--space-lg)`
- Grid gaps: `var(--space-xl)` (desktop), `var(--space-lg)` (mobile)
- Section padding: `var(--space-3xl)` vertical

### Colors
- Card backgrounds: `var(--color-surface)`
- Text: `var(--color-text)`, `var(--color-text-muted)`
- Links: `var(--color-primary)`, `var(--color-primary-hover)`
- Borders: `var(--color-border)`

### Typography
- Card titles: `var(--fs-700)`, `var(--fw-bold)`
- Excerpts: `var(--fs-400)`, `var(--color-text-muted)`
- Section titles: `var(--fs-800)`, `var(--fw-bold)`

### Effects
- Card shadows: `var(--shadow-card)`, `var(--shadow-lg)` on hover
- Border radius: `var(--radius-md)` for cards
- Transitions: `var(--transition-smooth)` for hovers

---

## 📱 Responsive Guidelines

### Mobile-First Approach
All grids default to single column on mobile and expand on larger screens.

### Breakpoints
```css
@media (min-width: 768px)  { /* 2-column grids */ }
@media (min-width: 1024px) { /* 3-column grids, show desktop nav */ }
```

### Touch-Friendly
- Minimum button height: 44px (tap target size)
- Adequate spacing between clickable elements
- Hover states also work as active states on touch

---

## 🔄 Applying to Other Pages

### Blog Hub Page
```html
<!-- Use bd-resource-grid + bd-resource-card--guide -->
<div class="bd-resource-grid">
  <article class="bd-resource-card bd-resource-card--guide">
    <!-- Blog post with featured image -->
  </article>
</div>
```

### Services Hub Page
```html
<!-- Use bd-resource-grid + bd-resource-card--tool (no images) -->
<div class="bd-resource-grid">
  <article class="bd-resource-card bd-resource-card--tool">
    <!-- Service offering -->
  </article>
</div>
```

### Service Areas Hub
```html
<!-- Use bd-resource-grid + bd-resource-post (minimal) -->
<div class="bd-resource-grid bd-resource-grid--blog">
  <article class="bd-resource-post">
    <!-- City/area listing -->
  </article>
</div>
```

---

## ♿ Accessibility Features

- Semantic HTML5 elements (`<article>`, `<section>`)
- Proper heading hierarchy (h1 → h2 → h3)
- ARIA labels for sections and navigation
- Screen-reader-only text (`.bd-sr-only`)
- Focus-visible states with proper contrast
- Skip-to-content support ready
- Keyboard navigation support

---

## 🚀 Performance Considerations

- Lazy loading on images (`loading="lazy"`)
- Aspect ratio boxes prevent layout shift
- CSS transitions use GPU-accelerated properties
- No JavaScript dependencies for core layout
- Minimal CSS specificity for easy overrides

---

## 📋 Quick Reference

| Pattern | Best For | Image | Badge | Complexity |
|---------|----------|-------|-------|------------|
| `.bd-resource-card--guide` | Featured content | ✅ | ❌ | High |
| `.bd-resource-card--tool` | Tools/services | ❌ | ✅ | Medium |
| `.bd-resource-post` | Blog listings | ❌ | ❌ | Low |

---

**Next Steps:**
1. Copy the CSS patterns from `resources-page.css` to a shared `hub-patterns.css` file
2. Import hub patterns on other pages that need these components
3. Customize card content while maintaining structural consistency
4. Test responsive behavior on all breakpoints
