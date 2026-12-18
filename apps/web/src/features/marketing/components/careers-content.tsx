import { ButtonLink } from "@swastholink/ui/components/button"
import { EmptyState } from "@swastholink/ui/components/empty-state"
import { routes } from "@/config/routes"
import type { FeatureItem } from "../types/content"
import { FeatureGrid } from "./feature-grid"

const reasons: readonly FeatureItem[] = [
  { icon: "heart", title: "Work that matters", description: "Help people find care and keep their health records safe." },
  { icon: "users", title: "Small team", description: "Your work reaches patients and providers quickly." },
  { icon: "book", title: "Learn as you go", description: "Work across product, engineering, design and healthcare." },
]

/**
 * PLACEHOLDER: no public job-openings API exists yet, so no roles are listed.
 * Roles appear here once published content can be read.
 */
export function CareersContent() {
  return (
    <div className="space-y-10">
      <section aria-labelledby="careers-why" className="space-y-4">
        <h2 id="careers-why" className="text-xl font-medium text-foreground">
          Why work at SwasthoLink
        </h2>
        <FeatureGrid items={reasons} columns={3} />
      </section>
      <section aria-labelledby="careers-roles" className="space-y-4">
        <h2 id="careers-roles" className="text-xl font-medium text-foreground">
          Open roles
        </h2>
        <EmptyState
          icon="inbox"
          title="No open roles right now"
          description="We are not hiring for any role at the moment. You can still send us your details."
          action={<ButtonLink href={`${routes.public.contact}?topic=career`}>Get in touch</ButtonLink>}
        />
      </section>
    </div>
  )
}
