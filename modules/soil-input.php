<?php
require_once __DIR__.'/../config/database.php'; require_once __DIR__.'/../includes/auth.php'; require_role('Farmer');
$soilTypes=$pdo->query('SELECT id,name FROM soil_types ORDER BY name')->fetchAll(); $error='';
if($_SERVER['REQUEST_METHOD']==='POST'){
 $type=$_POST['test_type']??'Laboratory'; $soilType=(int)($_POST['soil_type_id']??0); $loc=trim($_POST['location']??'');
 $ph=filter_var($_POST['ph_level']??null,FILTER_VALIDATE_FLOAT); $moist=filter_var($_POST['moisture']??null,FILTER_VALIDATE_FLOAT);
 $phMethod=trim($_POST['ph_method']??''); $moistMethod=trim($_POST['moisture_method']??''); $nMethod=trim($_POST['nitrogen_method']??''); $pMethod=trim($_POST['phosphorus_method']??''); $kMethod=trim($_POST['potassium_method']??''); $nUnit=trim($_POST['nitrogen_unit']??''); $pUnit=trim($_POST['phosphorus_unit']??''); $kUnit=trim($_POST['potassium_unit']??'');
 $n=$p=$k=null; $nc=$pc=$kc=null;
 if($type==='Laboratory'){$n=filter_var($_POST['nitrogen']??null,FILTER_VALIDATE_FLOAT);$p=filter_var($_POST['phosphorus']??null,FILTER_VALIDATE_FLOAT);$k=filter_var($_POST['potassium']??null,FILTER_VALIDATE_FLOAT);}
 else {$nc=$_POST['n_class']??'';$pc=$_POST['p_class']??'';$kc=$_POST['k_class']??'';}
 $valid=$soilType>0 && $ph!==false && $ph!==null && $ph>=0 && $ph<=14 && $moist!==false && $moist!==null && $moist>=0 && $moist<=100 && $phMethod!=='' && $moistMethod!=='';
 if($type==='Laboratory') $valid=$valid && $n!==false && $n!==null && $p!==false && $p!==null && $k!==false && $k!==null && $nMethod!=='' && $pMethod!=='' && $kMethod!=='' && $nUnit!=='' && $pUnit!=='' && $kUnit!=='';
 else $valid=$valid && in_array($nc,['Low','Medium','High'],true)&&in_array($pc,['Low','Medium','High'],true)&&in_array($kc,['Low','Medium','High'],true);
 if(!$valid){$error='Please check all required fields, methods, units, and valid measurement ranges.';}
 else{
  $s=$pdo->prepare('INSERT INTO soil_analyses(user_id,soil_type_id,location,ph_level,moisture,nitrogen,phosphorus,potassium,test_type,ph_method,moisture_method,sample_date,n_class,p_class,k_class,nitrogen_method,phosphorus_method,potassium_method,nitrogen_unit,phosphorus_unit,potassium_unit) VALUES(?,?,?,?,?,?,?,?,?,?,?,?,?,?,?,?,?,?,?,?,?)');
  $s->execute([$_SESSION['user_id'],$soilType,$loc,$ph,$moist,$n,$p,$k,$type,$phMethod,$moistMethod,$_POST['sample_date']?:null,$nc?:null,$pc?:null,$kc?:null,$nMethod?:null,$pMethod?:null,$kMethod?:null,$nUnit?:null,$pUnit?:null,$kUnit?:null]);
  header('Location: recommendation.php?analysis_id='.$pdo->lastInsertId()); exit;
 }
}
$pageTitle='Soil Data Input';$activePage='soil-input';require __DIR__.'/../includes/header.php';
?>
<div class="panel form-panel"><div class="panel-heading"><div><h2>Enter soil test results</h2><p class="muted">Enter measured results from a laboratory report or a Soil Test Kit (STK). Do not estimate missing values.</p></div><span class="pill">New record</span></div>
<?php if($error):?><div class="alert error"><?=e($error)?></div><?php endif;?>
<form method="post" class="data-form" id="soilForm">
<label>Testing source<select name="test_type" id="testType"><option value="Laboratory">Laboratory result</option><option value="STK">Soil Test Kit (STK)</option></select></label>
<label>Soil type<select name="soil_type_id" required><option value="">Select soil type</option><?php foreach($soilTypes as $soil):?><option value="<?=$soil['id']?>"><?=e($soil['name'])?></option><?php endforeach;?></select></label>
<label>Location / field name<input name="location" placeholder="e.g. Field A, Valencia City"></label>
<label>Sample collection date<input type="date" name="sample_date"></label>
<label>Soil pH<input type="number" name="ph_level" min="0" max="14" step="0.01" required></label>
<label>pH testing method<select name="ph_method" required><option value="">Select method</option><option value="pH-water-1:1">pH in water (1:1)</option><option value="pH-water-1:2.5">pH in water (1:2.5)</option><option value="pH-KCl">pH in KCl</option><option value="STK">STK pH reading</option><option value="Other">Other (criteria must match exact method)</option></select></label>
<label>Soil moisture (%)<input type="number" name="moisture" min="0" max="100" step="0.01" required></label>
<label>Moisture measurement method<select name="moisture_method" required><option value="">Select method</option><option value="Gravimetric">Gravimetric moisture content</option><option value="Sensor-calibrated">Calibrated soil moisture sensor</option><option value="STK">STK / kit method</option><option value="Other">Other</option></select></label>
<div id="labFields" class="full-width"><h3>Laboratory NPK results</h3><p class="form-hint">Use the values and units printed on the laboratory report. Do not mix extraction methods.</p>
<label>Nitrogen (N)<input type="number" name="nitrogen" min="0" step="0.001"></label><label>N method<select name="nitrogen_method"><option value="">Select method</option><option value="Kjeldahl">Kjeldahl (total N)</option><option value="Dumas">Dumas (total N)</option><option value="Other">Other</option></select></label><label>N unit<input name="nitrogen_unit" placeholder="As reported by lab"></label>
<label>Phosphorus (P)<input type="number" name="phosphorus" min="0" step="0.001"></label><label>P method<select name="phosphorus_method"><option value="">Select method</option><option value="Bray-I">Bray I</option><option value="Bray-II">Bray II</option><option value="Olsen">Olsen</option><option value="Mehlich-III">Mehlich III</option><option value="Other">Other</option></select></label><label>P unit<input name="phosphorus_unit" placeholder="As reported by lab"></label>
<label>Potassium (K)<input type="number" name="potassium" min="0" step="0.001"></label><label>K method<select name="potassium_method"><option value="">Select method</option><option value="Mehlich-III">Mehlich III</option><option value="Ammonium-acetate">Ammonium acetate</option><option value="Other">Other</option></select></label><label>K unit<input name="potassium_unit" placeholder="As reported by lab"></label></div>
<div id="stkFields" class="full-width" hidden><h3>STK nutrient categories</h3><p class="form-hint">Choose the category exactly as shown by the kit's reference chart.</p><label>Nitrogen (N)<select name="n_class"><option value="">Select</option><option>Low</option><option>Medium</option><option>High</option></select></label><label>Phosphorus (P)<select name="p_class"><option value="">Select</option><option>Low</option><option>Medium</option><option>High</option></select></label><label>Potassium (K)<select name="k_class"><option value="">Select</option><option>Low</option><option>Medium</option><option>High</option></select></label></div>
<div class="form-actions full-width"><button class="btn btn-primary" type="submit">Save and analyze soil</button><a class="btn btn-secondary" href="../dashboard.php">Cancel</a></div></form>
<p class="form-hint">Important: a saved result is not automatically considered comparable with every plant profile. Recommendations appear only when the plant's research criterion uses the same testing method and unit.</p></div>
<script>const t=document.getElementById('testType'),lab=document.getElementById('labFields'),stk=document.getElementById('stkFields');function toggle(){const isLab=t.value==='Laboratory';lab.hidden=!isLab;stk.hidden=isLab;lab.querySelectorAll('input,select').forEach(x=>x.required=isLab);stk.querySelectorAll('select').forEach(x=>x.required=!isLab)}t.addEventListener('change',toggle);toggle();</script>
<?php require __DIR__.'/../includes/footer.php';?>
