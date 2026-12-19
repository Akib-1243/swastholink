import type { ReactNode } from "react"
import { AuthFooter } from "@/components/navigation/auth-footer"
import { AuthHeader } from "@/components/navigation/auth-header"

/** Signed-out layout: a soft primary glow behind a centred card. */
export function AuthShell({ children }: { children: ReactNode }) {
  return (
    <div className="relative flex min-h-svh flex-col overflow-hidden">
      <div
        aria-hidden="true"
        className="pointer-events-none absolute -top-40 left-1/2 size-[34rem] -translate-x-1/2 rounded-full bg-primary/10 blur-3xl"
      />
      <div className="relative flex min-h-svh flex-col">
        <AuthHeader />
        <main className="flex flex-1 items-center justify-center px-4 py-8">
          {children}
        </main>
        <AuthFooter />
      </div>
    </div>
  )
}
