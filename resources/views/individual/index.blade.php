<!DOCTYPE html>
<html lang="fa" dir="rtl">
<head>
<meta charset="UTF-8">
<meta name="viewport" content="width=device-width, initial-scale=1">
<meta name="csrf-token" content="{{ csrf_token() }}">
<title>خرید آنلاین بیمه انفرادی | آتیه‌سازان حافظ</title>
<link rel="stylesheet" href="{{ asset('individual-insurance/style.css') }}?v={{ filemtime(public_path('individual-insurance/style.css')) }}">
</head>
<body>
<!-- ======= SVG icon sprite ======= -->
<svg width="0" height="0" style="position:absolute">
 <defs>
  <symbol id="i-shield" viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="1.8" stroke-linecap="round" stroke-linejoin="round"><path d="M12 3 4 6v6c0 4.5 3.3 8 8 9 4.7-1 8-4.5 8-9V6l-8-3Z"/><path d="m9 12 2 2 4-4"/></symbol>
  <symbol id="i-user" viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="1.8" stroke-linecap="round" stroke-linejoin="round"><circle cx="12" cy="8" r="4"/><path d="M4 21c0-4 3.6-7 8-7s8 3 8 7"/></symbol>
  <symbol id="i-heart" viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="1.8" stroke-linecap="round" stroke-linejoin="round"><path d="M20.8 5.6a5.2 5.2 0 0 0-7.4 0L12 7l-1.4-1.4a5.2 5.2 0 1 0-7.4 7.4L12 21.7l8.8-8.7a5.2 5.2 0 0 0 0-7.4Z"/></symbol>
  <symbol id="i-check" viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="2.4" stroke-linecap="round" stroke-linejoin="round"><path d="m5 12.5 4.5 4.5L19 7.5"/></symbol>
  <symbol id="i-info" viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="2" stroke-linecap="round"><circle cx="12" cy="12" r="9"/><path d="M12 11v5M12 8h.01"/></symbol>
  <symbol id="i-warn" viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="2" stroke-linecap="round" stroke-linejoin="round"><path d="M12 3 2 20h20L12 3Z"/><path d="M12 10v5M12 18h.01"/></symbol>
  <symbol id="i-card" viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="1.8" stroke-linecap="round" stroke-linejoin="round"><rect x="3" y="5" width="18" height="14" rx="3"/><path d="M3 10h18M7 15h3"/></symbol>
  <symbol id="i-cam" viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="1.8" stroke-linecap="round" stroke-linejoin="round"><rect x="3" y="6" width="13" height="12" rx="3"/><path d="m16 10 5-3v10l-5-3"/></symbol>
  <symbol id="i-file" viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="1.8" stroke-linecap="round" stroke-linejoin="round"><path d="M14 3H7a2 2 0 0 0-2 2v14a2 2 0 0 0 2 2h10a2 2 0 0 0 2-2V8l-5-5Z"/><path d="M14 3v5h5M9 13h6M9 17h6"/></symbol>
  <symbol id="i-pulse" viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="1.8" stroke-linecap="round" stroke-linejoin="round"><path d="M3 12h4l2.5-6 4 12 2.5-6H21"/></symbol>
  <symbol id="i-phone" viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="1.8" stroke-linecap="round" stroke-linejoin="round"><rect x="7" y="2" width="10" height="20" rx="3"/><path d="M11 18h2"/></symbol>
  <symbol id="i-clock" viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="1.8" stroke-linecap="round" stroke-linejoin="round"><circle cx="12" cy="12" r="9"/><path d="M12 7v5l3 2"/></symbol>
  <symbol id="i-gift" viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="1.8" stroke-linecap="round" stroke-linejoin="round"><rect x="3" y="8" width="18" height="4" rx="1"/><path d="M5 12v8h14v-8M12 8v12M12 8c-2 0-4-1-4-3a2 2 0 0 1 4 0c0 2 0 3 0 3Zm0 0c2 0 4-1 4-3a2 2 0 0 0-4 0"/></symbol>
  <symbol id="i-lock" viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="1.8" stroke-linecap="round" stroke-linejoin="round"><rect x="5" y="11" width="14" height="10" rx="2"/><path d="M8 11V8a4 4 0 0 1 8 0v3"/></symbol>
 </defs>
</svg>

<header class="top">
  <div class="top-in">
    <div class="brand">
      <img src="{{ asset('individual-insurance/logo.png') }}" alt="آتیه‌سازان حافظ">
      <div class="brand-t"><b>بیمه انفرادی درمان</b><span>خرید آنلاین</span></div>
    </div>
    <div class="top-sp"></div>
    <a class="help-link" href="#" onclick="return false"><svg width="18" height="18"><use href="#i-phone"/></svg> پشتیبانی: <span class="num">۰۲۱-۹۱۰۰۰۰۰۰</span></a>
    <div class="user-chip hidden" id="userChip"><i>👤</i><span class="num" id="userMobile"></span></div>
  </div>
</header>

<div class="sms-toast" id="smsToast">
  <div class="h"><span>📩 پیام جدید — آتیه‌سازان حافظ</span><span>اکنون</span></div>
  <div class="b">کد ورود شما به سامانه خرید بیمه انفرادی:<b id="smsCode">------</b><span class="hint">ارسال از طریق پیامک و بازوی «بله»</span></div>
</div>

<main>

<!-- ============ STEP 0: LOGIN ============ -->
<section class="screen" id="s-login">
  <div class="login">
    <div class="login-hero">
      <div>
        <span class="eyebrow">بیمه انفرادی درمان</span>
        <h1>سلامتی‌تان را <em>آنلاین</em><br>و در چند دقیقه بیمه کنید</h1>
        <p>انتخاب طرح، تکمیل مشخصات و پرداخت؛ همه در یک مسیر ساده و شفاف، بدون نیاز به مراجعه حضوری.</p>
      </div>
      <div class="perks">
        <div class="perk"><i><svg width="20" height="20"><use href="#i-shield"/></svg></i>صدور سریع بیمه‌نامه پس از تأیید مدارک</div>
        <div class="perk"><i><svg width="20" height="20"><use href="#i-card"/></svg></i>پرداخت نقدی یا اقساطی</div>
        <div class="perk"><i><svg width="20" height="20"><use href="#i-gift"/></svg></i>کد تخفیف <span class="js-disc">۵</span>٪ برای خانواده و دوستان</div>
      </div>
    </div>
    <div class="login-form">
      <div id="lg-1">
        <h2>ورود / ثبت‌نام</h2>
        <p>شماره همراه خود را وارد کنید تا کد تأیید برایتان ارسال شود.</p>
        <div class="field">
          <label for="mobile">شماره تلفن همراه</label>
          <input id="mobile" class="inp num" inputmode="numeric" maxlength="11" placeholder="09123456789" autocomplete="off">
          <div class="msg err hidden" id="mobileErr">شماره همراه باید ۱۱ رقم و با ۰۹ شروع شود.</div>
        </div>
        <button class="btn btn-gold btn-block" id="sendOtp">دریافت کد تأیید</button>
        <div class="chips" style="margin-top:18px"><span class="chip">📱 پیامک</span><span class="chip gold">💬 بازوی بله</span><span class="chip">🔒 اتصال امن</span></div>
      </div>
      <div id="lg-2" class="hidden">
        <h2>کد تأیید را وارد کنید</h2>
        <p>کد ۶ رقمی به شماره <b class="num" id="otpTo"></b> از طریق <b>پیامک</b> و <b>بازوی بله</b> ارسال شد.</p>
        <div class="otp" id="otp"></div>
        <div class="msg err hidden" id="otpErr" style="justify-content:center">کد واردشده صحیح نیست. دوباره تلاش کنید.</div>
        <div style="text-align:center;margin:12px 0 18px" class="hint">
          <span id="otpTimer"></span>
          <button class="hidden" id="resend" style="color:var(--gold-d);font-weight:700">ارسال مجدد کد</button>
        </div>
        <button class="btn btn-gold btn-block" id="verifyOtp" disabled>ورود و ادامه</button>
        <button class="btn btn-block" style="margin-top:8px;color:var(--muted);font-size:13px" id="editMobile">ویرایش شماره همراه</button>
      </div>
    </div>
  </div>
</section>

<!-- ============ WIZARD ============ -->
<section class="screen hidden" id="s-wizard">
  <div class="stepper" id="stepper"></div>
  <div class="wiz">
    <div>

      <!-- STEP 1 -->
      <div class="panel" data-step="1">
        <div class="p-head"><div class="ic"><svg width="26" height="26"><use href="#i-shield"/></svg></div><div><h2>انتخاب طرح</h2><p>مشخص کنید بیمه‌نامه برای چه کسی و با چه شرایطی صادر شود.</p></div></div>

        <div class="lbl" style="margin-bottom:8px">خرید بیمه‌نامه برای</div>
        <div class="seg gold" id="whoSeg"><button data-v="self" class="on">خودم</button><button data-v="other">افراد دیگر (همسر، فرزند، …)</button></div>

        <div class="alert gold" style="margin-top:18px"><svg width="20" height="20"><use href="#i-gift"/></svg>
          <div>اگر کد تخفیف را به‌دلیل خرید قبلی (طی ۵ روز گذشته) پیامک دریافت کرده‌اید یا از دوستان خود گرفته‌اید، آن را اینجا وارد کنید تا <b><span class="js-disc">۵</span>٪ تخفیف</b> برای شما اعمال شود.</div></div>
        <div class="field">
          <div class="disc"><input id="discCode" class="inp num" placeholder="مثال: AT-7K3M9Q" maxlength="12" autocomplete="off"><button class="btn btn-navy" id="discBtn" style="flex:none">اعمال کد</button></div>
          <div class="msg hidden" id="discMsg"></div>
        </div>

        <div class="sec-t">بازه سنی بیمه‌شده</div>
        <div class="ages" id="ages"></div>
        <div id="guardianBox" class="hidden" style="margin-top:14px">
          <div class="alert info"><svg width="20" height="20"><use href="#i-info"/></svg><div>برای بیمه‌شده‌های زیر ۱۸ سال، ثبت <b>شماره شبای ولی/قیم قانونی</b> الزامی است.</div></div>
          <div class="field"><label for="guardSheba">شماره شبا ولی/قیم</label>
            <input id="guardSheba" class="inp num" placeholder="IR000000000000000000000000" maxlength="26" autocomplete="off">
            <div class="msg hidden" id="guardMsg"></div></div>
        </div>

        <div class="sec-t">بیمه‌گر پایه</div>
        <div class="seg" id="baseSeg"><button data-v="1" class="on">بیمه پایه دارم</button><button data-v="0">بیمه پایه ندارم</button></div>
        <div id="insurerBox" class="field" style="margin-top:14px">
          <label for="insurer">نام بیمه‌گر پایه</label>
          <select id="insurer" class="inp"><option value="">انتخاب کنید…</option><option>تأمین اجتماعی</option><option>سلامت ایران</option><option>نیروهای مسلح</option><option>کمیته امداد</option><option>سایر</option></select>
        </div>
        <div id="noBaseNote" class="alert warn hidden"><svg width="20" height="20"><use href="#i-warn"/></svg><div>حق‌بیمه متقاضیان فاقد پوشش بیمه‌گر پایه، با احتساب <b><span class="js-sur">۲۰</span> درصد</b> اضافه نرخ اعمال می‌گردد.</div></div>

        <div class="sec-t">میزان فرانشیز</div>
        <div class="seg gold" id="frSeg"></div>
        <div class="hint" style="margin-top:6px">فرانشیز کمتر، حق بیمه بیشتر.</div>

        <div class="sec-t">انتخاب طرح</div>
        <div class="plans" id="plans"></div>
        <div style="margin-top:12px;display:flex;gap:10px;align-items:center;flex-wrap:wrap"><button class="btn btn-ghost btn-sm" id="coverBtn">مشاهده جدول کامل تعهدات</button><span class="hint">نرخ‌ها سالیانه و به ریال است؛ اعتبار تا پایان سال <span class="js-valid">۱۴۰۵</span>.</span></div>

        <div class="p-foot"><span></span><button class="btn btn-gold" id="n1" disabled>ادامه — مشخصات بیمه‌شده ‹</button></div>
      </div>

      <!-- STEP 2 -->
      <div class="panel hidden" data-step="2">
        <div class="p-head"><div class="ic"><svg width="26" height="26"><use href="#i-user"/></svg></div><div><h2>مشخصات بیمه‌شده</h2><p>اطلاعات باید دقیقاً مطابق مدارک شناسایی باشد.</p></div></div>
        <div class="row">
          <div class="field"><label for="nid">کد ملی</label>
            <div class="inp-wrap"><input id="nid" class="inp num" inputmode="numeric" maxlength="10" placeholder="۱۰ رقم" autocomplete="off"><span class="inp-side hidden" id="nidSpin"><span class="chip">در حال استعلام…</span></span></div>
            <div class="msg hidden" id="nidMsg"></div></div>
          <div class="field"><label for="mob2">تلفن همراه</label><input id="mob2" class="inp num" inputmode="numeric" maxlength="11" placeholder="09…"><div class="msg hidden" id="mob2Msg"></div></div>
        </div>
        <div class="row3">
          <div class="field"><label for="fname">نام <small>(خودکار)</small></label><input id="fname" class="inp" readonly placeholder="پس از استعلام" style="background:var(--navy-soft)"></div>
          <div class="field"><label for="lname">نام خانوادگی <small>(خودکار)</small></label><input id="lname" class="inp" readonly placeholder="پس از استعلام" style="background:var(--navy-soft)"></div>
          <div class="field"><label for="father">نام پدر <small>(خودکار)</small></label><input id="father" class="inp" readonly placeholder="پس از استعلام" style="background:var(--navy-soft)"></div>
        </div>
        <div class="row">
          <div class="field"><label>تاریخ تولد</label>
            <div class="row3"><select id="bd" class="inp"></select><select id="bm" class="inp"></select><select id="by" class="inp"></select></div></div>
          <div class="field"><label>جنسیت</label><div class="seg" id="genSeg"><button data-v="مرد">مرد</button><button data-v="زن">زن</button></div></div>
        </div>
        <div class="row">
          <div class="field"><label>وضعیت تأهل</label><div class="seg" id="marSeg"><button data-v="مجرد">مجرد</button><button data-v="متأهل">متأهل</button></div></div>
          <div class="field"><label for="prov">استان محل سکونت</label><select id="prov" class="inp"></select></div>
        </div>
        <div class="row">
          <div class="field"><label for="height">قد <small>(سانتی‌متر)</small></label><input id="height" class="inp num" inputmode="numeric" maxlength="3" placeholder="مثال: 175"></div>
          <div class="field"><label for="weight">وزن <small>(کیلوگرم)</small></label><input id="weight" class="inp num" inputmode="numeric" maxlength="3" placeholder="مثال: 70"></div>
        </div>
        <div id="bmiInfo" class="alert info hidden"><svg width="20" height="20"><use href="#i-info"/></svg><div>شاخص توده بدنی (BMI) شما: <b id="bmiVal"></b></div></div>
        <div id="bmiBad" class="alert bad hidden"><svg width="20" height="20"><use href="#i-warn"/></svg><div><b>امکان صدور بیمه‌نامه وجود ندارد.</b><br>طبق شرایط بیمه‌نامه، صدور بیمه‌نامه برای متقاضیان دارای شاخص توده بدنی (BMI) بالای ۳۵ امکان‌پذیر نیست.</div></div>
        <div class="field"><label for="addr">نشانی</label><textarea id="addr" class="inp" rows="2" placeholder="شهر، خیابان، پلاک، واحد، کد پستی"></textarea></div>

        <div class="sec-t">اطلاعات حساب بانکی <small class="hint">(جهت پرداخت خسارت)</small></div>
        <div class="field"><label for="sheba">شماره شبا</label>
          <div class="inp-wrap"><input id="sheba" class="inp num" maxlength="26" placeholder="IR000000000000000000000000" autocomplete="off"><span class="inp-side hidden" id="shebaSpin"><span class="chip">در حال استعلام…</span></span></div>
          <div class="msg hidden" id="shebaMsg"></div>
          <div id="shebaCard" class="alert ok hidden"><svg width="20" height="20"><use href="#i-check"/></svg><div id="shebaInfo"></div></div></div>
        <div class="p-foot"><button class="btn btn-ghost" data-go="1">› بازگشت</button><button class="btn btn-gold" id="n2" disabled>ادامه — پرسشنامه سلامت ‹</button></div>
      </div>

      <!-- STEP 3 -->
      <div class="panel hidden" data-step="3">
        <div class="p-head"><div class="ic"><svg width="26" height="26"><use href="#i-pulse"/></svg></div><div><h2>پرسشنامه سلامت</h2><p>فرم خوداظهاری — اطلاعات مرحله قبل به‌صورت خودکار تکمیل شده است.</p></div></div>
        <div class="rv" id="autoInfo"></div>
        <div class="alert gold"><svg width="20" height="20"><use href="#i-info"/></svg><div>لطفاً با دقت و بدون کتمان حقیقت پاسخ دهید. اظهار خلاف واقع موجب فسخ بیمه‌نامه و عدم پرداخت خسارت می‌شود. در صورت وجود هر یک از بیماری‌ها، امکان صدور بیمه‌نامه وجود ندارد.</div></div>
        <div id="qs"></div>
        <div id="hY" class="alert bad hidden"><svg width="20" height="20"><use href="#i-warn"/></svg><div><b>امکان صدور بیمه‌نامه وجود ندارد.</b><br>با توجه به پاسخ‌های اعلام‌شده، صدور بیمه‌نامه انفرادی برای شما ممکن نیست.<div id="hYlist" style="margin-top:6px;font-size:12.5px"></div></div></div>
        <div class="p-foot"><button class="btn btn-ghost" data-go="2">› بازگشت</button><button class="btn btn-gold" id="n3" disabled>ادامه — تأیید خرید ‹</button></div>
      </div>

      <!-- STEP 4 -->
      <div class="panel hidden" data-step="4">
        <div class="p-head"><div class="ic"><svg width="26" height="26"><use href="#i-file"/></svg></div><div><h2>تأیید خرید</h2><p>اطلاعات زیر را مرور و در صورت صحت تأیید کنید.</p></div></div>
        <div id="review"></div>
        <label class="check"><input type="checkbox" id="agree"><span class="bx"></span><span>اطلاعات فوق و <a href="#" data-terms="general">شرایط عمومی</a> و <a href="#" data-terms="special">شرایط خصوصی</a> بیمه‌نامه مورد تأیید اینجانب می‌باشد.</span></label>
        <div class="p-foot"><button class="btn btn-ghost" data-go="3">› بازگشت</button><button class="btn btn-gold" id="n4" disabled>ادامه — ارسال فیلم ‹</button></div>
      </div>

      <!-- STEP 5 -->
      <div class="panel hidden" data-step="5">
        <div class="p-head"><div class="ic"><svg width="26" height="26"><use href="#i-cam"/></svg></div><div><h2>ارسال فیلم احراز هویت</h2><p>یک ویدیوی کوتاه برای تطبیق هویت و تأیید اظهارات شما.</p></div></div>
        <div class="cam">
          <div>
            <div class="cam-box" id="camBox">
              <video id="camVid" class="hidden" autoplay muted playsinline></video>
              <div class="face hidden" id="camFace"></div>
              <div class="rec hidden" id="camRec"><span id="camT" class="num">00:00</span></div>
              <div class="ph" id="camPh"><svg width="54" height="54" style="color:var(--gold-l)"><use href="#i-cam"/></svg><p style="margin-top:8px">برای شروع، دوربین را باز کنید</p></div>
            </div>
            <div class="cam-ctl">
              <button class="btn btn-navy btn-sm" id="camOpen">📷 باز کردن دوربین</button>
              <button class="btn btn-gold btn-sm hidden" id="camRecBtn">⏺ شروع ضبط</button>
              <button class="btn btn-gold btn-sm hidden" id="camStop">⏹ پایان ضبط</button>
              <button class="btn btn-ghost btn-sm hidden" id="camRetry">↺ ضبط مجدد</button>
            </div>
            <div id="camMsg" class="msg hidden"></div>
          </div>
          <div>
            <div class="lbl" style="margin-bottom:10px">شرایط ارسال فیلم به صورت ذیل است:</div>
            <ul class="rules">
              <li><i>۱</i>کلمات را واضح و رسا بیان کنید.</li>
              <li><i>۲</i>موقع خواندن متن، سکوت برقرار باشد.</li>
              <li><i>۳</i>فرد دیگری در تصویر حضور نداشته باشد.</li>
              <li><i>۴</i>نور محیط مناسب باشد و ترجیحاً تصویر پس‌زمینه دیوار سفید باشد.</li>
              <li><i>۵</i>مدت زمان ضبط فیلم ۱ دقیقه است.</li>
              <li><i>۶</i>فیلم باید بدون عینک آفتابی، کلاه و ماسک باشد.</li>
              <li><i>۷</i>رعایت پوشش مطابق عکس کارت ملی برای بانوان ضروری می‌باشد.</li>
            </ul>
            <div class="script"><b>کاربر گرامی، لطفاً جمله‌های زیر را با صدای واضح و رسا بخوانید:</b><br>اینجانب <b id="scrName">…</b> با مطالعه کامل شرایط عمومی و خصوصی بیمه‌نامه و تکمیل صحیح کلیه سؤالات پرسشنامه سلامت در تاریخ <b id="scrDate">…</b> اعلام می‌دارم، از شرایط دوران انتظار، عدم پرداخت خسارت‌های مربوط به بیماری‌های مزمن و دارای منشأ به قبل و بیماری‌های اعلام‌شده در شرایط بیمه‌نامه کاملاً مطلع بوده، کلیه مفاد را پذیرفته و درخواست صدور بیمه‌نامه را دارم.</div>
          </div>
        </div>
        <div class="p-foot"><button class="btn btn-ghost" data-go="4">› بازگشت</button><button class="btn btn-gold" id="n5" disabled>ادامه — پرداخت ‹</button></div>
      </div>

      <!-- STEP 6 -->
      <div class="panel hidden" data-step="6">
        <div class="p-head"><div class="ic"><svg width="26" height="26"><use href="#i-card"/></svg></div><div><h2>پرداخت</h2><p>روش پرداخت را انتخاب کنید.</p></div></div>
        <div class="pay-opts" id="payOpts">
          <div class="pay-opt on" data-v="cash"><h4><svg width="22" height="22"><use href="#i-card"/></svg>پرداخت نقدی</h4><span class="hint">پرداخت یکجا از طریق درگاه پرداخت حساب شرکت</span><div class="big" id="cashAmt"></div></div>
          <div class="pay-opt" data-v="inst"><h4><svg width="22" height="22"><use href="#i-clock"/></svg>پرداخت اقساطی</h4><span class="hint">دریافت وام از بانک قرض‌الحسنه مهر ایران</span><div class="big" id="instAmt"></div></div>
        </div>
        <div class="inst hidden" id="instBox">
          <div class="alert gold"><svg width="20" height="20"><use href="#i-info"/></svg><div>پرداخت اقساطی از طریق <b>وام بانک قرض‌الحسنه مهر ایران</b> انجام می‌شود. شرایط، تعداد و مبلغ اقساط در درگاه بانک اعلام خواهد شد.</div></div>
          <ul class="loan-steps"><li><i>۱</i>انتقال به درگاه بانک قرض‌الحسنه مهر ایران</li><li><i>۲</i>ثبت درخواست وام و احراز هویت در درگاه بانک</li><li><i>۳</i>پس از تأیید وام، حق بیمه به حساب شرکت واریز و پرونده ثبت می‌شود</li></ul>
        </div>
        <div class="alert info" style="margin-top:18px"><svg width="20" height="20"><use href="#i-lock"/></svg><div>پس از پرداخت، پرونده شما برای بررسی به کارتابل کارشناسان ارسال خواهد شد.</div></div>
        <div class="p-foot"><button class="btn btn-ghost" data-go="5">› بازگشت</button><button class="btn btn-gold" id="payBtn">پرداخت و ثبت نهایی</button></div>
      </div>
    </div>

    <aside class="sum" id="sum"></aside>
  </div>
</section>

<!-- ============ STATUS ============ -->
<section class="screen hidden" id="s-status">
  <div class="center-card">
    <div class="cc-top">
      <div class="ok-ic"><svg width="38" height="38"><use href="#i-check"/></svg></div>
      <h2>درخواست شما دریافت شد</h2>
      <p>مدارک پزشکی شما طی <b class="gold-t" style="color:var(--gold-l)">۲۴ ساعت آینده</b> توسط کارشناسان بررسی خواهد شد و پس از تأیید نهایی، بیمه‌نامه صادر و از طریق پیامک به اطلاع شما می‌رسد.</p>
    </div>
    <div class="cc-body">
      <div style="text-align:center;margin-bottom:22px"><span class="hint">کد پیگیری</span><br><span class="track num" id="trackCode"></span></div>
      <ul class="tl">
        <li class="done"><span class="d">✓</span><div><b>ثبت سفارش و پرداخت</b><span id="tlPay"></span></div></li>
        <li class="cur"><span class="d">۲</span><div><b>بررسی اسناد پزشکی</b><span>پرونده در کارتابل واحد اسناد پزشکی قرار گرفت — حداکثر ۲۴ ساعت</span></div></li>
        <li><span class="d">۳</span><div><b>تأیید نهایی</b><span>پس از نظر کارشناس یا پایان مهلت ۲۴ ساعته</span></div></li>
        <li><span class="d">۴</span><div><b>صدور بیمه‌نامه</b><span>صدور خودکار و ارسال پیامک</span></div></li>
      </ul>
      <div class="alert gold"><svg width="20" height="20"><use href="#i-clock"/></svg><div>در صورت تکمیل‌نبودن مدارک، کارشناس از طریق پیامک با شما تماس خواهد گرفت.</div></div>
</div>
  </div>
</section>

<!-- ============ ISSUED ============ -->
<section class="screen hidden" id="s-issued">
  <div class="center-card" style="max-width:860px">
    <div class="cc-top">
      <div class="ok-ic"><svg width="38" height="38"><use href="#i-shield"/></svg></div>
      <h2>بیمه‌نامه شما صادر شد 🎉</h2>
      <p>از اعتماد شما سپاسگزاریم.</p>
    </div>
    <div class="cc-body">
      <div class="policy">
        <div class="ph"><img src="{{ asset('individual-insurance/logo.png') }}" alt=""><div style="text-align:left"><span style="font-size:12px;color:#9fb0d8">شماره بیمه‌نامه</span><br><b class="num gold-t" style="color:var(--gold-l);font-size:18px" id="polNo"></b></div></div>
        <dl>
          <div><dt>بیمه‌شده</dt><dd id="polName"></dd></div>
          <div><dt>کد ملی</dt><dd class="num" id="polNid"></dd></div>
          <div><dt>طرح</dt><dd id="polPlan"></dd></div>
          <div><dt>شروع اعتبار</dt><dd id="polFrom"></dd></div>
          <div><dt>پایان اعتبار</dt><dd id="polTo"></dd></div>
          <div><dt>حق بیمه پرداختی</dt><dd id="polAmt"></dd></div>
        </dl>
      </div>
      <div class="alert ok"><svg width="20" height="20"><use href="#i-check"/></svg><div>بیمه‌نامه شما از ابتدای ماه بعد، <b id="polFrom2"></b>، فعال می‌شود. با نصب اپلیکیشن <b>آتیه‌سازان حافظ</b>، درخواست خسارت و سایر خدمات را به‌صورت آنلاین و لحظه‌ای انجام دهید.</div></div>
      <div class="lbl" style="margin:14px 0 0">پیامک‌های ارسال‌شده به شما</div>
      <div class="sms"><small>پیامک ۱ — آتیه‌سازان حافظ</small><span id="sms1"></span></div>
      <div class="sms"><small>پیامک ۲ — آتیه‌سازان حافظ</small><span id="sms2"></span></div>
      <div class="two">
        <div class="code-box">
          <div class="hint">سلامتی خانواده را با تخفیف ویژه ما تضمین کنید</div>
          <b id="famCode"></b>
          <div class="hint" style="margin:4px 0 12px">کد تخفیف <span class="js-disc">۵</span>٪ برای بیمه همسر و فرزندان — اعتبار تا ۵ روز</div>
          <button class="btn btn-navy btn-sm" id="copyCode">کپی کد</button>
          <button class="btn btn-gold btn-sm" id="buyFam">خرید برای خانواده</button>
        </div>
        <div class="card" style="text-align:center;display:flex;flex-direction:column;justify-content:center;gap:10px">
          <div style="font-size:42px">📲</div>
          <h4 style="margin:0">اپلیکیشن آتیه‌سازان حافظ</h4>
          <span class="hint">ثبت درخواست خسارت، پیگیری و دریافت خدمات</span>
          <a class="btn btn-gold btn-sm" href="#" onclick="return false">دریافت اپلیکیشن</a>
        </div>
      </div>
      <div style="text-align:center;margin-top:20px"><button class="btn btn-ghost" id="dlPolicy">⬇ دانلود بیمه‌نامه (PDF)</button></div>
    </div>
  </div>
</section>

</main>
<footer>© آتیه‌سازان حافظ — تمامی حقوق محفوظ است</footer>



<div id="modalRoot"></div>
<template id="tpl-general">
<p><strong>ماده ۱- اساس بیمه نامه:</strong></p>
<p>این بیمه بر اساس قانون بیمه مصوب سال ۱۳۱۶ و همچنین پیشنهاد کتبی بیمه گزار طبق توافق بیمه گر و بیمه گزار تنظیم شده و به امضای طرفین رسیده است.</p>
<p><strong>ماده ۲- تعاریف و اصطلاحات:</strong></p>
<p>تعاریف و اصطلاحات مذکور در این آیین­نامه صرف نظر از هر مفهوم دیگری که می­تواند داشته باشد، با مفاهیم زیر استفاده شده­اند:</p>
<p><strong>1. بیمه گر:</strong> شركت آتيه سازان حافظ دارای مجوز فعالیت از سازمان بیمه سلامت كه بر اساس قوانين و مقررات و شرايط اين قرارداد در ازای دريافت حق بيمه متعهد به انجام مفاد اين قرارداد است .</p>
<p><strong>2. بیمه گزار:</strong> شخصی حقیقی است که متقاضی پوشش بیمه انفرادی می باشد و از طریق درگاه (بیمه درمان تکمیلی انفرادی) و سامانه مورد تأیید شرکت، درخواست خرید بیمه درمان تکمیلی انفرادی را ثبت می‌نماید و متعهد به انجام کلیه وظایف و تعهدات تعیین شده در این قرارداد می باشد.</p>
<p><strong>3. بیمه شده:</strong> شخصی است حقیقی (شخصا یا از طریق بیمه گزار ) متقاضی خرید بیمه نامه انفرادی می باشد و از طریق درگاه بیمه درمان تکمیلی انفرادی و سامانه مورد تأیید شرکت ثبت نام نموده است.</p>
<p>و پس از تکمیل فرآیند پذیرش و صدور بیمه‌نامه، تحت پوشش بیمه درمان تکمیلی انفرادی قرار می‌گیرد. صرف ثبت درخواست، تکمیل فرم یا انتخاب طرح، به منزله شروع پوشش بیمه‌ای برای متقاضی خرید بیمه انفرادی نیست و شروع پوشش و صدور بیمه نامه مشروط به تحقق کل شرایط مقرر در بیمه‌نامه و تأیید نهایی شرکت خواهد بود.</p>
<p><strong>4. بیمه گر پایه:</strong> سازمانهایی از قبیل سازمان بیمه سلامت، سازمان تأمین اجتماعی و ... که طبق قانون بیمه درمان همگانی و سایر قوانین و مقررات مربوط موظف به ارائه خدمات درمان پایه هستند.</p>
<p><strong>5. موضوع بیمه:</strong> جبران بخشی از هزینه‌های پوششهای اصلی و اضافی ناشی از بیماری یا حادثه مازاد بر سهم بیمه گر پایه، به ترتیبی که در بیمه نامه تعیین شده و در تعهد بیمه گر قرار گرفته است. جبران خسارات ناشی از حوادث رانندگی با وسایل نقلیه موتوری، مشمول این قرارداد نمی شود.</p>
<p><strong>6. بیماری:</strong> وضعیت جسمی غیرطبیعی به تشخیص پزشک که موجب اختلال در عملکرد طبیعی و جهاز مختلف بدن گردد.</p>
<p><strong>7. Day Care:</strong> به اعمال جراحی اطلاق می‌شود که نیازمند مراقبت کمتر از یک شبانه­روز باشد.</p>
<p><strong>8. حق بیمه:</strong> وجهی است که بیمه گزار باید در مقابل تعهدات بیمه گر بپردازد و انجام تعهدات بیمه گر موکول به پرداخت حق بیمه در سررسید تعیین شده و صدور بیمه نامه می‌باشد.</p>
<p><strong>9. خسارت ارزیابی شده:</strong> مبلغی که بر اساس شرایط بیمه نامه و اعمال تعرفه‌های تشخیصی–درمانی مصوب مراجع ذیصلاح قانونی تعیین می‌گردد.</p>
<p><strong>10. فرانشیز:</strong> سهم بیمه شده یا بیمه گزار از خسارت ارزیابی شده که میزان آن در بیمه نامه تعیین شده است.</p>
<p><strong>11. خسارت قابل پرداخت:</strong> مبلغی که بیمه گر پس از کسر فرانشیز از خسارت ارزیابی شده حداکثر تا سقف تعهدات بیمه نامه پرداخت می­نماید.</p>
<p><strong>12. خسارت معوق:</strong> مبلغی که مربوط به پرونده­ی درمانی گزارش شده اما ارزیابی نشده می‌باشد</p>
<p><strong>13. مدت بیمه:</strong> مدت بیمه معادل یکسال کامل شمسی است که آغاز و پایان آن با توافق طرفین در بیمه نامه درج می‌گردد.</p>
<p><strong>14. دوره انتظار:</strong> دوره­ای است که از ابتدای پوشش بیمه­ای بیمه شده تا مدت معینی ادامه دارد و در آن دوره جبران خسارتهای درمانی از شمول تعهدات بیمه گر خارج است.</p>
<p><strong>15. بیماریهای دارای منشأ به قبل:</strong> به بیماریهایی گفته می‌شود که به استناد مدارک تشخیصی و درمانی یا نظر پزشک معتمد بیمه گر/کمیسیون پزشکی بیمه گر، آغاز یا منشاء بیماری مربوط به قبل از خرید بیمه نامه باشد.</p>
<p><strong><span dir="ltr">16</span>. تعلیق:</strong> تعلیق بیمه‌نامه به معنای توقف موقت تکالیف بیمه‌گر نسبت به بیمه‌گزار است.</p>
<p><strong>فصل دوم : پوششها</strong></p>
<p><strong>ماده ۳- پوششهای قابل ارایه مطابق جدول ارایه شده در سند بیمه نامه خواهد بود.</strong></p>
<p>3-۱- متقاضیان موظف هستند بدون کتمان حقیقت پرسشنامه ضمیمه این قرارداد را تکمیل نمایند. در صورت اثبات خلاف موضوع مطابق با عدم رعایت اصل حسن نیت (ماده ۵) قرارداد فسخ خواهد شد و بیمه شده متعهد می‌گردد که ضرر و زیان بیمه گر را جبران نماید.</p>
<p>3-2- کلیه هزینه‌های مربوط به بیماریهای دارای منشأ به قبل، خارج از تعهد بوده و قابل پرداخت نمی‌باشد. بیمه شده در این خصوص حق هرگونه اعتراض را از خود سلب می­نماید.</p>
<p><strong>ماده ۴- حداکثر سقف ریالی تعهد پوششهای اصلی سالیانه مطابق بیمه نامه صادره خواهد بود:</strong></p>
<p>۴-۱ - تعهدات « بیمارستانی (بستری و جراحی عمومی)، جراحی تخصصی (شش عمل اصلی) و آمبولانس» به صورت مشترک از یک سقف قابل پرداخت هستند.</p>
<p>۴-۲ - تعهدات دارو و ملزومات دارویی، خدمات اورژانس و انواع ویزیت دارای سقف مشترک پرداختی هستند.</p>
<p>۴-۳ - هزینه‌های دندانپزشکی صرفاً محدود به خدمات کشیدن، جرمگیری، بروساژ، ترمیم، پرکردن، درمان ریشه و روکش می‌باشد.</p>
<p><strong>فصل سوم: شرایط</strong></p>
<p><strong>ماده ۵- اصل حسن نیت:</strong></p>
<p>بیمه شده مکلف است در پاسخ به پرسشهای بیمه گر با رعایت دقت و صداقت، کلیه اطلاعات را در اختیار بیمه گر قرار دهد. اگر بیمه شده در پاسخ به پرسشهای بیمه گر از اظهار مطلبی خودداری کند و یا برخلاف واقع مطلبی را اظهار کند و مطالب اظهار نشده یا اظهارات خلاف واقع طوری باشد که موضوع خطر را تغییر داده یا از اهمیت آن در نظر بیمه گر بکاهد، بیمه گر حق دارد بیمه نامه را فسخ نماید. هرگاه ثابت شود بیمه شده عمداً به وسیله اظهارات کاذب و یا ارایه مدارک نادرست اقدام به دریافت وجوهی کرده است، نام بیمه شده حذف می‌شود و بیمه گر محق به دریافت وجوهی است که به ناحق از ابتدای مدت بیمه بابت هزینه‌های تشخیصی-درمانی پرداخت کرده است. همچنین بیمه گر محق به دریافت حق بیمه مربوطه تا تاریخ حذف بیمه شده است. بیمه نامه ابتدا تعلیق و پس از اعلام به بیمه شده فسخ می گردد.</p>
<p><strong>ماده ۶- فرانشیز:</strong></p>
<p>فرانشیز هزینه پوششهای اصلی و اضافی و سایر هزینه‌های تحت پوشش در صورت عدم استفاده از بیمه درمانی بیمه گر پایه حداقل ۳۰ درصد خسارت ارزیابی شده توسط بیمه گر می‌باشد.</p>
<p><strong>تبصره 1:</strong> در صورت عدم تعهد بیمه گر پایه فرانشیز مندرج در بیمه نامه از خسارت ارزیابی شده کسر خواهد شد.</p>
<p><strong>تبصره 2 :</strong> در صورت عدم استفاده از سهم بیمه گر پایه از سوی بیمه شده ، فرانشیز مندرج در بیمه نامه و یا سهم بیمه پایه به انتخاب بیمه گر از خسارت ارزیابی شده کسر خواهد شد.</p>
<p><strong>تبصره 3:</strong> در صورت استفاده از سهم بیمه گر پایه چنانچه سهم مذکور کمتر از فرانشیز مندرج در بیمه نامه باشد ما به التفاوت فرانشیز و سهم بیمه گر پایه از خسارت ارزیابی شده کسر خواهد شد.</p>
</template>
<template id="tpl-special">
<p><strong>ماده ۷- دوره انتظار:</strong></p>
<p>دوره انتظار از تاریخ شروع این بیمه نامه در اول قرارداد:</p>
<p>۷-۱ برای هزینه‌های مربوط به زایمان و اعمال جراحی مرتبط با درمان نازایی و ناباروری ۹ ماه</p>
<p>۷-2 برای جبران هزینه‌های مربوط به بستری و جراحی ۳ ماه به غیر از موارد اورژانسی</p>
<p><mark></mark>بیماری مزمن : هربیماری که معمولا مدت طولانی( اغلب 3 ماه یا بیشتر) قبل از شروع بیمه نامه نیاز به کنترل ، مراقبت یا درمان داشته به عنوان بیماری مزمن بوده و مشمول این بیمه نامه نمی شود.</p>
<p>بیمه شده می بایست اجازه کتبی به بیمه گزار جهت دسترسی های لازم جهت استخراج بیماریهای مزمن بیمه شده را بدهد.</p>
<p><strong>ماده ۸- پرداخت حق بیمه:</strong></p>
<p>۱. بیمه شده باید کل حق بیمه تعیین شده در شرایط بیمه نامه را به نحوی که در بیمه نامه مربوط توافق شده است به بیمه گر پرداخت کند. ایفای تعهدات بیمه گر منوط به پرداخت حق بیمه طبق مفاد بیمه نامه است.</p>
<p><strong>تبصره 1:</strong> پرداخت حق بیمه و واریز به حسابی غیر از شماره حساب (شبا ) اعلامی بیمه گر فاقد اعتبار بوده و تعهدی برای بیمه گر ایجاد نخواهد نمود.</p>
<p><strong>تبصره 2: با توجه به اینکه شروع بیمه نامه منوط به ثبت حق بیمه واریزی در سامانه بیمه گری شرکت می‌باشد، بنابراین پس از دریافت پیامک فعالسازی، بیمه نامه شما فعال خواهد شد. در صورت عدم دریافت پیامک مربوطه حداکثر تا سه روز کاری پس از واریز حق بیمه، در اسرع وقت این موضوع را از طریق شعبه یا تماس با شماره تلفن 75013 پیگیری فرمایید. در صورت عدم پیگیری این موضوع از سوی بیمه شده، بیمه گر هیچ گونه تعهدی نسبت به متقاضی ندارد.</strong></p>
<p><strong>ماده ۹- شرایط تکمیلی ارزیابی خسارت:</strong></p>
<p>9-1- بیمه شده باید مدارک و مستندات مورد نیاز جهت بررسی و ارزیابی هزینه‌های تشخیصی-درمانی را به بیمه گر تسلیم و برای ارزیابی خسارت با او همکاری نماید. چنانچه ارزیابی خسارت به تشخیص پزشک معتمد بیمه گر مستلزم معاینه پزشکی و سایر اقدامات تشخیصی باشد هزینه آن بر عهده بیمه گر است.</p>
<p><strong>تبصره:</strong> بیمه شده اجازه بررسی سوابق پزشکی خود را در کلیه سامانه های وزارت بهداشت و درمان و سایر سامانه های مربوطه به بیمه گر می­دهد.</p>
<p>9-2- بیمه گر موظف است هزینه‌های تشخیصی-درمانی را براساس مفاد بیمه نامه و با رعایت مقررات مربوط بر مبنای زمان تحقق هزینه‌ها، تعیین و پرداخت نماید.</p>
<p>9-3- چنانچه در مدت بستری، بیمه نامه منقضی شود بیمه گر متعهد به پرداخت هزینه‌های تحت پوشش تا تاریخ ترخیص است.</p>
<p><strong>ماده ۱0- استثنائات: هزینه‌های ذیل در تعهد بیمه گر نیست:</strong></p>
<p>1. صدمات ناشی از حوادث ورزش</p>
<p>2. اعمال جراحی که به منظور زیبایی انجام می‌شود مگر اینکه ناشی از وقوع حادثه در مدت بیمه باشد.</p>
<p>3. سقط جنین مگر در موارد قانونی با تشخیص پزشک معالج.</p>
<p>4. ترک اعتیاد.</p>
<p>5. عوارض مستقیم ناشی از مصرف مواد مخدر، روانگردان و مشروبات الکلی به تشخیص پزشک معالج.</p>
<p>6. خودکشی وخودزنی و اعمال مجرمانه بیمه شده به تشخیص مراجع ذیصلاح.</p>
<p>7. حوادث طبیعی مانند سیل، زلزله و آتشفشان.</p>
<p>8. جنگ، شورش، اغتشاش، بلوا، اعتصاب، قیام، آشوب، کودتا، اقدامات احتیاطی مقامات نظامی و انتظامی، عملیات خرابکارانه و بنا به تأیید مراجع ذیصلاح.</p>
<p>9. فعل و انفعالات هسته‌ای.</p>
<p>10. هزینه اتاق خصوصی مگر در موارد ضروری به تشخیص پزشک معالج و تأیید پزشک معتمد بیمه گر.</p>
<p>11. هزینه همراه بیماران بین ۱۰ تا ۷۰ سال مگر در موارد ضروری به تشخیص پزشک معالج و تایید پزشک معتمد بیمه گر.</p>
<p>12. هزینه‌های چکاپ گروهی و معاینات گروهی و طب کار.</p>
<p>13. لوازم بهداشتی و آرایشی که جنبه دارویی ندارند، مگر به تشخیص پزشک معتمد بیمه گر.</p>
<p>14. جراحی فک مگر آنکه به علت وجود تومور و یا وقوع حادثه تحت پوشش باشد.</p>
<p>15. تهیه اعضای مصنوعی برای جبران نواقص و ناراحتیهای جسمی بدن.</p>
<p>16. انواع هزینه‌های غیرپزشکی از قبیل: غذای رژیمی و ....</p>
<p>17. امکان صدور بیمه نامه برای متقاضیانی که دارای BMI (شاخص توده بدنی) بالای ۳۵ هستند، وجود ندارد.</p>
<p>18. هزینه‌های مربوط به ناهنجاریهای جنین (غربالگری) غیرقابل پرداخت است.</p>
<p>19. جبران هزینه‌های جراحی و درمان بیماریهای ناشی از عیوب مادرزادی خارج از تعهد این بیمه نامه است.</p>
<p>20. جبران هزینه داروهای نازایی و ناباروری خارج از تعهد این بیمه نامه است.</p>
<p>21. هزینه واکسن خارج از تعهد این بیمه نامه است.</p>
<p>22. علاوه بر استثنائات ماده ۱۲، اعمال غیرمجاز در مطب مطابق با ابلاغ سازمان نظام پزشکی ج.ا.ا، خارج از شمول این بیمه نامه می‌باشد.</p>
<p>23. کلیه هزینه‌های پزشکی که در مراحل تحقیقاتی بوده و وزارت بهداشت، درمان و آموزش پزشکی تعرفه درمانی آنها را اعلام نکرده است.</p>
<p>24. حوادث ترافیکی: حوادث ترافیکی که در طول مدت بیمه نامه حادث شده و ۲ ماه از تاریخ حادثه گذشته باشد، مازاد بر تعهد دانشگاههای علوم پزشکی و صندوق تامین خسارتهای بدنی تحت پوشش خواهد بود.</p>
<p>25. داروهای ویتامینه و مکمل که جنبه تغذیه ای دارد از جمله مکمل های غذایی و شیر خشک</p>
<p>26.اعمال جراحی عقیم سازی در آقایان و بستن لوله در خانم ها(بجز در مواردیکه بعنوان عمل جراحی دوم در جراحیهای داخل شکمی انجام شود)</p>
<p>27.اعمال غیرمجاز سرپایی در مطب و مراکز جراحی محدود</p>
<p>28. اعمال جراحی فتق نافی، فتق شکمی، بلفاروپلاستی، سپتوپلاستی و استرابیسم</p>
<p>29. خطرات ناشی از انفجار یا عملکرد ادوات جنگی بازمانده از جنگ تحمیلی در عدم شمول تعهدات این قرارداد می‌باشد.</p>
<p><strong>30.کلیه بیماریهای ذیل در تعهد بیمه گر نمی‌باشند.</strong></p>
<table>
<colgroup>
<col style="width: 9%" />
<col style="width: 40%" />
<col style="width: 10%" />
<col style="width: 38%" />
</colgroup>
<thead>
<tr class="header">
<th colspan="4">لیست مشمولین نیازمند موضوع تبصره ذیل ماده ۹ اساسنامه صندوق بیماری های خاص و صعب العلاج</th>
</tr>
</thead>
<tbody>
<tr class="odd">
<td>ردیف</td>
<td>نام بیماری</td>
<td>ردیف</td>
<td>نام بیماری</td>
</tr>
<tr class="even">
<td>1</td>
<td>تالاسمی</td>
<td>۶١</td>
<td>آتاکسی های ارثی و اکتسابی</td>
</tr>
<tr class="odd">
<td><span dir="ltr">۲</span></td>
<td>هموفیلی</td>
<td><span dir="ltr">۶۲</span></td>
<td>سندرم مارفان</td>
</tr>
<tr class="even">
<td><span dir="ltr">۳</span></td>
<td>ام اس و سایر بیماری های دمیلینیزان اکتسابی نظیر ADS</td>
<td><span dir="ltr">۶۳</span></td>
<td>شارکومای توث</td>
</tr>
<tr class="odd">
<td><span dir="ltr">۴</span></td>
<td>دیالیز صفاقی</td>
<td><span dir="ltr">۶۴</span></td>
<td>آدرنولوکودیستروفی وابسته به ایکس</td>
</tr>
<tr class="even">
<td>5</td>
<td>دیالیز خونی</td>
<td><span dir="ltr">۶۵</span></td>
<td>آلبینیسم</td>
</tr>
<tr class="odd">
<td><span dir="ltr">۶</span></td>
<td>موکوپلی ساکاریدوز</td>
<td><span dir="ltr">۶۶</span></td>
<td>بیماری ادرار سیاه ( آلکاپتونوری )</td>
</tr>
<tr class="even">
<td>٧</td>
<td>بال پروانه ای</td>
<td>۶٧</td>
<td>آمینواسیداوریا</td>
</tr>
<tr class="odd">
<td>٨</td>
<td>اس ام ای( تیپ۳،۲،۱)</td>
<td>۶٨</td>
<td>آمیلوئیدوز</td>
</tr>
<tr class="even">
<td>٩</td>
<td>فیبروز سیستیک</td>
<td>۶٩</td>
<td>دوارفیسم دیاستروفیک</td>
</tr>
<tr class="odd">
<td>١٠</td>
<td>اتیسم</td>
<td>٧٠</td>
<td>گالاکتوزمی کلاسیک</td>
</tr>
<tr class="even">
<td><span dir="ltr">۱۱</span></td>
<td>سرطان</td>
<td>٧١</td>
<td>بیماریهای ذخیره گلیگوژن</td>
</tr>
<tr class="odd">
<td>12</td>
<td>پیوند سلول های بنیادی خونساز</td>
<td><span dir="ltr">۷۲</span></td>
<td>بیماری کراب</td>
</tr>
<tr class="even">
<td>١٣</td>
<td>پیوند کلیه</td>
<td>٧٣</td>
<td>لیپوگرانولوماتوزیس یا بیماری فاربر</td>
</tr>
<tr class="odd">
<td><span dir="ltr">۱۴</span></td>
<td>پیوند کبد</td>
<td><span dir="ltr">۷۴</span></td>
<td>لیپوئید پروتئینوز</td>
</tr>
<tr class="even">
<td><span dir="ltr">۱۵</span></td>
<td>پیوند قلب</td>
<td><span dir="ltr">۷۵</span></td>
<td>بیماری ادرار شربت افرا ( MSUD)</td>
</tr>
<tr class="odd">
<td>١۶</td>
<td>پیوند پانکراس</td>
<td>٧۶</td>
<td>پور فیریا</td>
</tr>
<tr class="even">
<td>١٧</td>
<td>پیوند روده</td>
<td>٧٧</td>
<td>هیدروکسی بوتیریک اسیدوری</td>
</tr>
<tr class="odd">
<td>١٨</td>
<td>پیوند ریه</td>
<td><span dir="ltr">۷۸</span></td>
<td>بیماری پمپه</td>
</tr>
<tr class="even">
<td>١٩</td>
<td>روانی مزمن</td>
<td>٧٩</td>
<td>تیروزینمی نوع ۲ و. و۱)</td>
</tr>
<tr class="odd">
<td>٢٠</td>
<td>دیابت و عوارض دیابت(رتینوپاتی، نفروپاتی، نوروپاتی، پای دیابتی،)</td>
<td>٨٠</td>
<td>اختلالات سیکل اوره و متابلیسم آمونیاک</td>
</tr>
<tr class="even">
<td>٢١</td>
<td>صرع مقاوم به درمان(LTM ،VNS,..)</td>
<td>٨١</td>
<td>بیماری ویلسون</td>
</tr>
<tr class="odd">
<td>٢٢</td>
<td>بیماران پارکینسون، دیستونی، ترمور و...تحت جراحیDBS</td>
<td>٨٢</td>
<td>سندروم ولفرام</td>
</tr>
<tr class="even">
<td>٢٣</td>
<td>آسیب های شنوایی شدید و عمیق</td>
<td>٨٣</td>
<td>لپرچانیسم</td>
</tr>
<tr class="odd">
<td>٢۴</td>
<td>اسکلروز لترال آمیوتروفیک(ALS)</td>
<td><span dir="ltr">۸۴</span></td>
<td>سندروم رت</td>
</tr>
<tr class="even">
<td>٢۵</td>
<td>بیماری های قلبی عروقی (سکته قلبی-سکته مغزی- آنوریسم عروقی)</td>
<td>85</td>
<td>لیپودیستروفی</td>
</tr>
<tr class="odd">
<td>٢۶</td>
<td>آسیب های نخاعی</td>
<td><span dir="ltr">۸۶</span></td>
<td>سندرم بارت</td>
</tr>
<tr class="even">
<td>٢٧</td>
<td>بی اختیاری های ادراری</td>
<td>٨٧</td>
<td>نقص بتا کتوتیولاز</td>
</tr>
<tr class="odd">
<td>٢٨</td>
<td>سوختگی</td>
<td>88</td>
<td>چدیاک هیگاشی</td>
</tr>
<tr class="even">
<td>٢٩</td>
<td>ناهنجاریهای قلبی و عروقی مادرزادی و اکتسابی</td>
<td>٨٩</td>
<td>هوموسیستینوری</td>
</tr>
<tr class="odd">
<td>٣٠</td>
<td>هپاتیت و سیروز کبدی</td>
<td>٩٠</td>
<td>هیپر گلایسینمی غیرکتوتیک</td>
</tr>
<tr class="even">
<td>٣١</td>
<td>گیلن باره</td>
<td>٩١</td>
<td>سندرم هیپراورنیتینمی ، هیپر آمونمی، هموسیترولینوری (سندروم HHH)</td>
</tr>
<tr class="odd">
<td>٣٢</td>
<td>هیدروسفالی</td>
<td>٩٢</td>
<td>لکودیستروفی</td>
</tr>
<tr class="even">
<td>٣٣</td>
<td>انواع سندروم نفروتیک</td>
<td>٩٣</td>
<td>عدم تحمل پروتئین لیزینوریک</td>
</tr>
<tr class="odd">
<td>٣۴</td>
<td>دمانس و الزهایمر</td>
<td><span dir="ltr">۹۴</span></td>
<td>لیپوفوشینوز سروئید نورونی یا بیماری بتن</td>
</tr>
<tr class="even">
<td>٣۵</td>
<td>بیماری های اتوایمیون و روماتیسمی مادرزادی و اکتسابی از جمله لوپوس، بهجت، آرتریت روماتوئید، MS، سندروم روده تحریک پذیر و سایر موارد مشابه</td>
<td>٩۵</td>
<td>پروپیونیک اسیدمی</td>
</tr>
<tr class="odd">
<td>٣۶</td>
<td>دیسپلازی های خونی و اختلالات انعقادی</td>
<td>٩۶</td>
<td>موکولیپیدوز نوع چهار</td>
</tr>
<tr class="even">
<td>٣٧</td>
<td>مبتلایان به فلج مغزی (CP)</td>
<td>٩٧</td>
<td>گلوتاریک اسیدوری نوع ۱و۲</td>
</tr>
<tr class="odd">
<td>٣٨</td>
<td>بیماری های صعب العلاج پوستی (پسوریازیس و...)</td>
<td>٩٨</td>
<td>سایر بیماری های ژنتیک و مادرزادی</td>
</tr>
<tr class="even">
<td>٣٩</td>
<td>بیماری های التهابی روده</td>
<td>٩٩</td>
<td>دهنده زنده کلیه</td>
</tr>
<tr class="odd">
<td>۴٠</td>
<td>بیماری نیمن پیک نوع A-B-C</td>
<td>100</td>
<td>هیستیوستیوز ایکس</td>
</tr>
<tr class="even">
<td>۴١</td>
<td>بیماری تی ساکس</td>
<td>١٠١</td>
<td>بیماری های مزمن انسدادی ریه</td>
</tr>
<tr class="odd">
<td>۴٢</td>
<td>جراحی ابهام دستگاه تناسلی</td>
<td>١٠٢</td>
<td>استئومیلیت مقاوم به درمان، استئومالاسی ، پاژه ، استئوپنی ومتابولیک استخوانی</td>
</tr>
<tr class="even">
<td>۴٣</td>
<td>نقائص مغزی و لوله عصبی مادرزادی</td>
<td>١٠٣</td>
<td>تیرو توکسیکوزیس و عوارض آن</td>
</tr>
<tr class="odd">
<td><span dir="ltr">۴۴</span></td>
<td>نقص سیستم ایمنی اولیه و اکتسابی</td>
<td>١٠۴</td>
<td>ناهنجاریهای مادرزادی و اکتسابی ستون فقرات، لگن و قفسه سینه</td>
</tr>
<tr class="even">
<td><span dir="ltr">۴۵</span></td>
<td>آلوپسی ( یونیورسال یا توتال)</td>
<td>١٠۵</td>
<td>میکرو آدنوم مغز با رفتار بدخیم</td>
</tr>
<tr class="odd">
<td><span dir="ltr">۴۶</span></td>
<td>اکستروفی مثانه</td>
<td><span dir="ltr">۱۰۶</span></td>
<td>توکسوپلاسموز چشمی</td>
</tr>
<tr class="even">
<td>۴٧</td>
<td>سییستینوزیس</td>
<td>١٠٧</td>
<td>پرفشاری شریان ریوی</td>
</tr>
<tr class="odd">
<td><span dir="ltr">۴۸</span></td>
<td>بیماری گوشه</td>
<td>108</td>
<td>آندومتریوز</td>
</tr>
<tr class="even">
<td>۴٩</td>
<td>دیستروفی عضلانی(لیمب-گیردل، دوشن،...)</td>
<td>109</td>
<td>سلیاک</td>
</tr>
<tr class="odd">
<td>٥٠</td>
<td>ایکتیوز</td>
<td>110</td>
<td>آسیب های بینایی شدید و عمیق</td>
</tr>
<tr class="even">
<td>۵١</td>
<td>سندروم راکی تانسکی</td>
<td>111</td>
<td>نازایی ثانویه</td>
</tr>
<tr class="odd">
<td>۵٢</td>
<td>میوپاتی میتو کندریا</td>
<td>112</td>
<td>بیماران فشارخون بالا که سابقه مصرف دارو دارند</td>
</tr>
<tr class="even">
<td>۵٣</td>
<td>میاستنی گراویس</td>
<td>113</td>
<td>فیبرو میالژیا</td>
</tr>
<tr class="odd">
<td><span dir="ltr">۵۴</span></td>
<td>نورو فیبرو ماتوزیس</td>
<td>114</td>
<td>ناهنجاری های فک</td>
</tr>
<tr class="even">
<td>٥٥</td>
<td>آکندروپلازی</td>
<td></td>
<td></td>
</tr>
<tr class="odd">
<td>5</td>
<td>استئوژنز ایمپرفکتا</td>
<td></td>
<td></td>
</tr>
<tr class="even">
<td>۵٧</td>
<td>فنیل کتونوری</td>
<td></td>
<td></td>
</tr>
<tr class="odd">
<td>۵٨</td>
<td>رتینیتیس پیگمنتوزا</td>
<td></td>
<td></td>
</tr>
<tr class="even">
<td>۵٩</td>
<td>اسکلرودرمی</td>
<td></td>
<td></td>
</tr>
<tr class="odd">
<td>۶٠</td>
<td>توبروس اسکلروزیس</td>
<td></td>
<td></td>
</tr>
</tbody>
</table>
<p><strong>ماده ۱1- نحوه جبران هزینه‌های بیمه شده:</strong></p>
<p>بیمه شده در انتخاب هر یک از بیمارستانهای داخل کشور آزاد است.</p>
<p>صورتحساب مرکز درمانی مبنای محاسبه هزینه‌های مورد تعهد بیمه گر خواهد بود؛ درصورتیکه بیمه شده به مراکز درمانی غیر طرف قرارداد بیمه گر مراجعه کند پس از پرداخت هزینه مربوطه باید صورتحساب مرکز درمانی را به انضمام نظریه پزشک یا پزشکان معالج در خصوص علت بیماری و شرح معالجات انجام شده را به بیمه گر تحویل دهد. این هزینه‌ها مطابق با شرایط عمومی حاضر و تعرفه تشخیصی-درمانی مصوب مراجع ذیصلاح قانونی در زمان تحقق هزینه‌ها محاسبه خواهند شد.</p>
<p>در خصوص دارو و ملزومات دارویی در تعهد این بیمه نامه، هزینه‌های دارویی بر اساس فهرست داروهای مجاز کشور (فارماکوپه) ایین نامه و دستورالعمل های مراجع ذی صلاح طبق برند تجویزی پزشک معالج قابل بررسی و پرداخت (طبق ماده 16 - هزینه های دارویی ) است .</p>
<p>بیمه شده در انتخاب و مراجعه به مراکز تشخیصی (تصویربرداری و آزمایشگاه) و درمانگاههای طرف قرارداد یا غیر طرف قرارداد آزاد است.</p>
<p><strong>ماده ۱2- شرایط بیمه گران مکمل:</strong></p>
<p>12-1-در صورت استفاده بیمه شده از سهم سایر بیمه گران مکمل، بیمه گر موظف است هزینه‌های مورد تعهد را طبق تعرفه تشخیصی-درمانی مصوب مراجع ذیصلاح قانونی محاسبه و مازاد آن را تا سقف تعهدات بیمه نامه پرداخت کند؛ در هر صورت بیمه شده مجاز به دریافت خسارت از بیمه گران به مبلغی بیش از هزینه‌های انجام شده نیست. در مواردی که سهم دریافتی بیمه شده از سایر بیمه گران (پایه یا مکمل) معادل و یا بیشتر از میزان فرانشیز مندرج در بیمه نامه باشد فرانشیز کسر نخواهد شد.</p>
<p>12-2- چنانچه بیمه شده همزمان تحت پوشش بیش از یک شرکت بیمه باشد در اولویت­بندی استفاده از پوشش هرکدام از شرکت های بیمه مخیر است.</p>
<p><strong>ماده ۱3- فسخ بیمه نامه</strong></p>
<p>بیمه گر یا بیمه شده می­توانند در موارد زیر برای فسخ بیمه نامه اقدام نمایند:</p>
<p><strong>الف- موارد فسخ از طرف بیمه گر:</strong></p>
<p>۱. عدم پرداخت تمام حق بیمه و یا اقساط آن در سررسید مقرر.</p>
<p>۲. هرگاه بیمه شده سهواً یا عمدآ و بدون سوءنیت مطالبی خلاف واقع اظهار کند و یا از اظهار مطالبی خودداری کند و یا از بیان حقیقت خودداری نموده و یا بیماری های با منشا به قبل خود را کتمان نماید، به نحوی که در نظر بیمه گر موضوع خطر تغییر یابد و یا از اهمیت آن کاسته شود. بیمه گر حق دارد قرارداد را یک طرفه فسخ نماید.</p>
<p>۳. در صورت تشدید خطر موضوع بیمه نامه و عدم موافقت بیمه گزار با افزایش حق بیمه.</p>
<p><strong>ب- موارد فسخ از طرف بیمه شده:</strong></p>
<p>۱. انتقال پورتفوی بیمه گر و یا توقف فعالیت بیمه گر به هر دلیل.</p>
<p>۲. انصراف بیمه شده <strong>حداکثر تا 20 روز پس از صدور قرارداد منوط به عدم دریافت هرگونه خسارت درمانی.</strong></p>
<p><strong>ج- نحوه تسویه حق بیمه در موارد فسخ:</strong></p>
<p>۱. در صورت فسخ بیمه نامه از طرف بیمه گر، حق بیمه تا زمان فسخ به صورت روزشمار محاسبه می‌شود.</p>
<p>۲. در صورت فسخ بیمه نامه از طرف بیمه شده، حق بیمه تا زمان فسخ بر اساس حق بیمه هر ماه محاسبه می‌شود (کسر ماه یک ماه تمام منظور خواهد شد). درصورتیکه تا زمان فسخ بیمه نامه، نسبت مجموع خسارت پرداختی و معوق به حق بیمه پرداختی آن بیشتر از 85 درصد باشد، بیمه شده متعهد است مانده حق بیمه سالیانه متعلقه را تا میزانی که نسبت مذکور به 85 درصد برسد به بیمه گر پرداخت کند. بیمه گر می تواند برای دریافت مبلغ مذکور اقدام نماید.</p>
<p>۳. درصورتیکه فسخ بیمه نامه توسط بیمه گر بر اساس عدم رعایت اصل حسن نیت از طرف بیمه شده انجام پذیرد، بیمه گر محق به دریافت حق بیمه مربوطه تا تاریخ حذف بیمه شده است. بیمه نامه ابتدا تعلیق و پس از اعلام به بیمه شده فسخ می گردد.</p>
<p>4. هرگونه پیشنهاد و اظهار بیمه شده و بیمه گر در رابطه با این بیمه نامه باید به­طور کتبی به آخرین نشانی اعلام شده ارسال شود.</p>
<p><strong>د- نحوه فسخ از سوی بیمه گر:</strong></p>
<p>پس از تشخیص بیمه گر مبنی بر فسخ قرارداد، مدیر شعبه مربوطه در شرکت بیمه گر، موضوع فسخ بیمه نامه را مجاز است کتباً به بیمه شده اطلاع دهد. بدیهی است پس از اعلام فسخ، بیمه گر هیچ گونه تعهدی نسبت به جبران هزینه های درمانی بیمه شده ندارد و بیمه شده با پذیرش این قرارداد به صورت آنلاین و یا حضوری و یا امضای ذیل این اسناد، هرگونه اعتراضی را از خود سلب و ساقط نمود.</p>
<p>ه- نحوه فسخ از سوی بیمه شده:</p>
<p>بیمه شده می بایست درخواست فسخ خود را در چهارچوب بازه زمانی مقرر ( ماده 13 بند ب ) ، کتباً به شرکت بیمه گر اعلام نماید.</p>
<p><strong>ماده ۱4- مهلت پرداخت خسارت :</strong></p>
<p>بیمه گر باید حداکثر ظرف مدت پانزده روز کاری پس از تاریخ دریافت همه اسناد و مدارکی که بتواند به وسیله آنها میزان خسارت وارده و حدود تعهد خود را تشخیص دهد، خسارات را پرداخت کند.</p>
<p><strong>ماده ۱5- حل اختلاف :</strong></p>
<p>در صورت بروز هرگونه مشکل و اختلاف و یا اختلاف در نحوه اجرای قرارداد و یا تفسیر مفاد قرارداد بین طرفین، موضوع ایتدا از طریق مذاکره حل و فصل خواهد شد. در صورت عدم حصول نتیجه، طرفین می توانند موضوع را از طریق مراجع قضایی پیگیری نمایند.</p>
<p><strong>ماده 16- مدارک و اسناد لازم جهت بررسی و جبران هزینه‌های درمانی</strong></p>
<p><strong>خسارات بیمارستانی (در صورت مراجعه به مراکز غیر طرف قرارداد و یا پرداخت مستقیم توسط بیمه شده):</strong></p>
<p><strong>بیمارستان خصوصی</strong>:</p>
<p>.صورتحساب مرکز درمانی ، ریز دارو لوازم مصرفی، گزارش تصویربرداریها، برگه سیر بیماری، برگه مشاوره ها، برگه شرح عمل،برگه چارت بیهوشی، برگه اورژانس ، برگه شرح حال، گواهی مربوط به جراح، کمک جراح ، متخصص بیهوشی، در صورت غیرطرف قرارداد بودن با بیمه پایه گواهی پرداختی بیمه پایه</p>
<p><strong>بیمارستان های دولتی دانشگاهی:</strong></p>
<p>برگه صورتحساب بیمارستان ، برگه شرح حال، برگه اورژانس، گزارش شرح جراحی و برگه بیهوشی، ریز دارو ولوازم مصرفی(بابت دارو ولوازمی که مابه التفاوت دارند)، ریز آزمایشگاه ( در صورت که مابه التفاوت درخواست کرده باشد)،ریز تصویربرداریها(در صورتیکه مابه التفاوت درخواست کرده باشد)</p>
<p><strong>خسارات آزمایشگاه:</strong></p>
<p>در صورتیکه نسخه الکترونیک باشد: اصل رسید(قبض) آزمایشگاه، جواب آزمایش</p>
<p>در صورتیکه نسخه غیرالکترونیک باشد:دستور آزمایش، اصل رسیدآزمایشگاه، جواب آزمایش</p>
<p><strong>خسارات تصویربرداری:</strong></p>
<p>در صورتیکه نسخه الکترونیک باشد: اصل رسید(قبض) ، جواب تصویربرداری</p>
<p>در صورتیکه نسخه غیرالکترونیک باشد:</p>
<p>دستور تصویربرداری، اصل رسیدتصویربرداری، جواب تصویربرداری</p>
<p><strong>خسارات دندانپزشکی:</strong></p>
<p>اصل رسید مرکز،رادیولوژی قبل و بعد از انجام خدمت، در صورت انجام خدمت ایمپلنت <span dir="ltr">CBCT</span> قبل از انجام کار</p>
<p><strong>خسارات دارویی:</strong></p>
<p>در صورتیکه نسخه الکترونیک باشد:</p>
<p>کد رهگیری،اصل رسید داروخانه</p>
<p>در صورتیکه نسخه غیرالکترونیک باشد:</p>
<p>نسخه ، اصل رسید داروخانه</p>
<p><strong>جهت داروهای خاص و هزینه بر:</strong></p>
<p>علاوه بر موارد فوق کاردکس داروهای خاص و هزینه بر نیز ضمیمه گردد.</p>
<p><strong>خسارت تجهیزات پزشکی (ایمپلنت) کارگذاری شده در بدن حین عمل جراحی:</strong></p>
<p>برگه صورتحساب بیمارستان، برگه شرح جراحی، فاکتور رسمی معتبرشرکت تجهیزات پزشکی، تصویربرداری های بعد از جراحی، الصاق لیبل تجهیزات روی برگه شرح عمل یا تجهیزات الزامیست.</p>
<p>در صورتیکه از سهم پایه استفاده کرده است رسید بیمه پایه الزامیست.</p>
<p><strong>ز: خسارت سمعک:</strong></p>
<p>گزارش ادیومتری(شنوایی سنجی)، .دستور متخصص <span dir="ltr">ENT</span>(گوش و حلق وبینی)، فاکتور رسمی سمعک که از مرکز تجهیزات پزشکی تهیه شده است .</p>
<p><strong>ماده 17- سایر موارد:</strong></p>
<p>۱. بیمه شده متعهد است در طول بیمه نامه اصل صورت هزینه‌های درمانی را حداکثر ظرف مدت ۶ ماه پس از مرخص شدن از بیمارستان یا تسویه با مراکز تشخیصی و درمانی (چنانچه توسط بیمه شده هزینه پرداخت شده باشد) یا یک ماه بعد از دریافت وجه خسارت از بیمه گر اول به بیمه آتیه سازان حافظ تحویل نماید. همچنین پس از انقضاء بیمه نامه حداکثر 3ماه (از تاریخ وقوع هزینه) مهلت ارائه مدارک وجود دارد. درغیر اینصورت پس از انقضاء مهلت­های مذکور، بیمه گر تعهدی نسبت به پرداخت خسارت نخواهد داشت.</p>
<p><strong>تبصره 1:</strong> مهلت تکمیل مدارک و ارسال مجدد آن پس از عودت، حداکثر یک ماه از تاریخ عودت مدارک است.</p>
<p>۲. بیمه شده متعهد است حق بیمه متعلق به قرارداد را باتوجه به شرایط قرارداد آن پرداخت نماید. در غیر این صورت تعهدات بیمه گر از تاریخ سررسید حق بیمه پرداخت نشده به حالت تعلیق درآمده و در زمان تعلیق، بیمه گر هیچگونه تعهدی نسبت به جبران خسارت وارده به بیمه شدگان را ندارد و بروز هرگونه مشکلی در این خصوص به عهده بیمه شده خواهد بود.</p>
<p>۳. اعتبار قرارداد منوط به پرداخت اقساط حق بیمه طبق مفاد بیمه نامه می‌باشد.</p>
<p><strong>تبصره ۲:</strong> در صورت فسخ بیمه نامه از طرف بیمه شده این بند نیز اعمال می‌گردد.</p>
<p>۴. عدم انجام تعهدات بیمه گر به علت تأخیر و یا امتناع بیمه شده از پرداخت حق بیمه به هیچ وجه رافع مسئولیت بیمه شده در پرداخت حق بیمه نمی‌باشد و بیمه شده درهرحال موظف و مکلف است حق بیمه متعلقه را در موعد مقرر به بیمه گر پرداخت نماید.</p>
<p>5. این بیمه نامه مکمل بیمه خدمات درمانی و سازمان تأمین اجتماعی و بیمه گران پایه مشابه می‌باشد (بیمه گر اول)، لذا بیمه شدگان در صورت داشتن بیمه پایه باید در ابتدا به مراجع مذکور مراجعه نموده و پس از دریافت سهم خسارت از این مراکز، رونوشت برابر اصل مدارک مربوطه را به انضمام رونوشت تاییدیه مالی صادر شده توسط بیمه پایه، به بیمه آتیه سازان حافظ تحویل نمایند.</p>
<p>6. چنانچه سهم بیمه گر اول از فرانشیز قرارداد کمتر باشد میزان فرانشیز قابل اعمال و معادل ما به التفاوت سهم بیمه گر اول از فرانشیز قرارداد خواهد بود.</p>
<p>7. در خصوص هزینه دستمزد پزشکان، با ارائه معرفینامه بیمه آتیه سازان حافظ به مراکز طرف قرارداد، ما به التفاوت حق الزحمه دریافتی پزشکان قابل پرداخت نمی‌باشد.</p>
<p>8. کلیه هزینه‌های پاراکلینیکی و بیمارستانی، طبق تعرفه وزارت بهداشت و درمان و کتاب ارزشهای نسبی و خدمات مراقبتهای سلامت در جمهوری اسلامی ایران پرداخت خواهد شد.</p>
<p><strong>تبصره ۳:</strong> خدمات دندانپزشکی نیز بر اساس تعرفه‌های سندیکای بیمه گران ایران قابل پرداخت می‌باشد.</p>
<p><strong>تبصره ۴:</strong> هزینه‌های ویزیت بر اساس آخرین تعرفه‌های مصوب هیئت وزیران پرداخت می‌گردد.</p>
<p>9. هزینه‌های پزشکی و بیمارستانی بیمه شدگانی که به علت عدم امکان معالجه در داخل کشور با تشخیص پزشک معالج بیمه شده و با تأیید بیمه گر به خارج اعزام می­گردند و یا هنگام مسافرت به خارج از کشور نیاز به تشخیص و معالجه پیدا میکنند درصورتیکه سفارت یا کنسولگری جمهوری اسلامی ایران در کشور مربوطه، صورتحسابهای آنان را تأیید کند تا سقف هزینه‌های مورد تعهد بیمه گر مندرج در بیمه نامه پرداخت خواهد شد. در صورت عدم وجود هریک از شرایط فوق، هزینه‌های انجام شده باتوجه به بالاترین تعرفه مصوب هیئت وزیران محاسبه خواهد شد.</p>
<p>۱0. میزان خسارت بر اساس نرخ ارز اعلام شده توسط بانک مرکزی جمهوری اسلامی ایران در زمان ترخیص از بیمارستان محاسبه خواهد شد.</p>
<p>۱1. چنانچه در مدت بستری، بیمه نامه منقضی شود بیمه گر متعهد به پرداخت هزینه‌های تحت پوشش تا تاریخ ترخیص است.</p>
<p>۱2. شکستگی ها و دررفتگی ها می‌بایست قبل از عمل به تأیید پزشک معتمد بیمه گر برسد.</p>
<p>۱3. در صورت بروز خطرات موضوع بیمه، خسارتهای بیمارستانی و پاراکلینیکی به حساب بیمه شده واریز خواهد شد (شماره شبا یا شماره حساب اعلام شده از سوی بیمه شده).</p>
<p>۱4. اشتباه در محاسبات و پرداخت حق بیمه و خسارت از ناحیه طرفین قابل برگشت می‌باشد.</p>
<p>۱5. مرور زمان دعاوی ناشی از تعهدات بیمه گر یکسال از تاریخ انقضاء مدت قرارداد می‌باشد.</p>
<p>۱6. چنانچه موارد مذکور در بیمه نامه و ضمائم و ملحقاتی که بعداً و در صورت لزوم صادر می‌شود، با نظرات بیمه شده مطابقت نداشته باشد، بیمه شده موظف است حداکثر ظرف مدت ۱۵ روز از تاریخ دریافت، تقاضای تصحیح آن را بنماید. در غیر اینصورت مراتب، تایید شده تلقی خواهد شد. هر گونه عملی خلاف این شرط منوط به تایید کتبی بیمه گر خواهد بود.</p>
<p>۱7. پرداخت حق بیمه از سوی بیمه گزار و قبول آن از طرف بیمه گر به منزله تأیید و پذیرش بیمه نامه و شرایط عمومی و خصوصی از ناحیه طرفین می‌باشد.</p>
<p>18. در خصوص مواردی که در این قرارداد به آن اشاره نشده است مطابق با آیین نامه ۹۹ مصوب شورای عالی بیمه اقدام خواهد شد.</p>
<p>19. علاوه بر استثنائات ماده ۱۲، اعمال غیرمجاز در مطب مطابق با ابلاغ سازمان نظام پزشکی ج.ا.ا، خارج از شمول این بیمه نامه می‌باشد.</p>
<p>۲0. تمدید بیمه نامه برای سال بعد، منوط به ثبت درخواست بیمه شده و بررسی مجدد سوابق پزشکی و عملکرد بیمه نامه سال قبل بیمه شده است. بیمه گر در پذیرش و یا عدم پذیرش درخواست تمدید بیمه نامه مختار می‌باشد.</p>
<p>۲1. شرایط عمومی و خصوصی شامل 17 ماده تنظیم و مورد پذیرش و توافق طرفین قرار گرفته است.</p>
</template>


<script>
window.INS_CATALOG = @json($catalog);
window.INS_API = {
    otpSend:   "{{ route('individual.otp.send') }}",
    otpVerify: "{{ route('individual.otp.verify') }}",
    inquiryNid: "{{ route('individual.inquiry.nid') }}",
    inquirySheba: "{{ route('individual.inquiry.sheba') }}",
    orders: "{{ url('/individual-insurance/orders') }}"
};
</script>
<script src="{{ asset('individual-insurance/app.js') }}?v={{ filemtime(public_path('individual-insurance/app.js')) }}"></script>
</body>
</html>
