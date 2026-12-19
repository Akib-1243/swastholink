import * as React from "react"
import { AlertCircle } from "lucide-react"
import { cn } from "../lib/utils"
import { Button } from "./button"

export interface ErrorStateProps {
  readonly title?: string
  readonly description?: string
  readonly onRetry?: () => void
  readonly retryLabel?: string
  readonly className?: string
}

export function ErrorState({
  title = "Something went wrong",
  description = "We could not complete this request. Please try again.",
  onRetry,
  retryLabel = "Try again",
  className,
}: ErrorStateProps) {
  return (
    <div
      role="alert"
      className={cn(
        "flex flex-col items-center justify-center rounded-3xl bg-destructive/10 px-6 py-10 text-center shadow-sm shadow-destructive/10",
        className
      )}
    >
      <div className="mb-3 flex size-10 items-center justify-center rounded-full bg-destructive/10 text-destructive">
        <AlertCircle className="size-5" aria-hidden="true" />
      </div>
      <h2 className="text-base font-semibold text-foreground">{title}</h2>
      <p className="mt-1 max-w-md text-sm text-muted-foreground">
        {description}
      </p>
      {onRetry ? (
        <Button
          type="button"
          variant="outline"
          size="sm"
          onClick={onRetry}
          className="mt-4"
        >
          {retryLabel}
        </Button>
      ) : null}
    </div>
  )
}
