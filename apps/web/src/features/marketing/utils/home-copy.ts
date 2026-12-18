import { routes } from "@/config/routes"
import { siteConfig } from "@/config/site"
import type { FeatureItem, LinkCard } from "../types/content"

export const homeHero = {
  title: "Find care you can trust, and keep your health records in your hands",
  subtitle:
    "SwasthoLink connects patients with verified professionals and healthcare organizations, and keeps every record behind your consent.",
}

export const trustPrinciples: readonly FeatureItem[] = [
  { icon: "shield-check", title: "Verified providers", description: "Professionals and organizations are checked before they are listed." },
  { icon: "folder", title: "Records you own", description: "Your health records belong to you and follow you between providers." },
  { icon: "key", title: "Consent first", description: "A provider sees your records only when you allow it, and you can take that back." },
  { icon: "lock", title: "Private by default", description: "Nothing about your health is public. Every access is recorded." },
]

export const directoryCategories: readonly LinkCard[] = [
  { icon: "stethoscope", title: "Professionals", description: "Doctors, nurses, pharmacists and more.", href: routes.discovery.professionals, linkLabel: "Browse professionals" },
  { icon: "hospital", title: "Organizations", description: "Hospitals, clinics, labs and pharmacies.", href: routes.discovery.organizations, linkLabel: "Browse organizations" },
  { icon: "heart", title: "Specialties", description: "Find care by medical specialty.", href: routes.discovery.specialties, linkLabel: "Browse specialties" },
  { icon: "clipboard-check", title: "Services", description: "Consultations, procedures and care services.", href: routes.discovery.services, linkLabel: "Browse services" },
  { icon: "test-tube", title: "Tests", description: "Laboratory and diagnostic tests.", href: routes.discovery.tests, linkLabel: "Browse tests" },
  { icon: "package", title: "Packages", description: "Bundles of services and tests at one price.", href: routes.discovery.packages, linkLabel: "Browse packages" },
]

export const patientCapabilities: readonly FeatureItem[] = [
  { icon: "file-text", title: "Health records", description: "See your history, results and documents in one place." },
  { icon: "calendar", title: "Appointments", description: "Book and manage visits with the providers you choose." },
  { icon: "pill", title: "Prescriptions", description: "Keep track of medicines your providers prescribe." },
  { icon: "users", title: "Family health", description: "Help look after family members with their permission." },
]

export const audienceGateways: readonly LinkCard[] = [
  {
    icon: "user",
    title: "Patients and families",
    description: "Create an account, then use the patient portal for your records, bookings and consent.",
    href: siteConfig.portalUrl,
    linkLabel: "Open the patient portal",
  },
  {
    icon: "stethoscope",
    title: "Professionals and providers",
    description: "Run your practice, see patients who gave consent, and keep clinical notes in one workspace.",
    href: siteConfig.providerUrl,
    linkLabel: "Open the provider workspace",
  },
  {
    icon: "building",
    title: "Organizations",
    description: "Bring your hospital, clinic, lab or pharmacy onto the network.",
    href: routes.public.partners,
    linkLabel: "Become a partner",
  },
]

export const interoperability = {
  title: "Records that move with consent",
  description:
    "SwasthoLink is built to exchange records between connected providers using common health data standards. A record moves only when the patient allows it, and every exchange is logged.",
}
