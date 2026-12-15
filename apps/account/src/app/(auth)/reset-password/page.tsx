import { Suspense } from "react"
import { ResetPasswordForm } from "@/features/authentication"

export default function ResetPasswordPage() {
  return (
    <Suspense fallback={null}>
      <ResetPasswordForm />
    </Suspense>
  )
}
