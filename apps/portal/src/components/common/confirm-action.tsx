"use client"

import {
  AlertDialog,
  AlertDialogAction,
  AlertDialogCancel,
  AlertDialogContent,
  AlertDialogDescription,
  AlertDialogFooter,
  AlertDialogHeader,
  AlertDialogTitle,
  AlertDialogTrigger,
} from "@swastholink/ui/components/alert-dialog"
import { Button } from "@swastholink/ui/components/button"
import { useState } from "react"

/** A button that asks before it does something that cannot be taken back. */
export function ConfirmAction({
  label,
  title,
  description,
  confirmLabel = label,
  variant = "outline",
  pending,
  onConfirm,
}: {
  readonly label: string
  readonly title: string
  readonly description: string
  readonly confirmLabel?: string
  readonly variant?: "default" | "outline" | "destructive"
  readonly pending: boolean
  readonly onConfirm: (done: () => void) => void
}) {
  const [open, setOpen] = useState(false)
  return (
    <AlertDialog open={open} onOpenChange={setOpen}>
      <AlertDialogTrigger
        render={<Button variant={variant} className="min-h-11 sm:min-h-9" />}
      >
        {label}
      </AlertDialogTrigger>
      <AlertDialogContent>
        <AlertDialogHeader>
          <AlertDialogTitle>{title}</AlertDialogTitle>
          <AlertDialogDescription>{description}</AlertDialogDescription>
        </AlertDialogHeader>
        <AlertDialogFooter>
          <AlertDialogCancel>Cancel</AlertDialogCancel>
          <AlertDialogAction
            disabled={pending}
            onClick={() => onConfirm(() => setOpen(false))}
          >
            {confirmLabel}
          </AlertDialogAction>
        </AlertDialogFooter>
      </AlertDialogContent>
    </AlertDialog>
  )
}
