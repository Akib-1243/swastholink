"use client"
import { Button } from "@swastholink/ui/components/button"
export default function ErrorPage({ reset }: { reset: () => void }) {
  return (
    <main className="mx-auto w-full max-w-xl p-6">
      <section
        role="alert"
        className="space-y-4 rounded-3xl bg-card p-6 shadow-sm shadow-foreground/5"
      >
        <h1 className="text-xl font-semibold tracking-tight">
          Unable to load page
        </h1>
        <p className="text-muted-foreground">
          Something went wrong while loading this page.
        </p>
        <Button className="rounded-full" onClick={reset}>
          Retry
        </Button>
      </section>
    </main>
  )
}
