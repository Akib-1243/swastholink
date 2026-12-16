import { cleanup, render, screen } from "@testing-library/react"
import { afterEach, beforeEach, expect, it, vi } from "vitest"
import { PatientProfile } from "@/features/patient-profile"

const api = vi.hoisted(() => ({ participations: vi.fn(), getById: vi.fn() }))
vi.mock("server-only", () => ({}))
vi.mock("@/lib/api/server", () => ({
  createServerApiClient: async () => ({
    platform: { identity: { participations: api.participations } },
    healthcareNetwork: { patients: { getById: api.getById } },
  }),
}))

const patient = {
  id: "patient",
  displayName: "Pat Patient",
  birthDate: "1990-05-01",
  administrativeGender: "female",
  access: "self",
  version: 1,
}

beforeEach(() => {
  api.participations
    .mockReset()
    .mockResolvedValue([{ id: "patient", kind: "patient", status: "active" }])
  api.getById.mockReset().mockResolvedValue(patient)
})
afterEach(cleanup)

const show = async () => render(await PatientProfile())
const detail = (label: string) =>
  screen.getByText(label).nextElementSibling?.textContent

it("shows the patient's own details", async () => {
  await show()
  expect(api.getById).toHaveBeenCalledWith("patient")
  expect(detail("Name")).toBe("Pat Patient")
  expect(detail("Date of birth")).toBe("1 May 1990")
  expect(detail("Gender")).toBe("Female")
})

it("names missing details instead of leaving them blank", async () => {
  api.getById.mockResolvedValue({
    ...patient,
    birthDate: null,
    administrativeGender: null,
  })
  await show()
  expect(detail("Date of birth")).toBe("Not provided")
  expect(detail("Gender")).toBe("Not provided")
})

it("offers another try when the profile cannot be loaded", async () => {
  api.getById.mockRejectedValue(new Error("offline"))
  await show()
  expect(screen.getByRole("alert").textContent).toContain(
    "Your profile could not be loaded"
  )
  expect(
    screen.getByRole("link", { name: "Try again" }).getAttribute("href")
  ).toBe("/settings/profile")
  expect(screen.queryByText("Pat Patient")).toBeNull()
})

it("does not ask for a profile when the account has none", async () => {
  api.participations.mockResolvedValue([])
  await show()
  expect(screen.getByRole("alert")).toBeTruthy()
  expect(api.getById).not.toHaveBeenCalled()
})
