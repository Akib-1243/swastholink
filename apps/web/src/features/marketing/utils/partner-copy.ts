import type { FeatureItem, Step } from "../types/content"

export const partnerTypes: readonly FeatureItem[] = [
  {
    icon: "hospital",
    title: "Hospitals",
    description: "Inpatient and outpatient care across departments.",
  },
  {
    icon: "building",
    title: "Clinics",
    description: "Chambers, polyclinics and specialist practices.",
  },
  {
    icon: "flask",
    title: "Diagnostic centers",
    description: "Laboratories and imaging centers.",
  },
  {
    icon: "pill",
    title: "Pharmacies",
    description: "Retail and hospital pharmacies.",
  },
  {
    icon: "plug",
    title: "Technology partners",
    description: "Systems that exchange records with SwasthoLink.",
  },
]

export const partnerBenefits: readonly FeatureItem[] = [
  {
    icon: "search",
    title: "Be found",
    description:
      "Patients find your organization, services and packages in the public directory.",
  },
  {
    icon: "users",
    title: "One workspace",
    description:
      "Your team works with patients, bookings and records in one place.",
  },
  {
    icon: "shield-check",
    title: "Consent built in",
    description:
      "Access to patient records follows the patient's consent, with an audit trail.",
  },
]

export const partnerSteps: readonly Step[] = [
  {
    title: "Send us a message",
    description: 'Use the contact form with the topic "Partnership".',
  },
  {
    title: "Talk with our team",
    description: "We explain the onboarding steps and what verification needs.",
  },
  {
    title: "Register and verify",
    description: "Register your organization and facilities in SwasthoLink.",
  },
  {
    title: "Go live",
    description: "Invite your team and publish your services.",
  },
]
