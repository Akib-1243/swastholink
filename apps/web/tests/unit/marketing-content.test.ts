import { describe, expect, it } from "vitest"
import { sendContactMessageSchema } from "@/features/marketing/schemas/send-contact-message"
import { homeFaqEntries } from "@/features/marketing/utils/faq-entries"
import {
  findHelpTopic,
  helpTopics,
} from "@/features/marketing/utils/help-topics"
import { legalDocuments } from "@/features/marketing/utils/legal-sections"

describe("contact message", () => {
  const valid = {
    name: "Test Person",
    email: "person@example.com",
    topic: "partner",
    body: "Hello",
  }

  it("accepts a valid message", () => {
    expect(sendContactMessageSchema.safeParse(valid).success).toBe(true)
  })

  it("applies Laravel's limits", () => {
    expect(
      sendContactMessageSchema.safeParse({ ...valid, email: "not-an-email" })
        .success
    ).toBe(false)
    expect(
      sendContactMessageSchema.safeParse({ ...valid, topic: "sales" }).success
    ).toBe(false)
    expect(
      sendContactMessageSchema.safeParse({ ...valid, name: "x".repeat(151) })
        .success
    ).toBe(false)
    expect(
      sendContactMessageSchema.safeParse({ ...valid, body: "x".repeat(4001) })
        .success
    ).toBe(false)
    expect(
      sendContactMessageSchema.safeParse({ ...valid, body: "   " }).success
    ).toBe(false)
  })
})

describe("static content", () => {
  it("has unique help slugs whose related topics exist", () => {
    const slugs = helpTopics.map((topic) => topic.slug)
    expect(new Set(slugs).size).toBe(slugs.length)
    for (const topic of helpTopics) {
      for (const related of topic.related)
        expect(
          findHelpTopic(related),
          `${topic.slug} -> ${related}`
        ).not.toBeNull()
    }
    expect(findHelpTopic("missing")).toBeNull()
  })

  it("shows five questions on the home page", () => {
    expect(homeFaqEntries).toHaveLength(5)
  })

  it("gives every legal section a unique anchor", () => {
    for (const document of Object.values(legalDocuments)) {
      const ids = document.sections.map((section) => section.id)
      expect(new Set(ids).size).toBe(ids.length)
    }
  })
})
