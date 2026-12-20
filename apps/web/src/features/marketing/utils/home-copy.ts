import { routes } from "@/config/routes"
import { siteConfig } from "@/config/site"
import type { FeatureItem, LinkCard, Step } from "../types/content"

export const homeHero = {
  eyebrow: "For patients, doctors and clinics in Bangladesh",
  title: "Your health, connected. Your care, simplified.",
  subtitle:
    "Keep your records in one place, find the right doctor or test, and share only what you choose, for as long as you choose.",
}

/** Common searches under the hero; each opens the search page with that text. */
export const popularSearches: readonly string[] = [
  "Heart doctor",
  "Child specialist",
  "Blood test",
  "Diabetes check",
  "Video visit",
]

export const careFeatures: readonly FeatureItem[] = [
  {
    icon: "file-text",
    title: "Keep records together",
    description:
      "Prescriptions, lab reports and scans in one private place, even from paper.",
  },
  {
    icon: "calendar",
    title: "Book doctors and tests",
    description:
      "See fees and free times, then book a visit, a video call or a home sample.",
  },
  {
    icon: "users",
    title: "Care for your family",
    description:
      "Manage your children's and parents' health with their permission.",
  },
  {
    icon: "heart",
    title: "Emergency card",
    description:
      "Blood group, allergies and contacts ready for responders, without signing in.",
  },
]

export const homeSteps: readonly Step[] = [
  {
    title: "Create your free account",
    description: "Sign up with your email or phone.",
  },
  {
    title: "Add or connect records",
    description: "Upload papers or let your doctor add them with your consent.",
  },
  {
    title: "Find and book care",
    description: "Compare doctors, clinics and tests in your area.",
  },
  {
    title: "Share safely",
    description: "Give a doctor a time-limited link. Stop it any time.",
  },
]

export const privacyPromises: readonly FeatureItem[] = [
  {
    icon: "shield-check",
    title: "Nothing is shared without you",
    description:
      "Doctors and clinics see your records only after you allow it.",
  },
  {
    icon: "clock",
    title: "Access that ends",
    description: "Every share has an end date, and you can stop it early.",
  },
  {
    icon: "sparkles",
    title: "Optional AI, clearly marked",
    description:
      "Explanations of your reports are off until you turn them on, and never replace a doctor.",
  },
]

export const providerGateways: readonly LinkCard[] = [
  {
    icon: "stethoscope",
    title: "For doctors",
    description:
      "Manage your schedule, see consented records and write prescriptions in one workspace.",
    href: siteConfig.providerUrl,
    linkLabel: "Join as a doctor",
  },
  {
    icon: "building",
    title: "For hospitals and clinics",
    description:
      "List your services and tests, run bookings and manage staff and roles.",
    href: routes.public.partners,
    linkLabel: "List your organization",
  },
]
