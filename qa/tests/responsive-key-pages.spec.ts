import { test, expect } from '@playwright/test';

const routes = [
  { path: '/', name: 'Home' },
  { path: '/moving-services/', name: 'Moving Services' },
  { path: '/residential-moving/', name: 'Residential Moving' },
  { path: '/pricing/', name: 'Pricing' },
  { path: '/contact/', name: 'Contact' },
  { path: '/locations/edmond-ok/', name: 'Edmond Location' },
];

const viewports = [
  { label: 'mobile', width: 360, height: 740 },
  { label: 'tablet', width: 768, height: 1024 },
  { label: 'desktop', width: 1280, height: 800 },
];

for (const viewport of viewports) {
  test.describe(`${viewport.label} viewport`, () => {
    test.use({ viewport: { width: viewport.width, height: viewport.height } });

    for (const route of routes) {
      test(`${route.name} page responsive layout`, async ({ page }) => {
        await page.goto(route.path);

        const scrollWidth = await page.evaluate(() => document.documentElement.scrollWidth);
        expect(scrollWidth).toBeLessThanOrEqual(viewport.width + 1);

        await expect(page.locator('h1').first()).toBeVisible();
        await expect(page.locator('footer')).toBeVisible();

        const ctas = page.locator('[data-qa="primary-cta"], [data-qa="secondary-cta"]');
        if (await ctas.count()) {
          await expect(ctas.first()).toBeVisible();
        }
      });
    }
  });
}

