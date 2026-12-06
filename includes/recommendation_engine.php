<?php
/** Research-driven matcher. A criterion is used only when its method and unit match the submitted measurement. */
function soil_value_for(string $parameter, array $soil): array {
    if ($soil['test_type'] === 'STK' && in_array($parameter, ['nitrogen','phosphorus','potassium'], true)) {
        $field = ['nitrogen'=>'n_class','phosphorus'=>'p_class','potassium'=>'k_class'][$parameter];
        $rank = ['Low'=>1,'Medium'=>2,'High'=>3];
        return ['type'=>'category','value'=>$rank[$soil[$field] ?? ''] ?? null,'method'=>'STK','unit'=>null];
    }
    $field = ['ph'=>'ph_level','moisture'=>'moisture','nitrogen'=>'nitrogen','phosphorus'=>'phosphorus','potassium'=>'potassium'][$parameter];
    $method = ['ph'=>$soil['ph_method'] ?? '', 'moisture'=>$soil['moisture_method'] ?? '', 'nitrogen'=>$soil['nitrogen_method'] ?? '', 'phosphorus'=>$soil['phosphorus_method'] ?? '', 'potassium'=>$soil['potassium_method'] ?? ''][$parameter];
    $unit = ['nitrogen'=>$soil['nitrogen_unit'] ?? '', 'phosphorus'=>$soil['phosphorus_unit'] ?? '', 'potassium'=>$soil['potassium_unit'] ?? '', 'moisture'=>'%', 'ph'=>'pH'][$parameter];
    return ['type'=>'numeric','value'=>($soil[$field] ?? null) !== null ? (float)$soil[$field] : null,'method'=>$method,'unit'=>$unit];
}
function evaluate_plant(PDO $pdo, array $soil, int $plantId): array {
    $q=$pdo->prepare('SELECT pc.*, rs.title AS source_title, rs.authors, rs.publication_year, rs.doi_or_url FROM plant_criteria pc JOIN research_sources rs ON rs.id=pc.source_id WHERE pc.plant_id=?');
    $q->execute([$plantId]); $criteria=$q->fetchAll();
    $matched=0; $evaluated=0; $evaluatedParameters=[]; $details=[];
    foreach ($criteria as $c) {
        $v=soil_value_for($c['parameter'],$soil);
        if ($v['value']===null || $v['method']!==$c['method_key']) continue;
        if ($c['input_type']==='numeric') {
            if ($v['type']!=='numeric' || ($c['unit'] && $v['unit']!==$c['unit'])) continue;
            $ok=$v['value'] >= (float)$c['min_value'] && $v['value'] <= (float)$c['max_value'];
            $range=$c['min_value'].'–'.$c['max_value'].' '.$c['unit'];
        } else {
            if ($v['type']!=='category') continue;
            $ok=$v['value'] >= (int)$c['min_class'] && $v['value'] <= (int)$c['max_class'];
            $range='STK category range';
        }
        $evaluated++; $evaluatedParameters[$c['parameter']]=true; if($ok)$matched++;
        $details[]=['parameter'=>$c['parameter'],'ok'=>$ok,'range'=>$range,'note'=>$c['evidence_note'],'source'=>$c['source_title'],'url'=>$c['doi_or_url']];
    }
    if ($evaluated===0 || count($evaluatedParameters)<5) { $score=null; $label='Insufficient data'; }
    else { $score=null; $label=$matched.' of 5 criteria within reference range'; }
    return ['score'=>$score,'label'=>$label,'matched'=>$matched,'evaluated'=>$evaluated,'covered_parameters'=>count($evaluatedParameters),'details'=>$details];
}
