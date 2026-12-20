import { Badge } from "@swastholink/ui/components/badge"
import { humanize } from "./format"

const tones: Record<
  string,
  "success" | "secondary" | "destructive" | "outline"
> = {
  active: "success",
  available: "success",
  completed: "success",
  confirmed: "success",
  paid: "success",
  published: "success",
  final: "success",
  resolved: "success",
  verified: "success",
  approved: "success",
  pending: "secondary",
  requested: "secondary",
  scheduled: "secondary",
  draft: "secondary",
  issued: "secondary",
  open: "secondary",
  in_progress: "secondary",
  part_paid: "secondary",
  waiting: "secondary",
  cancelled: "destructive",
  declined: "destructive",
  failed: "destructive",
  revoked: "destructive",
  expired: "destructive",
  void: "destructive",
  rejected: "destructive",
  entered_in_error: "destructive",
}

/** A status as a coloured badge; unknown statuses get a neutral outline. */
export function StatusBadge({
  status,
}: {
  readonly status: string | null | undefined
}) {
  if (!status) return null
  return <Badge variant={tones[status] ?? "outline"}>{humanize(status)}</Badge>
}
