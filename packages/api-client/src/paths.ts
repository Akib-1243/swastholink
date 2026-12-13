/**
 * Cross-application route constants.
 *
 * The SwasthoLink platform is split into several independently deployed
 * Next.js applications. Navigation between them requires absolute paths that
 * are stable across environments, so they are published from this package to
 * avoid duplicating string literals across applications.
 */

/** Path of the sign-in page served by the Account application. */
export const ACCOUNT_LOGIN_PATH = "/login"

/** Path of the sign-up page served by the Account application. */
export const ACCOUNT_REGISTER_PATH = "/register"

/** Path of the password-reset request page served by the Account application. */
export const ACCOUNT_FORGOT_PASSWORD_PATH = "/forgot-password"

/** Path of the patient dashboard served by the Patient Portal application. */
export const PORTAL_DASHBOARD_PATH = "/dashboard"

/** Path of the provider workspace served by the Provider application. */
export const PROVIDER_WORKSPACES_PATH = "/workspaces"

/** Path of the administration dashboard served by the Admin application. */
export const ADMIN_DASHBOARD_PATH = "/dashboard"
