import "server-only"
// Fail closed until backend session and MFA assurance contracts exist.
export async function hasPrivilegedAccess(): Promise<boolean> {
  return false
}
