export function hasCapability(
  granted: readonly string[] | null | undefined,
  capability: string
): boolean {
  if (!granted || granted.length === 0 || capability.trim().length === 0) {
    return false
  }
  return granted.includes(capability)
}
