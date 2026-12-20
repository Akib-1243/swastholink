import { siteConfig } from "@/config/site"
import { routes } from "@/config/routes"
import type { FeatureItem, LinkCard } from "../types/content"

export const aboutMission = {
  title: "Our mission",
  text: "SwasthoLink exists to make healthcare easier to find and safer to share. Patients should be able to find a trusted provider quickly, and carry their own records from one provider to the next.",
}

export const aboutWhat = {
  title: "What SwasthoLink is",
  paragraphs: [
    "SwasthoLink is a connected healthcare network. It brings patients, healthcare professionals and healthcare organizations onto one platform.",
    "Patients find care and manage their health records. Professionals and organizations run their work and see patient records only with consent.",
  ],
}

export const aboutPrinciples: readonly FeatureItem[] = [
  {
    icon: "lock",
    title: "Privacy",
    description: "Health data is private by default and never sold.",
  },
  {
    icon: "key",
    title: "Consent",
    description: "Patients decide who can see their records, and for how long.",
  },
  {
    icon: "shield-check",
    title: "Verified providers",
    description:
      "Professionals and organizations are verified before they are listed.",
  },
  {
    icon: "history",
    title: "Accountability",
    description: "Every access to a record is recorded and can be reviewed.",
  },
]

export const aboutApps: readonly LinkCard[] = [
  {
    icon: "globe",
    title: "Web",
    description: "This public site, for finding care.",
    href: routes.home,
    linkLabel: "Search the directory",
  },
  {
    icon: "user",
    title: "Account",
    description: "Your sign-in, profile and security.",
    href: siteConfig.accountUrl,
    linkLabel: "Open Account",
  },
  {
    icon: "health",
    title: "Portal",
    description: "Records, bookings and consent for patients.",
    href: siteConfig.portalUrl,
    linkLabel: "Open Portal",
  },
  {
    icon: "stethoscope",
    title: "Provider",
    description: "The workspace for professionals and organizations.",
    href: siteConfig.providerUrl,
    linkLabel: "Open Provider",
  },
]
