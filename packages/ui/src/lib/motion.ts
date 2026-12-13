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
  useReducedMotion,
  useScroll,
  useSpring,
  useTransform,
} from "motion/react"
export type { HTMLMotionProps, Transition, Variants }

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
  ease: {
    duration: 0.17,
    ease: [0.2, 0, 0, 1],
  },
} as const satisfies Record<string, Transition>

export function MotionProvider({ children }: { children: ReactNode }) {
  return createElement(MotionConfig, { reducedMotion: "user" }, children)
}
