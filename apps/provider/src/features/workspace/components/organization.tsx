"use client"

import Link from "next/link"
import {
  Field,
  List,
  Panel,
  Read,
  Save,
  card,
  link,
  moment,
  useScope,
  type Page,
} from "./care"
import { Expand } from "./records"

type Workspace = {
  id: string
  name: string
  status: string
  organizationId: string | null
}
type Organization = { id: string; name: string; slug: string; status: string }
type Profile = {
  id: string
  organizationType: string
  publicationStatus: string
  version: number
}
type Facility = {
  id: string
  name: string
  address?: string
  city?: string
  district: string
  status: string
  version: number
}
type Member = { id: string; userId: string; roles: string[]; status: string }
type Invitation = { id: string; invitedBy: string; expiresAt: string }

function Locations({ profile }: { profile: Profile }) {
  const healthcareOrganizationId = profile.id
  function form(refresh: () => void, f?: Facility) {
    return (
      <Expand label={f ? "Edit location" : "Add location"}>
        <Save
          label="Save location"
          path={f ? "healthcare-facilities/" + f.id : "healthcare-facilities"}
          patch={!!f}
          body={f ? { version: f.version } : { healthcareOrganizationId }}
          refresh={refresh}
        >
          <Field label="Name" name="name" value={f?.name} />
          <Field label="District" name="district" value={f?.district} />
          <Field label="City (optional)" name="city" optional value={f?.city} />
          <Field
            label="Address (optional)"
            name="address"
            optional
            value={f?.address}
          />
          {f && (
            <Field
              label="Status"
              name="status"
              options={["active", "inactive"]}
              value={f.status}
            />
          )}
        </Save>
      </Expand>
    )
  }
  return (
    <List<Facility>
      path="healthcare-facilities"
      query={{ healthcareOrganizationId }}
      tools={(refresh) => form(refresh)}
    >
      {(f, refresh) => (
        <>
          <h2 className="font-semibold">
            {f.name} · {f.status}
          </h2>
          <p>{[f.address, f.city, f.district].filter(Boolean).join(", ")}</p>
          {form(refresh, f)}
        </>
      )}
    </List>
  )
}
function Members() {
  const { workspaceId } = useScope()
  return (
    <>
      <List<Invitation>
        path="memberships/invitations"
        query={{ workspaceId }}
        empty="No pending invitations."
        tools={(refresh) => (
          <div className={card}>
            <Save
              label="Invite member"
              path="memberships/invitations"
              body={{ workspaceId }}
              refresh={refresh}
            >
              <Field name="email" label="Email address" type="email" />
            </Save>
          </div>
        )}
      >
        {(i, refresh) => (
          <>
            <p>
              Invited by {i.invitedBy} · Expires {moment(i.expiresAt)}
            </p>
            <Save
              path={"memberships/invitations/" + i.id + "/revoke"}
              label="Revoke invitation"
              refresh={refresh}
              confirm="Revoke this invitation?"
            />
          </>
        )}
      </List>
      <h2 className="text-lg font-bold">Memberships</h2>
      <List<Member> path="memberships" query={{ workspaceId }}>
        {(m, refresh) => (
          <>
            <h3 className="font-semibold">
              Account {m.userId} · {m.status}
            </h3>
            <p>{m.roles.join(", ")}</p>
            {["active", "suspended"].includes(m.status) && (
              <div className="flex flex-wrap gap-3">
                {(m.status === "active"
                  ? ["suspend", "revoke"]
                  : ["reactivate", "revoke"]
                ).map((a) => (
                  <Save
                    key={a}
                    path={"memberships/" + m.id + "/" + a}
                    label={a.charAt(0).toUpperCase() + a.slice(1)}
                    body={{ reasonCode: "administrative" }}
                    refresh={refresh}
                    confirm={"Confirm " + a + " for account " + m.userId + "?"}
                  />
                ))}
              </div>
            )}
          </>
        )}
      </List>
    </>
  )
}
const titles = {
  overview: "Organization",
  members: "Members",
  locations: "Locations",
  profile: "Organization profile",
}
export function OrganizationPage({ view }: { view: keyof typeof titles }) {
  const { workspaceId, base } = useScope()
  return (
    <Panel title={titles[view]}>
      <nav className="flex flex-wrap gap-4">
        {Object.entries(titles).map(([key, title]) => (
          <Link
            key={key}
            className={link}
            href={base + "/workspace" + (key === "overview" ? "" : "/" + key)}
          >
            {title}
          </Link>
        ))}
      </nav>
      {view === "members" ? (
        <Members />
      ) : (
        <Read<Workspace> path={"workspaces/" + workspaceId}>
          {(ws, refresh) => {
            const org = ws.organizationId
            return (
              <>
                <div className={card}>
                  <h2 className="font-semibold">
                    {ws.name} · {ws.status}
                  </h2>
                  {view === "profile" && (
                    <Save
                      label="Rename workspace"
                      patch
                      path={"workspaces/" + ws.id}
                      refresh={refresh}
                    >
                      <Field
                        name="name"
                        label="Workspace name"
                        value={ws.name}
                      />
                    </Save>
                  )}
                </div>
                {org ? (
                  <>
                    <Read<Organization> path={"platform/organizations/" + org}>
                      {(o, reload) => (
                        <div className={card}>
                          <h2 className="font-bold">
                            {o.name} · {o.status}
                          </h2>
                          <p>{o.slug}</p>
                          {view === "profile" && (
                            <Save
                              label="Rename organization"
                              patch
                              path={"platform/organizations/" + o.id}
                              refresh={reload}
                            >
                              <Field
                                name="name"
                                label="Organization name"
                                value={o.name}
                              />
                            </Save>
                          )}
                        </div>
                      )}
                    </Read>
                    <Read<Page<Profile>>
                      path="healthcare-organizations"
                      query={{ organizationId: org, mine: 1 }}
                    >
                      {(page, reload) => {
                        const profile = page.data[0]
                        if (!profile)
                          return (
                            <div className={card}>
                              <Save
                                path="healthcare-organizations"
                                label="Create healthcare profile"
                                body={{ organizationId: org }}
                                refresh={reload}
                              >
                                <Field
                                  name="organizationType"
                                  label="Organization type"
                                  options={[
                                    "clinic",
                                    "hospital",
                                    "diagnostic_center",
                                    "pharmacy",
                                    "telehealth",
                                  ]}
                                />
                              </Save>
                            </div>
                          )
                        return view === "locations" ? (
                          <Locations profile={profile} />
                        ) : (
                          <div className={card}>
                            <p>
                              {profile.organizationType} ·{" "}
                              {profile.publicationStatus}
                            </p>
                            {view === "profile" &&
                              profile.publicationStatus === "draft" && (
                                <Save
                                  label="Update healthcare profile"
                                  patch
                                  path={
                                    "healthcare-organizations/" + profile.id
                                  }
                                  body={{ version: profile.version }}
                                  refresh={reload}
                                >
                                  <Field
                                    name="organizationType"
                                    label="Organization type"
                                    value={profile.organizationType}
                                    options={[
                                      "clinic",
                                      "hospital",
                                      "diagnostic_center",
                                      "pharmacy",
                                      "telehealth",
                                    ]}
                                  />
                                </Save>
                              )}
                          </div>
                        )
                      }}
                    </Read>
                  </>
                ) : (
                  <p>This workspace has no linked organization.</p>
                )}
              </>
            )
          }}
        </Read>
      )}
    </Panel>
  )
}
