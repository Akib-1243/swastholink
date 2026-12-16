"use client"

import type { ReactNode } from "react"
import { RecordPanel } from "@/components/shared"
import { useUser } from "../hooks/use-user"
import { canManageUser } from "../utils/can-manage-user"
import { PossibleDuplicatesCard } from "./possible-duplicates-card"
import { UserRoles } from "./user-roles"
import { UserStatusButton } from "./user-status-button"
import { UserSummaryCard } from "./user-summary-card"

export function UserDetails({
  userId,
  actorId,
  canManageRoles,
  children,
}: {
  readonly userId: string
  readonly actorId: string
  readonly canManageRoles: boolean
  /** Further sections, shown only once the account has loaded. */
  readonly children?: ReactNode
}) {
  const { record, changeStatus, closeDuplicate } = useUser(userId)

  return (
    <RecordPanel record={record}>
      {(user) => (
        <>
          <UserSummaryCard
            user={user}
            action={
              canManageUser(user, actorId) ? (
                <UserStatusButton
                  user={user}
                  disabled={record.busy}
                  onConfirm={(action) => changeStatus(user, action)}
                />
              ) : null
            }
          />
          {canManageRoles ? <UserRoles user={user} actorId={actorId} /> : null}
          {user.possibleDuplicates.length > 0 ? (
            <PossibleDuplicatesCard
              user={user}
              actorId={actorId}
              disabled={record.busy}
              onClose={closeDuplicate}
            />
          ) : null}
          {children}
        </>
      )}
    </RecordPanel>
  )
}
