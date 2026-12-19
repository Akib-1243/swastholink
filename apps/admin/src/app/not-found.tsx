import { ButtonLink } from "@swastholink/ui/components/button"
import { EmptyState } from "@swastholink/ui/components/empty-state"

export default function NotFound() {
  return (
    <main className="mx-auto flex min-h-svh w-full max-w-xl items-center justify-center p-6">
      <EmptyState
        icon="file-text"
        className="w-full rounded-3xl bg-card shadow-sm shadow-foreground/5"
        title="Page not found"
        description="The requested page could not be found."
        action={
          <ButtonLink href="/dashboard" className="rounded-full">
            Back to dashboard
          </ButtonLink>
        }
      />
    </main>
  )
}
