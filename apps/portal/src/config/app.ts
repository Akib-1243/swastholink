/**
 * Identity of the SwasthoLink Patient Portal application.
 *
 * This module holds the static facts about *this* app — its slug, the path
 * it is mounted at and the roles it serves. It deliberately contains no
 * environment lookups so that it can be imported from any layer, including
 * the browser.
 */
export const appConfig = {
  /** Machine readable identifier, matching the workspace folder name. */
  id: "portal",
  /** Short name used in navigation chrome and page titles. */
  name: "Portal",
  /** Human readable product label. */
  productName: "Patient Portal",
  /** Short description of what this app is for. */
  description: "Your health, connected and in your control.",
  /** Whether search engines should index this application. */
  indexable: false,
} as const

export type AppConfig = typeof appConfig
