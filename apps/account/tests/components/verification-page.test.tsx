import { cleanup, fireEvent, screen, waitFor } from "@testing-library/react"
import { afterEach, beforeEach, expect, it, vi } from "vitest"
import VerificationPage from "@/app/(account)/verification/page"
import { render } from "../render"

const api = vi.hoisted(() => ({ list: vi.fn(), submit: vi.fn() }))
vi.mock("@/lib/api/client", () => ({
  apiClient: { platform: { verification: api } },
}))

const rejected = {
  id: "old",
  subjectType: "professional",
  subjectId: "7",
  subjectName: "Dr. Synthetic",
  credential: {
    issuer: "BMDC",
    credentialType: "medical_license",
    identifier: "SYNTH-1",
  },
  status: "rejected",
  reasonCode: "invalid_document",
}

beforeEach(() => {
  vi.resetAllMocks()
  api.submit.mockResolvedValue({})
})
afterEach(cleanup)

it("resubmits a corrected credential and reloads", async () => {
  api.list.mockResolvedValue({ data: [rejected] })
  render(<VerificationPage />)
  await screen.findByText(/Invalid document/)
  fireEvent.change(screen.getByLabelText("Synthetic credential identifier"), {
    target: { value: "SYNTH-2" },
  })
  fireEvent.click(screen.getByText("Submit for review again"))
  await waitFor(() =>
    expect(api.submit).toHaveBeenCalledWith("professional", "7", {
      issuer: "BMDC",
      credentialType: "medical_license",
      identifier: "SYNTH-2",
    })
  )
  await waitFor(() => expect(api.list).toHaveBeenCalledTimes(2))
})

it("does not store an unchanged credential again", async () => {
  api.list.mockResolvedValue({ data: [rejected] })
  render(<VerificationPage />)
  fireEvent.click(await screen.findByText("Submit for review again"))
  await waitFor(() =>
    expect(api.submit).toHaveBeenCalledWith("professional", "7", undefined)
  )
})

it("offers no resubmission once a newer request exists", async () => {
  api.list.mockResolvedValue({
    data: [{ ...rejected, id: "new", status: "submitted" }, rejected],
  })
  render(<VerificationPage />)
  await screen.findByText(/Invalid document/)
  expect(screen.queryByText("Submit again")).toBeNull()
})
