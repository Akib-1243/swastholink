import { Suspense } from "react"
import { EmailVerification } from "@/features/authentication"

export default function VerifyEmailPage() {
  return (
    <Suspense fallback={null}>
      <EmailVerification />
    </Suspense>
  )
}
