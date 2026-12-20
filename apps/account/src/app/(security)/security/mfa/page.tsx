import type { Metadata } from "next"
import { MfaSettings } from "@/features/authentication"

export const metadata: Metadata = { title: "Two-step verification" }

export default function SecurityMfaPage() {
  return <MfaSettings />
}
