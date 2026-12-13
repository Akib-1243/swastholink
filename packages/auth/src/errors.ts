export class AuthError extends Error {
  public readonly code: string

  constructor(code: string, message: string) {
    super(message)
    this.name = "AuthError"
    this.code = code
  }
}

export class UnauthenticatedError extends AuthError {
  constructor(message = "Authentication required") {
    super("UNAUTHENTICATED", message)
    this.name = "UnauthenticatedError"
  }
}

export class GuestRequiredError extends AuthError {
  constructor(message = "Guest session required") {
    super("GUEST_REQUIRED", message)
    this.name = "GuestRequiredError"
  }
}

export class WorkspaceAccessError extends AuthError {
  constructor(message = "Workspace access denied") {
    super("WORKSPACE_ACCESS_DENIED", message)
    this.name = "WorkspaceAccessError"
  }
}
