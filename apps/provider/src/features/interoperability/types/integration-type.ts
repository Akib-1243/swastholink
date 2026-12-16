/** A kind of system that a workspace can connect to. */
export interface IntegrationType {
  readonly id: string
  readonly name: string
  readonly category: string
  readonly description: string
  readonly detail: string
}
