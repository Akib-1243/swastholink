import type {
  AccountPerson,
  AccountPersonDetails,
} from "@swastholink/contracts"
import { Button } from "@swastholink/ui/components/button"
import {
  Card,
  CardContent,
  CardDescription,
  CardHeader,
  CardTitle,
} from "@swastholink/ui/components/card"
import { canManageUser } from "../utils/can-manage-user"
import { UserRow } from "./user-row"

export function PossibleDuplicatesCard({
  user,
  actorId,
  disabled,
  onClose,
}: {
  readonly user: AccountPersonDetails
  readonly actorId: string
  readonly disabled: boolean
  readonly onClose: (duplicateId: string) => void
}) {
  // The API keeps only an active, verified account.
  const canKeep = user.status === "active" && user.emailVerified

  function close(duplicate: AccountPerson) {
    if (
      window.confirm(
        `Close ${duplicate.email} and keep ${user.email}? Nothing is copied, and a closed account cannot be restored.`
      )
    )
      onClose(duplicate.id)
  }

  return (
    <Card className="rounded-3xl">
      <CardHeader>
        <CardTitle>
          <h2>Possible duplicates</h2>
        </CardTitle>
        <CardDescription>
          Accounts with the same name. Different people can share a name, so
          check before closing one.
        </CardDescription>
      </CardHeader>
      <CardContent>
        <ul className="divide-y">
          {user.possibleDuplicates.map((duplicate) => (
            <UserRow key={duplicate.id} user={duplicate}>
              {canKeep && canManageUser(duplicate, actorId) ? (
                <Button
                  variant="destructive"
                  disabled={disabled}
                  onClick={() => close(duplicate)}
                >
                  Close duplicate
                </Button>
              ) : null}
            </UserRow>
          ))}
        </ul>
      </CardContent>
    </Card>
  )
}
