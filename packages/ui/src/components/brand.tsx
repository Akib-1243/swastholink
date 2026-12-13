import * as React from "react"
import { cn } from "cn"

/**
 * SwasthoLink brand mark — the "Interlock" symbol.
 *
 * The artwork is the official Interlock geometry. It is inlined rather than
 * loaded as an image so the fill follows `currentColor`, which keeps the mark
 * legible against any surface and in both colour schemes.
 */
const MARK_PATH =
  "M30 6H50Q58 6 58 14V42H86Q94 42 94 50V70Q94 94 70 94H50Q42 94 42 86V58H14Q6 58 6 50V30Q6 6 30 6ZM30 22Q22 22 22 30V42H42V22ZM58 58V78H70Q78 78 78 70V58Z"

function BrandMark({
  className,
  title = "SwasthoLink",
  ...props
}: React.ComponentProps<"svg"> & { title?: string }) {
  const labelled = title !== ""

  return (
    <svg
      viewBox="0 0 100 100"
      fill="currentColor"
      role={labelled ? "img" : undefined}
      aria-hidden={labelled ? undefined : true}
      aria-label={labelled ? title : undefined}
      data-slot="brand-mark"
      className={cn("size-6", className)}
      {...props}
    >
      {labelled ? <title>{title}</title> : null}
      <path fillRule="evenodd" d={MARK_PATH} />
    </svg>
  )
}

/**
 * The mark on its own. Use when the wordmark is already present as text.
 */
function BrandIcon({
  className,
  ...props
}: React.ComponentProps<typeof BrandMark>) {
  return <BrandMark className={cn("size-5", className)} {...props} />
}

/**
 * The brand lockup: mark, parent brand name and a product label.
 *
 * Every SwasthoLink surface shows the parent brand first — "SwasthoLink" — and
 * then the product it belongs to ("Account", "Patient Portal", …) as a quieter
 * second line. Keeping that order identical across apps makes the family
 * recognisable at a glance while the product line says which app you are in.
 */
function BrandLockup({
  brand,
  product,
  tagline,
  className,
  textClassName,
  markClassName,
  children,
  ...props
}: React.ComponentProps<"span"> & {
  /** Parent brand name, e.g. "SwasthoLink". */
  brand: string
  /** Product label for the current app, e.g. "Patient Portal". */
  product?: string
  /** Optional third line, used on the public marketing site. */
  tagline?: string
  /** Applied to the text column, so it can be hidden when a sidebar collapses. */
  textClassName?: string
  markClassName?: string
}) {
  return (
    <span
      data-slot="brand-lockup"
      className={cn("flex min-w-0 items-center gap-2.5 lg:gap-3", className)}
      {...props}
    >
      <BrandMark
        title=""
        className={cn("size-8 shrink-0 text-foreground lg:size-9", markClassName)}
      />
      <span
        className={cn(
          "flex min-w-0 flex-col leading-tight",
          textClassName
        )}
      >
        <span className="block truncate text-sm font-bold tracking-tight text-foreground sm:text-base">
          {brand}
        </span>
        {product ? (
          <span className="block truncate text-[11px] font-medium text-muted-foreground">
            {product}
          </span>
        ) : null}
        {tagline ? (
          <span className="hidden text-xs font-normal text-muted-foreground lg:block">
            {tagline}
          </span>
        ) : null}
        {children}
      </span>
    </span>
  )
}

export { BrandMark, BrandIcon, BrandLockup }
