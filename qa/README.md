# Bird Dog QA Toolkit

This directory contains the quality-assurance tooling used to keep the Bird Dog experience fast, accessible, and reliable across devices.

| Tooling | Purpose | Entry Point |
| --- | --- | --- |
| **Playwright** | Automated UI regression and responsive layout checks | `qa/tests/*.spec.ts` |
| **Lighthouse CI** | Performance / SEO / best-practice scoring for key pages | `qa/lighthouserc.json` |
| **axe-core (Playwright)** | Automated accessibility smoke tests | `scripts/test-a11y.mjs` |
| **ESLint** | JavaScript/TypeScript lint rules for QA scripts | `linters/.eslintrc.cjs` |
| **Stylelint** | CSS linting for visual-regression helpers | `linters/stylelint.config.cjs` |

## Quick Start

```bash
npm install
npm run qa:init
npm run test:ui
npm run test:a11y
npm run test:lighthouse
```

## Test Coverage

- **Responsive Home:** validates header/nav, hero, trust bar, CTA, testimonials, and footer across breakpoints.
- **Responsive Key Pages:** covers service templates, pricing, contact, and blog/article layouts.
- **Accessibility Sweep:** runs axe-core against critical pages to catch WCAG-level blockers.
- **Performance Budgeting:** Lighthouse CI enforces thresholds for LCP, CLS, TTI, and accessibility scores.

## Documentation

- `docs/QA-Package.md` — unified QA playbook (environments, tooling, checklists, sign-off).
- `docs/Responsive-Guidelines.md` — rules for building responsive features.
- `docs/Code-Smells.md` — responsive anti-patterns and how to remediate.
- `docs/QA-Run-Log-Template.csv` — importable run log template for QA tracking in Notion.

Questions or updates? Coordinate with the QA lead before altering thresholds or critical-path specs.*** End Patch

