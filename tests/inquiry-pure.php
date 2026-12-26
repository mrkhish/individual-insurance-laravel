<?php
// php tests/inquiry-pure.php — pure-function tests, no Laravel needed
require __DIR__.'/../app/Services/Sabteahval/SabteahvalSupport.php';
require __DIR__.'/../app/Services/Sabteahval/EstelamResult.php';
use App\Services\Sabteahval\{SabteahvalSupport as S, EstelamResult};
$f=0; function t($n,$c){global $f; echo ($c?'PASS':'FAIL')." $n\n"; if(!$c)$f++;}
t('nin ok', S::normalizeNin('0013542419')==='0013542419');
t('nin persian digits', S::normalizeNin('۰۰۱۳۵۴۲۴۱۹')==='0013542419');
t('nin 8 digits padded', S::normalizeNin('13542419')==='0013542419');
t('nin bad checksum', S::normalizeNin('0013542418')===null);
t('nin repeated', S::normalizeNin('1111111111')===null);
t('bd compact', S::normalizeBirthDate('13680318')==='13680318');
t('bd slashes', S::normalizeBirthDate('1368/3/8')==='13680308');
t('bd persian', S::normalizeBirthDate('۱۳۶۸۰۳۱۸')==='13680318');
t('bd bad month', S::normalizeBirthDate('13681318')===null);
t('bd bad day', S::normalizeBirthDate('13680732')===null);
t('mask', S::maskNin('0013542419')==='001****419');
[$m,$retry]=S::mapError('err.record.not.found'); t('map not found', str_contains($m,'مطابقت') && !$retry);
[$m,$retry]=S::mapError('login.time.deny'); t('map time deny retryable', $retry);
[$m,$retry]=S::mapError('something.unknown'); t('map unknown generic', str_contains($m,'استعلام انجام نشد') && !$retry);
$ok=EstelamResult::fromReturnNode(['name'=>base64_encode('علی'),'family'=>base64_encode('احمدی'),'fatherName'=>'محمد','deathStatus'=>1,'deathDate'=>null,'birthDate'=>13680318]);
t('decode base64 name', $ok->nameDecoded()==='علی' && $ok->familyDecoded()==='احمدی');
t('plain text kept', $ok->fatherNameDecoded()==='محمد');
t('no exceptions', !$ok->hasExceptions());
$ex=EstelamResult::fromReturnNode(['exceptionMessage'=>'[{"martyr":{"code":"32"}}]']);
t('exceptions decoded', $ex->hasExceptions());
t('result flag defaults false', $ok->result===false);
exit($f?1:0);
