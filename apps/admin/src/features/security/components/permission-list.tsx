"use client"

import { Card, CardContent } from "@swastholink/ui/components/card"
import { RecordPanel } from "@/components/shared"
import { usePermissions } from "../hooks/use-permissions"
import { PermissionRow } from "./permission-row"

export function PermissionList() {
  const record = usePermissions()

  return (
    <RecordPanel record={record}>
      {({ permissions, roles }) => (
        <Card className="rounded-3xl">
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
