import { buttonVariants } from "@swastholink/ui/components/button"
import { icons } from "@swastholink/ui/icons"
import Link from "next/link"
import { formatDate, humanize } from "@/components/common/format"
import { LoadError } from "@/components/common/load-error"
import { PagePager } from "@/components/common/page-pager"
import { RecordTable } from "@/components/common/record-table"
import { routes } from "@/config/routes"
import { getSentInvitations } from "../api/get-sent-invitations"

/** Invitations still waiting for an answer, with when each one runs out. */
export async function SentInvitationList({ page }: { readonly page: number }) {
  const outcome = await getSentInvitations(page)
  if (outcome.status === "error") return <LoadError what="Your invitations" />
  return (
    <div className="space-y-4">
      <RecordTable
        label="Invitations waiting for an answer"
        rows={outcome.result.data}
        href={(row) => routes.family.member(row.familyMemberId)}
        columns={[
          {
            header: "Invited",
            cell: (row) => row.familyMemberName ?? "Family member",
          },
          {
            header: "Relationship",
            cell: (row) => humanize(row.relationshipType),
          },
          {
            header: "Sent",
            cell: (row) => formatDate(row.invitationSentAt) ?? "—",
          },
          {
            header: "Answer by",
            cell: (row) => formatDate(row.expiresAt) ?? "—",
          },
        ]}
        empty={{
          icon: "mail",
          title: "No invitations waiting",
          description:
            "Invite a family member to link their account with yours. Accepting shares nothing until you choose to.",
          action: (
            <Link href={routes.family.add} className={buttonVariants()}>
              <icons.plus aria-hidden="true" />
              Add family member
            </Link>
          ),
        }}
      />
      <PagePager
        basePath={routes.family.invitations}
        meta={outcome.result.meta}
      />
    </div>
  )
}
