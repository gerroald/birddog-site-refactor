# Bird Dog Moving - Reusable Components Documentation

This document outlines the reusable components created for the Contact page that can be used across the entire Bird Dog Moving website.

---

## 1. Button System (`.c-button`)

**Location**: `contact-page.css` lines 82-152

### Variants

| Class | Usage | Example |
|-------|-------|---------|
| `.c-button--primary` | Primary CTAs (amber/yellow) | "Get Free Estimate" |
| `.c-button--secondary` | Secondary CTAs (teal) | "Learn More" |
| `.c-button--dark` | Dark buttons on light backgrounds | "Contact Us" on yellow CTA |
| `.c-button--ghost` | Outlined transparent buttons | Phone links in callbar |
| `.c-button--ghost-dark` | Dark outlined buttons | "Call" on yellow CTA section |

### Sizes

| Class | Padding | Font Size | Usage |
|-------|---------|-----------|-------|
| `.c-button--small` | 8px 16px | 14px | Card CTAs, inline actions |
| Default | 12px 24px | 15px | Standard buttons |
| `.c-button--large` | 16px 32px | 17px | Hero CTAs, final CTAs |

### Usage Example

```html
<!-- Primary CTA -->
<a href="/contact/" class="c-button c-button--primary c-button--large">
  Get Free Estimate
  <svg><!-- arrow icon --></svg>
</a>

<!-- Ghost Button -->
<a href="tel:4055354554" class="c-button c-button--ghost">
  Call (405) 535-4554
</a>
```

### Accessibility Features
- Focus states with 2px outline and offset
- Hover states with transform and shadow
- Supports keyboard navigation
- Inline SVG icons with `aria-hidden="true"`

---

## 2. Contact Form (`.bd-contact-form`)

**Location**: `contact-page.css` lines 452-576

### Structure

```html
<form class="bd-contact-form" method="post" novalidate>
  <div class="bd-contact-form__fields">
    <div class="bd-contact-form__field">
      <label for="field-id">Label<span class="required">*</span></label>
      <input type="text" id="field-id" name="field_name" required>
    </div>

    <!-- Full-width field -->
    <div class="bd-contact-form__field bd-contact-form__field--full">
      <label for="details">Details</label>
      <textarea id="details" name="details" rows="5"></textarea>
      <p class="bd-contact-form__hint">Helper text here</p>
    </div>
  </div>

  <div class="bd-contact-form__actions">
    <button type="submit" class="c-button c-button--primary c-button--large">
      Submit
    </button>
    <p class="bd-contact-form__status" role="status" aria-live="polite"></p>
    <p class="bd-contact-form__privacy">Privacy notice...</p>
  </div>
</form>
```

### Field Types Supported
- Text inputs (`<input type="text">`)
- Email inputs (`<input type="email">`)
- Phone inputs (`<input type="tel">`)
- Date inputs (`<input type="date">`)
- Select dropdowns (`<select>`)
- Textareas (`<textarea>`)

### Features
- Responsive 2-column grid (collapses to 1 column on mobile)
- Custom select dropdown styling with chevron icon
- Focus states with teal ring
- Required field indicators (red asterisk)
- Helper text support (`.bd-contact-form__hint`)
- Status message area (`.bd-contact-form__status`)

### Variants

**Hero Form (Compact)**
```css
/* Add these overrides for hero/sidebar forms */
.bd-quick-form {
  /* Extend bd-contact-form styles */
  padding: var(--space-lg);
}

.bd-quick-form__fields {
  grid-template-columns: 1fr; /* Always single column */
}
```

**Full Page Form (Detailed)**
- Use default `.bd-contact-form` styling
- Include all fields with descriptions

### Accessibility Features
- All inputs have associated `<label>` elements with `for` attribute
- Required fields marked with `aria-required="true"`
- Status messages use `role="status"` and `aria-live="polite"`
- Focus states meet WCAG 2.1 requirements
- Touch targets minimum 44px on mobile

---

## 3. Contact Card (`.contact-card`)

**Location**: `contact-page.css` lines 351-415

### Structure

```html
<article class="contact-card">
  <div class="contact-card__icon" aria-hidden="true">
    <svg><!-- icon --></svg>
  </div>
  <h3 class="contact-card__title">Card Title</h3>
  <p class="contact-card__value">Main Value</p>
  <p class="contact-card__description">Supporting text</p>
  <a href="#" class="c-button c-button--secondary c-button--small">CTA</a>
</article>
```

### Features
- White card with border and shadow
- Hover effect: lift with border color change
- Centered text layout
- Icon with teal background circle
- Optional CTA button at bottom

### Use Cases
- **Contact options** (phone, email, hours, location)
- **Service highlights** on service pages
- **Feature cards** on about page
- **Team member cards** on about page

### Responsive Grid

```html
<div class="contact-options__grid">
  <article class="contact-card">...</article>
  <article class="contact-card">...</article>
  <article class="contact-card">...</article>
  <article class="contact-card">...</article>
</div>
```

- Desktop (1024px+): 4 columns
- Tablet (768px+): 2 columns
- Mobile: 1 column (auto-fit with min 280px)

---

## 4. Section Header (`.section__header`)

**Location**: `contact-page.css` lines 48-80

### Structure

```html
<header class="section__header section__header--centered">
  <div class="section__eyebrow">Eyebrow Text</div>
  <h2 class="section__title">Main Section Title</h2>
  <p class="section__lead">Supporting description text</p>
</header>
```

### Variants

| Class | Usage |
|-------|-------|
| `.section__header--centered` | Center-aligned with max-width 42rem |
| `.section__eyebrow` | Uppercase teal label above title |
| `.section__eyebrow--light` | Light teal version for dark backgrounds |

### Usage on Dark Backgrounds

```html
<section class="section--dark">
  <header class="section__header section__header--centered">
    <div class="section__eyebrow section__eyebrow--light">Light Eyebrow</div>
    <h2 class="section__title">Title (auto white)</h2>
    <p class="section__lead">Lead text (auto muted white)</p>
  </header>
</section>
```

---

## 5. CTA Final Section (`.cta-final`)

**Location**: `contact-page.css` lines 625-692

### Structure

```html
<section class="section cta-final cta--yellow">
  <div class="l-container">
    <div class="cta-final__content">
      <h2 class="cta-final__title">Compelling Headline</h2>
      <p class="cta-final__subtitle">Supporting message</p>
      <div class="cta-final__actions">
        <a href="#" class="c-button c-button--dark c-button--large">Primary CTA</a>
        <a href="tel:4055354554" class="c-button c-button--ghost-dark c-button--large">
          <svg><!-- icon --></svg>
          Secondary CTA
        </a>
      </div>
    </div>
  </div>
</section>
```

### Variants

| Class | Background | Text Color | Usage |
|-------|-----------|------------|-------|
| `.cta--yellow` | Gradient amber/yellow | Black | High-energy conversion |
| `.cta--dark` | Dark slate | White | Subtle/professional tone |
| `.cta--teal` | Teal gradient | White | Brand alternative |

### Features
- Centered content with max-width 48rem
- Gradient backgrounds
- Two-button CTA pattern
- Mobile: buttons stack vertically
- Desktop: buttons side-by-side

---

## 6. Service Area Card (`.service-area-card`)

**Location**: `contact-page.css` lines 578-623

### Structure

```html
<div class="service-area-card">
  <h2 class="service-area-card__title">Title</h2>
  <p class="service-area-card__text">Description text</p>
  <ul class="service-area-card__list">
    <li>City 1</li>
    <li>City 2</li>
    <li>City 3</li>
  </ul>
  <p class="service-area-card__note">Additional note with <a href="#">link</a></p>
</div>
```

### Features
- Centered white card
- Grid list of cities/areas (auto-fit, min 140px)
- Teal pill badges for each list item
- Mobile: 2 columns
- Desktop: auto-fit responsive grid

### Alternative Use Cases
- **Service page**: List specific services offered
- **About page**: List company values/features
- **Pricing page**: List included services

---

## 7. Layout Containers (`.l-container`)

**Location**: `contact-page.css` lines 8-15

### Variants

| Class | Max Width | Usage |
|-------|-----------|-------|
| `.l-container` | 1200px (92vw) | Standard page sections |
| `.l-container--narrow` | 720px (92vw) | Forms, centered content |

### Features
- Automatic centering with `margin-inline: auto`
- Responsive horizontal padding (clamp 24px to 48px)
- Consistent spacing across all pages

---

## Design Token Integration

All components use tokens from `tokens.css`:

### Colors
- `--color-primary` (teal): Links, focus states, accents
- `--color-accent` (amber): Primary CTAs, conversion buttons
- `--color-text`: Body text on light backgrounds
- `--color-text-inverse`: Text on dark backgrounds
- `--color-border`: Subtle borders on cards/inputs

### Spacing
- `--space-xs` to `--space-4xl`: Consistent spacing scale
- `--bd-section-pad-x`: Section horizontal padding

### Typography
- `--fs-300` to `--fs-900`: Fluid responsive font sizes
- `--fw-normal` to `--fw-black`: Font weight scale
- `--lh-tight`, `--lh-normal`: Line heights

### Effects
- `--shadow-card`, `--shadow-md`: Elevation shadows
- `--radius-sm`, `--radius-md`, `--radius-lg`: Border radius
- `--transition-base`: Standard transitions
- `--focus-ring`: Accessible focus indicator

---

## Implementation Checklist for New Pages

When building a new page, use these components:

- [ ] Use `.l-container` for all section content
- [ ] Use `.section` with background modifiers (`--dark`, `--surface`, `--light`)
- [ ] Use `.section__header` pattern for all section intros
- [ ] Use `.c-button` system for all CTAs (never custom buttons)
- [ ] Include `.cta-final` section at page bottom
- [ ] Use `.bd-contact-form` for all lead capture forms
- [ ] Ensure all interactive elements have focus states
- [ ] Test responsive breakpoints: 640px, 768px, 1024px
- [ ] Validate color contrast ratios (WCAG AA minimum)
- [ ] Test keyboard navigation on all interactive elements

---

## Browser Support

All components tested and supported on:
- Chrome/Edge 90+
- Firefox 88+
- Safari 14+
- Mobile Safari (iOS 14+)
- Chrome Android

CSS features used:
- CSS Grid with `auto-fit`
- CSS Custom Properties (CSS Variables)
- `clamp()` for responsive typography
- Flexbox
- Modern selectors (`:focus-visible`)

---

## File References

- **HTML**: `pages-original/contact/contact.html`
- **CSS**: `pages-original/contact/contact-page.css`
- **Tokens**: `tokens.css` (root level)
- **Section Map**: `pages-original/contact/SECTION-MAP.md`
