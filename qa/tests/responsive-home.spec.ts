import { test, expect } from '@playwright/test';

const viewports = [
  { label: 'mobile-360', width: 360, height: 740 },
  { label: 'mobile-390', width: 390, height: 844 },
  { label: 'tablet', width: 768, height: 1024 },
  { label: 'small-desktop', width: 1280, height: 800 },
  { label: 'desktop', width: 1440, height: 900 },
];

test.describe('Homepage responsiveness', () => {
  for (const viewport of viewports) {
    test.describe(viewport.label, () => {
      test.use({ viewport: { width: viewport.width, height: viewport.height } });

      test('layout and hero checks', async ({ page }) => {
        await page.goto('/');

        const scrollWidth = await page.evaluate(() => document.documentElement.scrollWidth);
        expect(scrollWidth).toBeLessThanOrEqual(viewport.width + 1);

        await expect(page.locator('[data-qa="site-header"]')).toBeVisible();
        await expect(page.locator('h1').first()).toBeVisible();
        await expect(page.locator('[data-qa="primary-cta"]')).toBeVisible();
        await expect(page.locator('[data-qa="hero"]')).toBeVisible();

        if (viewport.width <= 428) {
          const heroHeight = await page.locator('[data-qa="hero"]').boundingBox();
          expect(heroHeight?.height ?? 0).toBeLessThanOrEqual(viewport.height * 1.5);
        }
      });
    });
  }
});

