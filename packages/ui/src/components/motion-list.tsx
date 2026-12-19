"use client"

import type { ComponentProps, ElementType, ReactNode } from "react"
import { cn } from "cn"
import {
  motion,
  motionVariants,
  staggerContainer,
  useReducedMotion,
} from "@swastholink/ui/lib/motion"

const listElements = {
  ul: motion.ul,
  ol: motion.ol,
  div: motion.div,
} as const

const itemElements = {
  li: motion.li,
  div: motion.div,
} as const

type ListTag = keyof typeof listElements
type ItemTag = keyof typeof itemElements

/**
 * A list whose children fade and rise in sequence (40ms apart by default).
 * Movement is dropped and only the opacity fade remains when the user prefers
 * reduced motion. XS: `MotionItem` must be the direct child.
 */
function MotionList({
  as = "ul",
  className,
  children,
  stagger = 0.04,
  delay = 0,
  ...props
}: {
  readonly as?: ListTag
  readonly className?: string
  readonly children?: ReactNode
  /** Seconds between each child's entrance. */
  readonly stagger?: number
  /** Seconds before the first child starts. */
  readonly delay?: number
} & Omit<ComponentProps<"ul">, "children" | "className">) {
  const reduce = useReducedMotion()
  const Component: ElementType = listElements[as]

  return (
    <Component
      data-slot="motion-list"
      className={className}
      initial="hidden"
      animate="visible"
      variants={staggerContainer(reduce ? 0 : stagger, delay)}
      {...props}
    >
      {children}
    </Component>
  )
}

/** One child of `MotionList`. */
function MotionItem({
  as = "li",
  className,
  children,
  ...props
}: {
  readonly as?: ItemTag
  readonly className?: string
  readonly children?: ReactNode
} & Omit<ComponentProps<"li">, "children" | "className">) {
  const reduce = useReducedMotion()
  const Component: ElementType = itemElements[as]

  return (
    <Component
      data-slot="motion-item"
      className={cn("min-w-0", className)}
      variants={reduce ? motionVariants.itemReduced : motionVariants.item}
      {...props}
    >
      {children}
    </Component>
  )
}

export { MotionList, MotionItem }
export type { ListTag, ItemTag }
