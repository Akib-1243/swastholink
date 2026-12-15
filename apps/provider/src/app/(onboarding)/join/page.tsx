
import Link from "next/link"

const options = [
  {
    title: "Healthcare Professional",
    description:
      "Join as a doctor or healthcare professional and manage your clinical practice.",
    href: "/onboarding/professional",
    icon: "👨‍⚕️",
    label: "For individual professionals",
  },
  {
    title: "Healthcare Organization",
    description:
      "Set up a clinic, hospital, diagnostic center, or healthcare organization.",
    href: "/onboarding/organization",
    icon: "🏥",
    label: "For clinics and organizations",
  },
]

export default function JoinPage() {
  return (
    <main className="min-h-screen bg-slate-50 px-5 py-12">
      <div className="mx-auto max-w-4xl">
        <Link
          href="/"
          className="inline-flex items-center gap-2 text-lg font-bold text-slate-900"
        >
          <span className="flex h-10 w-10 items-center justify-center rounded-xl bg-teal-600 text-white">
            S
          </span>
          SwasthoLink Provider
        </Link>

        <section className="py-14 text-center">
          <p className="text-sm font-semibold uppercase tracking-widest text-teal-700">
            Join SwasthoLink
          </p>

          <h1 className="mt-4 text-3xl font-bold tracking-tight text-slate-900 sm:text-4xl">
            How would you like to join?
          </h1>

          <p className="mx-auto mt-4 max-w-xl text-base leading-7 text-slate-500">
            Choose the option that best describes you. We’ll guide you
            through the next steps.
          </p>
        </section>

        <div className="grid gap-5 md:grid-cols-2">
          {options.map((option) => (
            <Link
              key={option.href}
              href={option.href}
              className="group rounded-2xl border border-slate-200 bg-white p-7 shadow-sm transition hover:-translate-y-1 hover:border-teal-300 hover:shadow-lg"
            >
              <div className="flex h-14 w-14 items-center justify-center rounded-2xl bg-teal-50 text-3xl">
                {option.icon}
              </div>

              <p className="mt-6 text-xs font-semibold uppercase tracking-wide text-teal-700">
                {option.label}
              </p>

              <h2 className="mt-2 text-xl font-bold text-slate-900">
                {option.title}
              </h2>

              <p className="mt-3 min-h-14 text-sm leading-6 text-slate-500">
                {option.description}
              </p>

              <div className="mt-7 flex items-center justify-between border-t border-slate-100 pt-5">
                <span className="text-sm font-semibold text-teal-700">
                  Continue
                </span>
                <span className="text-lg text-teal-700 transition group-hover:translate-x-1">
                  →
                </span>
              </div>
            </Link>
          ))}
        </div>

        <p className="mt-10 text-center text-sm text-slate-500">
          Already have a workspace?{" "}
          <Link
            href="/workspaces"
            className="font-semibold text-teal-700 hover:underline"
          >
            Go to workspaces
          </Link>
        </p>
      </div>
    </main>
  )
}
