import { describe, expect, it, vi } from "vitest"
import { render, screen } from "@testing-library/react"
import userEvent from "@testing-library/user-event"
import { PasswordInput } from "../components/password-input"
import { ErrorState } from "../components/error-state"
import { PageHeader } from "../components/page-header"
import { StatusBanner } from "../components/status-banner"

describe("Account UI primitives", () => {
  it("toggles password visibility with accessible button state", async () => {
    const user = userEvent.setup()
    render(
      <PasswordInput aria-label="Password" defaultValue="SecretPass1234!" />
    )

    const input = screen.getByLabelText("Password")
    expect(input.getAttribute("type")).toBe("password")

    const toggle = screen.getByRole("button", { name: "Show password" })
    await user.click(toggle)
    expect(input.getAttribute("type")).toBe("text")
    expect(
      screen
        .getByRole("button", { name: "Hide password" })
        .getAttribute("aria-pressed")
    ).toBe("true")
  })

  it("renders ErrorState and invokes retry callback", async () => {
    const user = userEvent.setup()
    const onRetry = vi.fn()
    render(<ErrorState title="Outage" onRetry={onRetry} />)

    expect(screen.getByRole("alert").textContent).toContain("Outage")
    await user.click(screen.getByRole("button", { name: "Try again" }))
    expect(onRetry).toHaveBeenCalledTimes(1)
  })

  it("renders PageHeader and StatusBanner", () => {
    render(
      <>
        <PageHeader title="Security" description="Manage your sessions." />
        <StatusBanner tone="warning" title="Email unverified" />
      </>
    )

    expect(screen.getByRole("heading", { name: "Security" })).toBeTruthy()
    expect(screen.getByRole("status").textContent).toContain("Email unverified")
  })
})
