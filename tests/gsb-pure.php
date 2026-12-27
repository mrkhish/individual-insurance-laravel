<?php
// php tests/gsb-pure.php — pure tests for the Central Bank Sheba-ownership client (no Laravel needed)
require __DIR__.'/../app/Exceptions/GsbException.php';
require __DIR__.'/../app/Services/Gsb/GsbSupport.php';
require __DIR__.'/../app/Services/Gsb/CustomerHasShebaIdService.php';
use App\Exceptions\GsbException;
use App\Services\Gsb\{GsbSupport as G, CustomerHasShebaIdService};
$f=0; function t($n,$c){global $f; echo ($c?'PASS':'FAIL')." $n\n"; if(!$c)$f++;}
$svc=new CustomerHasShebaIdService();
$reply=fn($rv,$he='false',$errors=null,$gw=200,$pv=200)=>['result'=>['data'=>['CustomerHasShebaIdResponse'=>['CustomerHasShebaIdResult'=>array_filter(['HasError'=>$he,'ReturnValue'=>$rv,'Errors'=>$errors],fn($x)=>$x!==null)]],'status'=>['statusCode'=>$pv,'message'=>'OK']],'status'=>['statusCode'=>$gw,'message'=>'OK']];
$kind=function(callable $fn){ try{$fn();return null;}catch(GsbException $e){return $e;} };

t('toBool strings', G::toBool('true')===true && G::toBool('false')===false && G::toBool('maybe')===null);
t('toBool real', G::toBool(true)===true && G::toBool(false)===false && G::toBool(null)===null);
t('document sample: match', $svc->parse($reply('true'))===true);
t('match=false', $svc->parse($reply('false'))===false);
t('real booleans', $svc->parse($reply(true,false))===true);

$e=$kind(fn()=>$svc->parse($reply('false','true',[['ErrorCd'=>'220','ErrorDsc'=>'x']])));
t('HasError -> business 220', $e && $e->kind()==='business' && $e->errorCodes()===['220']);
$e=$kind(fn()=>$svc->parse($reply(null,'true',['Error'=>['ErrorCd'=>'103','ErrorDsc'=>'x']])));
t('Errors {Error:{..}} shape', $e && $e->errorCodes()===['103']);
$e=$kind(fn()=>$svc->parse($reply(null,'true',['Error'=>[['ErrorCd'=>'11'],['ErrorCd'=>'30']]])));
t('Errors {Error:[..]} shape', $e && $e->errorCodes()===['11','30']);
$e=$kind(fn()=>$svc->parse($reply('true','false',null,91001)));
t('gateway status != 200', $e && $e->kind()==='gateway' && $e->getStatusCode()===91001);
$e=$kind(fn()=>$svc->parse($reply('true','false',null,200,10500)));
t('provider status != 200', $e && $e->kind()==='provider' && $e->getStatusCode()===10500);
$e=$kind(fn()=>$svc->parse(['status'=>['statusCode'=>200],'result'=>['data'=>[]]]));
t('missing result node', $e && $e->kind()==='provider');
$e=$kind(fn()=>$svc->parse($reply(null)));
t('no ReturnValue and no error -> failure (never a silent match)', $e!==null);

t('map 28 mismatch', G::mapErrorCode('28')[0]==='mismatch');
t('map 103 mismatch', G::mapErrorCode('103')[0]==='mismatch');
t('map 220 mismatch', G::mapErrorCode('220')[0]==='mismatch');
t('map 11/30/40 input', G::mapErrorCode('11')[0]==='input' && G::mapErrorCode('30')[0]==='input' && G::mapErrorCode('40')[0]==='input');
t('map 27/300/unknown unavailable', G::mapErrorCode('27')[0]==='unavailable' && G::mapErrorCode('300')[0]==='unavailable' && G::mapErrorCode('')[0]==='unavailable');
t('bank code', G::bankCode('IR062960000000100324200001')==='296');
t('mask sheba hides middle', G::maskSheba('IR062960000000100324200001')==='IR0629'.str_repeat('*',16).'0001');
exit($f?1:0);
