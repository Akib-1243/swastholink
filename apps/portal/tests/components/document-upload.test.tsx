import { cleanup, fireEvent, render, screen } from "@testing-library/react"
import { afterEach, expect, it, vi } from "vitest"
import { DocumentUpload } from "@/features/documents"

const upload = vi.hoisted(() => vi.fn())
vi.mock("@/lib/api/client", () => ({
  apiClient: { sharedServices: { documents: { upload } } },
}))

afterEach(() => {
  cleanup()
  upload.mockReset()
})

function enterFile(file: File) {
  fireEvent.change(screen.getByLabelText("Document title"), {
    target: { value: "Synthetic report" },
  })
  fireEvent.change(screen.getByLabelText("File"), {
    target: { files: [file] },
  })
  fireEvent.submit(
    screen.getByRole("button", { name: "Upload document" }).closest("form")!
  )
}

it("shows the quarantine receipt after uploading", async () => {
  upload.mockResolvedValue({ scan_status: "pending" })
  render(<DocumentUpload />)
  enterFile(new File(["synthetic"], "report.pdf", { type: "application/pdf" }))

  expect(await screen.findByText(/waits for a safety check/)).toBeTruthy()
  expect(upload).toHaveBeenCalledOnce()
})

it("keeps a failed upload available to retry", async () => {
  upload.mockRejectedValue(new Error("offline"))
  render(<DocumentUpload />)
  enterFile(new File(["synthetic"], "report.png", { type: "image/png" }))

  expect((await screen.findByRole("alert")).textContent).toMatch(/Try again/)
  expect(
    (
      screen.getByRole("button", {
        name: "Upload document",
      }) as HTMLButtonElement
    ).disabled
  ).toBe(false)
})

it("rejects an empty file before sending the request", async () => {
  render(<DocumentUpload />)
  enterFile(new File([], "report.pdf", { type: "application/pdf" }))

  expect((await screen.findByRole("alert")).textContent).toMatch(/not empty/)
  expect(upload).not.toHaveBeenCalled()
})
