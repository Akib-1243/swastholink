import * as React from "react"
import { cva, type VariantProps } from "class-variance-authority"
import { cn } from "cn"

const containerVariants = cva("mx-auto w-full min-w-0", {
  variants: {
    padding: { none: "px-0", default: "px-4 sm:px-6 lg:px-8" },
    size: {
      sm: "max-w-md",
      md: "max-w-2xl",
      lg: "max-w-4xl",
      xl: "max-w-7xl",
      full: "max-w-none",
    },
  },
  defaultVariants: {
    size: "xl",
    padding: "default",
  },
})

function Container({
  className,
  size = "xl",
  padding = "default",
  ...props
}: React.ComponentProps<"div"> & VariantProps<typeof containerVariants>) {
  return (
    <div
      data-slot="container"
      data-size={size}
      className={cn(containerVariants({ size, padding }), className)}
      {...props}
    />
  )
}

export { Container, containerVariants }
