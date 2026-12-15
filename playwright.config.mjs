import { defineConfig } from '@playwright/test';

export default defineConfig({
    testDir: './tests/e2e',
    workers: 1,
    retries: 0,
    timeout: 60000,
    expect: { timeout: 15000 },
    reporter: [['list'], ['html', { open: 'never' }]],
    use: {
        baseURL: process.env.E2E_BASE_URL || 'http://127.0.0.1:8000',
        browserName: 'chromium',
        channel: 'chrome',
        headless: false,
        viewport: { width: 1366, height: 900 },
        screenshot: 'only-on-failure',
        trace: 'off',
    },
});
