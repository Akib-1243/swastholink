import { cva, type VariantProps } from "class-variance-authority"
import { cn } from "cn"
import { Loader2Icon } from "lucide-react"

const spinnerVariants = cva("shrink-0 motion-safe:animate-spin", {
  variants: {
    size: {
      sm: "size-3.5",
      default: "size-4",
      lg: "size-6",
    },
  },
  defaultVariants: { size: "default" },
})

/**
 * A turning circle for a wait whose shape is unknown or whose space is small:
 * inside a search box, beside a title while data refreshes, or at the end of a
 * list while more loads. For a page or a card use a skeleton instead, and for
 * a button use `Button`'s `loading`.
 *
 * It announces "Loading" by default. Pass `label={null}` when the text next to
 * it already says what is happening.
 */
function Spinner({
  className,
  size,
  label = "Loading",
  ...props
}: Omit<React.ComponentProps<"svg">, "aria-label"> &
  VariantProps<typeof spinnerVariants> & {
    readonly label?: string | null
  }) {
  return (
    <Loader2Icon
      data-slot="spinner"
      {...(label === null
        ? { "aria-hidden": true }
        : { role: "status", "aria-label": label })}
      className={cn(spinnerVariants({ size }), className)}
      {...props}
    />
  )
}

export { Spinner, spinnerVariants }
