<?php

namespace App\Actions\AssessmentTemplates;

use Illuminate\Support\Collection;
use RuntimeException;

class TemplateCatalog
{
    /** @return Collection<int, array{id: string, name: string, jobFamily: string, reviewStatus: string, formData: array<int, array<string, mixed>>}> */
    public function all(): Collection
    {
        $contents = file_get_contents(database_path('seeders/assessment-template-catalog.json'));

        if ($contents === false) {
            throw new RuntimeException('No se pudo leer el catálogo de plantillas.');
        }

        $catalog = json_decode($contents, true, 512, JSON_THROW_ON_ERROR);

        if (! is_array($catalog['templates'] ?? null)) {
            throw new RuntimeException('El catálogo de plantillas no tiene un formato válido.');
        }

        return collect($catalog['templates']);
    }

    /** @return array{id: string, name: string, jobFamily: string, reviewStatus: string, formData: array<int, array<string, mixed>>} */
    public function find(string $key): array
    {
        return $this->all()->firstWhere('id', $key)
            ?? abort(404);
    }
}
