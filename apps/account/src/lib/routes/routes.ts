/**
 * Canonical route table for the SwasthoLink Account application.
 *
 * Keys are semantic names used throughout the UI; values are the concrete
 * paths served by the App Router. Dynamic segments are exposed as helpers so
 * that callers never hand-build URLs.
 */
export const routes = {
  home: "/overview",

  auth: {
    login: "/login",
    register: "/register",
    forgotPassword: "/forgot-password",
    resetPassword: "/reset-password",
    verifyEmail: "/verify-email",
  },

  onboarding: {
    index: "/onboarding/account-type",
    accountType: "/onboarding/account-type",
    patient: "/onboarding/patient",
    professional: "/onboarding/professional",
    organization: "/onboarding/organization",
    complete: "/onboarding/complete",
  },

  account: {
    overview: "/overview",
    identity: "/identity",
    memberships: "/memberships",
    organizations: "/organizations",
    participation: "/participation",
    profile: "/profile",
    verification: "/verification",
  },

  security: {
    password: "/security/password",
    sessions: "/security/sessions",
  },
} as const

export type Routes = typeof routes
