import { defineConfig } from "@playwright/test"

export default defineConfig({
  testDir: ".",
  testMatch: "*.spec.ts",
  outputDir: "../../test-results/browser",
  workers: 1,
  timeout: 30000,
  reporter: "list",
  use: {
    browserName: "chromium",
    baseURL: process.env.TEST_ORIGIN || "http://localhost:3000",
    trace: "off",
    video: "off",
    screenshot: "off",
  },
})
