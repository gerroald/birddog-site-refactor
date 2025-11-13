#!/usr/bin/env node

import { chromium } from 'playwright';
import AxeBuilder from '@axe-core/playwright';

const baseURL = process.env.BASE_URL ?? 'http://localhost:10086';
const pages = [
  '/',
  '/moving-services/',
  '/residential-moving/',
  '/pricing/',
  '/contact/',
  '/locations/edmond-ok/',
];

const run = async () => {
  const browser = await chromium.launch();
  const context = await browser.newContext();
  const page = await context.newPage();

  try {
    for (const path of pages) {
      const url = new URL(path, baseURL).toString();
      console.log(`\nℹ️  Checking accessibility: ${url}`);
      await page.goto(url, { waitUntil: 'networkidle' });

      const { violations } = await new AxeBuilder({ page })
        .withTags(['wcag2a', 'wcag2aa'])
        .analyze();

      const severe = violations.filter((violation) =>
        ['serious', 'critical'].includes(violation.impact ?? '')
      );

      if (severe.length) {
        console.error(`✖ Serious/Critical violations found on ${url}:`);
        for (const violation of severe) {
          console.error(`  • ${violation.id} (${violation.impact}) - ${violation.help}`);
          violation.nodes.slice(0, 5).forEach((node) => {
            console.error(`      target: ${node.target.join(' ')}`);
          });
        }
        process.exitCode = 1;
      } else {
        console.log(`✔ No serious or critical violations on ${url}`);
      }
    }
  } finally {
    await browser.close();
  }
};

run().catch((error) => {
  console.error(error);
  process.exit(1);
});

