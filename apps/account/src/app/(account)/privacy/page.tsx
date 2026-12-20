import { Container } from "@swastholink/ui/components/container"
import { PageHeader } from "@swastholink/ui/components/page-header"
import {
  Tabs,
  TabsContent,
  TabsList,
  TabsTrigger,
} from "@swastholink/ui/components/tabs"
import type { Metadata } from "next"
import {
  AccessGrantList,
  DataRetentionList,
  DataSubjectRequestForm,
  DataSubjectRequestList,
  PrivacyPreferenceList,
} from "@/features/privacy"

export const metadata: Metadata = { title: "Privacy" }

export default function PrivacyPage() {
  return (
    <Container size="lg" padding="none" className="space-y-6">
      <PageHeader
        title="Privacy"
        description="Who can see your health records, the choices you have made, and how long we keep your data."
      />

      <Tabs defaultValue="access" className="space-y-6">
        <TabsList>
          <TabsTrigger value="access">Access</TabsTrigger>
          <TabsTrigger value="choices">Choices</TabsTrigger>
          <TabsTrigger value="requests">Requests</TabsTrigger>
          <TabsTrigger value="retention">Retention</TabsTrigger>
        </TabsList>

        <TabsContent value="access" className="space-y-4">
          <AccessGrantList />
        </TabsContent>

        <TabsContent value="choices" className="space-y-4">
          <PrivacyPreferenceList />
        </TabsContent>

        <TabsContent value="requests" className="space-y-4">
          <DataSubjectRequestForm />
          <DataSubjectRequestList />
        </TabsContent>

        <TabsContent value="retention" className="space-y-4">
          <DataRetentionList />
        </TabsContent>
      </Tabs>
    </Container>
  )
}
