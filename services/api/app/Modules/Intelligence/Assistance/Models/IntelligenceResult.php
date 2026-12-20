<?php

declare(strict_types=1);

namespace App\Modules\Intelligence\Assistance\Models;

use Illuminate\Database\Eloquent\Concerns\HasUuids;
use Illuminate\Database\Eloquent\Model;
use Illuminate\Support\Facades\Crypt;

/**
 * The encrypted output the private AI service returned for one request (ai_outputs).
 *
 * @property string $id
 * @property string $ai_request_id
 * @property string $output_text_encrypted
 * @property string $review_status
 * @property int $version
 * @property Illuminate\Support\Carbon $generated_at
 * @property Illuminate\Support\Carbon $expires_at
 * @property string|null $output_document_id
 * @property string|null $safety_outcome
 */
final class IntelligenceResult extends Model
{
    use HasUuids;

    public $timestamps = false;

    protected $table = 'ai_outputs';

    protected $fillable = ['ai_request_id', 'output_text_encrypted', 'review_status', 'version', 'generated_at', 'expires_at', 'output_document_id', 'safety_outcome'];

    protected $hidden = ['output_text_encrypted'];

    protected $attributes = ['review_status' => 'waiting', 'version' => 1];

    /**
     * @return array<string, string>
     */
    protected function casts(): array
    {
        return [
            'generated_at' => 'immutable_datetime',
            'expires_at' => 'immutable_datetime',
        ];
    }

    /** The decrypted suggestion text. Only a reviewer who may see the output calls this. */
    public function suggestion(): string
    {
        return Crypt::decryptString($this->output_text_encrypted);
    }
}
