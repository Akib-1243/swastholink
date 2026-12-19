import { describe, expect, it } from "vitest"
import { render, screen } from "@testing-library/react"
import { MotionList, MotionItem } from "../components/motion-list"
import { Chip } from "../components/chip"
import { staggerContainer } from "../lib/motion"

describe("Motion primitives", () => {
  it("renders a MotionList with its items", () => {
    render(
      <MotionList aria-label="Care areas">
        <MotionItem>Cardiology</MotionItem>
        <MotionItem>Dermatology</MotionItem>
      </MotionList>
    )

    expect(screen.getByRole("list", { name: "Care areas" })).toBeTruthy()
    expect(screen.getByText("Cardiology")).toBeTruthy()
    expect(screen.getByText("Dermatology")).toBeTruthy()
    expect(screen.getAllByRole("listitem")).toHaveLength(2)
  })

  it("staggerContainer returns child stagger timing", () => {
    const container = staggerContainer(0.04, 0.1)
    expect(container.visible).toMatchObject({
      transition: { staggerChildren: 0.04, delayChildren: 0.1 },
    })
  })

  it("marks a selected Chip as pressed and shows the check", () => {
    render(<Chip selected>Cardiology</Chip>)

    const chip = screen.getByRole("button", { name: "Cardiology" })
    expect(chip.getAttribute("aria-pressed")).toBe("true")
  })

  it("leaves an unselected Chip unpressed", () => {
    render(<Chip>Dermatology</Chip>)

    const chip = screen.getByRole("button", { name: "Dermatology" })
    expect(chip.getAttribute("aria-pressed")).toBe("false")
  })
})
