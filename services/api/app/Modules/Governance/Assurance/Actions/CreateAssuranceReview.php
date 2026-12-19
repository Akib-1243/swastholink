<?php

declare(strict_types=1);

namespace App\Modules\Governance\Assurance\Actions;

use App\Modules\Governance\Assurance\Models\AssuranceReview;
use App\Modules\Platform\Identity\Models\User;
use Illuminate\Support\Carbon;

/**
 * Creates a assurance review. The server sets who did it, the reference number and any
 * hash; the form never does.
 */
final class CreateAssuranceReview
{
    /** Field of the body => column. */
    private const array FIELDS = [
        'workspaceId' => 'workspace_id',
        'subjectType' => 'subject_type',
        'subjectId' => 'subject_id',
        'outcome' => 'outcome',
        'comment' => 'comment',
        'reviewedAt' => 'reviewed_at',
    ];

    /** Fields that hold a moment, stored in UTC. */
    private const array MOMENTS = ['reviewedAt'];

    /**
     * The columns behind the fields the body holds. A field left out is left
     * alone, so this also serves a partial change.
     *
     * @param  array<string, mixed>  $input  the validated body
     * @return array<string, mixed>
     */
    public function columns(array $input): array
    {
        $columns = [];
        foreach (self::FIELDS as $field => $column) {
            if (! array_key_exists($field, $input)) {
                continue;
            }
            $value = $input[$field];
            $columns[$column] = $value !== null && in_array($field, self::MOMENTS, true) ? Carbon::parse($value)->utc() : $value;
        }

        return $columns;
    }

    /**
     * Call inside the request's transaction.
     *
     * @param  array<string, mixed>  $input  the validated body
     */
    public function handle(array $input, User $actor): AssuranceReview
    {
        $record = new AssuranceReview($this->columns($input));
        $record->reviewer_id = $actor->id;
        $record->reviewed_at ??= now();
        $record->save();

        return $record;
    }
}
