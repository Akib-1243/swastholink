import { cleanup, fireEvent, render, screen } from "@testing-library/react"
import { afterEach, expect, it, vi } from "vitest"
import { PatientDocumentDetail, PatientDocuments } from "@/features/documents"

const api = vi.hoisted(() => ({
  listOwned: vi.fn(),
  getOwned: vi.fn(),
  archive: vi.fn(),
  latestExtraction: vi.fn(),
  reviewExtraction: vi.fn(),
}))
vi.mock("@/lib/api/client", () => ({
  apiClient: { sharedServices: { documents: api } },
}))

const document = {
  id: "8d969e0c-40bf-4c80-ad77-fd02d60b8c41",
  title: "Synthetic report",
  content_type: "application/pdf",
  created_at: "2026-12-16T00:00:00Z",
  size_bytes: 128,
  status: "active",
  scan_status: "clean",
  version: 2,
}

afterEach(() => {
  cleanup()
  vi.resetAllMocks()
  vi.unstubAllGlobals()
})

it("shows a document and then the empty archived list", async () => {
  api.listOwned
    .mockResolvedValueOnce({ items: [document], page: 1, last_page: 1 })
    .mockResolvedValueOnce({ items: [], page: 1, last_page: 1 })
  render(<PatientDocuments />)

  expect(
    await screen.findByRole("link", { name: "Synthetic report" })
  ).toBeTruthy()
  fireEvent.change(screen.getByLabelText("Status"), {
    target: { value: "archived" },
  })
  fireEvent.click(screen.getByRole("button", { name: "Apply filters" }))
  expect(
    await screen.findByText("No documents match these filters.")
  ).toBeTruthy()
})

it("keeps a document locked while the scan is pending", async () => {
  api.getOwned.mockResolvedValue({ ...document, scan_status: "pending" })
  render(<PatientDocumentDetail id={document.id} />)

  expect(await screen.findByText("Waiting for a safety check")).toBeTruthy()
  expect(screen.queryByRole("link", { name: "Download document" })).toBeNull()
})

it("requires confirmation to archive a document", async () => {
  api.getOwned.mockResolvedValue(document)
  api.archive.mockResolvedValue({ ...document, status: "archived", version: 3 })
  render(<PatientDocumentDetail id={document.id} />)

  expect(
    await screen.findByRole("link", { name: "Download document" })
  ).toBeTruthy()
  fireEvent.click(screen.getByRole("button", { name: "Archive document" }))
  expect(api.archive).not.toHaveBeenCalled()
  fireEvent.click(
    await screen.findByRole("button", { name: "Confirm archive" })
  )
  expect(await screen.findByText("Document archived.")).toBeTruthy()
  expect(api.archive).toHaveBeenCalledWith(document.id, document.version)
})

it("keeps the original download available when extraction is disabled", async () => {
  api.getOwned.mockResolvedValue({ ...document, content_type: "image/png" })
  api.latestExtraction.mockRejectedValue(new Error("disabled"))
  render(<PatientDocumentDetail id={document.id} />)

  expect(
    await screen.findByText(/Text extraction is currently unavailable/)
  ).toBeTruthy()
  expect(screen.getByRole("link", { name: "Download document" })).toBeTruthy()
})

it("saves a human correction without changing the document", async () => {
  const draft = {
    id: "ac0fe9ed-6a4f-4ef9-b31d-465f1a9a0308",
    document_id: document.id,
    suggestion: "Example value: 12.4",
    review_status: "waiting",
    version: 1,
  }
  api.getOwned.mockResolvedValue({ ...document, content_type: "image/png" })
  api.latestExtraction.mockResolvedValue(draft)
  api.reviewExtraction.mockResolvedValue({
    ...draft,
    suggestion: "Example value: 12.5",
    review_status: "approved",
  })
  vi.stubGlobal(
    "fetch",
    vi.fn().mockRejectedValue(new Error("unavailable preview"))
  )

  render(<PatientDocumentDetail id={document.id} />)
  fireEvent.change(await screen.findByLabelText("OCR suggestion"), {
    target: { value: "Example value: 12.5" },
  })
  fireEvent.click(screen.getByRole("button", { name: "Save correction" }))
  expect(await screen.findByText("Text reviewed and approved.")).toBeTruthy()
  expect(api.reviewExtraction).toHaveBeenCalledWith({
    output_id: draft.id,
    version: 1,
    decision: "approved",
    corrected_text: "Example value: 12.5",
  })
})

it("shows a retry when the list cannot be loaded", async () => {
  api.listOwned.mockRejectedValue(new Error("offline"))
  render(<PatientDocuments />)

  expect(await screen.findByRole("alert")).toBeTruthy()
  expect(screen.getByRole("button", { name: "Try again" })).toBeTruthy()
})

it("finds English and Bangla lines only in the approved correction", async () => {
  const draft = {
    id: "ac0fe9ed-6a4f-4ef9-b31d-465f1a9a0308",
    document_id: document.id,
    suggestion: "Superseded draft",
    review_status: "waiting",
    version: 1,
  }
  const correction = "Folder: green\n\nফোল্ডার: নীল\nFolder: blue"
  api.getOwned.mockResolvedValue({ ...document, content_type: "image/png" })
  api.latestExtraction.mockResolvedValue(draft)
  api.reviewExtraction.mockResolvedValue({
    ...draft,
    suggestion: correction,
    review_status: "approved",
    version: 2,
  })
  vi.stubGlobal(
    "fetch",
    vi.fn().mockRejectedValue(new Error("unavailable preview"))
  )
  render(<PatientDocumentDetail id={document.id} />)
  fireEvent.change(await screen.findByLabelText("OCR suggestion"), {
    target: { value: correction },
  })
  expect(screen.queryByRole("searchbox")).toBeNull()
  fireEvent.click(screen.getByRole("button", { name: "Save correction" }))
  const search = await screen.findByLabelText("Find in approved text")
  const find = (value: string) =>
    fireEvent.change(search, { target: { value } })
  find("FOLDER")
  expect(screen.getByText("Match 1 of 2 on line 1")).toBeTruthy()
  fireEvent.click(screen.getByText("Next match"))
  expect(screen.getByText("Match 2 of 2 on line 4")).toBeTruthy()
  expect(screen.getByText("Folder: blue").tagName).toBe("MARK")
  find("নীল")
  expect(screen.getByText("Match 1 of 1 on line 3")).toBeTruthy()
  find("Superseded")
  expect(screen.getByText("No matching lines.")).toBeTruthy()
  find("")
  expect(
    screen.getByRole("region", { name: "Approved text" }).textContent
  ).toBe(correction)
  expect(api.latestExtraction).toHaveBeenCalledTimes(1)
})

it("never offers lookup for a rejected suggestion", async () => {
  api.getOwned.mockResolvedValue({ ...document, content_type: "image/png" })
  api.latestExtraction.mockResolvedValue({
    review_status: "rejected",
    suggestion: null,
  })
  render(<PatientDocumentDetail id={document.id} />)
  expect(await screen.findByText("Text suggestion rejected.")).toBeTruthy()
  expect(screen.queryByRole("searchbox")).toBeNull()
})
