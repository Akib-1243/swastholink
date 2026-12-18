export interface DeviceNotice {
  readonly tone: "success" | "error"
  readonly title: string
  readonly description?: string
}
