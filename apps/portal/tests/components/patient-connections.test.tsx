import { cleanup, render, screen } from "@testing-library/react"
import { afterEach, expect, it, vi } from "vitest"
import { PatientConnections } from "@/features/healthcare/components/patient-connections"

const query = vi.hoisted(() => ({ result: undefined as unknown }))
vi.mock("@/features/healthcare/hooks/use-patient-connections", () => ({
  usePatientConnections: () => query.result,
}))

afterEach(() => {
  cleanup()
  query.result = undefined
})

it("shows patient-scoped connection names, statuses, and consent navigation", () => {
  query.result = {
    isPending: false,
    isError: false,
    data: {
      data: [
        {
          id: "connection-synthetic",
          patient: {
            id: "patient-synthetic",
            displayName: "Synthetic patient",
          },
          provider: {
            kind: "professional",
            id: "professional-synthetic",
            name: "Synthetic clinician",
          },
          requestedBy: "patient",
          status: "accepted",
          requestedAt: null,
          respondedAt: null,
          endedAt: null,
        },
      ],
      meta: { page: 1, perPage: 50, total: 1 },
    },
  }

  render(<PatientConnections />)

  expect(screen.getByText("Synthetic clinician")).toBeTruthy()
  expect(screen.getByText("Connected")).toBeTruthy()
  expect(
    screen
      .getByRole("link", { name: "Manage record consent" })
      .getAttribute("href")
  ).toBe("/settings/consent")
})

it("shows an empty state without inventing a connection", () => {
  query.result = {
    isPending: false,
    isError: false,
    data: { data: [], meta: { page: 1, perPage: 50, total: 0 } },
  }

  render(<PatientConnections />)

  expect(screen.getByText("No provider connections")).toBeTruthy()
})
