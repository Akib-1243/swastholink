<?php

declare(strict_types=1);

namespace App\Modules\HealthcareOperations\EquipmentManagement\Queries;

use App\Modules\HealthcareOperations\EquipmentManagement\Models\EquipmentAsset;
use App\Modules\HealthcareOperations\EquipmentManagement\Policies\EquipmentAssetPolicy;
use App\Shared\Records\RecordQuery;

/**
 * The equipment asset records a user may see.
 *
 * @extends RecordQuery<EquipmentAsset>
 */
final class EquipmentAssetQuery extends RecordQuery
{
    protected const array FILTERS = [
        'facilityId' => 'facility_id',
        'departmentId' => 'department_id',
    ];

    protected const ?string SEARCH = 'name';

    public function __construct(EquipmentAssetPolicy $policy)
    {
        parent::__construct($policy);
    }

    protected function model(): string
    {
        return EquipmentAsset::class;
    }
}
