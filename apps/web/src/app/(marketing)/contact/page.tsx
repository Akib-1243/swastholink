import { Container } from "@swastholink/ui/components/container"
import type { Metadata } from "next"
import { PageIntro } from "@/components/common/page-intro"
import { ContactContent } from "@/features/marketing"
import { pageMetadata } from "@/lib/seo/metadata"

export const metadata: Metadata = pageMetadata({
  title: "Contact",
  description:
    "Send a question, a partnership request or press enquiry to the SwasthoLink team.",
  path: "/contact",
})

export default async function ContactPage({
  searchParams,
}: {
  readonly searchParams: Promise<{ topic?: string | string[] }>
}) {
  const { topic } = await searchParams
  return (
    <Container size="xl" className="space-y-8 py-8">
      <PageIntro
        title="Contact us"
        description="Send a question, a partnership request or a press enquiry. We reply by email."
      />
      <ContactContent topic={topic} />
    </Container>
  )
}
