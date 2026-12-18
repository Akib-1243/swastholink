import { helpTopics } from "../utils/help-topics"
import { HelpTopicList } from "./help-topic-list"

export function HelpContent() {
  return <HelpTopicList topics={helpTopics} />
}
