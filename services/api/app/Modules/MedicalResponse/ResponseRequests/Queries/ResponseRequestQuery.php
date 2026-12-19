<?php

declare(strict_types=1);

namespace App\Modules\MedicalResponse\ResponseRequests\Queries;

use App\Modules\HealthcareNetwork\Patients\Models\Patient;
use App\Modules\MedicalResponse\ResponseRequests\Models\ResponseRequest;
use App\Modules\MedicalResponse\ResponseRequests\Policies\ResponseRequestPolicy;
use App\Modules\Platform\Identity\Models\User;
use App\Shared\Records\RecordQuery;
use Illuminate\Database\Eloquent\Builder;

/**
 * The response request records a user may see: platform staff see them all,
 * and a person sees the requests they made or that were made for them. Seeing
 * one never lets the person change it.
 *
 * @extends RecordQuery<ResponseRequest>
 */
final class ResponseRequestQuery extends RecordQuery
{
    protected const array FILTERS = [
        'patientId' => 'patient_id',
        'areaId' => 'area_id',
    ];

    protected const ?string SEARCH = null;

    public function __construct(ResponseRequestPolicy $policy)
    {
        parent::__construct($policy);
    }

    /**
     * @return Builder<ResponseRequest>
     */
    public function visibleTo(User $actor): Builder
    {
        $staff = parent::visibleTo($actor);

        return ResponseRequest::query()->where(fn (Builder $query) => $query
            ->whereIn('id', $staff->select('id'))
            ->orWhere('requester_id', $actor->id)
            ->orWhereIn('patient_id', Patient::query()->where('user_id', $actor->id)->select('id')));
    }

    protected function model(): string
    {
        return ResponseRequest::class;
    }
}
