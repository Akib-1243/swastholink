import type { RolePermissionCatalogue } from "@swastholink/contracts"
import { Badge } from "@swastholink/ui/components/badge"

export function PermissionRow({
  permission,
  roles,
}: {
  readonly permission: RolePermissionCatalogue["permissions"][number]
  /** The roles that include this permission. */
  readonly roles: RolePermissionCatalogue["roles"]
}) {
  return (
    <li className="flex flex-wrap items-center justify-between gap-3 py-4 text-sm">
      <div className="min-w-0">
        <strong>{permission.description}</strong>
        <p className="font-mono text-xs break-all text-muted-foreground">
          {permission.code}
        </p>
      </div>
      {roles.length === 0 ? (
        <span className="text-muted-foreground">No role</span>
      ) : (
        <ul className="flex flex-wrap gap-1.5">
          {roles.map((role) => (
            <li key={role.id}>
              <Badge
                variant={role.scope === "platform" ? "secondary" : "outline"}
              >
                {role.name}
              </Badge>
            </li>
          ))}
        </ul>
      )}
    </li>
  )
}
