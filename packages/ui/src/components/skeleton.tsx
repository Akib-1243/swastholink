import { cn } from "cn"

function Skeleton({ className, ...props }: React.ComponentProps<"div">) {
  return (
    <div
      data-slot="skeleton"
      className={cn(
        "rounded-md bg-muted motion-safe:animate-pulse motion-safe:[animation-iteration-count:2]",
        className
      )}
      {...props}
    />
  )
}

export { Skeleton }
