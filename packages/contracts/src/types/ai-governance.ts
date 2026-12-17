import { z } from "zod"
export const syntheticTasks = [
  "assistant",
  "agents",
  "clinical_intelligence",
  "operational_intelligence",
  "population_health",
  "knowledge",
  "retrieval",
  "embeddings",
  "documents",
  "summarization",
  "classification",
  "recommendations",
  "workflows",
  "executions",
  "safety",
  "evaluation",
  "extraction",
] as const
const identity = z.object({
  id: z.uuid(),
  task_type: z.enum(syntheticTasks),
  model_key: z.string(),
  policy_version: z.string(),
})
export const governanceReview = identity.extend({
  revision: z.number().int(),
  decision: z.enum(["approved", "rejected", "suspended"]),
  reviewed_at: z.string(),
  reviewer_id: z.number().int(),
})
export const syntheticSetting = identity.extend({
  configured_model: z.string().optional(),
  enabled: z
    .union([z.boolean(), z.literal(0), z.literal(1)])
    .transform(Boolean),
  approved_review_id: z.uuid().nullable(),
  version: z.number().int(),
})
export type GovernanceReview = z.infer<typeof governanceReview>
export type SyntheticSetting = z.infer<typeof syntheticSetting>

export const fixtures = [
  "complete",
  "incomplete",
  "conflict",
  "untrusted",
] as const
export type Fixture = (typeof fixtures)[number]
export const workflowSummary = z.object({
  id: z.uuid(),
  workflow_key: z.string(),
  fixture: z.enum(fixtures),
  created_at: z.string(),
})
export const workflowResult = z.object({
  model: z.string().optional(),
  id: z.uuid(),
  task: z.string(),
  status: z.enum([
    "supported",
    "awaiting_review",
    "missing",
    "conflict",
    "refused",
  ]),
  output: z.string().max(1200),
  source_refs: z.array(z.string()).max(10),
  execution_id: z.uuid().nullable(),
  vector: z.array(z.number().min(0).max(1)).length(8).nullable(),
})
export type WorkflowResult = z.infer<typeof workflowResult>

export const feedbackChoices = ["helpful", "incorrect", "unclear"] as const
export type FeedbackChoice = (typeof feedbackChoices)[number]
export const activityEntry = workflowSummary.extend({
  conversation_id: z.uuid().nullable(),
  feedback: z.enum(feedbackChoices).nullable(),
})
export type ActivityEntry = z.infer<typeof activityEntry>
export const exampleActions = [
  "conversation",
  "messages",
  "explain-report",
  "summarize-records",
  "knowledge",
] as const
export type ExampleAction = (typeof exampleActions)[number]

export type ClinicianAction =
  ExampleAction | "clinical_intelligence" | "workflows"
