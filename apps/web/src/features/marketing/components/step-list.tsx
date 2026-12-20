import { MotionItem, MotionList } from "@swastholink/ui/components/motion-list"
import type { Step } from "../types/content"

/** Numbered steps in order, rising in one after another. */
export function StepList({ steps }: { readonly steps: readonly Step[] }) {
  return (
    <MotionList as="ol" className="grid gap-4 md:grid-cols-2 lg:grid-cols-4">
      {steps.map((step, index) => (
        <MotionItem key={step.title} as="li" className="h-full">
          <div className="flex h-full gap-4 rounded-2xl bg-card p-4 shadow-sm shadow-foreground/5">
            <span
              className="flex size-8 shrink-0 items-center justify-center rounded-full bg-primary text-sm font-medium text-primary-foreground"
              aria-hidden="true"
            >
              {index + 1}
            </span>
            <div className="space-y-1">
              <h3 className="font-medium text-foreground">
                <span className="sr-only">Step {index + 1}: </span>
                {step.title}
              </h3>
              <p className="text-sm text-muted-foreground">
                {step.description}
              </p>
            </div>
          </div>
        </MotionItem>
      ))}
    </MotionList>
  )
}
