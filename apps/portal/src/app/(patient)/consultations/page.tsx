import { notFound } from "next/navigation"
import { routes } from "@/config/routes"
import { ConsultationList, parsePageNumber } from "@/features/consultations"
import { requireAuth } from "@/lib/auth/require-auth"

export const dynamic = "force-dynamic"

export default async function ConsultationsPage({
  searchParams,
}: {
  searchParams: Promise<{ page?: string | string[] }>
}) {
  const session = await requireAuth(routes.consultations.index)
  if (
    !session.identity.participations.some(
      (p) => p.type === "patient" && p.verified
    )
  )
    notFound()
  const page = parsePageNumber((await searchParams).page)
  if (page === null) notFound()
  return (
    <section
      className="mx-auto w-full max-w-5xl space-y-6 p-4 md:p-8"
      aria-labelledby="consultations-title"
    >
      <header className="space-y-2">
        <h1
          id="consultations-title"
          className="text-2xl font-semibold tracking-tight"
        >
          Consultations
        </h1>
        <p className="text-sm text-muted-foreground">
          Your authorized consultation history.
        </p>
      </header>
      <ConsultationList page={page} />
    </section>
  )
}
