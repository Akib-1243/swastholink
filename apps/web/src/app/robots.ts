export default function robots() {
  // The discovery application is public by design. Only the authenticated
  // applications disallow crawling.
  return { rules: { userAgent: "*", allow: "/" } }
}
