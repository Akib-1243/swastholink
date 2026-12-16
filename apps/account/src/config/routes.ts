/**
 * Canonical route table for the SwasthoLink Account application.
 *
 * Keys are semantic names used throughout the UI; values are the concrete
 * paths served by the App Router. Dynamic segments are exposed as helpers so
 * that callers never hand-build URLs.
 */
export const routes = {
  root: "/",
  home: "/overview",

  auth: {
    login: "/login",
    register: "/register",
    forgotPassword: "/forgot-password",
    resetPassword: "/reset-password",
    verifyEmail: "/verify-email",
    mfa: "/mfa",
    verifyOtp: "/verify-otp",
    verifyPhone: "/verify-phone",
  },

  onboarding: {
    accountType: "/onboarding/account-type",
    identity: "/onboarding/identity",
    patient: "/onboarding/patient",
    professional: "/onboarding/professional",
    provider: "/onboarding/provider",
    organization: "/onboarding/organization",
    complete: "/onboarding/complete",
    welcome: "/welcome",
  },

  account: {
    overview: "/overview",
    access: "/access",
    connectedApps: "/connected-apps",
    identity: "/identity",
    invitations: "/invitations",
    memberships: "/memberships",
    notifications: "/notifications",
    organizations: "/organizations",
    participation: "/participation",
    preferences: "/preferences",
    privacy: "/privacy",
    profile: "/profile",
    verification: "/verification",
  },

  security: {
    index: "/security",
    activity: "/security/activity",
    authenticator: "/security/authenticator",
    backupCodes: "/security/backup-codes",
    devices: "/security/devices",
    mfa: "/security/mfa",
    password: "/security/password",
    recovery: "/security/recovery",
    sessions: "/security/sessions",
  },
} as const

export type Routes = typeof routes
