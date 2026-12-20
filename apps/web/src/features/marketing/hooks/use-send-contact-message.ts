import { useSubmit } from "@/hooks/use-submit"
import { sendContactMessage } from "../api/send-contact-message"

/** React Query mutation for the public contact form. */
export function useSendContactMessage() {
  return useSubmit(sendContactMessage, {
    fallback:
      "Your message could not be sent. Check your connection and try again.",
    describe: (error) =>
      error.status === 429
        ? "You have sent several messages in the last hour. Please wait a while before sending another."
        : error.status === 422
          ? "Some details need attention."
          : "Your message could not be sent. Please try again later.",
  })
}
