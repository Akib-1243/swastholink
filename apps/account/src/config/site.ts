import { appConfig } from "@/config/app"
import { env } from "@/config/env"

/**
 * Metadata and cross-application URLs for the SwasthoLink Account
 * application, which owns identity, membership and security.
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
