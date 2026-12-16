import type { Metadata } from "next"
import { PatientEnrollmentForm } from "@/features/onboarding"

export const metadata: Metadata = { title: "Patient enrollment" }

export default function OnboardingPatientPage() {
  return <PatientEnrollmentForm />
}
