import type { Metadata } from "next"
import { ProfessionalEnrollmentForm } from "@/features/onboarding"

export const metadata: Metadata = { title: "Professional enrollment" }

export default function OnboardingProfessionalPage() {
  return <ProfessionalEnrollmentForm />
}
