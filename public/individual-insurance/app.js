/* ================= API helper (backend bridge) ================= */
const CSRF=(document.querySelector('meta[name="csrf-token"]')||{}).content;
async function api(url,data,method='POST'){
  const xs=(document.cookie.match(/(?:^|;\s*)XSRF-TOKEN=([^;]+)/)||[])[1];
  const headers={'Content-Type':'application/json','Accept':'application/json','X-Requested-With':'XMLHttpRequest'};
  if(xs) headers['X-XSRF-TOKEN']=decodeURIComponent(xs); else headers['X-CSRF-TOKEN']=CSRF;
  const r=await fetch(url,{method,headers,credentials:'same-origin',body:method==='GET'?undefined:JSON.stringify(data||{})});
  const j=await r.json().catch(()=>({}));
  if(!r.ok) throw j; return j;
}
/* TODO(backend) — remaining places that still use sample data instead of the API:
   Step 0: done (OtpController — Bale + SMS)
   Step 1: applyCode()                    → POST /discount/check
   Step 2: national ID: done (getEstelam3: national ID + birth date) | sheba: done (POST /inquiry/sheba → Central Bank CustomerHasShebaId)
   Steps 1–3: done (order / insured details / health — OrderController)
   Step 4: done (contract confirmation — CheckoutController)
   Step 5: video (blobURL)                → POST /orders/{id}/video
   Step 6: payBtn.onclick                 → POST /orders/{id}/pay
   Step 8: issue()                        → read policy data from the server */

/* ================= helpers ================= */
const $=s=>document.querySelector(s), $$=s=>[...document.querySelectorAll(s)];
const FA='۰۱۲۳۴۵۶۷۸۹';
const MONTHS=['فروردین','اردیبهشت','خرداد','تیر','مرداد','شهریور','مهر','آبان','آذر','دی','بهمن','اسفند'];
const fa=v=>String(v).replace(/\d/g,d=>FA[d]);
const en=v=>String(v).replace(/[۰-۹]/g,d=>FA.indexOf(d)).replace(/[٠-٩]/g,d=>'٠١٢٣٤٥٦٧٨٩'.indexOf(d));
const numf=n=>fa(Math.round(n).toLocaleString('en-US'));
const money=n=>fa(Math.round(n).toLocaleString('en-US'))+' ریال';
const show=(el,on=true)=>el.classList.toggle('hidden',!on);
const fmtC=n=>n===0?'—':(n>=1e9?fa(+(n/1e9).toFixed(2))+' میلیارد':fa(n/1e6)+' میلیون');
function msg(el,text,type){ if(!text){show(el,false);return;} el.className='msg '+type; el.textContent=(type==='ok'?'✓ ':'✕ ')+text; }
function toast(t){ const m=document.createElement('div'); m.className='sms-toast show'; m.style.top='80px'; m.innerHTML='<div class="b">'+t+'</div>'; document.body.appendChild(m); setTimeout(()=>{m.classList.remove('show');setTimeout(()=>m.remove(),500)},2600); }
function modal(html,wide){ const r=$('#modalRoot'); r.innerHTML='<div class="modal"><div class="modal-c'+(wide?' wide':'')+'">'+html+'</div></div>'; r.querySelector('.modal').addEventListener('click',e=>{if(e.target.classList.contains('modal')&&!r.dataset.lock)closeModal()}); }
function closeModal(){ $('#modalRoot').innerHTML=''; delete $('#modalRoot').dataset.lock; }

/* ===== Jalali calendar ===== */
const fl=Math.floor;
function g2j(gy,gm,gd){const gdm=[0,31,59,90,120,151,181,212,243,273,304,334];let jy=(gy<=1600)?0:979;gy-=(gy<=1600)?621:1600;const gy2=(gm>2)?(gy+1):gy;let days=(365*gy)+fl((gy2+3)/4)-fl((gy2+99)/100)+fl((gy2+399)/400)-80+gd+gdm[gm-1];jy+=33*fl(days/12053);days%=12053;jy+=4*fl(days/1461);days%=1461;if(days>365){jy+=fl((days-1)/365);days=(days-1)%365;}const jm=(days<186)?1+fl(days/31):7+fl((days-186)/30);const jd=1+((days<186)?(days%31):((days-186)%30));return [jy,jm,jd];}
function j2g(jy,jm,jd){let gy=(jy<=979)?621:1600;jy-=(jy<=979)?0:979;let days=(365*jy)+(fl(jy/33)*8)+fl(((jy%33)+3)/4)+78+jd+((jm<7)?(jm-1)*31:((jm-7)*30)+186);gy+=400*fl(days/146097);days%=146097;if(days>36524){gy+=100*fl(--days/36524);days%=36524;if(days>=365)days++;}gy+=4*fl(days/1461);days%=1461;if(days>365){gy+=fl((days-1)/365);days=(days-1)%365;}let gd=days+1;const sa=[0,31,((gy%4==0&&gy%100!=0)||(gy%400==0))?29:28,31,30,31,30,31,31,30,31,30,31];let gm;for(gm=0;gm<13;gm++){const v=sa[gm];if(gd<=v)break;gd-=v;}return [gy,gm,gd];}
const toJ=d=>g2j(d.getFullYear(),d.getMonth()+1,d.getDate());
const fmtJ=j=>fa(j[2])+' '+MONTHS[j[1]-1]+' '+fa(j[0]);
const todayJ=()=>fmtJ(toJ(new Date()));
/* Policy start: first day of the next Jalali month */
function policyDates(){ let [y,m]=toJ(new Date()); m++; if(m>12){m=1;y++;} const g=j2g(y+1,m,1); const e=new Date(g[0],g[1]-1,g[2]); e.setDate(e.getDate()-1); return {from:fmtJ([y,m,1]),to:fmtJ(toJ(e))}; }
const jal=(d,o)=>new Intl.DateTimeFormat('fa-IR-u-ca-persian',o||{year:'numeric',month:'long',day:'numeric'}).format(d);

/* ================= state & data ================= */
const S={mobile:'',otp:'',who:'self',code:'',codeOk:false,age:'19-50',fr:20,guard:'',base:true,insurer:'',plan:'standard',
  nid:'',fname:'',lname:'',father:'',gender:'',bd:'',bm:'',by:'',marital:'',height:'',weight:'',province:'',addr:'',sheba:'',bank:'',shebaOk:false,nidOk:false,
  health:{},video:false,pay:'cash',step:0,track:'',famCode:''};
/* ===== Plans / coverages / rates catalog =====
   In Laravel it comes from the database (Filament panel) as window.INS_CATALOG (built by CatalogService).
   When the page is opened without a server, this built-in default (1405 rates) is used. */
const DEFAULT_CAT={"settings": {"noBaseSurcharge": 0.2, "discount": 0.05, "validUntil": "1405"}, "ages": [["0-18", "تا ۱۸ سال", "کودک و نوجوان"], ["19-50", "۱۹ تا ۵۰ سال", "بزرگسال"], ["51-65", "۵۱ تا ۶۵ سال", "میانسال"]], "franchises": [10, 20, 30], "plans": [{"id": "basic", "name": "طرح پایه", "feat": false, "badge": null}, {"id": "standard", "name": "طرح استاندارد", "feat": true, "badge": "پیشنهادی"}, {"id": "plus", "name": "طرح پلاس", "feat": false, "badge": null}, {"id": "vip", "name": "طرح VIP", "feat": false, "badge": null}], "coverages": [{"title": "فوق تخصصی", "short": "فوق تخصصی", "hl": true, "amounts": [900000000, 1000000000, 2000000000, 4000000000]}, {"title": "بستری از محل فوق تخصصی", "short": "بستری فوق تخصصی", "hl": true, "amounts": [450000000, 500000000, 1000000000, 2000000000]}, {"title": "زایمان", "short": "زایمان", "hl": true, "amounts": [0, 0, 100000000, 180000000]}, {"title": "بستری نازایی", "short": null, "hl": false, "amounts": [0, 0, 100000000, 180000000]}, {"title": "آمبولانس داخل شهر", "short": null, "hl": false, "amounts": [20000000, 30000000, 50000000, 60000000]}, {"title": "آمبولانس خارج شهر", "short": null, "hl": false, "amounts": [10000000, 15000000, 25000000, 30000000]}, {"title": "پاراکلینیک 1", "short": "پاراکلینیک", "hl": true, "amounts": [0, 50000000, 80000000, 150000000]}, {"title": "پاراکلینیک 2", "short": null, "hl": false, "amounts": [0, 50000000, 80000000, 150000000]}, {"title": "مجاز سرپایی", "short": null, "hl": false, "amounts": [0, 30000000, 50000000, 100000000]}, {"title": "خدمات آزمایشگاهی", "short": null, "hl": false, "amounts": [0, 30000000, 50000000, 100000000]}, {"title": "ویزیت و دارو بر اساس فهرست داروهای مجاز کشور و خدمات اورژانس", "short": "ویزیت و دارو", "hl": true, "amounts": [0, 0, 50000000, 100000000]}, {"title": "سمعک", "short": null, "hl": false, "amounts": [0, 0, 50000000, 100000000]}, {"title": "دندانپزشکی صرفاً محدود به خدمات کشیدن، جرمگیری، بروساژ، ترمیم، پرکردن، درمان ریشه و روکش", "short": "دندانپزشکی", "hl": true, "amounts": [0, 0, 50000000, 100000000]}], "rates": {"0-18": {"10": [37422000, 114345000, 239085000, 270270000], "20": [35640000, 108900000, 227700000, 257400000], "30": [33858000, 103455000, 216315000, 244530000]}, "19-50": {"10": [41580000, 127050000, 265650000, 300300000], "20": [39600000, 121000000, 253000000, 286000000], "30": [37620000, 114950000, 240350000, 271700000]}, "51-65": {"10": [51975000, 158812500, 332062500, 375375000], "20": [49500000, 151250000, 316250000, 357500000], "30": [47025000, 143687500, 300437500, 339625000]}}};
const CAT=window.INS_CATALOG||DEFAULT_CAT;
const NOBASE_SURCHARGE=CAT.settings.noBaseSurcharge;   /* surcharge when no base insurance */
const DISCOUNT=CAT.settings.discount;                  /* referral-code discount */
const AGES=CAT.ages;                                   /* [key, title, subtitle] */
const FRANCHISES=CAT.franchises;
const PLANS=CAT.plans;                                 /* {id,name,feat,badge} */
const COVER=CAT.coverages.map(c=>[c.title,c.amounts]); /* [title, [amount per plan]] */
const RATES=CAT.rates;                                 /* RATES[age][franchise] = [premium per plan] */
const HL=CAT.coverages.map((c,i)=>c.hl?i:-1).filter(i=>i>=0);
const SHORT={}; CAT.coverages.forEach((c,i)=>{SHORT[i]=c.short||c.title;});
if(!AGES.some(a=>a[0]===S.age)) S.age=AGES[0][0];
if(!FRANCHISES.includes(S.fr)) S.fr=FRANCHISES.includes(20)?20:FRANCHISES[0];
if(!PLANS.some(p=>p.id===S.plan)) S.plan=(PLANS.find(p=>p.feat)||PLANS[0]).id;
const PROVINCES=['آذربایجان شرقی','آذربایجان غربی','اردبیل','اصفهان','البرز','ایلام','بوشهر','تهران','چهارمحال و بختیاری','خراسان جنوبی','خراسان رضوی','خراسان شمالی','خوزستان','زنجان','سمنان','سیستان و بلوچستان','فارس','قزوین','قم','کردستان','کرمان','کرمانشاه','کهگیلویه و بویراحمد','گلستان','گیلان','لرستان','مازندران','مرکزی','هرمزگان','همدان','یزد'];
/* Health questionnaire groups — from the disease guide of the self-declaration (sex: m = men only, f = women only) */
const QS=[{"t": "اختلالات پوستی", "d": "بیماریهای سوختگی- بیماریهای خود ایمنی مانند پسوریازیس ، پمفیگوس، لوپوس و موارد مشابه- کیست پایلونیدال- ماستکتومی-", "id": "g1"}, {"t": "اختلالات اسکلتی عضلانی", "d": "تومورهای خوش خیم یا بدخیم استخوانی- جراحیهای روی استخوان فک- بدشکلی های فک- تومور جدار قفسه سینه یا گردن (خوش خیم یا بدخیم)- بد شکلی‌های و یا اختلالات ستون فقرات- جراحی‌های ستون فقرات- کارگذاری وسیله در ستون فقرات- آرتروز مفاصل- تومور خش خیم یا بدخیم اندام فوقانی و یا تحتانی- بد شکلی‌ها و یا اختلالات انگشتان- تومور لگن یا مفصل ران- تعویض مفصل لگن- تعویض مفصل زانو- انواع قطع شدگی‌های اندام فوقانی یا تحتانی- سابقه انواع جراحی دستگاه اسکلتی عضلانی(انواع آرتروسکوپی، انواع جراحی تومورهای خوش خیم یا بدخیم، وسیله گذاری، اصلاح ساختار دستگاه اسکلتی و اندام‌ها، انواع آمپوتاسیون(قطع شدگی)،جراحی‌های فک و صورت، جراحی های سر و گردن)", "id": "g2"}, {"t": "اختلالات تنفسی", "d": "سابقه بیماریهای طبی تنفس از قبیل آسم، بیماریهای عفونی ریه، اختلالات ناشی از بیماریهای خود ایمنی- سابقه انواع جراحی دستگاه تنفسی از قبیل جراحی تومورهای خوش خیم و یا بدخیم دستگاه تنفس، ضایعات ریوی", "id": "g3"}, {"t": "اختلالات قلب و عروق", "d": "سابقه بیماریهای طبی قلب و عروقی از جمله اختلالات فشار خون، اختلالات ریتم قلبی، واریس عروق، بیماریهای مادرزادی قلبی مانند سوراخ بین بطنی و یا بین دهلیزی، نارسایی دریچه‌های قلبی- سابقه جراحی‌های قلب و عروق از جمله: آنژیو گرافی و یا آنژیوپلاستی عروق قلبی و یا سایر عروق، تعبیه پیس میکر یا باطری قلب، جراحی قلب باز، انواع جراحی دریچه های قلبی و یا بای پس، سابقه لخته عروقی", "id": "g4"}, {"t": "اختلالات خون و لنف", "d": "انواع کم خونی(فقر آهن، کمبود پلاکت و ...)- بیماریهای بدخیم و خاص خونی از جمله انواع سرطانهای خون، تالاسمی، هموفیلی- بیماریهای طحال- برداشتن طحال- پیوندهای مغز استخوان-", "id": "g5"}, {"t": "اختلالات گوارش", "d": "کولیت روده، زخم دستگاه گوارش، سندروم روده تحریک پذیر (IBS)، سابقه اسهال یا یبوست مداوم، سابقه هموروئید (بواسیر)، انواع اسکوپی و نتیجه آن، انواع فتق، سابقه انواع جراحی دستگاه گوارش از جمله معده، مری، روده و ..", "id": "g6"}, {"t": "اختلالات دستگاه ادراری", "d": "سابقه سنگهای سیستم ادراری (کلیه، حالب،مثانه و سایر بخشها )، انواع اختلال عملکردی دستگاه ادرای از جمله احتباس اداری ، بی اختیاری ادراری، تکرر ادرار- سابقه تخریب و یا خروج سنگ با هر روش، سابقه جراحیهای کلیه و مجاری ادراری، سابقه سیستوسکوپی و نتیجه حاصله", "id": "g7"}, {"t": "اختلالات دستگاه تناسلی مذکر", "d": "انواع بیماریهای دستگاه تناسلی از جمله: سابقه بیماریهای مراقبتی، بزرگی خوش خیم و یا بدخیم پروستات، احتباس، تکرر و یا بی اختیاری ادراری، اختلالات ساختاری و عملکردی دستگاه تناسلی، زخم های تناسلی، انواع جراحی سیستم تناسلی از جمله: انواع نمونه برداری، جراحی پروستات", "sex": "m", "id": "g8"}, {"t": "اختلالات دستگاه تناسلی مونث", "d": "انواع بیماریهای دستگاه تناسلی از جمله سابقه کیستهای تخمدانی، انواع مشکلات ناباروری، خونریزی غیر نرمال، سابقه بیماریهای مقاربتی، افتادگی رحم، زخم های تناسلی، تاریخ آخرین پاپ اسمیر- انواع جراحی سیستم تناسلی از جمله، کولپوسکوپی، هیستروسکوپی، کورتاژ، هیسترکتومی(برداشتن رحم)", "sex": "f", "id": "g9"}, {"t": "اختلالات غدد", "d": "پرکاری یا کم کاری تیروئید، افزایش و کاهش وزن، اختلالات رشد جسمی، ذهنی و قدی در کودکان و نوجوانان، تعریق بیش از حد، انواع تومور خوش خیم و یا بدخیم تیروئید و سایر غدد، اختلال تعادل- انواع جراحی غدد از جمله نمونه برداری، برداشتن تیروئید یا پاراتیروئید", "id": "g10"}, {"t": "اختلالات دستگاه عصبی", "d": "انواع اختلالات طبی دستگاه عصبی از جمله: گزگز، بی حسی و ضعف، کاهش یا عدم توانایی حرکتی، اختلال تکلم، بی اختیاری ادراری، اختلال بینایی، اختلال تعادل، انواع تومور خوش خیم ویا بدخیم سیستم عصبی، سابقه لخته داخل مغز، سردرد، کمر درد، سابقه ضربه سر و یا سایر بخشهای دستگاه عصبی- سابقه انواع جراحی مغز و اعصاب از جمله: جراحی انواع تومور مغز و اعصاب، نمونه برداری، جراحی های عروق مغزی، آنژیو گرافی و آنژیوپلاستی عروق مغز و گردن، جراحی دیسک ستون فقرات، سابقه کارگذاری وسیله در ستون فقرات، جراحی های نخاع، تزریق ماده بی‌حسی در ستون فقرات جهت کاهش درد", "id": "g11"}, {"t": "اختلالات سیستم بینایی", "d": "سابقه تاری دید،ضعف بینایی، استرابیسم(لوچی)، آب مروارید، انواع تومورهای خوش خیم و بدخیم، شالازیون، بیماریهای شبکیه، سابقه ضایعات قرنیه یا شبکیه، افتادگی پلک- انواع جراحی‌های چشم از جمله، تزریق آواستین، پروتز چشمی، آب مروارید، آب سیاه", "id": "g12"}, {"t": "اختلالات شنوایی", "d": "کم شنوایی، استفاده از سمعک، سابقه کاشت حلزون، سابقه توده های خوش خیم یا بد خیم چشم", "id": "g13"}, {"t": "بیماری‌های دهان و دندان", "d": "پوسیدگی دندان، التهاب لثه، بیماری پریودنتال(عفونت و نخریب بافت های نگهدارنده دندان)، آبسه دندان، زخم های دهانی، خشکی دهان، سرطان دهان", "id": "g14"}, {"t": "ژنتیک و بیماری‌های ارثی", "d": "تالاسمی، هموفیلی، کم خونی داسی شکل، فنیل کتونوری، تریزومی21، تریزومی 18، تریزومی13، سندروم مارفان", "id": "g15"}];
const BANKS={'017':'بانک ملی ایران','018':'بانک تجارت','012':'بانک ملت','056':'بانک سامان','054':'بانک پارسیان','019':'بانک صادرات','015':'بانک سپه','057':'بانک پاسارگاد','013':'بانک رفاه کارگران','014':'بانک مسکن','055':'بانک اقتصاد نوین','021':'پست بانک ایران'};
const NAMES=[['محمد','رضایی','حسن'],['زهرا','احمدی','علی'],['علی','کریمی','رضا'],['مریم','حسینی','محمود'],['حسین','موسوی','اکبر'],['سارا','نوری','جعفر']]; /* TODO(backend): استعلام ثبت احوال */

/* validators */
function validNid(c){ if(!/^\d{10}$/.test(c)||/^(\d)\1{9}$/.test(c))return false; let s=0; for(let i=0;i<9;i++)s+=(+c[i])*(10-i); const r=s%11,k=+c[9]; return r<2?k===r:k===11-r; }
function nidFrom9(n9){ let s=0; for(let i=0;i<9;i++)s+=(+n9[i])*(10-i); const r=s%11; return n9+(r<2?r:11-r); }
const mod97=str=>{let r=0;for(const ch of str)r=(r*10+ +ch)%97;return r};
function validSheba(v){ if(!/^IR\d{24}$/i.test(v))return false; const t=v.slice(4)+'1827'+v.slice(2,4); return mod97(t)===1; }
function makeSheba(bban){ const chk=98-mod97(bban+'182700'); return 'IR'+String(chk).padStart(2,'0')+bban; }
const validMobile=v=>/^09\d{9}$/.test(v);

/* ================= navigation ================= */
const SCREENS=['login','wizard','status','issued'];
function screen(n){ SCREENS.forEach(s=>show($('#s-'+s),s===n)); window.scrollTo({top:0,behavior:'smooth'}); }
const STEPS=['انتخاب طرح','مشخصات','پرسشنامه سلامت','تأیید سفارش','ارسال فیلم','پرداخت'];
function go(n){
  S.step=n; screen('wizard');
  $$('.panel').forEach(p=>show(p,+p.dataset.step===n));
  $('#stepper').innerHTML=STEPS.map((t,i)=>`<div class="st ${i+1<n?'done':i+1===n?'cur':''}" ${i+1<n?`data-go="${i+1}"`:''}><div class="dot">${i+1<n?'✓':fa(i+1)}</div><div class="t">${t}</div></div>`).join('');
  if(n===3)renderQs(); if(n===4)renderReview(); if(n===5){$('#scrName').textContent=(S.fname+' '+S.lname).trim()||'…';$('#scrDate').textContent=todayJ();} if(n===6)renderPay();
  renderSum(); window.scrollTo({top:0,behavior:'smooth'});
}
document.addEventListener('click',e=>{ const g=e.target.closest('[data-go]'); if(g){go(+g.dataset.go);} const t=e.target.closest('[data-terms]'); if(t){e.preventDefault();terms(t.dataset.terms);} });

/* ================= STEP 0 login ================= */
const otpBox=$('#otp'); let otpTimer;
otpBox.innerHTML=Array.from({length:6},(_,i)=>`<input inputmode="numeric" maxlength="1" data-i="${i}">`).join('');
const otpIn=[...otpBox.children];
$('#mobile').addEventListener('input',e=>{e.target.value=en(e.target.value).replace(/\D/g,'');show($('#mobileErr'),false)});
$('#mobile').addEventListener('keydown',e=>{if(e.key==='Enter')$('#sendOtp').click()});
/* LIVE mode: when window.INS_API is defined, the OTP is sent by the server (Bale/SMS) and verified there.
   Without a server (demo mode) the code is shown on screen. */
const LIVE=!!window.INS_API;
const otpClear=()=>{ otpIn.forEach(i=>{i.value='';i.classList.remove('filled')}); $('#verifyOtp').disabled=true; };
const errText=e=>(e&&e.message)||'ارتباط با سرور برقرار نشد. دوباره تلاش کنید.';
async function requestOtp(){
  if(!LIVE){ S.otp=String(Math.floor(100000+Math.random()*900000)); sendToast(); startTimer(120); return true; }
  const r=await api(INS_API.otpSend,{mobile:S.mobile});
  startTimer(r.resend_in||120); return true;
}
$('#sendOtp').onclick=async()=>{
  const m=$('#mobile').value; const err=$('#mobileErr');
  if(!validMobile(m)){err.textContent='شماره همراه باید ۱۱ رقم و با ۰۹ شروع شود.';show(err);return;}
  S.mobile=m; const btn=$('#sendOtp'); btn.disabled=true;
  try{ await requestOtp(); $('#otpTo').textContent=fa(m); show($('#lg-1'),false); show($('#lg-2')); otpClear(); otpIn[0].focus(); }
  catch(e){ err.textContent=errText(e); show(err); }
  finally{ btn.disabled=false; }
};
function sendToast(){ $('#smsCode').textContent=fa(S.otp); const t=$('#smsToast'); t.classList.add('show'); clearTimeout(t._h); t._h=setTimeout(()=>t.classList.remove('show'),12000); }
function startTimer(s=120){ clearInterval(otpTimer); show($('#resend'),false); show($('#otpTimer'));
  const tick=()=>{ $('#otpTimer').textContent='ارسال مجدد کد تا '+fa(String(Math.floor(s/60)).padStart(2,'0')+':'+String(s%60).padStart(2,'0'))+' دیگر'; if(s--<=0){clearInterval(otpTimer);show($('#otpTimer'),false);show($('#resend'));} }; tick(); otpTimer=setInterval(tick,1000); }
$('#resend').onclick=async()=>{ try{ await requestOtp(); otpClear(); toast('کد جدید ارسال شد'); }catch(e){ toast(errText(e)); } };
$('#editMobile').onclick=()=>{show($('#lg-2'),false);show($('#lg-1'));clearInterval(otpTimer);$('#smsToast').classList.remove('show')};
otpIn.forEach((inp,i)=>{
  inp.addEventListener('input',()=>{ inp.value=en(inp.value).replace(/\D/g,'').slice(-1); inp.classList.toggle('filled',!!inp.value); if(inp.value&&i<5)otpIn[i+1].focus(); chkOtp(); });
  inp.addEventListener('keydown',e=>{ if(e.key==='Backspace'&&!inp.value&&i>0)otpIn[i-1].focus(); if(e.key==='Enter')$('#verifyOtp').click(); });
  inp.addEventListener('paste',e=>{ e.preventDefault(); const d=en(e.clipboardData.getData('text')).replace(/\D/g,'').slice(0,6); d.split('').forEach((c,k)=>{otpIn[k].value=c;otpIn[k].classList.add('filled')}); chkOtp(); });
});
const otpVal=()=>otpIn.map(i=>i.value).join('');
function chkOtp(){ $('#verifyOtp').disabled=otpVal().length<6; show($('#otpErr'),false); }
function otpFail(msg){ const e=$('#otpErr'); e.textContent=msg||'کد واردشده صحیح نیست. دوباره تلاش کنید.'; show(e); otpBox.classList.remove('shake'); void otpBox.offsetWidth; otpBox.classList.add('shake'); }
$('#verifyOtp').onclick=async()=>{
  const btn=$('#verifyOtp'); btn.disabled=true;
  try{
    if(LIVE){ await api(INS_API.otpVerify,{mobile:S.mobile,code:otpVal()}); }
    else if(otpVal()!==S.otp){ otpFail(); btn.disabled=false; return; }
  }catch(e){ otpFail(errText(e)); btn.disabled=false; return; }
  clearInterval(otpTimer); $('#smsToast').classList.remove('show');
  $('#userMobile').textContent=fa(S.mobile); show($('#userChip')); $('#mob2').value=S.mobile; go(1); toast('✓ ورود با موفقیت انجام شد');
};

/* ================= STEP 1 ================= */
$('#whoSeg').onclick=e=>{const b=e.target.closest('button');if(!b)return;S.who=b.dataset.v;$$('#whoSeg button').forEach(x=>x.classList.toggle('on',x===b));renderSum();};
$('#ages').innerHTML=AGES.map(a=>`<div class="opt ${a[0]===S.age?'on':''}" data-v="${a[0]}">${a[1]}<small>${a[2]}</small></div>`).join('');
$('#ages').onclick=e=>{const o=e.target.closest('.opt');if(!o)return;S.age=o.dataset.v;$$('#ages .opt').forEach(x=>x.classList.toggle('on',x===o));show($('#guardianBox'),S.age==='0-18');renderPlans();v1();};
$('#guardSheba').addEventListener('input',e=>{ e.target.value=en(e.target.value).toUpperCase().replace(/[^A-Z0-9]/g,''); const v=e.target.value; S.guard=v;
  if(v.length<26){msg($('#guardMsg'),'','');e.target.className='inp num';} else if(validSheba(v)){e.target.className='inp num ok';msg($('#guardMsg'),'شماره شبا معتبر است.','ok');} else {e.target.className='inp num err';msg($('#guardMsg'),'شماره شبا معتبر نیست.','err');} show($('#guardMsg'),v.length>=26); v1(); });
$('#baseSeg').onclick=e=>{const b=e.target.closest('button');if(!b)return;S.base=b.dataset.v==='1';$$('#baseSeg button').forEach(x=>x.classList.toggle('on',x===b));show($('#insurerBox'),S.base);show($('#noBaseNote'),!S.base);renderPlans();v1();};
$('#insurer').onchange=e=>{S.insurer=e.target.value;v1();renderSum();};
$('#discBtn').onclick=applyCode;
$('#discCode').addEventListener('keydown',e=>{if(e.key==='Enter')applyCode()});
function applyCode(){ const c=$('#discCode').value.trim().toUpperCase(); const m=$('#discMsg'); if(!c){return;}
  if(/^AT-[A-Z0-9]{4,}$/.test(c)){S.code=c;S.codeOk=true;m.className='msg ok';m.textContent='✓ کد تخفیف معتبر است — '+fa(Math.round(DISCOUNT*100))+'٪ تخفیف روی طرح‌ها اعمال شد.';}
  else{S.code='';S.codeOk=false;m.className='msg err';m.textContent='✕ کد واردشده معتبر نیست یا مهلت استفاده از آن به پایان رسیده است.';}
  show(m);renderPlans();renderSum(); }
function planPrice(p){ const i=PLANS.indexOf(p); const base=RATES[S.age][S.fr][i]; const full=Math.round(S.base?base:base*(1+NOBASE_SURCHARGE)); return {base,full,final:S.codeOk?Math.round(full*(1-DISCOUNT)):full}; }
function renderPlans(){ const i0=0; $('#plans').innerHTML=PLANS.map((p,i)=>{const pr=planPrice(p);const off=!(pr.final>0); return `<div class="plan ${p.feat?'feat':''} ${S.plan===p.id?'on':''} ${off?'off':''}" data-id="${p.id}">${p.badge?`<span class="badge">${p.badge}</span>`:''}<h3>${p.name}</h3><div class="cap">فرانشیز ${fa(S.fr)}٪</div>
 <div class="pr">${S.codeOk&&!off?`<s>${numf(pr.full)} ریال</s>`:'<s style="visibility:hidden">0</s>'}${off?'<b style="font-size:16px">نرخ تعریف نشده</b>':`<b>${numf(pr.final)}</b> <span>ریال در سال</span>`}</div>
 <ul>${HL.map(k=>{const v=COVER[k][1][i];return `<li class="${v?'':'no'}"><svg width="16" height="16"><use href="#${v?'i-check':'i-info'}"/></svg><span>${SHORT[k]}: <b>${v?fmtC(v):'شامل نمی‌شود'}</b></span></li>`}).join('')}</ul><div class="pick">${S.plan===p.id?'✓ انتخاب شد':'انتخاب این طرح'}</div></div>`}).join(''); }
$('#plans').onclick=e=>{const p=e.target.closest('.plan');if(!p)return;S.plan=p.dataset.id;renderPlans();renderSum();v1();};
$('#frSeg').innerHTML=FRANCHISES.map(f=>`<button data-v="${f}" class="${f===S.fr?'on':''}">فرانشیز ${fa(f)}٪</button>`).join('');
$('#frSeg').onclick=e=>{const b=e.target.closest('button');if(!b)return;S.fr=+b.dataset.v;$$('#frSeg button').forEach(x=>x.classList.toggle('on',x===b));renderPlans();renderSum();};
$('#coverBtn').onclick=()=>{ const head='<tr><th>تعهد (ریال، سالیانه)</th>'+PLANS.map(p=>`<th>${p.name}</th>`).join('')+'</tr>';
  const body=COVER.map(c=>'<tr><td>'+c[0]+'</td>'+c[1].map(v=>`<td class="${v?'':'zero'}">${v?fa(v.toLocaleString('en-US')):'—'}</td>`).join('')+'</tr>').join('');
  const prem='<tr class="prem"><td>حق بیمه سالیانه — فرانشیز '+fa(S.fr)+'٪ ('+AGES.find(a=>a[0]===S.age)[1]+')</td>'+PLANS.map((p,i)=>`<td>${fa(planPrice(p).final.toLocaleString('en-US'))}</td>`).join('')+'</tr>';
  modal('<h3>جدول تعهدات و حق بیمه — '+fa(CAT.settings.validUntil)+'</h3><div class="tbl-w" style="box-shadow:none"><table class="tbl cover">'+head+body+prem+'</table></div><p class="hint" style="margin:10px 0">اعتبار نرخ‌های اعلامی تا پایان سال '+fa(CAT.settings.validUntil)+' است. نرخ‌ها سالیانه و به ریال است. حق‌بیمه متقاضیان فاقد پوشش بیمه‌گر پایه، با احتساب '+fa(Math.round(NOBASE_SURCHARGE*100))+' درصد اضافه نرخ اعمال می‌گردد.</p><button class="btn btn-gold btn-block" onclick="closeModal()">بستن</button>',true); };
function v1(){ const ok=S.plan&&planPrice(planOf()).final>0&&(!S.base||S.insurer)&&(S.age!=='0-18'||validSheba(S.guard)); $('#n1').disabled=!ok; }
/* Steps 1–3 → server: persist the draft order (LIVE mode only) */
async function guarded(btn,fn,next){ if(!LIVE){go(next);return;} btn.disabled=true; try{ await fn(); go(next); }catch(e){ toast(errText(e)); if(e&&e.step&&e.step!==S.step) go(e.step); }finally{ btn.disabled=false; } }
$('#n1').onclick=()=>guarded($('#n1'),async()=>{ const r=await api(INS_API.orders,{plan:S.plan,age:S.age,franchise:S.fr,has_base:S.base,insurer:S.base?S.insurer:null,guardian_sheba:S.age==='0-18'?S.guard:null,discount_code:S.codeOk?S.code:null}); S.track=r.tracking_code; },2);

/* ================= STEP 2 ================= */
$('#bd').innerHTML='<option value="">روز</option>'+Array.from({length:31},(_,i)=>`<option value="${i+1}">${fa(i+1)}</option>`).join('');
$('#bm').innerHTML='<option value="">ماه</option>'+MONTHS.map((m,i)=>`<option value="${i+1}">${m}</option>`).join('');
$('#by').innerHTML='<option value="">سال</option>'+Array.from({length:110},(_,i)=>`<option value="${1405-i}">${fa(1405-i)}</option>`).join('');
$('#prov').innerHTML='<option value="">انتخاب استان…</option>'+PROVINCES.map(p=>`<option>${p}</option>`).join('');
['bd','bm','by'].forEach(id=>$('#'+id).onchange=e=>{S[id]=e.target.value;v2();});
$('#prov').onchange=e=>{S.province=e.target.value;v2();};
$('#marSeg').onclick=e=>{const b=e.target.closest('button');if(!b)return;S.marital=b.dataset.v;$$('#marSeg button').forEach(x=>x.classList.toggle('on',x===b));v2();};
$('#genSeg').onclick=e=>{const b=e.target.closest('button');if(!b)return;S.gender=b.dataset.v;$$('#genSeg button').forEach(x=>x.classList.toggle('on',x===b));v2();};
$('#addr').oninput=e=>{S.addr=e.target.value.trim();v2();};
['height','weight'].forEach(id=>$('#'+id).oninput=e=>{e.target.value=en(e.target.value).replace(/\D/g,'').slice(0,3);S[id]=e.target.value;v2();});
function bmi(){ const h=+S.height,w=+S.weight; return (h>=50&&w>=2)?w/Math.pow(h/100,2):0; }
$('#mob2').oninput=e=>{e.target.value=en(e.target.value).replace(/\D/g,'');const v=e.target.value,ok=validMobile(v);e.target.className='inp num '+(v.length<11?'':ok?'ok':'err');msg($('#mob2Msg'),ok?'':'شماره همراه معتبر نیست.',ok?'':'err');show($('#mob2Msg'),v.length===11&&!ok);v2();};
let nidSeq=0;
const nidReset=()=>{ S.nidOk=false; S.shebaOk=false; show($('#shebaCard'),false); S.fname=S.lname=S.father=''; ['fname','lname','father'].forEach(k=>$('#'+k).value=''); };
/* Civil-registry inquiry: LIVE mode asks the server (national ID + birth date → getEstelam3); demo mode uses sample data */
function runNidInquiry(){ const v=S.nid, box=$('#nid'), seq=++nidSeq; nidReset();
  if(v.length<10){box.className='inp num';show($('#nidMsg'),false);show($('#nidSpin'),false);v2();return;}
  if(!validNid(v)){box.className='inp num err';show($('#nidMsg'));msg($('#nidMsg'),'کد ملی معتبر نیست.','err');show($('#nidSpin'),false);v2();return;}
  if(LIVE&&!(S.bd&&S.bm&&S.by)){box.className='inp num';show($('#nidSpin'),false);show($('#nidMsg'));$('#nidMsg').className='msg';$('#nidMsg').textContent='برای استعلام، تاریخ تولد را هم انتخاب کنید.';v2();return;}
  box.className='inp num';show($('#nidSpin')); show($('#nidMsg'),false);
  const done=n=>{ S.fname=n[0];S.lname=n[1];S.father=n[2]||'';S.nidOk=true; $('#fname').value=S.fname;$('#lname').value=S.lname;$('#father').value=S.father; show($('#nidSpin'),false); box.className='inp num ok'; show($('#nidMsg')); msg($('#nidMsg'),'استعلام از ثبت احوال انجام شد؛ نام، نام خانوادگی و نام پدر تکمیل گردید.','ok'); v2(); if(S.sheba&&S.sheba.length===26) runShebaInquiry(); };
  if(!LIVE){ setTimeout(()=>{ if(seq!==nidSeq)return; done(NAMES[+v[9]%NAMES.length]); },1100); return; }
  const bdate=S.by+String(S.bm).padStart(2,'0')+String(S.bd).padStart(2,'0');
  api(INS_API.inquiryNid,{nin:v,birth_date:bdate}).then(r=>{ if(seq!==nidSeq)return; const p=r.person||{}; done([p.name,p.family,p.father_name]); })
   .catch(e=>{ if(seq!==nidSeq)return; show($('#nidSpin'),false); box.className='inp num err'; show($('#nidMsg')); msg($('#nidMsg'),errText(e),'err'); v2(); }); }
$('#nid').oninput=e=>{ const v=en(e.target.value).replace(/\D/g,''); e.target.value=v; S.nid=v; runNidInquiry(); };
if(LIVE) ['bd','bm','by'].forEach(id=>$('#'+id).addEventListener('change',()=>{ if(S.nid&&S.nid.length===10) runNidInquiry(); }));
/* Sheba ownership check: LIVE mode asks the server (national ID + Sheba → Central Bank); demo mode uses sample data */
let shebaSeq=0;
function runShebaInquiry(){ const v=S.sheba, box=$('#sheba'), seq=++shebaSeq; S.shebaOk=false; show($('#shebaCard'),false);
  if(v.length<26){box.className='inp num';show($('#shebaMsg'),false);show($('#shebaSpin'),false);v2();return;}
  if(!validSheba(v)){box.className='inp num err';show($('#shebaMsg'));msg($('#shebaMsg'),'شماره شبا معتبر نیست.','err');show($('#shebaSpin'),false);v2();return;}
  if(LIVE&&!S.nidOk){box.className='inp num';show($('#shebaSpin'),false);show($('#shebaMsg'));$('#shebaMsg').className='msg';$('#shebaMsg').textContent='ابتدا کد ملی و تاریخ تولد را استعلام کنید.';v2();return;}
  show($('#shebaSpin'));show($('#shebaMsg'),false);
  const ok=()=>{ if(seq!==shebaSeq)return; S.bank=BANKS[v.slice(4,7)]||'بانک عامل'; S.shebaOk=true; show($('#shebaSpin'),false); box.className='inp num ok'; $('#shebaInfo').innerHTML=`استعلام شبا موفق — <b>${S.bank}</b>`+(S.fname?` — به نام <b>${S.fname} ${S.lname}</b>`:''); show($('#shebaCard')); v2(); };
  if(!LIVE){ setTimeout(ok,1100); return; }
  api(INS_API.inquirySheba,{nin:S.nid,sheba:v}).then(ok)
   .catch(e=>{ if(seq!==shebaSeq)return; show($('#shebaSpin'),false); box.className='inp num err'; show($('#shebaMsg')); msg($('#shebaMsg'),errText(e),'err'); v2(); }); }
$('#sheba').oninput=e=>{ const v=en(e.target.value).toUpperCase().replace(/[^A-Z0-9]/g,''); e.target.value=v; S.sheba=v; runShebaInquiry(); };
function v2(){ const b=bmi(), hOk=+S.height>=100&&+S.height<=230, wOk=+S.weight>=10&&+S.weight<=300;
  const bad=hOk&&wOk&&b>35; show($('#bmiBad'),bad); show($('#bmiInfo'),hOk&&wOk&&!bad); $('#bmiVal').textContent=hOk&&wOk?fa(b.toFixed(1)):'';
  const ok=S.nidOk&&validMobile($('#mob2').value)&&S.gender&&S.bd&&S.bm&&S.by&&S.marital&&hOk&&wOk&&!bad&&S.province&&S.addr.length>=8&&S.shebaOk; $('#n2').disabled=!ok; }
$('#n2').onclick=()=>guarded($('#n2'),()=>api(INS_API.orders+'/'+S.track+'/insured',{nin:S.nid,birth_date:S.by+String(S.bm).padStart(2,'0')+String(S.bd).padStart(2,'0'),gender:S.gender,marital:S.marital,height:+S.height,weight:+S.weight,contact_mobile:$('#mob2').value,province:S.province,address:S.addr,sheba:S.sheba},'PUT'),3);

/* ================= STEP 3 ================= */
const qsFor=()=>QS.filter(q=>!q.sex||(q.sex==='m'&&S.gender==='مرد')||(q.sex==='f'&&S.gender==='زن'));
function renderQs(){ const bd=`${fa(S.by)}/${fa(String(S.bm).padStart(2,'0'))}/${fa(String(S.bd).padStart(2,'0'))}`;
  $('#autoInfo').innerHTML=`<div class="rv-h">اطلاعات تکمیل‌شده خودکار (از مرحله قبل) <button data-go="2">ویرایش</button></div><dl>
   <div><dt>نام و نام خانوادگی</dt><dd>${S.fname} ${S.lname}</dd></div><div><dt>نام پدر</dt><dd>${S.father}</dd></div>
   <div><dt>کد ملی</dt><dd class="num">${fa(S.nid)}</dd></div><div><dt>تاریخ تولد</dt><dd>${bd}</dd></div>
   <div><dt>جنسیت</dt><dd>${S.gender}</dd></div><div><dt>وضعیت تأهل</dt><dd>${S.marital}</dd></div>
   <div><dt>قد / وزن</dt><dd>${fa(S.height)} سانتی‌متر / ${fa(S.weight)} کیلوگرم</dd></div><div><dt>شاخص توده بدنی (BMI)</dt><dd>${fa(bmi().toFixed(1))}</dd></div>
   <div><dt>استان محل سکونت</dt><dd>${S.province}</dd></div><div><dt>تلفن همراه</dt><dd class="num">${fa($('#mob2').value)}</dd></div></dl>`;
  $('#qs').innerHTML=qsFor().map(q=>`<div class="q ${S.health[q.id]==='1'?'yes y':''}" data-id="${q.id}"><div class="qt"><b>${q.t}</b><span class="qs">آیا سابقه یا ابتلا به موارد این گروه را دارید؟</span><details><summary>مشاهده موارد این گروه</summary><p>${q.d}</p></details></div><div class="seg"><button data-v="0" class="${S.health[q.id]==='0'?'on':''}">خیر</button><button data-v="1" class="${S.health[q.id]==='1'?'on':''}">بله</button></div></div>`).join(''); v3(); }
$('#qs').onclick=e=>{ const b=e.target.closest('.seg button');if(!b)return; const q=b.closest('.q'),id=q.dataset.id,v=b.dataset.v; S.health[id]=v;
  q.querySelectorAll('.seg button').forEach(x=>x.classList.toggle('on',x===b)); q.classList.toggle('yes',v==='1'); q.classList.toggle('y',v==='1'); v3(); };
function v3(){ const list=qsFor(); const ans=list.every(q=>S.health[q.id]!==undefined); const ys=list.filter(q=>S.health[q.id]==='1');
  show($('#hY'),ys.length>0); $('#hYlist').innerHTML=ys.map(q=>'• '+q.t).join('<br>'); $('#n3').disabled=!(ans&&!ys.length); }
$('#n3').onclick=()=>guarded($('#n3'),()=>api(INS_API.orders+'/'+S.track+'/health',{answers:Object.fromEntries(qsFor().map(q=>[q.id,S.health[q.id]]))}),4);

/* ================= STEP 4 ================= */
const planOf=()=>PLANS.find(p=>p.id===S.plan);
function renderReview(){ const p=planOf(),pr=planPrice(p),ag=AGES.find(a=>a[0]===S.age),pd=policyDates(),i=PLANS.indexOf(p);
  $('#review').innerHTML=`
  <div class="rv"><div class="rv-h">طرح انتخابی <button data-go="1">ویرایش</button></div><dl>
   <div><dt>طرح</dt><dd>${p.name}</dd></div><div><dt>سقف تعهد فوق تخصصی</dt><dd>${fmtC(COVER[0][1][i])} ریال</dd></div>
   <div><dt>خرید برای</dt><dd>${S.who==='self'?'خودم':'فرد دیگر'}</dd></div><div><dt>بازه سنی</dt><dd>${ag[1]}</dd></div>
   <div><dt>فرانشیز</dt><dd>${fa(S.fr)} درصد</dd></div><div><dt>بیمه پایه</dt><dd>${S.base?S.insurer:'ندارد ('+fa(Math.round(NOBASE_SURCHARGE*100))+'٪ اضافه نرخ)'}</dd></div>
   <div><dt>مدت بیمه‌نامه</dt><dd>یک سال شمسی (${pd.from} تا ${pd.to})</dd></div>
   <div><dt>حق بیمه سالیانه</dt><dd>${money(pr.final)}${S.codeOk?' <span class="chip ok">'+fa(Math.round(DISCOUNT*100))+'٪ تخفیف</span>':''}</dd></div></dl>
   <div style="padding:0 16px 14px"><button class="btn btn-ghost btn-sm" onclick="$('#coverBtn').click()">مشاهده جدول کامل تعهدات</button></div></div>
  <div class="rv"><div class="rv-h">مشخصات بیمه‌شده <button data-go="2">ویرایش</button></div><dl>
   <div><dt>نام و نام خانوادگی</dt><dd>${S.fname} ${S.lname}</dd></div><div><dt>نام پدر</dt><dd>${S.father}</dd></div>
   <div><dt>کد ملی</dt><dd class="num">${fa(S.nid)}</dd></div><div><dt>تلفن همراه</dt><dd class="num">${fa($('#mob2').value)}</dd></div>
   <div><dt>تاریخ تولد</dt><dd>${fa(S.by)}/${fa(String(S.bm).padStart(2,'0'))}/${fa(String(S.bd).padStart(2,'0'))}</dd></div><div><dt>جنسیت / تأهل</dt><dd>${S.gender} / ${S.marital}</dd></div>
   <div><dt>قد / وزن</dt><dd>${fa(S.height)} سانتی‌متر / ${fa(S.weight)} کیلوگرم</dd></div><div><dt>استان</dt><dd>${S.province}</dd></div>
   <div><dt>حساب بانکی</dt><dd>${S.bank} <span class="num hint">${fa(S.sheba.slice(0,8))}…</span></dd></div>
   <div style="grid-column:1/-1"><dt>نشانی</dt><dd>${S.addr}</dd></div></dl></div>
  <div class="rv"><div class="rv-h">پرسشنامه سلامت <button data-go="3">ویرایش</button></div><dl><div style="grid-column:1/-1"><dt>نتیجه خوداظهاری</dt><dd>عدم سابقه بیماری در ${fa(qsFor().length)} گروه پرسش‌شده</dd></div></dl></div>`;
  $('#agree').checked=false; $('#n4').disabled=true; }
$('#agree').onchange=e=>$('#n4').disabled=!e.target.checked;
$('#n4').onclick=()=>guarded($('#n4'),()=>api(INS_API.orders+'/'+S.track+'/contract',{accepted:true}),5);
function terms(k){ const g=k==='general'; const t=document.getElementById('tpl-'+k);
  modal(`<h3>${g?'شرایط عمومی':'شرایط خصوصی'} قرارداد بیمه درمان تکمیلی انفرادی</h3><div class="terms">${t?t.innerHTML:''}</div><button class="btn btn-gold btn-block" style="margin-top:14px" onclick="closeModal()">متوجه شدم</button>`,true); }

/* ================= STEP 5 camera ================= */
let stream,recorder,chunks=[],recTimer,recSec=0,blobURL;
const camBtns=['camOpen','camRecBtn','camStop','camRetry'];
function camUI(open,rec,done){ show($('#camOpen'),!open&&!done); show($('#camRecBtn'),open&&!rec&&!done); show($('#camStop'),rec); show($('#camRetry'),done); show($('#camPh'),!open&&!done); show($('#camVid'),open||done); show($('#camFace'),open&&!done); show($('#camRec'),rec); $('#n5').disabled=!done; }
$('#camOpen').onclick=async()=>{
  const m=$('#camMsg'); show(m,false);
  try{ stream=await navigator.mediaDevices.getUserMedia({video:{facingMode:'user'},audio:true}); const v=$('#camVid'); v.classList.remove('playback'); v.muted=true; v.srcObject=stream; v.removeAttribute('src'); camUI(true,false,false); }
  catch(err){ m.className='msg err'; m.style.display='flex'; m.innerHTML='✕ دسترسی به دوربین ممکن نشد. اجازه دسترسی مرورگر را بررسی کنید.<br><button class="btn btn-ghost btn-sm" style="margin-top:8px" id="simCam">ادامه با شبیه‌سازی (فقط دمو)</button>'; show(m); $('#simCam').onclick=()=>{S.video=true;show(m,false);simDone();}; } };
function simDone(){ $('#camPh').innerHTML='<div style="font-size:46px">✅</div><p style="margin-top:6px">فیلم نمونه (شبیه‌سازی) ثبت شد</p>'; show($('#camPh')); show($('#camVid'),false); show($('#camOpen'),false); show($('#camRecBtn'),false); show($('#camStop'),false); show($('#camFace'),false); show($('#camRetry')); $('#n5').disabled=false; S.video=true; }
$('#camRecBtn').onclick=()=>{ chunks=[]; recSec=0; $('#camT').textContent='۰۰:۰۰';
  try{ recorder=new MediaRecorder(stream); recorder.ondataavailable=e=>e.data.size&&chunks.push(e.data); recorder.onstop=()=>{ blobURL=URL.createObjectURL(new Blob(chunks,{type:recorder.mimeType||'video/webm'})); stopStream(); const v=$('#camVid'); v.srcObject=null; v.src=blobURL; v.muted=false; v.controls=true; v.classList.add('playback'); v.play().catch(()=>{}); S.video=true; camUI(false,false,true); }; recorder.start(); }catch(e){}
  camUI(true,true,false); $('#camStop').disabled=true; clearInterval(recTimer);
  recTimer=setInterval(()=>{recSec++;$('#camT').textContent=fa(String(Math.floor(recSec/60)).padStart(2,'0')+':'+String(recSec%60).padStart(2,'0')); $('#camStop').disabled=recSec<10; if(recSec>=60)$('#camStop').click();},1000); };
$('#camStop').onclick=()=>{ clearInterval(recTimer); if(recorder&&recorder.state!=='inactive')recorder.stop(); else{stopStream();simDone();} };
$('#camRetry').onclick=()=>{ S.video=false; const v=$('#camVid'); v.controls=false; v.removeAttribute('src'); $('#camPh').innerHTML='<svg width="54" height="54" style="color:var(--gold-l)"><use href="#i-cam"/></svg><p style="margin-top:8px">برای شروع، دوربین را باز کنید</p>'; camUI(false,false,false); $('#camOpen').click(); };
function stopStream(){ stream&&stream.getTracks().forEach(t=>t.stop()); }
$('#n5').onclick=()=>{stopStream();go(6)};

/* ================= STEP 6 pay ================= */
function renderPay(){ const t=planPrice(planOf()).final; $('#cashAmt').textContent=money(t); $('#instAmt').textContent=money(t); show($('#instBox'),S.pay==='inst'); }
$('#payOpts').onclick=e=>{const o=e.target.closest('.pay-opt');if(!o)return;S.pay=o.dataset.v;$$('.pay-opt').forEach(x=>x.classList.toggle('on',x===o));renderPay();};
$('#payBtn').onclick=()=>{ const t=planPrice(planOf()).final, cash=S.pay==='cash';
  /* TODO(backend): POST /orders/{id}/pay → cash: company payment gateway | installments: Mehr Iran Qarz-al-Hasna bank loan gateway */
  $('#modalRoot').dataset.lock='1'; modal(`<div style="text-align:center"><h3>${cash?'انتقال به درگاه پرداخت':'انتقال به درگاه بانک قرض‌الحسنه مهر ایران'}</h3><div class="spin"></div><p class="hint">${cash?'در حال اتصال به درگاه پرداخت شرکت…':'در حال اتصال به سامانه وام بانک قرض‌الحسنه مهر ایران…'}</p><p style="margin-top:8px">مبلغ حق بیمه: <b>${money(t)}</b></p></div>`);
  setTimeout(()=>{ modal(`<div style="text-align:center"><div style="font-size:54px">✅</div><h3>${cash?'پرداخت با موفقیت انجام شد':'درخواست وام با موفقیت ثبت شد'}</h3><p class="hint">در حال ثبت پرونده و ارسال به کارتابل کارشناسان…</p></div>`); $('#modalRoot').dataset.lock='1'; },2200);
  setTimeout(()=>{ closeModal(); S.track='AT-'+Math.floor(10000000+Math.random()*89999999); $('#trackCode').textContent=fa(S.track); $('#tlPay').textContent=(cash?'پرداخت نقدی':'پرداخت اقساطی (وام بانک مهر ایران)')+' — '+money(t)+' — '+todayJ(); S.step=7; screen('status'); },4300); };

/* ================= summary (sidebar) ================= */
function renderSum(){ if(S.step<1||S.step>6){return;} const p=planOf(),pr=planPrice(p),ag=AGES.find(a=>a[0]===S.age);
  $('#sum').innerHTML=`<h4><svg width="20" height="20"><use href="#i-shield"/></svg>خلاصه سفارش</h4><dl>
  <div><dt>طرح</dt><dd>${p.name}</dd></div><div><dt>بازه سنی</dt><dd>${ag[1]}</dd></div><div><dt>فرانشیز</dt><dd>${fa(S.fr)}٪</dd></div>
  <div><dt>بیمه پایه</dt><dd>${S.base?(S.insurer||'—'):'ندارد'}</dd></div>
  <div><dt>حق بیمه (جدول نرخ)</dt><dd>${money(pr.base)}</dd></div>
  ${!S.base?`<div><dt>اضافه نرخ فاقد بیمه پایه (${fa(Math.round(NOBASE_SURCHARGE*100))}٪)</dt><dd>+ ${money(pr.full-pr.base)}</dd></div>`:''}
  ${S.codeOk?`<div class="disc-line"><dt class="disc-line">تخفیف کد ${S.code}</dt><dd class="disc-line">− ${money(pr.full-pr.final)}</dd></div>`:''}</dl>
  <hr><div class="tot"><span>مبلغ قابل پرداخت</span><b>${numf(pr.final)}</b></div><span style="font-size:12px;color:#b9c6e6">ریال — برای یک سال بیمه‌ای</span>
  <div class="sum-note">🔒 اطلاعات شما به‌صورت رمزنگاری‌شده منتقل می‌شود.</div>`; }

/* ================= STEP 8 issued ================= */
function issue(){ /* TODO(backend): read the policy data from the server */
  const pd=policyDates();
  S.famCode='AT-'+Array.from({length:6},()=>'ABCDEFGHJKLMNPQRSTUVWXYZ23456789'[Math.floor(Math.random()*32)]).join('');
  $('#polNo').textContent=fa(Math.floor(100000+Math.random()*899999))+'-IND-'+fa(toJ(new Date())[0]);
  $('#polName').textContent=(S.fname+' '+S.lname).trim(); $('#polNid').textContent=fa(S.nid); $('#polPlan').textContent=planOf().name;
  $('#polFrom').textContent=pd.from; $('#polFrom2').textContent=pd.from; $('#polTo').textContent=pd.to; $('#polAmt').textContent=money(planPrice(planOf()).final);
  $('#famCode').textContent=S.famCode;
  $('#sms1').textContent='بیمه‌نامه شما صادر شد. سلامتی خانواده را با تخفیف ویژه ما تضمین کنید. کد تخفیف '+S.famCode+' برای خرید بیمه همسر و فرزندان (اعتبار تا ۵ روز)';
  $('#sms2').textContent='بیمه‌نامه شما از '+pd.from+' فعال شد. با نصب اپلیکیشن آتیه‌سازان حافظ، درخواست خسارت و سایر خدمات را به‌صورت آنلاین و لحظه‌ای انجام دهید. [لینک اپلیکیشن]';
  S.step=8; screen('issued'); confetti(); }
$('#copyCode').onclick=()=>{ navigator.clipboard&&navigator.clipboard.writeText(S.famCode).catch(()=>{}); toast('✓ کد تخفیف کپی شد'); };
$('#buyFam').onclick=()=>{ S.who='other';S.code=S.famCode;S.codeOk=true; $('#discCode').value=S.famCode; const m=$('#discMsg'); m.className='msg ok'; m.textContent='✓ کد تخفیف معتبر است — '+fa(Math.round(DISCOUNT*100))+'٪ تخفیف روی طرح‌ها اعمال شد.'; show(m); $$('#whoSeg button').forEach(b=>b.classList.toggle('on',b.dataset.v==='other')); renderPlans(); go(1); toast('کد تخفیف خانواده اعمال شد'); };
function confetti(){ const cols=['#C9A227','#EBCB6B','#0A1B44','#1D4290','#fff']; for(let i=0;i<60;i++){ const c=document.createElement('i'); c.className='confetti'; c.style.cssText=`left:${Math.random()*100}vw;background:${cols[i%5]};animation-duration:${2+Math.random()*2.5}s;animation-delay:${Math.random()*.6}s;border-radius:${Math.random()>.5?'50%':'2px'}`; document.body.appendChild(c); setTimeout(()=>c.remove(),5200); } }

/* init */
$$('.js-disc').forEach(e=>e.textContent=fa(Math.round(DISCOUNT*100)));
$$('.js-sur').forEach(e=>e.textContent=fa(Math.round(NOBASE_SURCHARGE*100)));
$$('.js-valid').forEach(e=>e.textContent=fa(CAT.settings.validUntil));
renderPlans(); renderSum(); S.step=0;
const _dl=document.getElementById('dlPolicy'); if(_dl)_dl.onclick=()=>toast('دانلود PDF بیمه‌نامه به‌زودی فعال می‌شود');
