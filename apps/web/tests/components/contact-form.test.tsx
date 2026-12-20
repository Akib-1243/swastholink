import { ApiError } from "@swastholink/api-client"
import { QueryClient, QueryClientProvider } from "@tanstack/react-query"
import { cleanup, fireEvent, render, screen } from "@testing-library/react"
import { afterEach, beforeEach, expect, it, vi } from "vitest"
import { ContactForm } from "@/features/marketing/components/contact-form"

const send = vi.hoisted(() => vi.fn())
vi.mock("@/lib/api/client", () => ({
  apiClient: { sharedServices: { support: { sendContactMessage: send } } },
}))

function renderForm(topic?: "partner") {
  const client = new QueryClient({
    defaultOptions: { mutations: { retry: false } },
  })
  return render(
    <QueryClientProvider client={client}>
      <ContactForm topic={topic} />
    </QueryClientProvider>
  )
}

function fill() {
  fireEvent.change(screen.getByLabelText("Name"), {
    target: { value: "Test Person" },
  })
  fireEvent.change(screen.getByLabelText("Email"), {
    target: { value: "person@example.com" },
  })
  fireEvent.change(screen.getByLabelText("Message"), {
    target: { value: "Hello there" },
  })
}

beforeEach(() => {
  send.mockReset()
})
afterEach(cleanup)

it("shows field errors and sends nothing when the form is empty", async () => {
  renderForm()
  fireEvent.click(screen.getByRole("button", { name: "Send message" }))
  expect(await screen.findByText("Enter your name.")).toBeTruthy()
  expect(screen.getByText("Write your message.")).toBeTruthy()
  expect(send).not.toHaveBeenCalled()
})

it("sends the message with the preselected topic and confirms it", async () => {
  send.mockResolvedValue({ status: "accepted" })
  renderForm("partner")
  fill()
  fireEvent.click(screen.getByRole("button", { name: "Send message" }))
  expect(await screen.findByText("Message sent")).toBeTruthy()
  expect(send).toHaveBeenCalledWith({
    name: "Test Person",
    email: "person@example.com",
    topic: "partner",
    body: "Hello there",
  })
})

it("explains the hourly limit", async () => {
  send.mockImplementation(async () => {
    throw new ApiError(429)
  })
  renderForm()
  fill()
  fireEvent.click(screen.getByRole("button", { name: "Send message" }))
  expect(
    await screen.findByText(/several messages in the last hour/)
  ).toBeTruthy()
})

it("shows the API's field errors", async () => {
  send.mockImplementation(async () => {
    throw new ApiError({
      status: 422,
      fieldErrors: { email: ["The email is not accepted."] },
    })
  })
  renderForm()
  fill()
  fireEvent.click(screen.getByRole("button", { name: "Send message" }))
  expect(await screen.findByText("The email is not accepted.")).toBeTruthy()
})
