import type { Metadata } from "next"
import { Suspense } from "react"
import { MfaChallengeForm } from "@/features/authentication"

export const metadata: Metadata = { title: "Two-step sign-in" }

export default function MfaPage() {
  return (
    <Suspense fallback={null}>
      <MfaChallengeForm />
    </Suspense>
  )
}
