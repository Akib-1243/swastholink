import type { Metadata } from "next"
import { SessionSettings } from "@/features/sessions"

export const metadata: Metadata = { title: "Sessions & security" }

export default function SecuritySessionsPage() {
  return <SessionSettings />
}
