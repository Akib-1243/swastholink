import type { Metadata } from "next"
import { AuthenticatorSettings } from "@/features/authentication"

export const metadata: Metadata = { title: "Authenticator app" }

export default function SecurityAuthenticatorPage() {
  return <AuthenticatorSettings />
}
