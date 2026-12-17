import {
  assertIdentifier,
  workflowSummary,
  workflowResult,
  type Fixture,
  governanceReview,
  syntheticSetting,
  type GovernanceReview,
} from "@swastholink/contracts"
import type { Transport } from "../../transport/fetch"
const workflows = "/api/v1/intelligence/assisted-workflows"
const reviews = "/api/v1/governance/ai-governance"
const settings = "/api/v1/intelligence/ai-settings"
export function createAiGovernanceEndpoints(t: Transport) {
  return {
    workflows: () =>
      t.get(workflows, { validate: (x) => workflowSummary.array().parse(x) }),
    workflow: (id: string) =>
      t.get(workflows + "/" + encodeURIComponent(assertIdentifier(id)), {
        validate: (x) => workflowResult.parse(x),
      }),
    run: (task: string, fixture: Fixture, workflow_id?: string) =>
      t.post(workflows, {
        body: { task, fixture, workflow_id },
        validate: (x) => workflowResult.parse(x),
      }),
    reviews: (task_type: string) =>
      t.get(reviews, {
        query: { task_type },
        validate: (x) => governanceReview.array().parse(x),
      }),
    review: (id: string) =>
      t.get(reviews + "/" + encodeURIComponent(assertIdentifier(id)), {
        validate: (x) => governanceReview.parse(x),
      }),
    record: (
      task_type: string,
      revision: number,
      decision: GovernanceReview["decision"],
      model_key?: string
    ) =>
      t.post(reviews, {
        body: { task_type, revision, decision, model_key },
        validate: (x) => governanceReview.parse(x),
      }),
    settings: () =>
      t.get(settings, { validate: (x) => syntheticSetting.array().parse(x) }),
    setting: (id: string) =>
      t.get(settings + "/" + encodeURIComponent(assertIdentifier(id)), {
        validate: (x) => syntheticSetting.parse(x),
      }),
    create: (task_type: string) =>
      t.post(settings, {
        body: { task_type },
        validate: (x) => syntheticSetting.parse(x),
      }),
    change: (
      id: string,
      version: number,
      enabled: boolean,
      approved_review_id: string | null
    ) =>
      t.patch(settings + "/" + encodeURIComponent(assertIdentifier(id)), {
        body: { version, enabled, approved_review_id },
        validate: (x) => syntheticSetting.parse(x),
      }),
  }
}
