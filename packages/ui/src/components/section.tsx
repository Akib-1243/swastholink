import * as React from "react"
import { cva, type VariantProps } from "class-variance-authority"
import { cn } from "cn"

const sectionVariants = cva("w-full min-w-0", {
  variants: {
    spacing: {
      none: "",
      sm: "py-6 sm:py-8",
      md: "py-10 sm:py-12",
      lg: "py-14 sm:py-20",
    },
    variant: {
      default: "bg-background",
      muted: "bg-muted/40",
      bordered: "border-y border-border bg-background",
    },
  },
  defaultVariants: {
    spacing: "md",
    variant: "default",
  },
})

function Section({
  className,
  spacing = "md",
  variant = "default",
  ...props
}: React.ComponentProps<"section"> & VariantProps<typeof sectionVariants>) {
  return (
    <section
      data-slot="section"
      data-spacing={spacing}
      data-variant={variant}
      className={cn(sectionVariants({ spacing, variant }), className)}
      {...props}
    />
  )
}

export { Section, sectionVariants }
