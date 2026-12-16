import { Button } from "@swastholink/ui/components/button"
import { PageHeader } from "@swastholink/ui/components/page-header"
import type { Metadata } from "next"
import { GuidanceCard } from "@/components/shared/guidance-card"
import { CredentialList } from "@/features/credentials"

export const metadata: Metadata = { title: "Credentials" }

export default function CredentialsPage() {
  return (
    <>
      <PageHeader
        title="Credentials"
        description="Licenses, certifications and accreditations."
        actions={<Button disabled>Upload document</Button>}
      />
      <CredentialList />
      <GuidanceCard
        title="About verification"
        points={[
          {
            title: "Authorized documents",
            description: "Add only documents you are allowed to share.",
          },
          {
            title: "Status",
            description:
              "The verification status comes from a trusted service, not from this form.",
          },
        ]}
      />
    </>
  )
}
