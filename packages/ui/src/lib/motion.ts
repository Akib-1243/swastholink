"use client"

import { createElement, type ReactNode } from "react"
import {
  MotionConfig,
  type HTMLMotionProps,
  type Transition,
  type Variants,
} from "motion/react"

export {
  AnimatePresence,
  MotionConfig,
  motion,
  useAnimationControls,
  useInView,
  useReducedMotion,
  useScroll,
  useSpring,
  useTransform,
} from "motion/react"
export type { HTMLMotionProps, Transition, Variants }

/**
 * Motion tokens. Durations mirror the CSS custom properties in globals.css:
 * fast 110ms (feedback), standard 170ms (enter / in-place), panel 240ms
 * (menus, sheets, dialogs). Exits are shorter than entrances.
 */
export const motionDurations = {
  fast: 110,
  standard: 170,
  panel: 240,
  stagger: 40,
  exit: 110,
} as const

export const motionTransitions = {
  feedback: { duration: 0.11, ease: [0.2, 0, 0, 1] },
  enter: { duration: 0.17, ease: [0, 0, 0.2, 1] },
  exit: { duration: 0.11, ease: [0.4, 0, 1, 1] },
  panel: { duration: 0.24, ease: [0.2, 0, 0, 1] },
  spring: {
    type: "spring",
    stiffness: 380,
    // Approximately critical damping for this stiffness and mass.
    damping: 37,
    mass: 0.9,
  },
  /** Slightly bouncy spring for small confirms: checks, thumbs, indicators. */
  springy: {
    type: "spring",
    stiffness: 520,
    damping: 26,
    mass: 0.8,
  },
  ease: {
    duration: 0.17,
    ease: [0.2, 0, 0, 1],
  },
} as const satisfies Record<string, Transition>

/**
 * Shared variants. `item` is the default list entrance (fade + 8px rise);
 * `itemReduced` keeps the opacity fade and drops the movement so
 * `prefers-reduced-motion` users still see the state change.
 */
export const motionVariants = {
  fade: {
    hidden: { opacity: 0 },
    visible: {
      opacity: 1,
      transition: { duration: 0.17, ease: [0, 0, 0.2, 1] },
    },
  },
  fadeUp: {
    hidden: { opacity: 0, y: 8 },
    visible: {
      opacity: 1,
      y: 0,
      transition: { duration: 0.17, ease: [0, 0, 0.2, 1] },
    },
  },
  pop: {
    hidden: { opacity: 0, scale: 0.96 },
    visible: {
      opacity: 1,
      scale: 1,
      transition: { duration: 0.17, ease: [0, 0, 0.2, 1] },
    },
  },
  item: {
    hidden: { opacity: 0, y: 8 },
    visible: {
      opacity: 1,
      y: 0,
      transition: { duration: 0.17, ease: [0, 0, 0.2, 1] },
    },
  },
  itemReduced: {
    hidden: { opacity: 0 },
    visible: { opacity: 1, transition: { duration: 0.11 } },
  },
} as const satisfies Record<string, Variants>

/** Parent variants that stagger their children by 40ms by default. */
export function staggerContainer(
  stagger: number = 0.04,
  delayChildren = 0
): Variants {
  return {
    hidden: {},
    visible: { transition: { staggerChildren: stagger, delayChildren } },
  }
}

export function MotionProvider({ children }: { children: ReactNode }) {
  return createElement(MotionConfig, { reducedMotion: "user" }, children)
}
