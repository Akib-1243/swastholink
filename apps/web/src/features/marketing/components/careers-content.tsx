import { ButtonLink } from "@swastholink/ui/components/button"
import { EmptyState } from "@swastholink/ui/components/empty-state"
import { ErrorState } from "@swastholink/ui/components/error-state"
import { icons } from "@swastholink/ui/icons"
import Link from "next/link"
import { routes, slugRoute } from "@/config/routes"
import type { FeatureItem } from "../types/content"
import { getJobOpenings } from "../api/get-published-content"
import { formatDate } from "../utils/text-blocks"
import { FeatureGrid } from "./feature-grid"

const reasons: readonly FeatureItem[] = [
  {
    icon: "heart",
    title: "Work that matters",
    description: "Help people find care and keep their health records safe.",
  },
  {
    icon: "users",
    title: "Small team",
    description: "Your work reaches patients and providers quickly.",
  },
  {
    icon: "book",
    title: "Learn as you go",
    description: "Work across product, engineering, design and healthcare.",
  },
]

/** Why join, then the published open roles; closed or past-date roles are never sent. */
export async function CareersContent() {
  const roles = await getJobOpenings().catch(() => null)
  const PinIcon = icons["map-pin"]
  return (
    <div className="space-y-10">
      <section aria-labelledby="careers-roles" className="space-y-4">
        <h2 id="careers-roles" className="text-xl font-medium text-foreground">
          Open roles
        </h2>
        {roles === null ? (
          <ErrorState
            title="Roles could not be loaded"
            description="Try again in a moment."
          />
        ) : roles.data.length === 0 ? (
          <EmptyState
            icon="inbox"
            title="No open roles right now"
            description="We are not hiring for any role at the moment. You can still send us your details."
            action={
              <ButtonLink href={`${routes.public.contact}?topic=career`}>
                Get in touch
              </ButtonLink>
            }
          />
        ) : (
          <ul className="divide-y divide-border overflow-hidden rounded-3xl bg-card shadow-sm shadow-foreground/5">
            {roles.data.map((role) => (
              <li
                key={role.slug}
                className="relative flex flex-col gap-2 p-5 focus-within:bg-muted/40 hover:bg-muted/40 sm:flex-row sm:items-center sm:justify-between"
              >
                <div className="space-y-1">
                  <h3 className="font-medium text-foreground">
                    <Link
                      href={slugRoute.career(role.slug)}
                      className="outline-none after:absolute after:inset-0 hover:underline"
                    >
                      {role.title}
                    </Link>
                  </h3>
                  <p className="flex items-center gap-1.5 text-sm text-muted-foreground">
                    <PinIcon className="size-4" aria-hidden="true" />
                    {role.location}
                  </p>
                </div>
                <p className="text-sm text-muted-foreground">
                  {role.closesOn
                    ? `Apply by ${formatDate(role.closesOn)}`
                    : "Open until filled"}
                </p>
              </li>
            ))}
          </ul>
        )}
      </section>
      <section aria-labelledby="careers-why" className="space-y-4">
        <h2 id="careers-why" className="text-xl font-medium text-foreground">
          Why work at SwasthoLink
        </h2>
        <FeatureGrid items={reasons} columns={3} />
      </section>
    </div>
  )
}
