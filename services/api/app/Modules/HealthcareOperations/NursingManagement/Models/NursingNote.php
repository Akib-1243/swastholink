<?php

declare(strict_types=1);

namespace App\Modules\HealthcareOperations\NursingManagement\Models;

use Illuminate\Database\Eloquent\Concerns\HasUuids;
use Illuminate\Database\Eloquent\Model;

/**
 * A nurse's note about a patient during a shift.
 *
 * The note belongs to the patient's record, and through it to the stay and the
 * workspace where the patient is.
 *
 * A note is never rewritten. An amendment is a new note that says what it
 * amends, so the original stays readable.
 *
 * @property string $id
 * @property string $record_id
 * @property string $stay_id
 * @property string $nurse_id
 * @property string $shift
 * @property string $body
 * @property string|null $amends_note_id
 * @property int $version
 */
final class NursingNote extends Model
{
    use HasUuids;

    protected $fillable = ['record_id', 'stay_id', 'nurse_id', 'shift', 'body', 'amends_note_id'];

    protected $attributes = ['version' => 1];

    /**
     * @return array<string, string>
     */
    protected function casts(): array
    {
        return [];
    }
}
