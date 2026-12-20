import { QueryProvider } from "@/providers/query-provider"
import { isContactTopic } from "../utils/contact-topics"
import { ContactChannels } from "./contact-channels"
import { ContactForm } from "./contact-form"

/** `?topic=partner` and the other topics preselect the form's topic. */
export function ContactContent({
  topic,
}: {
  readonly topic?: string | string[]
}) {
  return (
    <div className="grid gap-10 lg:grid-cols-[1fr_20rem]">
      <QueryProvider>
        <ContactForm topic={isContactTopic(topic) ? topic : "general"} />
      </QueryProvider>
      <ContactChannels />
    </div>
  )
}
