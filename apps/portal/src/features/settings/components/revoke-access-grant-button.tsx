"use client"

import { useRouter } from "next/navigation"
import { ConfirmAction } from "@/components/common/confirm-action"
import { QueryScope } from "@/components/common/query-scope"
import { useRevokeAccessGrant } from "../hooks/use-revoke-access-grant"

function RevokeButton({ id }: { readonly id: string }) {
  const router = useRouter()
  const revoke = useRevokeAccessGrant(id)
  if (revoke.isError) {
    return (
      <p role="alert" className="text-sm text-destructive">
        The access could not be withdrawn. It may already have ended.
      </p>
    )
  }
  return (
    <ConfirmAction
      label="Withdraw access"
      title="Withdraw this access?"
      description="The provider can no longer open the records this grant covers. Records they already saw stay in their history."
      variant="destructive"
      pending={revoke.isPending}
      onConfirm={(done) =>
        revoke.mutate(undefined, {
          onSuccess: () => {
            done()
            router.refresh()
          },
        })
      }
    />
  )
}

export function RevokeAccessGrantButton({ id }: { readonly id: string }) {
  return (
    <QueryScope>
      <RevokeButton id={id} />
    </QueryScope>
  )
}
