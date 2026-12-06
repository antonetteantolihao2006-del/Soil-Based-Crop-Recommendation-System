<?php

/**
 * Research-driven soil recommendation matcher.
 * Criteria with unspecified methods are excluded.
 * All five parameters must have compatible research criteria.
 * Fertilizer guidance is kept separate from soil suitability scoring.
 */

function soil_value_for(string $parameter, array $soil): array {

    if (
        ($soil['test_type'] ?? '') === 'STK' &&
        in_array($parameter, ['nitrogen', 'phosphorus', 'potassium'], true)
    ) {
        $field = [
            'nitrogen' => 'n_class',
            'phosphorus' => 'p_class',
            'potassium' => 'k_class'
        ][$parameter];

        $rank = ['Low' => 1, 'Medium' => 2, 'High' => 3];

        return [
            'type' => 'category',
            'value' => $rank[$soil[$field] ?? ''] ?? null,
            'method' => 'STK',
            'unit' => null
        ];
    }

    $fields = [
        'ph' => 'ph_level',
        'moisture' => 'moisture',
        'nitrogen' => 'nitrogen',
        'phosphorus' => 'phosphorus',
        'potassium' => 'potassium'
    ];

    if (!isset($fields[$parameter])) {
        return ['type' => null, 'value' => null, 'method' => '', 'unit' => ''];
    }

    $field = $fields[$parameter];

    $methods = [
        'ph' => $soil['ph_method'] ?? '',
        'moisture' => $soil['moisture_method'] ?? '',
        'nitrogen' => $soil['nitrogen_method'] ?? '',
        'phosphorus' => $soil['phosphorus_method'] ?? '',
        'potassium' => $soil['potassium_method'] ?? ''
    ];

    $units = [
        'ph' => 'pH',
        'moisture' => '%',
        'nitrogen' => $soil['nitrogen_unit'] ?? '',
        'phosphorus' => $soil['phosphorus_unit'] ?? '',
        'potassium' => $soil['potassium_unit'] ?? ''
    ];

    return [
        'type' => 'numeric',
        'value' => ($soil[$field] ?? null) !== null
            ? (float) $soil[$field]
            : null,
        'method' => trim((string) $methods[$parameter]),
        'unit' => trim((string) $units[$parameter])
    ];
}


function evaluate_plant(PDO $pdo, array $soil, int $plantId): array {

    $q = $pdo->prepare(
        'SELECT pc.*, rs.title AS source_title,
                rs.authors, rs.publication_year,
                rs.doi_or_url
         FROM plant_criteria pc
         JOIN research_sources rs ON rs.id = pc.source_id
         WHERE pc.plant_id = ?'
    );

    $q->execute([$plantId]);
    $criteria = $q->fetchAll();

    $required = ['ph', 'moisture', 'nitrogen', 'phosphorus', 'potassium'];

    $matched = 0;
    $evaluated = 0;
    $evaluatedParameters = [];
    $details = [];

    foreach ($criteria as $c) {

        $parameter = $c['parameter']
        
        ;if (!in_array($parameter, $required, true)) {
            continue;
        }

        $criterionMethod = trim((string) $c['method_key']);

        if (
            $criterionMethod === '' ||
            strcasecmp($criterionMethod, 'Not specified') === 0
        ) {
            continue;
        }

        if (isset($evaluatedParameters[$parameter])) {
            continue;
        }

        $v = soil_value_for($parameter, $soil);

        if (
            $v['value'] === null ||
            $v['method'] === '' ||
            $v['method'] !== $criterionMethod
        ) {
            continue;
        }

        if ($c['input_type'] === 'numeric') {

            if (
                $v['type'] !== 'numeric' ||
                trim((string) $c['unit']) === '' ||
                $v['unit'] !== trim((string) $c['unit'])
            ) {
                continue;
            }

            if ($c['min_value'] === null || $c['max_value'] === null) {
                continue;
            }

            $ok = $v['value'] >= (float) $c['min_value']
                && $v['value'] <= (float) $c['max_value'];

            $range = $c['min_value'] . '–' . $c['max_value'] . ' ' . $c['unit'];

        } else {

            if ($v['type'] !== 'category' || $c['min_class'] === null || $c['max_class'] === null) {
                continue;
            }

            $ok = $v['value'] >= (int) $c['min_class']
                && $v['value'] <= (int) $c['max_class'];

            $range = 'STK category range';
        }

        $evaluated++;
        $evaluatedParameters[$parameter] = true;

        if ($ok) {
            $matched++;
        }

        $details[] = [
            'parameter' => $parameter,
            'ok' => $ok,
            'range' => $range,
            'note' => $c['evidence_note'],
            'source' => $c['source_title'],
            'url' => $c['doi_or_url']
        ];
    }

    $complete = count($evaluatedParameters) === 5;

    if (!$complete) {
        $label = 'Insufficient data';
    } else {
        $label = $matched . ' of 5 criteria within reference range';
    }

    return [
        'score' => null,
        'label' => $label,
        'matched' => $matched,
        'evaluated' => $evaluated,
        'covered_parameters' => count($evaluatedParameters),
        'details' => $details
    ];
}


/**
 * Return documented fertilizer application guidance for one plant.
 * This data is not used in the soil suitability score.
 */
function get_fertilizer_recommendations(PDO $pdo, int $plantId): array {

    $q = $pdo->prepare(
        'SELECT fr.*, rs.title AS source_title, rs.authors AS source_authors,
                rs.publication_year AS source_year, rs.doi_or_url AS source_url
         FROM plant_fertilizer_recommendations fr
         INNER JOIN research_sources rs ON rs.id = fr.source_id
         WHERE fr.plant_id = ?
         ORDER BY FIELD(fr.nutrient, "Nitrogen", "Phosphorus", "Potassium"), fr.id'
    );

    $q->execute([$plantId]);
    return $q->fetchAll();
}
