import { Container } from "@swastholink/ui/components/container"
import { PageHeader } from "@swastholink/ui/components/page-header"
import type { Metadata } from "next"
import { routes } from "@/config/routes"
import { NewSupportTicketForm } from "@/features/support"
import { requireAuth } from "@/lib/auth/require-auth"

export const metadata: Metadata = { title: "Ask for help" }

export default async function NewSupportTicketPage() {
  await requireAuth(routes.support.new)

  return (
    <Container size="md" padding="none" className="space-y-6">
      <PageHeader
        title="Ask for help"
        description="Tell us what happened and we will reply on your request."
      />
      <NewSupportTicketForm />
    </Container>
  )
}
