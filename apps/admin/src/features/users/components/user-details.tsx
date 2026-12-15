"use client"

import { useCallback, type ReactNode } from "react"
import { RecordPanel } from "@/components/shared"
import { useRecord } from "@/hooks/use-record"
import { changeAccountStatus } from "../api/change-account-status"
import { closeDuplicate } from "../api/close-duplicate"
import { getUser } from "../api/get-user"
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
  const load = useCallback(() => getUser(userId), [userId])
  const record = useRecord(load)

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
                  onConfirm={(action) =>
                    record.update(
                      () => changeAccountStatus(user, action),
                      "Account updated."
                    )
                  }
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
              onClose={(duplicateId) =>
                record.update(
                  () => closeDuplicate(user.id, duplicateId),
                  "Duplicate account closed."
                )
              }
            />
          ) : null}
          {children}
        </>
      )}
    </RecordPanel>
  )
}
