<?php
// php tests/checkout-pure.php — pure tests for the step-4 rules (no Laravel needed)
require __DIR__.'/../app/Support/Individual/Jalali.php';
require __DIR__.'/../app/Support/Individual/Eligibility.php';
use App\Support\Individual\Eligibility as E;
$f=0; function t($n,$c){global $f; echo ($c?'PASS':'FAIL')." $n\n"; if(!$c)$f++;}
$g=require __DIR__.'/../config/individual_health.php';
$today=[1405,10,8];   // 1405/10/08
$ans=array_fill_keys(E::groupsFor($g,'مرد'),'0');
$base=['age_group'=>'19-50','birth'=>'13680318','gender'=>'مرد','height'=>175,'weight'=>75,'answers'=>$ans,'guardian_sheba'=>null,'today'=>$today];

t('eligible order passes', E::recheck($base,$g)===null);
t('age group changed (birthday crossed the 50/51 border) -> back to step 1',
  (E::recheck(['birth'=>'13540101','age_group'=>'19-50']+$base,$g)['step']??0)===1);
t('over 65 -> step 2', (E::recheck(['birth'=>'13380101']+$base,$g)['step']??0)===2);
t('invalid birth date -> step 2', (E::recheck(['birth'=>'13680732']+$base,$g)['step']??0)===2);
t('BMI > 35 -> step 2', (E::recheck(['height'=>170,'weight'=>110]+$base,$g)['step']??0)===2);
$a=$ans; $a['g3']='1';
t('a "yes" answer blocks -> step 3', (E::recheck(['answers'=>$a]+$base,$g)['step']??0)===3);
$a=$ans; unset($a['g5']);
t('incomplete questionnaire -> step 3', (E::recheck(['answers'=>$a]+$base,$g)['step']??0)===3);
$minor=['age_group'=>'0-18','birth'=>'13930101']+$base;
t('minor without valid guardian sheba -> step 1', (E::recheck($minor+['guardian_sheba'=>'IR000'],$g)['step']??0)===1);
t('minor with valid guardian sheba passes', E::recheck(['guardian_sheba'=>'IR062960000000100324200001']+$minor,$g)===null);

$now=1_800_000_000;
t('contract fresh inside 24h', E::contractFresh($now-3600,$now,24));
t('contract fresh exactly 24h', E::contractFresh($now-86400,$now,24));
t('contract expired after 24h', !E::contractFresh($now-86401,$now,24));
t('contract never accepted', !E::contractFresh(null,$now,24));
t('contract timestamp in the future rejected', !E::contractFresh($now+10,$now,24));

exit($f?1:0);
