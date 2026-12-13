import type { ReactNode } from "react"
import { AuthFooter } from "@/components/navigation/auth-footer"
import { AuthHeader } from "@/components/navigation/auth-header"

export function AuthShell({ children }: { children: ReactNode }) {
  return (
    <div className="flex min-h-svh flex-col">
      <AuthHeader />
      <main className="flex flex-1 items-center justify-center px-4 py-8">
        {children}
      </main>
      <AuthFooter />
    </div>
  )
}
