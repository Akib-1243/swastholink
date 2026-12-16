import type { Metadata } from "next"
import { AccountTypeSelection } from "@/features/onboarding"

export const metadata: Metadata = { title: "Choose account type" }

export default function OnboardingAccountTypePage() {
  return <AccountTypeSelection />
}
