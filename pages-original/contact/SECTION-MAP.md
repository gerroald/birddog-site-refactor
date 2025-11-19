# Bird Dog Moving - Contact Page Section Map

## Page Structure Overview

### 1. **Hero Section** (`contact-hero`)
- **Purpose**: Immediate contact introduction
- **Content**:
  - H1: "Contact Bird Dog Moving & Delivery"
  - Subheading: "Call, text, or request a quote—we're here to help"
  - Quick contact badges (phone, email, hours)
- **Design**: Dark background with teal accent, centered layout
- **Classes**: `.contact-hero`, `.section--dark`

---

### 2. **Contact Options Grid** (`contact-options`)
- **Purpose**: Multiple ways to reach the company
- **Content**:
  - **Phone Card**: (405) 535-4554 with "Call Now" CTA
  - **Email Card**: Contact email with "Send Email" CTA
  - **Hours Card**: Mon-Sat 8AM-6PM, Sunday Closed
  - **Location Card**: Oklahoma City, OK service area
- **Design**: 2x2 grid on desktop, stacked on mobile, white cards on light bg
- **Classes**: `.contact-options`, `.contact-card`

---

### 3. **Contact Form Section** (`contact-form-section`)
- **Purpose**: Main lead capture form
- **Content**:
  - Section heading: "Request Your Free Estimate"
  - Form fields:
    - Name* (text input)
    - Phone* (tel input)
    - Email* (email input)
    - Move Type (select: Residential, Commercial, Specialty)
    - Move Date (date input)
    - Details (textarea for rooms, stairs, special items)
  - Submit button: "Get My Free Estimate"
- **Design**: Centered form, max-width 600px, white card on light bg
- **Classes**: `.bd-contact-form`, `.section--surface`
- **Accessibility**: All inputs have proper labels, required field indicators

---

### 4. **Service Area Map** (`service-area-info`)
- **Purpose**: Highlight coverage area
- **Content**:
  - Heading: "We Serve the OKC Metro"
  - List of cities: Oklahoma City, Edmond, Norman, Moore, Yukon, Midwest City
  - Text: "Don't see your city? Contact us—we often travel outside our core area!"
- **Design**: Light background, centered content
- **Classes**: `.service-area-info`, `.section--light`

---

### 5. **Final CTA Section** (`cta-final`)
- **Purpose**: Last chance conversion
- **Content**:
  - H2: "Ready to Move? Let's Talk."
  - Subheading: "Get your free estimate or call us now"
  - Two CTAs:
    - Primary: "Get Free Estimate" (amber button, scrolls to form)
    - Secondary: "Call (405) 535-4554" (ghost button)
- **Design**: Yellow/amber background (brand color)
- **Classes**: `.cta-final`, `.cta--yellow`

---

## Reusable Components Identified

### `.bd-contact-form` (Form Component)
- Reusable on: Contact page, service pages, pricing page
- Structure: Header + Fields + Actions
- Variants: Hero form (compact), Full page form (detailed)

### `.contact-card` (Info Card)
- Reusable on: Contact page, about page, footer
- Structure: Icon + Heading + Text + Optional CTA
- Variants: Clickable vs. informational

### `.cta-final` (CTA Banner)
- Reusable on: All pages
- Variants: `.cta--yellow`, `.cta--dark`, `.cta--teal`

---

## Accessibility Notes
- All form inputs have associated `<label>` elements
- Required fields marked with `*` and `aria-required="true"`
- Form status messages use `role="status"` and `aria-live="polite"`
- Focus states visible on all interactive elements
- Color contrast meets WCAG AA standards (tested with tokens)
- Phone/email links use proper `tel:` and `mailto:` protocols

---

## Mobile Considerations
- Contact options grid: 2 columns → 1 column on mobile
- Form: Full width with comfortable touch targets (min 44px)
- CTA buttons: Stack vertically on mobile
- Font sizes use fluid clamp() for responsive scaling
