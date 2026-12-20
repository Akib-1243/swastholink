import type { Metadata } from "next"
import { RecoveryOptions } from "@/features/authentication"

export const metadata: Metadata = { title: "Account recovery" }

export default function SecurityRecoveryPage() {
  return <RecoveryOptions />
}
