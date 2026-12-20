/**
 * A window of availability is capacity, not an appointment.
 *
 * The Access product's acceptance says: *no guaranteed availability without
 * confirmation*. `OfferingAvailability` serves capacity windows, and a visitor
 * reasonably reads "available" as "booked". This states the difference where the
 * visitor is looking, so the page never implies a slot is held.
 */
export function AvailabilityNote() {
  return (
    <aside className="flex items-start gap-3 rounded-lg border border-border bg-muted/40 p-4 text-sm">
      <span
        aria-hidden="true"
        className="mt-1.5 size-1.5 shrink-0 rounded-full bg-muted-foreground"
      />
      <div className="space-y-1">
        <p className="font-medium">A shown time is capacity, not a booking</p>
        <p className="text-muted-foreground">
          An availability window means the organisation has room to take you. It
          becomes an appointment only when the organisation confirms your
          request. Nothing on this page reserves a slot on its own.
        </p>
      </div>
    </aside>
  )
}
