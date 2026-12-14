import Link from "next/link"
import { notFound } from "next/navigation"
import { routes } from "@/config/routes"
import { listConsultations } from "@/features/consultations/api/list-consultations"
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
  const { page: rawPage } = await searchParams
  const page =
    rawPage === undefined
      ? 1
      : typeof rawPage === "string" && /^\d+$/.test(rawPage)
        ? Number(rawPage)
        : NaN
  if (!Number.isSafeInteger(page) || page < 1 || page > 100000) notFound()
  const result = await listConsultations(page).catch(() => null)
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
      {result === null ? (
        <p role="alert" className="rounded-lg border p-4">
          Consultations could not be loaded. Access may be restricted or the
          service may be unavailable.{" "}
          <Link className="underline" href={routes.consultations.index}>
            Try again
          </Link>
          .
        </p>
      ) : (
        <>
          {result.data.length === 0 ? (
            <p className="rounded-lg border p-4">
              No consultations found on this page.
            </p>
          ) : (
            <ul className="space-y-3">
              {result.data.map((item) => (
                <li
                  key={item.id}
                  className="rounded-lg border bg-card p-4 text-card-foreground"
                >
                  <p className="font-medium">{item.modality}</p>
                  <p className="text-sm text-muted-foreground">
                    Status: {item.status}
                  </p>
                  <Link
                    className="mt-2 inline-block underline"
                    href={routes.consultations.detail(item.id)}
                  >
                    View consultation details
                  </Link>
                </li>
              ))}
            </ul>
          )}
          <nav
            aria-label="Consultation pages"
            className="flex items-center gap-4 text-sm"
          >
            {page > 1 && (
              <Link
                className="underline"
                href={`${routes.consultations.index}?page=${page - 1}`}
              >
                Previous
              </Link>
            )}
            <span>Page {page}</span>
            {result.hasNext && page < 100000 && (
              <Link
                className="underline"
                href={`${routes.consultations.index}?page=${page + 1}`}
              >
                Next
              </Link>
            )}
          </nav>
        </>
      )}
    </section>
  )
}
