import Link from "next/link"
import type { WorkspaceMembership } from "@swastholink/contracts"
import { buttonVariants } from "@swastholink/ui/components/button"
import {
  Card,
  CardDescription,
  CardFooter,
  CardHeader,
  CardTitle,
} from "@swastholink/ui/components/card"
import { routes } from "@/config/routes"

export function WorkspaceCard({
  membership: { workspace, capabilities },
}: {
  readonly membership: WorkspaceMembership
}) {
  return (
    <Card className="rounded-3xl transition ui-feedback duration-300 hover:-translate-y-0.5 hover:shadow-lg hover:shadow-primary/10 motion-reduce:transition-none">
      <CardHeader>
        <CardTitle>{workspace.name}</CardTitle>
        <CardDescription>
          {workspace.organizationId ? "Organization" : "Personal practice"}
        </CardDescription>
      </CardHeader>
      <CardFooter>
        {capabilities.includes("provider.enter") ? (
          <Link
            prefetch={false}
            className={buttonVariants({ variant: "outline" })}
            href={routes.workspace(workspace.workspaceId)}
          >
            Open workspace
          </Link>
        ) : (
          <p className="text-sm text-muted-foreground">
            Professional verification is required to enter.
          </p>
        )}
      </CardFooter>
    </Card>
  )
}
