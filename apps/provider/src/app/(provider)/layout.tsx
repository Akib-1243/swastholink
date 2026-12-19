import type { ReactNode } from "react"
import { requireAuth } from "@/lib/auth/require-auth"
import { getReturnPath } from "@/lib/auth/return-path"
import { routes } from "@/lib/routes"

export const dynamic = "force-dynamic"

/** Every entry and workspace page needs a signed-in identity; Laravel still decides each request. */
export default async function Layout({ children }: { children: ReactNode }) {
  await requireAuth(await getReturnPath(routes.workspaces))
  return children
}
