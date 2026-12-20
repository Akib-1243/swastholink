<?php

declare(strict_types=1);

namespace App\Modules\Intelligence\Assistance\Enums;

/** Every task the private AI service can be asked to do. */
enum IntelligenceTaskType: string
{
    case Assistant = 'assistant';
    case ExplainReport = 'explain_report';
    case Agents = 'agents';
    case ClinicalIntelligence = 'clinical_intelligence';
    case OperationalIntelligence = 'operational_intelligence';
    case PopulationHealth = 'population_health';
    case Knowledge = 'knowledge';
    case Retrieval = 'retrieval';
    case Embeddings = 'embeddings';
    case Documents = 'documents';
    case Summarization = 'summarization';
    case Classification = 'classification';
    case Recommendations = 'recommendations';
    case Workflows = 'workflows';
    case Executions = 'executions';
    case Safety = 'safety';
    case Evaluation = 'evaluation';
    case Extraction = 'extraction';
    case DocumentExtraction = 'document_extraction';

    /**
     * @return list<string>
     */
    public static function values(): array
    {
        return array_map(static fn (self $case): string => $case->value, self::cases());
    }

    /** The key the synthetic runner and the governance reviews use; null for document-bound extraction. */
    public function syntheticKey(): ?string
    {
        return $this === self::DocumentExtraction ? null : $this->value;
    }
}
