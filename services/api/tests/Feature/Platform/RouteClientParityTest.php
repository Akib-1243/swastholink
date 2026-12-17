<?php

declare(strict_types=1);

namespace Tests\Feature\Platform;

use Illuminate\Http\Request;
use Illuminate\Support\Facades\Route;
use PHPUnit\Framework\Attributes\DataProvider;
use Tests\TestCase;

/**
 * Route/client parity for every served `/api/v1` endpoint.
 *
 * The Platform surface is the contract every other module copies, so a drift
 * between the server routes and `packages/api-client/src/endpoints/platform`
 * propagates into all 39 remaining modules. This test pins both directions:
 *
 *  - every path the client calls must resolve to a live server route;
 *  - every live route must be reachable by the client.
 *
 * A path parameter in the client (`{id}`) is matched against the server's
 * `{id}` segment, so the comparison is textual on the URI template.
 */
final class RouteClientParityTest extends TestCase
{
    private const string SAMPLE_ID = '00000000-0000-4000-8000-000000000000';

    /**
     * Every path called by `packages/api-client/src/endpoints` for a served route,
     * with the HTTP method the client uses.
     *
     * @return array<string, array{0: string, 1: string}>
     */
    public static function clientCalls(): array
    {
        $calls = [
            ['GET', '/api/v1/dashboards/workspace'],
            ['GET', '/api/v1/schedules'],
            ['GET', '/api/v1/schedules/{id}'],
            ['POST', '/api/v1/schedules'],
            ['PATCH', '/api/v1/schedules/{id}'],
            ['GET', '/api/v1/appointments'],
            ['GET', '/api/v1/appointments/{id}'],
            ['POST', '/api/v1/appointments'],
            ['POST', '/api/v1/appointments/{id}/confirm'],
            ['POST', '/api/v1/appointments/{id}/reschedule'],
            ['POST', '/api/v1/appointments/{id}/cancel'],
            ['GET', '/api/v1/diagnostic-orders'],
            ['GET', '/api/v1/diagnostic-orders/{id}'],
            ['POST', '/api/v1/diagnostic-orders'],
            ['POST', '/api/v1/diagnostic-orders/{id}/cancel'],
            ['GET', '/api/v1/prescriptions'],
            ['GET', '/api/v1/prescriptions/{id}'],
            ['POST', '/api/v1/prescriptions'],
            ['POST', '/api/v1/prescriptions/{id}/amendments'],
            ['POST', '/api/v1/prescriptions/{id}/cancel'],
            ['GET', '/api/v1/auth/csrf'],
            ['POST', '/api/v1/auth/register'],
            ['POST', '/api/v1/auth/login'],
            ['POST', '/api/v1/auth/password/forgot'],
            ['POST', '/api/v1/auth/password/reset'],
            ['GET', '/api/v1/auth/session'],
            ['PATCH', '/api/v1/identity/me'],
            ['PUT', '/api/v1/auth/password'],
            ['POST', '/api/v1/auth/confirm-password'],
            ['POST', '/api/v1/auth/logout'],
            ['POST', '/api/v1/auth/email/resend'],
            ['POST', '/api/v1/auth/email/verify'],
            ['GET', '/api/v1/auth/sessions'],
            ['DELETE', '/api/v1/auth/sessions/{id}'],
            ['POST', '/api/v1/auth/sessions/revoke-others'],
            ['GET', '/api/v1/account/security-activity'],
            ['GET', '/api/v1/identity/me'],
            ['GET', '/api/v1/identity/participations'],
            ['POST', '/api/v1/onboarding/patient'],
            ['POST', '/api/v1/onboarding/professional'],
            ['POST', '/api/v1/onboarding/organization'],
            ['GET', '/api/v1/authorization/capabilities'],
            ['GET', '/api/v1/authorization/workspaces/{workspaceId}/capabilities'],
            ['GET', '/api/v1/platform/organizations'],
            ['GET', '/api/v1/platform/organizations/{id}'],
            ['PATCH', '/api/v1/platform/organizations/{id}'],
            ['GET', '/api/v1/workspaces'],
            ['GET', '/api/v1/workspaces/{id}'],
            ['PATCH', '/api/v1/workspaces/{id}'],
            ['GET', '/api/v1/memberships'],
            ['GET', '/api/v1/memberships/{id}'],
            ['POST', '/api/v1/memberships'],
            ['POST', '/api/v1/memberships/{id}/revoke'],
            ['GET', '/api/v1/verification-requests'],
            ['GET', '/api/v1/verification-requests/{id}'],
            ['POST', '/api/v1/verification-requests'],
            ['POST', '/api/v1/verification-requests/{id}/approve'],
            ['POST', '/api/v1/verification-requests/{id}/reject'],
            ['GET', '/api/v1/audit-events'],
            ['POST', '/api/v1/authorization/accounts/{id}/roles/grant'],
            ['POST', '/api/v1/authorization/accounts/{id}/roles/revoke'],
            ['GET', '/api/v1/identity/accounts'],
            ['GET', '/api/v1/identity/accounts/{id}'],
            ['POST', '/api/v1/identity/accounts/{id}/suspend'],
            ['POST', '/api/v1/identity/accounts/{id}/restore'],
            ['POST', '/api/v1/auth/email/change'],
            ['POST', '/api/v1/auth/email/change/confirm'],
            ['POST', '/api/v1/memberships/invitations/accept'],
            ['POST', '/api/v1/memberships/invitations'],
            ['POST', '/api/v1/memberships/invitations/{id}/revoke'],
            ['POST', '/api/v1/platform/organizations/{id}/workspaces'],
            ['POST', '/api/v1/memberships/{id}/suspend'],
            ['POST', '/api/v1/memberships/{id}/reactivate'],
            ['POST', '/api/v1/memberships/{id}/leave'],
            ['POST', '/api/v1/platform/organizations/{id}/suspend'],
            ['POST', '/api/v1/platform/organizations/{id}/restore'],
            ['POST', '/api/v1/workspaces/{id}/suspend'],
            ['POST', '/api/v1/workspaces/{id}/restore'],
            ['GET', '/api/v1/audit-events/{id}'],
            ['GET', '/api/v1/authorization/accounts/{id}/roles'],
            ['GET', '/api/v1/memberships/invitations'],
            ['GET', '/api/v1/memberships/invitations/{id}'],
            ['GET', '/api/v1/platform/organization-directory'],
            ['GET', '/api/v1/platform/organization-directory/{id}'],
            ['GET', '/api/v1/auth/devices'],
            ['GET', '/api/v1/auth/login-history'],
            ['DELETE', '/api/v1/auth/devices/{id}'],
            ['GET', '/api/v1/authorization/permissions'],
            ['GET', '/api/v1/authorization/temporary-access'],
            ['POST', '/api/v1/authorization/temporary-access'],
            ['POST', '/api/v1/authorization/temporary-access/{id}/revoke'],
            ['GET', '/api/v1/authorization/emergency-access'],
            ['POST', '/api/v1/authorization/emergency-access'],
            ['POST', '/api/v1/authorization/emergency-access/{id}/end'],
            ['GET', '/api/v1/identity/accounts/{id}/security-activity'],
            ['GET', '/api/v1/identity/people/{id}'],
            ['POST', '/api/v1/identity/people/{id}/reconcile'],
            ['GET', '/api/v1/platform/organizations/{id}/departments'],
            ['GET', '/api/v1/platform/organizations/{id}/departments/{departmentId}'],
            ['POST', '/api/v1/platform/organizations/{id}/departments'],
            ['PATCH', '/api/v1/platform/organizations/{id}/departments/{departmentId}'],
            ['POST', '/api/v1/platform/organizations/{id}/transfer'],
            ['GET', '/api/v1/workspaces/{id}/operating-structure'],
            ['GET', '/api/v1/audit-events/export'],
            ['GET', '/api/v1/audit-events/history'],
            ['POST', '/api/v1/platform/organizations'],
            ['GET', '/api/v1/specialties'],
            ['GET', '/api/v1/specialties/{id}'],
            ['POST', '/api/v1/specialties'],
            ['PATCH', '/api/v1/specialties/{id}'],
            ['GET', '/api/v1/professionals'],
            ['GET', '/api/v1/professionals/{id}'],
            ['POST', '/api/v1/professionals'],
            ['PATCH', '/api/v1/professionals/{id}'],
            ['GET', '/api/v1/healthcare-organizations'],
            ['GET', '/api/v1/healthcare-organizations/{id}'],
            ['POST', '/api/v1/healthcare-organizations'],
            ['PATCH', '/api/v1/healthcare-organizations/{id}'],
            ['GET', '/api/v1/healthcare-facilities'],
            ['GET', '/api/v1/healthcare-facilities/{id}'],
            ['POST', '/api/v1/healthcare-facilities'],
            ['PATCH', '/api/v1/healthcare-facilities/{id}'],
            ['GET', '/api/v1/professional-credentials'],
            ['GET', '/api/v1/professional-credentials/{id}'],
            ['POST', '/api/v1/professional-credentials'],
            ['POST', '/api/v1/professional-credentials/{id}/submit'],
            ['GET', '/api/v1/patients'],
            ['GET', '/api/v1/patients/{id}'],
            ['POST', '/api/v1/patients'],
            ['PATCH', '/api/v1/patients/{id}'],
            ['GET', '/api/v1/patients/{id}/photo'],
            ['POST', '/api/v1/patients/{id}/photo'],
            ['DELETE', '/api/v1/patients/{id}/photo'],
            ['GET', '/api/v1/patient-connections'],
            ['GET', '/api/v1/patient-connections/{id}'],
            ['POST', '/api/v1/patient-connections'],
            ['POST', '/api/v1/patient-connections/{id}/accept'],
            ['POST', '/api/v1/patient-connections/{id}/reject'],
            ['POST', '/api/v1/patient-connections/{id}/disconnect'],
            ['GET', '/api/v1/consents'],
            ['GET', '/api/v1/consents/{id}'],
            ['POST', '/api/v1/consents'],
            ['POST', '/api/v1/consents/{id}/deny'],
            ['POST', '/api/v1/consents/{id}/revoke'],
            ['GET', '/api/v1/patient-records'],
            ['GET', '/api/v1/patient-records/{id}'],
            ['POST', '/api/v1/patient-records'],
            ['POST', '/api/v1/patient-records/{id}/amendments'],
            ['GET', '/api/v1/encounters'],
            ['GET', '/api/v1/encounters/{id}'],
            ['POST', '/api/v1/encounters'],
            ['POST', '/api/v1/encounters/{id}/complete'],
            ['POST', '/api/v1/encounters/{id}/amendments'],
            ['GET', '/api/v1/clinical-notes'],
            ['GET', '/api/v1/clinical-notes/{id}'],
            ['POST', '/api/v1/clinical-notes'],
            ['POST', '/api/v1/clinical-notes/{id}/amendments'],
            ['GET', '/api/v1/diagnoses'],
            ['GET', '/api/v1/diagnoses/{id}'],
            ['POST', '/api/v1/diagnoses'],
            ['POST', '/api/v1/diagnoses/{id}/amendments'],
            ['GET', '/api/v1/allergies'],
            ['GET', '/api/v1/allergies/{id}'],
            ['POST', '/api/v1/allergies'],
            ['POST', '/api/v1/allergies/{id}/amendments'],
            ['GET', '/api/v1/observations'],
            ['GET', '/api/v1/observations/{id}'],
            ['POST', '/api/v1/observations'],
            ['POST', '/api/v1/observations/{id}/amendments'],
            ['GET', '/api/v1/clinical/conditions'],
            ['GET', '/api/v1/clinical/conditions/{id}'],
            ['POST', '/api/v1/clinical/conditions'],
            ['POST', '/api/v1/clinical/conditions/{id}/amendments'],
            ['GET', '/api/v1/clinical/procedures'],
            ['GET', '/api/v1/clinical/procedures/{id}'],
            ['POST', '/api/v1/clinical/procedures'],
            ['POST', '/api/v1/clinical/procedures/{id}/amendments'],
            ['GET', '/api/v1/clinical/immunizations'],
            ['GET', '/api/v1/clinical/immunizations/{id}'],
            ['POST', '/api/v1/clinical/immunizations'],
            ['POST', '/api/v1/clinical/immunizations/{id}/amendments'],
            ['GET', '/api/v1/clinical/care-plans'],
            ['GET', '/api/v1/clinical/care-plans/{id}'],
            ['POST', '/api/v1/clinical/care-plans'],
            ['GET', '/api/v1/healthcare-access/offerings'],
            ['GET', '/api/v1/healthcare-access/offerings/{id}'],
            ['GET', '/api/v1/healthcare-access/bookings'],
            ['GET', '/api/v1/healthcare-access/bookings/{id}'],
            ['POST', '/api/v1/healthcare-access/bookings'],
            ['GET', '/api/v1/healthcare-access/orders'],
            ['GET', '/api/v1/healthcare-access/orders/{id}'],
            ['POST', '/api/v1/healthcare-access/orders'],
            ['GET', '/api/v1/patients/{patientId}/health-profile'],
            ['GET', '/api/v1/patients/{patientId}/health-timeline'],
            ['GET', '/api/v1/patients/{patientId}/health-graph'],
            ['GET', '/api/v1/patients/{patientId}/health-passport'],
            ['POST', '/api/v1/patients/{patientId}/health-passport/generate'],
            ['GET', '/api/v1/record-shares'],
            ['GET', '/api/v1/record-shares/{id}'],
            ['POST', '/api/v1/record-shares'],
            ['POST', '/api/v1/record-shares/{id}/revoke'],
            ['POST', '/api/v1/record-shares/resolve'],
            ['GET', '/api/v1/privacy/access-grants'],
            ['GET', '/api/v1/privacy/access-grants/{id}'],
            ['GET', '/api/v1/privacy/privacy-preferences'],
            ['GET', '/api/v1/privacy/privacy-preferences/{id}'],
            ['POST', '/api/v1/privacy/privacy-preferences'],
            ['PATCH', '/api/v1/privacy/privacy-preferences/{id}'],
            ['GET', '/api/v1/privacy/data-subject-requests'],
            ['GET', '/api/v1/privacy/data-subject-requests/{id}'],
            ['POST', '/api/v1/privacy/data-subject-requests'],
            ['GET', '/api/v1/privacy/data-retention'],
            ['GET', '/api/v1/privacy/data-retention/{id}'],
            ['GET', '/api/v1/diagnostic-results'],
            ['GET', '/api/v1/diagnostic-results/{id}'],
            ['POST', '/api/v1/diagnostic-results'],
            ['POST', '/api/v1/diagnostic-results/{id}/amendments'],
            ['GET', '/api/v1/external-systems'],
            ['GET', '/api/v1/external-systems/{id}'],
            ['POST', '/api/v1/external-systems'],
            ['PATCH', '/api/v1/external-systems/{id}'],
            ['POST', '/api/v1/external-systems/{id}/disable'],
            ['GET', '/api/v1/system-connections'],
            ['GET', '/api/v1/system-connections/{id}'],
            ['POST', '/api/v1/system-connections'],
            ['POST', '/api/v1/system-connections/{id}/activate'],
            ['POST', '/api/v1/system-connections/{id}/revoke'],
            ['GET', '/api/v1/exchanges'],
            ['GET', '/api/v1/exchanges/{id}'],
            ['POST', '/api/v1/exchanges/{id}/retry'],
            ['GET', '/api/v1/transformations/{id}'],
            ['GET', '/api/v1/synchronizations'],
            ['GET', '/api/v1/synchronizations/{id}'],
            ['POST', '/api/v1/synchronizations/{id}/retry'],
            ['GET', '/api/v1/service-catalog'],
            ['GET', '/api/v1/service-catalog/{id}'],
            ['POST', '/api/v1/service-catalog'],
            ['PATCH', '/api/v1/service-catalog/{id}'],
            ['GET', '/api/v1/healthcare-packages'],
            ['GET', '/api/v1/healthcare-packages/{id}'],
            ['POST', '/api/v1/healthcare-packages'],
            ['PATCH', '/api/v1/healthcare-packages/{id}'],
            ['GET', '/api/v1/documents'],
            ['POST', '/api/v1/documents'],
            ['GET', '/api/v1/documents/{id}'],
            ['GET', '/api/v1/documents/{id}/download'],
            ['POST', '/api/v1/documents/{id}/archive'],
            ['GET', '/api/v1/governance/ai-governance'],
            ['GET', '/api/v1/governance/ai-governance/{id}'],
            ['POST', '/api/v1/governance/ai-governance'],
            ['GET', '/api/v1/intelligence/ai-settings'],
            ['GET', '/api/v1/intelligence/ai-settings/{id}'],
            ['POST', '/api/v1/intelligence/ai-settings'],
            ['PATCH', '/api/v1/intelligence/ai-settings/{id}'],
            ['GET', '/api/v1/clinical/clinical-decision-support'],
            ['GET', '/api/v1/clinical/clinical-decision-support/{id}'],
            ['GET', '/api/v1/intelligence/conversations'],
            ['GET', '/api/v1/intelligence/conversations/{id}'],
            ['POST', '/api/v1/intelligence/conversations'],
            ['GET', '/api/v1/intelligence/knowledge-access'],
            ['GET', '/api/v1/intelligence/knowledge-access/{id}'],
            ['POST', '/api/v1/intelligence/knowledge-access'],
            ['GET', '/api/v1/intelligence/ai-feedback'],
            ['GET', '/api/v1/intelligence/ai-feedback/{id}'],
            ['POST', '/api/v1/intelligence/ai-feedback'],
            ['GET', '/api/v1/intelligence/ai-usage'],
            ['GET', '/api/v1/intelligence/ai-usage/{id}'],
            ['POST', '/api/v1/assistance/messages'],
            ['POST', '/api/v1/assistance/explain-report'],
            ['POST', '/api/v1/assistance/summarize-records'],
            ['GET', '/api/v1/intelligence/assisted-workflows'],
            ['GET', '/api/v1/intelligence/assisted-workflows/{id}'],
            ['POST', '/api/v1/intelligence/assisted-workflows'],
            ['GET', '/api/v1/intelligence/assisted-tasks'],
            ['GET', '/api/v1/intelligence/assisted-tasks/{id}'],
            ['POST', '/api/v1/intelligence/assisted-tasks'],
            ['GET', '/api/v1/intelligence/ai-review'],
            ['GET', '/api/v1/intelligence/ai-review/{id}'],
            ['POST', '/api/v1/intelligence/ai-review'],
            ['GET', '/api/v1/test-catalog'],
            ['GET', '/api/v1/test-catalog/{id}'],
            ['POST', '/api/v1/test-catalog'],
            ['PATCH', '/api/v1/test-catalog/{id}'],
            ['GET', '/api/v1/discovery'],
            ['GET', '/api/v1/discovery/professionals'],
            ['GET', '/api/v1/discovery/professionals/{profession}/{slug}'],
            ['GET', '/api/v1/discovery/organizations'],
            ['GET', '/api/v1/discovery/organizations/{organizationType}/{slug}'],
            ['GET', '/api/v1/discovery/specialties'],
            ['GET', '/api/v1/discovery/specialties/{slug}'],
            ['GET', '/api/v1/discovery/services'],
            ['GET', '/api/v1/discovery/services/{slug}'],
            ['GET', '/api/v1/discovery/tests'],
            ['GET', '/api/v1/discovery/tests/{slug}'],
            ['GET', '/api/v1/discovery/packages'],
            ['GET', '/api/v1/discovery/packages/{slug}'],
            ['GET', '/api/v1/shared-services/messaging'],
            ['POST', '/api/v1/shared-services/messaging'],
            ['GET', '/api/v1/shared-services/messaging/{id}'],
            ['POST', '/api/v1/shared-services/messaging/{id}/reply'],
            ['GET', '/api/v1/shared-services/notifications'],
            ['GET', '/api/v1/shared-services/notifications/{id}'],
            ['POST', '/api/v1/shared-services/notifications/{id}/read'],
            ['GET', '/api/v1/shared-services/support'],
            ['POST', '/api/v1/shared-services/support'],
            ['GET', '/api/v1/shared-services/support/{id}'],
            ['POST', '/api/v1/shared-services/support/{id}/reply'],
            ['GET', '/api/v1/consultations'],
            ['GET', '/api/v1/consultations/{id}'],
            ['GET', '/api/v1/family-members'],
            ['GET', '/api/v1/family-members/{id}'],
            ['POST', '/api/v1/family-members'],
            ['POST', '/api/v1/family-members/{id}/revoke'],
            ['GET', '/api/v1/patient-relationships'],
            ['GET', '/api/v1/patient-relationships/{id}'],
            ['POST', '/api/v1/patient-relationships'],
            ['POST', '/api/v1/patient-relationships/{id}/revoke'],
            ['GET', '/api/v1/finance/billing'],
            ['GET', '/api/v1/finance/billing/{id}'],
            ['POST', '/api/v1/finance/billing'],
            ['GET', '/api/v1/finance/invoicing'],
            ['GET', '/api/v1/finance/invoicing/{id}'],
            ['POST', '/api/v1/finance/invoicing'],
            ['GET', '/api/v1/finance/payments'],
            ['GET', '/api/v1/finance/receivables'],
            ['GET', '/api/v1/finance/receivables/{id}'],
            ['GET', '/api/v1/finance/payments/{id}'],
            ['POST', '/api/v1/finance/payments/intents'],
            ['GET', '/api/v1/personal-health/health-monitoring'],
            ['GET', '/api/v1/personal-health/health-monitoring/{id}'],
            ['GET', '/api/v1/personal-health/health-monitoring/measurements'],
        ];

        $cases = [];
        foreach ($calls as $call) {
            $cases[$call[0].' '.$call[1]] = $call;
        }

        return $cases;
    }

    #[DataProvider('clientCalls')]
    public function test_every_client_call_resolves_to_a_live_route(string $method, string $path): void
    {
        $route = Route::getRoutes()->match(Request::create(str_replace(['{id}', '{patientId}'], self::SAMPLE_ID, $path), $method));

        $this->assertContains(
            $method,
            array_map('strtoupper', $route->methods()),
            "The client calls '{$method} {$path}' but the server route does not accept that method.",
        );
    }

    public function test_every_live_route_is_reachable_by_the_client(): void
    {
        $clientPaths = array_map(
            static fn (array $call): string => self::normalise($call[1]),
            self::clientCalls(),
        );

        $live = [];

        foreach (Route::getRoutes() as $route) {
            $uri = '/'.$route->uri();

            if (! str_starts_with($uri, '/api/v1/')) {
                continue;
            }

            // The second is for other systems, which bring their own credential and never use this client.
            if (in_array($uri, ['/api/v1/health', '/api/v1/exchanges/fhir/bundles'], true)) {
                continue;
            }

            $live[] = $uri;
        }

        $this->assertNotEmpty($live, 'Expected to find live routes.');

        foreach (array_unique($live) as $uri) {
            $this->assertContains(
                self::normalise($uri),
                $clientPaths,
                "The server exposes '{$uri}' but the api-client never calls it.",
            );
        }
    }

    /**
     * Strip the `{param}` segments so a templated client path and a
     * templated server path compare equal.
     */
    private static function normalise(string $path): string
    {
        return (string) preg_replace('/\{[^}]+\}/', '{param}', $path);
    }
}
