"use client"

import { QueryClient, QueryClientProvider } from "@tanstack/react-query"
import {
  AlertDialog,
  AlertDialogAction,
  AlertDialogCancel,
  AlertDialogContent,
  AlertDialogDescription,
  AlertDialogFooter,
  AlertDialogHeader,
  AlertDialogTitle,
  AlertDialogTrigger,
} from "@swastholink/ui/components/alert-dialog"
import { Button } from "@swastholink/ui/components/button"
import { useState } from "react"
import { useRevokeFamilyMember } from "../hooks/use-revoke-family-member"

function RevokeFamilyMemberButtonInner({
  memberId,
}: {
  readonly memberId: string
}) {
  const [open, setOpen] = useState(false)
  const revoke = useRevokeFamilyMember()

  return (
    <div className="space-y-2">
      {revoke.isSuccess ? (
        <p role="status" className="text-sm text-muted-foreground">
          This family member has been withdrawn.
        </p>
      ) : (
        <AlertDialog open={open} onOpenChange={setOpen}>
          <AlertDialogTrigger
            render={
              <Button
                loading={revoke.isPending}
                variant="outline"
                className="min-h-11 sm:min-h-9"
              />
            }
          >
            Withdraw family member
          </AlertDialogTrigger>
          <AlertDialogContent>
            <AlertDialogHeader>
              <AlertDialogTitle>Withdraw this family member?</AlertDialogTitle>
              <AlertDialogDescription>
                They are no longer listed as a family member or emergency
                contact. The history is kept.
              </AlertDialogDescription>
            </AlertDialogHeader>
            <AlertDialogFooter>
              <AlertDialogCancel>Cancel</AlertDialogCancel>
              <AlertDialogAction
                disabled={revoke.isPending}
                className="min-h-11 sm:min-h-9"
                onClick={() =>
                  revoke.mutate(memberId, {
                    onSuccess: () => setOpen(false),
                  })
                }
              >
                {revoke.isPending ? "Withdrawing..." : "Confirm withdrawal"}
              </AlertDialogAction>
            </AlertDialogFooter>
            {revoke.isError && (
              <p role="alert" className="text-destructive">
                This family member could not be withdrawn. Please try again.
              </p>
            )}
          </AlertDialogContent>
        </AlertDialog>
      )}
    </div>
  )
}

export function RevokeFamilyMemberButton({
  memberId,
}: {
  readonly memberId: string
}) {
  const [client] = useState(
    () =>
      new QueryClient({
        defaultOptions: {
          queries: { retry: false, gcTime: 0 },
          mutations: { retry: false, gcTime: 0 },
        },
      })
  )

  return (
    <QueryClientProvider client={client}>
      <RevokeFamilyMemberButtonInner memberId={memberId} />
    </QueryClientProvider>
  )
}
