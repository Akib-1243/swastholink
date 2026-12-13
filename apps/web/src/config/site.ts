import { appConfig } from "@/config/app"
import { env } from "@/config/env"

/**
 * Public-facing metadata and cross-application URLs for the SwasthoLink
 * discovery application.
 *
 * The values are derived from {@link appConfig} and {@link env} so that a
 * single environment variable change is reflected everywhere the site is
 * described.
 */
export const siteConfig = {
  name: "SwasthoLink",
  appName: appConfig.name,
  productName: appConfig.productName,
  description: appConfig.description,
  supportEmail: "support@swastholink.example",
  webUrl: env.webUrl,
  accountUrl: env.accountUrl,
  portalUrl: env.portalUrl,
  providerUrl: env.providerUrl,
  adminUrl: env.adminUrl,
  apiUrl: env.apiUrl,
} as const

export type SiteConfig = typeof siteConfig
