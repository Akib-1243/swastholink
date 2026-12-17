import type { NotificationCategory } from "./notifications"

export type CommunicationChannel = "in_app" | "email" | "sms"

/** A choice the user made. Without one, `in_app` is on and the other channels are off. */
export interface CommunicationPreference {
  readonly id: string
  readonly category: NotificationCategory
  readonly channel: CommunicationChannel
  readonly enabled: boolean
  readonly updatedAt: string
}

/** `security` cannot be turned off. */
export type SetCommunicationPreferenceRequest = Pick<
  CommunicationPreference,
  "category" | "channel" | "enabled"
>

export interface MessageParticipant {
  readonly name: string | null
  readonly isPatient: boolean
  readonly professionalId: string | null
  readonly status: "active" | "left"
}

/** Messages are not for emergencies. The page must say so. */
export interface MessageThread {
  readonly id: string
  readonly workspaceId: string
  readonly patientId: string
  readonly appointmentId: string | null
  readonly subject: string
  readonly status: "open" | "closed"
  readonly version: number
  readonly unreadCount: number
  readonly lastMessageAt: string
  readonly createdAt: string
  readonly participants: readonly MessageParticipant[]
}

export interface StartMessageThreadRequest {
  readonly workspaceId: string
  readonly patientId: string
  /** Required from a patient: who should answer. From a professional: a colleague who joins. */
  readonly professionalId?: string
  readonly appointmentId?: string
  readonly subject: string
  /** Up to 4,000 characters. */
  readonly body: string
}

export interface Message {
  readonly id: string
  readonly threadId: string
  readonly body: string
  readonly sentAt: string
  readonly sentByMe: boolean
  readonly senderName: string | null
}
