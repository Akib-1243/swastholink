import {
  activityEntry,
  workflowResult,
  assertIdentifier,
  type FeedbackChoice,
  type Fixture,
  type ClinicianAction,
} from "@swastholink/contracts"
import type { Transport } from "../../transport/fetch"
const paths = {
  clinical_intelligence: "/api/v1/intelligence/assisted-tasks",
  workflows: "/api/v1/intelligence/assisted-workflows",
  support: "/api/v1/clinical/clinical-decision-support",
  conversation: "/api/v1/intelligence/conversations",
  knowledge: "/api/v1/intelligence/knowledge-access",
  messages: "/api/v1/assistance/messages",
  "explain-report": "/api/v1/assistance/explain-report",
  "summarize-records": "/api/v1/assistance/summarize-records",
  usage: "/api/v1/intelligence/ai-usage",
  feedback: "/api/v1/intelligence/ai-feedback",
}
export function createExampleEndpoints(t: Transport) {
  return {
    list: (
      kind:
        | "usage"
        | "feedback"
        | "conversation"
        | "knowledge"
        | "clinical_intelligence"
        | "workflows"
        | "support",
      workspace_id?: string
    ) =>
      t.get(paths[kind], {
        query: { workspace_id },
        validate: (x) => activityEntry.array().parse(x),
      }),
    entry: (kind: "usage" | "feedback", id: string, workspace_id?: string) =>
      t.get(paths[kind] + "/" + encodeURIComponent(assertIdentifier(id)), {
        query: { workspace_id },
        validate: (x) => activityEntry.parse(x),
      }),
    result: (
      kind:
        | "conversation"
        | "knowledge"
        | "clinical_intelligence"
        | "workflows"
        | "support",
      id: string,
      workspace_id?: string
    ) =>
      t.get(paths[kind] + "/" + encodeURIComponent(assertIdentifier(id)), {
        query: { workspace_id },
        validate: (x) => workflowResult.parse(x),
      }),
    run: (
      action: ClinicianAction,
      fixture: Fixture,
      workspace_id?: string,
      conversation_id?: string
    ) =>
      t.post(paths[action], {
        body: { workspace_id, fixture, conversation_id },
        validate: (x) => workflowResult.parse(x),
      }),
    rate: (id: string, feedback: FeedbackChoice, workspace_id?: string) =>
      t.post(paths.feedback, {
        body: { id, feedback, workspace_id },
        validate: (x) => activityEntry.parse(x),
      }),
  }
}
