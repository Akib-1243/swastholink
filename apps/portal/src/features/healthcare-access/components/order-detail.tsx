import type { ReactNode } from "react"
import {
  Alert,
  AlertDescription,
  AlertTitle,
} from "@swastholink/ui/components/alert"
import { Badge } from "@swastholink/ui/components/badge"
import { buttonVariants } from "@swastholink/ui/components/button"
import {
  Card,
  CardContent,
  CardDescription,
  CardHeader,
  CardTitle,
} from "@swastholink/ui/components/card"
import { icons } from "@swastholink/ui/icons"
import { cn } from "@swastholink/ui/lib/utils"
import Link from "next/link"
import { routes } from "@/config/routes"
import { getOrder } from "../api/get-orders"
import {
  formatOrderAmount,
  formatOrderTime,
  orderStatusBadge,
  orderStatusLabels,
} from "../utils/order-display"

function Fact({
  label,
  children,
}: {
  readonly label: string
  readonly children: ReactNode
}) {
  return (
    <div className="min-w-0 space-y-1 rounded-xl border border-border bg-muted/30 p-4">
      <dt className="text-xs font-medium tracking-wide text-muted-foreground uppercase">
        {label}
      </dt>
      <dd className="font-medium break-words">{children}</dd>
    </div>
  )
}

export async function OrderDetail({ id }: { readonly id: string }) {
  const order = await getOrder(id).catch(() => null)
  const BackIcon = icons["arrow-left"]

  if (order === null) {
    return (
      <Alert variant="destructive">
        <icons.alert aria-hidden="true" />
        <AlertTitle>This order could not be loaded</AlertTitle>
        <AlertDescription className="space-y-3">
          <p>Access may be restricted or the service may be unavailable.</p>
          <Link
            className={cn(
              buttonVariants({ variant: "outline", size: "sm" }),
              "min-h-11 sm:min-h-8"
            )}
            href={routes.orders.index}
          >
            Back to the list
          </Link>
        </AlertDescription>
      </Alert>
    )
  }

  return (
    <div className="space-y-4">
      <Card>
        <CardHeader className="grid grid-cols-[auto_minmax(0,1fr)] items-start gap-4">
          <span className="mt-0.5 flex size-12 shrink-0 items-center justify-center rounded-full bg-primary/10 text-primary">
            <icons.package className="size-6" aria-hidden="true" />
          </span>
          <div className="min-w-0 space-y-2">
            <div className="flex flex-wrap items-center gap-2">
              <CardTitle>
                <h2 className="text-xl font-semibold break-words tabular-nums">
                  {formatOrderAmount(order.totalMinor, order.currency)}
                </h2>
              </CardTitle>
              <Badge variant={orderStatusBadge[order.status]}>
                {orderStatusLabels[order.status]}
              </Badge>
            </div>
            <CardDescription>
              Ordered {formatOrderTime(order.orderedAt)}
            </CardDescription>
          </div>
        </CardHeader>
      </Card>

      <Card>
        <CardHeader>
          <CardTitle>
            <h2 className="text-base font-semibold">
              {order.items.length === 1
                ? "One line"
                : `${order.items.length} lines`}
            </h2>
          </CardTitle>
        </CardHeader>
        <CardContent>
          <ul className="divide-y divide-border rounded-xl border border-border">
            {order.items.map((item) => (
              <li
                key={item.id}
                className="flex flex-wrap items-center justify-between gap-3 px-4 py-3.5 text-sm"
              >
                <span className="break-words">
                  {item.description} × {item.quantity}
                </span>
                <span className="font-medium text-muted-foreground tabular-nums">
                  {formatOrderAmount(item.totalMinor, order.currency)}
                </span>
              </li>
            ))}
          </ul>
        </CardContent>
      </Card>

      <Card>
        <CardContent className="pt-6">
          <dl className="grid gap-3 text-sm sm:grid-cols-2">
            <Fact label="Provider">{order.workspaceId}</Fact>
            <Fact label="Total">
              <span className="font-semibold tabular-nums">
                {formatOrderAmount(order.totalMinor, order.currency)}
              </span>
            </Fact>
          </dl>
        </CardContent>
      </Card>

      <Link
        className={cn(
          buttonVariants({ variant: "ghost", size: "sm" }),
          "min-h-11 sm:min-h-8"
        )}
        href={routes.orders.index}
      >
        <BackIcon aria-hidden="true" />
        Back to the list
      </Link>
    </div>
  )
}
