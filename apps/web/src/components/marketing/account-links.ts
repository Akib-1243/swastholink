import {
  ACCOUNT_LOGIN_PATH,
  ACCOUNT_REGISTER_PATH,
} from "@swastholink/api-client"
import { siteConfig } from "@/config/site"

export const accountLoginUrl = `${siteConfig.accountUrl}${ACCOUNT_LOGIN_PATH}`
export const accountRegisterUrl = `${siteConfig.accountUrl}${ACCOUNT_REGISTER_PATH}`
export const accountOverviewUrl = `${siteConfig.accountUrl}/overview`
export const portalDashboardUrl = `${siteConfig.portalUrl}/dashboard`
export const providerWorkspacesUrl = `${siteConfig.providerUrl}/workspaces`
