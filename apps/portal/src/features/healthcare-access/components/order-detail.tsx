import {
  Alert,
  AlertDescription,
  AlertTitle,
} from "@swastholink/ui/components/alert"
import { Badge } from "@swastholink/ui/components/badge"
import { buttonVariants } from "@swastholink/ui/components/button"
import {
  Card,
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

export async function OrderDetail({
  id,
}: {
  readonly id: string
}) {
  const order = await getOrder(id).catch(() => null)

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
      <Card size="sm">
        <CardHeader>
          <div className="flex flex-wrap items-center gap-2">
            <CardTitle>
              <h1 className="break-words">
                {formatOrderAmount(order.totalMinor, order.currency)}
              </h1>
            </CardTitle>
            <Badge variant={orderStatusBadge[order.status]}>
              {orderStatusLabels[order.status]}
            </Badge>
          </div>
          <CardDescription>
            Ordered {formatOrderTime(order.orderedAt)}
          </CardDescription>
        </CardHeader>
      </Card>

      <div className="space-y-3">
        <h2 className="text-sm font-medium">
          {order.items.length === 1 ? "One line" : `${order.items.length} lines`}
        </h2>
        <ul className="space-y-2">
          {order.items.map((item) => (
            <li
              key={item.id}
              className="flex flex-wrap items-center justify-between gap-2 text-sm"
            >
              <span className="break-words">
                {item.description} × {item.quantity}
              </span>
              <span className="text-muted-foreground">
                {formatOrderAmount(item.totalMinor, order.currency)}
              </span>
            </li>
          ))}
        </ul>
      </div>

      <dl className="grid gap-3 text-sm sm:grid-cols-2">
        <div>
          <dt className="text-muted-foreground">Provider</dt>
          <dd className="break-words">{order.workspaceId}</dd>
        </div>
        <div>
          <dt className="text-muted-foreground">Total</dt>
          <dd>{formatOrderAmount(order.totalMinor, order.currency)}</dd>
        </div>
      </dl>

      <Link
        className={cn(
          buttonVariants({ variant: "outline", size: "sm" }),
          "min-h-11 sm:min-h-8"
        )}
        href={routes.orders.index}
      >
        Back to the list
      </Link>
    </div>
  )
}
