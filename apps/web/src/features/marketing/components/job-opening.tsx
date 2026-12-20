import { notFound } from "next/navigation"
import { PageIntro } from "@/components/common/page-intro"
import { routes } from "@/config/routes"
import { getJobOpening } from "../api/get-published-content"
import { formatDate, textToBlocks } from "../utils/text-blocks"
import { CtaBand } from "./cta-band"
import { RichText } from "./rich-text"

/** One open role. Closed roles and roles past their date are not found. */
export async function JobOpening({ slug }: { readonly slug: string }) {
  const role = await getJobOpening(slug)
  if (!role) notFound()
  return (
    <article className="space-y-8">
      <PageIntro
        title={role.title}
        description={`${role.location} · ${role.closesOn ? `Apply by ${formatDate(role.closesOn)}` : "Open until filled"}`}
        breadcrumb={[
          { label: "Careers", href: routes.public.careers },
          { label: role.title },
        ]}
      />
      <RichText blocks={textToBlocks(role.body)} />
      <CtaBand
        title="Interested?"
        description="Send us a short note about yourself and this role. We reply by email."
        primary={{
          label: "Apply",
          href: `${routes.public.contact}?topic=career`,
        }}
        secondary={{ label: "All roles", href: routes.public.careers }}
      />
    </article>
  )
}

export async function jobOpeningTitle(slug: string) {
  const role = await getJobOpening(slug).catch(() => null)
  return role
    ? { title: role.title, description: `${role.title}, ${role.location}` }
    : null
}
