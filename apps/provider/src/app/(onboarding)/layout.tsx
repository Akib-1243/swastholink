import type { ReactNode } from "react"
import { ProviderEntryShell } from "@/components/layout/provider-entry-shell"
import { requireAuth } from "@/lib/auth/require-auth"
import { getReturnPath } from "@/lib/auth/return-path"
import { routes } from "@/lib/routes"

export const dynamic = "force-dynamic"

export default async function Layout({ children }: { children: ReactNode }) {
  await requireAuth(await getReturnPath(routes.join))
  return <ProviderEntryShell>{children}</ProviderEntryShell>
}
