import { QueryClient, QueryClientProvider } from "@tanstack/react-query"
import { ApiError } from "@swastholink/api-client"
import {
  cleanup,
  fireEvent,
  render,
  screen,
  waitFor,
} from "@testing-library/react"
import { afterEach, beforeEach, expect, it, vi } from "vitest"
import { PatientProfile } from "@/features/patient-profile"

const api = vi.hoisted(() => ({
  participations: vi.fn(),
  getById: vi.fn(),
  update: vi.fn(),
}))
vi.mock("@/lib/api/client", () => ({
  apiClient: {
    healthcareNetwork: {
      patients: {
        update: api.update,
        getPhoto: async () => ({ jpegBase64: null }),
      },
    },
  },
}))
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
  api.update.mockReset()
})
afterEach(cleanup)

const show = async () =>
  render(
    <QueryClientProvider client={new QueryClient()}>
      {await PatientProfile()}
    </QueryClientProvider>
  )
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

it("saves personal details using the current version and shows the returned name", async () => {
  api.update.mockResolvedValue({
    ...patient,
    displayName: "Pat Edited",
    version: 2,
  })
  await show()
  fireEvent.click(screen.getByRole("button", { name: "Edit personal details" }))
  fireEvent.change(screen.getByLabelText("Patient name"), {
    target: { value: " Pat Edited " },
  })
  fireEvent.click(screen.getByRole("button", { name: "Save changes" }))
  expect((await screen.findByText("Patient profile saved.")).textContent).toBe(
    "Patient profile saved."
  )
  expect(api.update).toHaveBeenCalledWith("patient", {
    displayName: "Pat Edited",
    birthDate: "1990-05-01",
    administrativeGender: "female",
    version: 1,
  })
  expect(detail("Name")).toBe("Pat Edited")
})

it("shows a 422 validation response beside the matching field", async () => {
  api.update.mockRejectedValue(
    new ApiError({
      status: 422,
      fieldErrors: { birthDate: ["Choose a date that is not in the future."] },
    })
  )
  await show()
  fireEvent.click(screen.getByRole("button", { name: "Edit personal details" }))
  fireEvent.change(screen.getByLabelText("Date of birth"), {
    target: { value: "2099-01-01" },
  })
  fireEvent.click(screen.getByRole("button", { name: "Save changes" }))

  const field = await screen.findByLabelText("Date of birth")
  expect(field.getAttribute("aria-invalid")).toBe("true")
  expect(
    screen.getByText("Choose a date that is not in the future.")
  ).toBeTruthy()
})

it("keeps the draft and prevents another stale save after a conflict", async () => {
  api.update.mockRejectedValue(new ApiError(409))
  await show()
  fireEvent.click(screen.getByRole("button", { name: "Edit personal details" }))
  fireEvent.change(screen.getByLabelText("Patient name"), {
    target: { value: "Pat Edited" },
  })
  const save = screen.getByRole<HTMLButtonElement>("button", {
    name: "Save changes",
  })
  fireEvent.click(save)
  await waitFor(() => expect(save.disabled).toBe(true))
  expect(screen.getByRole("alert").textContent).toContain("Reload")
  expect(screen.getByLabelText<HTMLInputElement>("Patient name").value).toBe(
    "Pat Edited"
  )
})
