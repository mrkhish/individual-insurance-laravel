<?php
// php tests/inquiry-pure.php — pure-function tests, no Laravel needed
require __DIR__.'/../app/Services/Sabteahval/Estelam4Exception.php';
require __DIR__.'/../app/Services/Sabteahval/Estelam4Result.php';
require __DIR__.'/../app/Services/Sabteahval/Estelam4Support.php';
use App\Services\Sabteahval\{Estelam4Support as S, Estelam4Exception};
$f=0; function t($n,$c){global $f; echo ($c?'PASS':'FAIL')." $n\n"; if(!$c)$f++;}
t('nin ok', S::normalizeNin('0013542419')==='0013542419');
t('nin persian digits', S::normalizeNin('۰۰۱۳۵۴۲۴۱۹')==='0013542419');
t('nin 9 digits padded', S::normalizeNin('13542419')==='0013542419');
t('nin bad checksum', S::normalizeNin('0013542418')===null);
t('nin repeated', S::normalizeNin('1111111111')===null);
t('bd compact', S::normalizeBirthDate('13680318')==='13680318');
t('bd slashes', S::normalizeBirthDate('1368/3/8')==='13680308');
t('bd persian', S::normalizeBirthDate('۱۳۶۸۰۳۱۸')==='13680318');
t('bd bad month', S::normalizeBirthDate('13681318')===null);
t('bd bad day', S::normalizeBirthDate('13680732')===null);
t('bd month7 day31', S::normalizeBirthDate('13680731')===null);
$nm=base64_encode('علی');
t('decode b64', S::decodeText($nm)==='علی');
t('decode plain', S::decodeText('رضا')==='رضا');
$ok=['status'=>['statusCode'=>'0','message'=>'ok'],'result'=>['status'=>['statusCode'=>'0','message'=>'ok'],'data'=>['getEstelam4Response'=>[
 'name'=>$nm,'family'=>base64_encode('احمدی'),'fatherName'=>'محمد','gender'=>1,'birthDate'=>13680318,'deathStatus'=>0,'message'=>null,'exceptionMessage'=>null,'shenasnameNo'=>12]]]];
$r=S::parseResponse($ok,'0013542419','tid');
t('parse ok', $r->name==='علی' && $r->family==='احمدی' && !$r->isDeceased() && $r->genderLabel()==='مرد' && !$r->hasExceptions());
$dead=$ok; $dead['result']['data']['getEstelam4Response']['deathStatus']=1;
t('deceased', S::parseResponse($dead,'0013542419')->isDeceased());
$ex=$ok; $ex['result']['data']['getEstelam4Response']['exceptionMessage']='[{"code":31}]';
t('exceptions', S::parseResponse($ex,'0013542419')->hasExceptions());
$err=$ok; $err['result']['data']['getEstelam4Response']['message']=['err.record.not.found'];
try{S::parseResponse($err,'0013542419'); t('err thrown',false);}catch(Estelam4Exception $e){t('err mapped', str_contains($e->userMessage,'مطابقت') && !$e->retryable);}
$lim=['status'=>['statusCode'=>'0'],'result'=>['status'=>['statusCode'=>'0'],'data'=>['getEstelam4Response'=>['message'=>['login.time.deny']]]]];
try{S::parseResponse($lim,'0013542419'); t('time deny',false);}catch(Estelam4Exception $e){t('time deny retryable',$e->retryable);}
$gw=['status'=>['statusCode'=>'9106','message'=>'x']];
try{S::parseResponse($gw,'0013542419'); t('gw',false);}catch(Estelam4Exception $e){t('gw error thrown',true);}
t('mask', S::maskNin('0013542419')==='001****419');
exit($f?1:0);
