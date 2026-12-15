/** An emailed link: an invitation to accept, or a new login email to confirm. */
export interface ConfirmLink {
  readonly kind: "invitation" | "email"
  readonly token: string
}
