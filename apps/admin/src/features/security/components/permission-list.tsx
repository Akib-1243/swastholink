"use client"

import { Card, CardContent } from "@swastholink/ui/components/card"
import { RecordPanel } from "@/components/shared"
import { useRecord } from "@/hooks/use-record"
import { getPermissions } from "../api/get-permissions"
import { PermissionRow } from "./permission-row"

export function PermissionList() {
  const record = useRecord(getPermissions)

  return (
    <RecordPanel record={record}>
      {({ permissions, roles }) => (
        <Card>
          <CardContent>
            {permissions.length === 0 ? <p>No results.</p> : null}
            <ul className="divide-y">
              {permissions.map((permission) => (
                <PermissionRow
                  key={permission.id}
                  permission={permission}
                  roles={roles.filter((role) =>
                    role.capabilities.includes(permission.code)
                  )}
                />
              ))}
            </ul>
          </CardContent>
        </Card>
      )}
    </RecordPanel>
  )
}
