import { Container } from "@swastholink/ui/components/container"
import { PageHeader } from "@swastholink/ui/components/page-header"
import type { Metadata } from "next"
import Link from "next/link"
import { routes } from "@/config/routes"
import { JoinOptionList } from "@/features/onboarding"

export const metadata: Metadata = { title: "Join SwasthoLink" }

export default function JoinPage() {
  return (
    <Container size="lg" className="space-y-6 py-10">
      <PageHeader
        title="How would you like to join?"
        description="Choose the option that describes you best."
      />
      <JoinOptionList />
      <p className="text-sm text-muted-foreground">
        Already have a workspace?{" "}
        <Link
          href={routes.workspaces}
          className="font-medium text-foreground underline underline-offset-4"
        >
          Go to workspaces
        </Link>
      </p>
    </Container>
  )
}
