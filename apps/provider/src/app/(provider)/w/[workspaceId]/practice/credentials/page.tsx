import { PageHeader } from "@swastholink/ui/components/page-header"
import type { Metadata } from "next"
import { GuidanceCard } from "@/components/shared/guidance-card"
import { CredentialList } from "@/features/credentials"
import {
  CredentialExpiry,
  VerificationHistory,
  VerificationStatus,
} from "@/features/credentials"

export const metadata: Metadata = { title: "Credentials" }

export default function CredentialsPage() {
  return (
    <>
      <PageHeader
        title="Credentials"
        description="Licenses, certifications and accreditations."
      />

      <VerificationStatus />

      <CredentialExpiry />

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
          {
            title: "If a credential is rejected",
            description:
              "The reason is in the notice above. Correct it and submit it again, or replace it when it is a duplicate or an expired one.",
          },
        ]}
      />

      <section className="space-y-3">
        <h2 className="text-sm font-semibold">Verification history</h2>
        <VerificationHistory />
      </section>
    </>
  )
}
