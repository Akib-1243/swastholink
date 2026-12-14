<?php

use App\Modules\Analytics\Dashboards\Providers\AnalyticsServiceProvider;
use App\Modules\CareDelivery\Consultations\Providers\CareServiceProvider;
use App\Modules\CareDelivery\Scheduling\Providers\SchedulingServiceProvider;
use App\Modules\Clinical\PatientRecords\Providers\ClinicalServiceProvider;
use App\Modules\Diagnostics\DiagnosticOrders\Providers\DiagnosticsServiceProvider;
use App\Modules\HealthcareAccess\Discovery\Providers\AccessServiceProvider;
use App\Modules\HealthcareAccess\ServiceCatalog\Providers\CommercialServiceProvider;
use App\Modules\HealthcareNetwork\HealthcareOrganizations\Providers\ProviderServiceProvider;
use App\Modules\HealthcareNetwork\PatientConnections\Providers\ConnectServiceProvider;
use App\Modules\HealthcareNetwork\PatientRelationships\Providers\NetworkServiceProvider;
use App\Modules\HealthcareNetwork\Professionals\Providers\ProfessionalServiceProvider;
use App\Modules\Intelligence\Assistance\Providers\IntelligenceServiceProvider;
use App\Modules\Interoperability\ExternalSystems\Providers\IntegrationServiceProvider;
use App\Modules\MedicationManagement\Prescriptions\Providers\MedicationServiceProvider;
use App\Modules\PersonalHealth\HealthProfiles\Providers\HealthServiceProvider;
use App\Modules\Platform\Audit\Providers\AuditServiceProvider;
use App\Modules\Platform\Authorization\Providers\AccessControlServiceProvider;
use App\Modules\Platform\Identity\Providers\IdentityServiceProvider;
use App\Modules\Platform\Organizations\Providers\OrganizationServiceProvider;
use App\Modules\Platform\Verification\Providers\AdministrationServiceProvider;
use App\Modules\Platform\Workspaces\Providers\StructureServiceProvider;
use App\Modules\Privacy\ConsentManagement\Providers\ConsentServiceProvider;
use App\Modules\SharedServices\DocumentManagement\Providers\DocumentsServiceProvider;

return [
    AnalyticsServiceProvider::class,
    CareServiceProvider::class,
    SchedulingServiceProvider::class,
    ClinicalServiceProvider::class,
    DiagnosticsServiceProvider::class,
    AccessServiceProvider::class,
    CommercialServiceProvider::class,
    ProviderServiceProvider::class,
    ConnectServiceProvider::class,
    NetworkServiceProvider::class,
    ProfessionalServiceProvider::class,
    IntelligenceServiceProvider::class,
    IntegrationServiceProvider::class,
    MedicationServiceProvider::class,
    HealthServiceProvider::class,
    AuditServiceProvider::class,
    AccessControlServiceProvider::class,
    IdentityServiceProvider::class,
    OrganizationServiceProvider::class,
    AdministrationServiceProvider::class,
    StructureServiceProvider::class,
    ConsentServiceProvider::class,
    DocumentsServiceProvider::class,
];
