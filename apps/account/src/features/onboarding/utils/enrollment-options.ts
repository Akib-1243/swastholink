import type { SelectOption } from "@/components/shared"
import { routes } from "@/lib/routes"
import type {
  AdministrativeGender,
  OrganizationType,
  ProfessionCode,
} from "../types/enrollment"

export const genderOptions: readonly SelectOption<AdministrativeGender>[] = [
  { value: "female", label: "Female" },
  { value: "male", label: "Male" },
  { value: "other", label: "Other" },
  { value: "unknown", label: "Prefer not to say" },
]

export const professionOptions: readonly SelectOption<ProfessionCode>[] = [
  { value: "physician", label: "Physician" },
  { value: "nurse", label: "Nurse" },
  { value: "pharmacist", label: "Pharmacist" },
  { value: "dentist", label: "Dentist" },
  { value: "lab_specialist", label: "Lab Specialist" },
  { value: "allied_health", label: "Allied Health" },
]

export const organizationTypeOptions: readonly SelectOption<OrganizationType>[] =
  [
    { value: "hospital", label: "Hospital" },
    { value: "clinic", label: "Clinic" },
    { value: "diagnostic_center", label: "Diagnostic center" },
    { value: "pharmacy", label: "Pharmacy" },
    { value: "telehealth", label: "Telehealth" },
  ]

export const accountTypes = [
  {
    title: "Patient",
    badge: "Personal health",
    description:
      "Maintain personal health records, appointments, prescriptions, and consent-based sharing.",
    href: routes.onboarding.patient,
    cta: "Enroll as patient",
  },
  {
    title: "Healthcare Professional",
    badge: "Clinical practice",
    description:
      "Set up your clinical profile, submit credentials for verification, and manage your practice workspace.",
    href: routes.onboarding.professional,
    cta: "Enroll as professional",
  },
  {
    title: "Healthcare Organization",
    badge: "Hospital / clinic",
    description:
      "Register a hospital, clinic, diagnostic center, or pharmacy and manage organization workspaces.",
    href: routes.onboarding.organization,
    cta: "Register organization",
  },
] as const

export type AccountType = (typeof accountTypes)[number]
