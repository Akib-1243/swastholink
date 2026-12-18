import type { Step } from "../types/content"

/** Numbered steps in order. */
export function StepList({ steps }: { readonly steps: readonly Step[] }) {
  return (
    <ol className="grid gap-4 md:grid-cols-2 lg:grid-cols-4">
      {steps.map((step, index) => (
        <li key={step.title} className="flex gap-4 rounded-xl bg-card p-4">
          <span className="flex size-8 shrink-0 items-center justify-center rounded-full bg-primary text-sm font-medium text-primary-foreground" aria-hidden="true">
            {index + 1}
          </span>
          <div className="space-y-1">
            <h3 className="font-medium text-foreground">
              <span className="sr-only">Step {index + 1}: </span>
              {step.title}
            </h3>
            <p className="text-sm text-muted-foreground">{step.description}</p>
          </div>
        </li>
      ))}
    </ol>
  )
}
