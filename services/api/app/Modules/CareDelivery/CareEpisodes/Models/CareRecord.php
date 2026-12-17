<?php

declare(strict_types=1);

namespace App\Modules\CareDelivery\CareEpisodes\Models;

use App\Modules\CareDelivery\CareEpisodes\Enums\CareStatus;
use App\Shared\Concerns\HasVersion;
use Illuminate\Database\Eloquent\Concerns\HasUuids;
use Illuminate\Database\Eloquent\Model;
use Illuminate\Support\Carbon;

/**
 * Something a workspace does to care for a patient. It is not a medical record, but it does tell something about the
 * patient's health, so the patient's consent for care plans decides who may read and change it.
 *
 * @property string $id
 * @property CareStatus $status
 * @property int $version
 * @property Carbon|null $created_at
 */
abstract class CareRecord extends Model
{
    use HasUuids;
    use HasVersion;

    abstract public function patientId(): string;

    abstract public function workspaceId(): string;
}
