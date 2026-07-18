<?php header('Content-Type: text/html; charset=utf-8'); ?>
<!DOCTYPE html>
<html lang="ar" dir="rtl">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>RU-DZ Connect | منصة إدارة وكالات الدراسة في الخارج</title>
    <meta name="description" content="منصة SaaS متكاملة لإدارة وكالات الدراسة في روسيا. نظام White-label كامل، إدارة الطلاب، العقود الإلكترونية وأكثر.">
    <link href="https://fonts.googleapis.com/css2?family=Tajawal:wght@300;400;500;700;900&display=swap" rel="stylesheet">
    <link href="https://unpkg.com/boxicons@2.1.4/css/boxicons.min.css" rel="stylesheet">
    <style>
        :root {
            --primary: #2563eb;
            --primary-dark: #1d4ed8;
            --secondary: #7c3aed;
            --accent: #06b6d4;
            --gold: #f59e0b;
            --dark: #0f172a;
            --text: #e2e8f0;
            --text-muted: #94a3b8;
            --border: rgba(255,255,255,0.08);
        }
        * { margin: 0; padding: 0; box-sizing: border-box; }
        body { font-family: 'Tajawal', sans-serif; background: var(--dark); color: var(--text); overflow-x: hidden; }

        nav {
            position: fixed; top: 0; left: 0; right: 0; z-index: 100;
            background: rgba(15,23,42,0.9); backdrop-filter: blur(20px);
            border-bottom: 1px solid var(--border);
            padding: 0 5%; display: flex; align-items: center; justify-content: space-between; height: 70px;
        }
        .logo { font-size: 1.4rem; font-weight: 900; color: #fff; text-decoration: none; }
        .logo span { color: var(--accent); }
        .nav-cta {
            background: var(--primary); color: #fff; padding: 10px 24px;
            border-radius: 50px; text-decoration: none; font-weight: 700; font-size: 0.95rem; transition: all 0.3s;
            display: inline-flex; align-items: center; gap: 8px;
        }
        .nav-cta:hover { background: var(--primary-dark); transform: translateY(-2px); }

        .hero {
            min-height: 100vh; display: flex; align-items: center; justify-content: center;
            text-align: center; padding: 100px 5% 60px; position: relative; overflow: hidden;
        }
        .hero::before {
            content: ''; position: absolute; inset: 0;
            background: radial-gradient(ellipse 80% 60% at 50% 0%, rgba(37,99,235,0.25) 0%, transparent 70%),
                        radial-gradient(ellipse 50% 40% at 80% 80%, rgba(124,58,237,0.15) 0%, transparent 60%);
        }
        .hero-badge {
            display: inline-flex; align-items: center; gap: 8px;
            background: rgba(37,99,235,0.15); border: 1px solid rgba(37,99,235,0.4);
            border-radius: 50px; padding: 8px 20px; font-size: 0.9rem; color: #93c5fd; margin-bottom: 30px;
        }
        .hero h1 {
            font-size: clamp(2.2rem, 5vw, 4rem); font-weight: 900; line-height: 1.2; margin-bottom: 25px;
            background: linear-gradient(135deg, #fff 30%, #93c5fd 100%);
            -webkit-background-clip: text; -webkit-text-fill-color: transparent;
        }
        .hero p { font-size: clamp(1rem, 2vw, 1.2rem); color: var(--text-muted); max-width: 650px; margin: 0 auto 40px; line-height: 1.8; }
        .hero-btns { display: flex; gap: 15px; justify-content: center; flex-wrap: wrap; }
        .btn-primary {
            background: linear-gradient(135deg, var(--primary), var(--secondary));
            color: #fff; padding: 16px 36px; border-radius: 50px; text-decoration: none;
            font-weight: 700; font-size: 1.05rem; transition: all 0.3s;
            display: inline-flex; align-items: center; gap: 10px;
            box-shadow: 0 10px 40px rgba(37,99,235,0.4);
        }
        .btn-primary:hover { transform: translateY(-3px); box-shadow: 0 15px 50px rgba(37,99,235,0.5); }
        .btn-secondary {
            background: rgba(255,255,255,0.07); border: 1px solid var(--border);
            color: #fff; padding: 16px 36px; border-radius: 50px; text-decoration: none;
            font-weight: 700; font-size: 1.05rem; transition: all 0.3s;
            display: inline-flex; align-items: center; gap: 10px;
        }
        .btn-secondary:hover { background: rgba(255,255,255,0.12); transform: translateY(-3px); }

        .hero-stats { display: flex; gap: 25px; justify-content: center; flex-wrap: wrap; margin-top: 60px; }
        .stat-card {
            background: rgba(255,255,255,0.05); border: 1px solid var(--border);
            border-radius: 16px; padding: 20px 30px; text-align: center;
        }
        .stat-card .num { font-size: 2rem; font-weight: 900; color: var(--accent); }
        .stat-card .label { font-size: 0.85rem; color: var(--text-muted); margin-top: 4px; }

        section { padding: 90px 5%; }
        .section-label {
            display: inline-block; background: rgba(37,99,235,0.15); border: 1px solid rgba(37,99,235,0.3);
            color: #93c5fd; padding: 6px 18px; border-radius: 50px; font-size: 0.85rem; font-weight: 700; margin-bottom: 20px;
        }
        h2.section-title {
            font-size: clamp(1.8rem, 3.5vw, 2.8rem); font-weight: 900; margin-bottom: 15px;
            background: linear-gradient(135deg, #fff, #cbd5e1);
            -webkit-background-clip: text; -webkit-text-fill-color: transparent;
        }
        .section-sub { color: var(--text-muted); font-size: 1.05rem; max-width: 550px; line-height: 1.8; }
        .section-header { margin-bottom: 60px; }

        .features-grid { display: grid; grid-template-columns: repeat(auto-fit, minmax(280px, 1fr)); gap: 24px; }
        .feature-card {
            background: rgba(255,255,255,0.03); border: 1px solid var(--border);
            border-radius: 20px; padding: 30px; transition: all 0.3s;
        }
        .feature-card:hover { border-color: rgba(37,99,235,0.4); transform: translateY(-5px); }
        .feature-icon { font-size: 2rem; margin-bottom: 18px; }
        .feature-card h3 { font-size: 1.1rem; font-weight: 700; margin-bottom: 10px; }
        .feature-card p { color: var(--text-muted); font-size: 0.95rem; line-height: 1.7; }

        .pricing-toggle { display: flex; align-items: center; justify-content: center; gap: 15px; margin-bottom: 50px; }
        .toggle-label { color: var(--text-muted); font-size: 0.95rem; font-weight: 500; }
        .toggle-label.active { color: #fff; font-weight: 700; }
        .toggle-switch {
            width: 54px; height: 28px; background: var(--primary);
            border-radius: 50px; cursor: pointer; position: relative; transition: 0.3s;
        }
        .toggle-switch::after {
            content: ''; position: absolute; top: 4px; right: 4px;
            width: 20px; height: 20px; background: #fff; border-radius: 50%; transition: 0.3s;
        }
        .toggle-switch.annual::after { right: auto; left: 4px; }
        .save-badge {
            background: rgba(16,185,129,0.2); color: #34d399;
            border: 1px solid rgba(16,185,129,0.3);
            padding: 3px 10px; border-radius: 50px; font-size: 0.8rem; font-weight: 700;
        }

        .pricing-grid { display: grid; grid-template-columns: repeat(auto-fit, minmax(300px, 1fr)); gap: 24px; align-items: start; }
        .pricing-card {
            background: rgba(255,255,255,0.03); border: 1px solid var(--border);
            border-radius: 24px; padding: 36px; position: relative; transition: all 0.3s;
        }
        .pricing-card:hover { transform: translateY(-5px); }
        .pricing-card.featured {
            background: linear-gradient(135deg, rgba(37,99,235,0.15), rgba(124,58,237,0.1));
            border-color: rgba(37,99,235,0.5); transform: scale(1.04);
        }
        .pricing-card.featured:hover { transform: scale(1.04) translateY(-5px); }
        .popular-badge {
            position: absolute; top: -14px; right: 50%; transform: translateX(50%);
            background: linear-gradient(135deg, var(--primary), var(--secondary));
            color: #fff; padding: 5px 20px; border-radius: 50px;
            font-size: 0.82rem; font-weight: 700; white-space: nowrap;
        }
        .plan-name { font-size: 1.1rem; font-weight: 700; color: var(--text-muted); margin-bottom: 8px; }
        .plan-price { font-size: 3rem; font-weight: 900; color: #fff; line-height: 1; margin-bottom: 5px; }
        .plan-price span { font-size: 1.2rem; color: var(--text-muted); }
        .plan-yearly { color: var(--text-muted); font-size: 0.9rem; margin-bottom: 25px; }
        .plan-yearly strong { color: #34d399; }
        .plan-divider { border: none; border-top: 1px solid var(--border); margin: 25px 0; }
        .plan-features { list-style: none; margin-bottom: 30px; }
        .plan-features li { display: flex; align-items: flex-start; gap: 12px; padding: 8px 0; font-size: 0.95rem; color: #cbd5e1; }
        .plan-features li i { color: #34d399; font-size: 1.2rem; flex-shrink: 0; margin-top: 2px; }
        .plan-features li.muted { color: #64748b; }
        .plan-features li.muted i { color: #64748b; }
        .btn-plan { display: block; text-align: center; width: 100%; padding: 14px; border-radius: 12px; font-weight: 700; font-size: 1rem; text-decoration: none; transition: all 0.3s; }
        .btn-outline { border: 1px solid rgba(255,255,255,0.2); color: #fff; background: transparent; }
        .btn-outline:hover { background: rgba(255,255,255,0.08); }
        .btn-filled { background: linear-gradient(135deg, var(--primary), var(--secondary)); color: #fff; box-shadow: 0 8px 30px rgba(37,99,235,0.4); }
        .btn-filled:hover { box-shadow: 0 12px 40px rgba(37,99,235,0.6); transform: translateY(-2px); }

        .steps { display: grid; grid-template-columns: repeat(auto-fit, minmax(220px, 1fr)); gap: 24px; }
        .step { text-align: center; padding: 30px 20px; background: rgba(255,255,255,0.03); border: 1px solid var(--border); border-radius: 20px; transition: 0.3s; }
        .step:hover { border-color: rgba(37,99,235,0.4); transform: translateY(-5px); }
        .step-num { width: 50px; height: 50px; border-radius: 50%; background: linear-gradient(135deg, var(--primary), var(--secondary)); display: flex; align-items: center; justify-content: center; font-size: 1.3rem; font-weight: 900; margin: 0 auto 20px; }
        .step h3 { font-size: 1.1rem; font-weight: 700; margin-bottom: 10px; }
        .step p { color: var(--text-muted); font-size: 0.92rem; line-height: 1.7; }

        .cta-box {
            background: linear-gradient(135deg, rgba(37,99,235,0.2), rgba(124,58,237,0.15));
            border: 1px solid rgba(37,99,235,0.3); border-radius: 28px; padding: 70px 40px; text-align: center;
        }
        .cta-box h2 { font-size: 2.2rem; font-weight: 900; margin-bottom: 15px; }
        .cta-box p { color: var(--text-muted); font-size: 1.05rem; margin-bottom: 35px; max-width: 500px; margin-left: auto; margin-right: auto; }

        footer { border-top: 1px solid var(--border); padding: 30px 5%; text-align: center; color: var(--text-muted); font-size: 0.9rem; }

        .orb { position: fixed; border-radius: 50%; filter: blur(80px); pointer-events: none; z-index: -1; opacity: 0.35; }
        .orb-1 { width: 400px; height: 400px; background: rgba(37,99,235,0.3); top: -100px; right: -100px; }
        .orb-2 { width: 300px; height: 300px; background: rgba(124,58,237,0.2); bottom: 20%; left: -80px; }

        .price-annual { display: none; }
        .note-annual { display: none; }

        @media (max-width: 768px) {
            .pricing-card.featured { transform: scale(1); }
        }
    </style>
</head>
<body>
<div class="orb orb-1"></div>
<div class="orb orb-2"></div>

<!-- NAV -->
<nav>
    <a href="#" class="logo">RU<span>-DZ</span> Connect</a>
    <a href="https://wa.me/79523783412" target="_blank" class="nav-cta">
        <i class='bx bxl-whatsapp'></i> تواصل معنا
    </a>
</nav>

<!-- HERO -->
<section class="hero">
    <div style="position:relative;z-index:1;">
        <div class="hero-badge">
            <i class='bx bx-rocket' style="color:var(--accent)"></i>
            منصة SaaS لإدارة وكالات الدراسة في الخارج
        </div>
        <h1>ابنِ وكالتك الرقمية<br>في دقائق</h1>
        <p>احصل على موقع إلكتروني كامل بهويتك البصرية الخاصة، ونظام متكامل لإدارة طلابك، عقودك، ومدفوعاتك — كل شيء في مكان واحد.</p>
        <div class="hero-btns">
            <a href="https://wa.me/79523783412?text=مرحباً، أريد الاشتراك في منصة RU-DZ Connect" target="_blank" class="btn-primary">
                <i class='bx bxl-whatsapp'></i> ابدأ الآن مجاناً (14 يوم)
            </a>
            <a href="#pricing" class="btn-secondary">
                <i class='bx bx-package'></i> عرض الباقات
            </a>
        </div>
        <div class="hero-stats">
            <div class="stat-card"><div class="num">14</div><div class="label">يوم تجريبي مجاناً</div></div>
            <div class="stat-card"><div class="num">∞</div><div class="label">عدد الطلاب (بريميوم)</div></div>
            <div class="stat-card"><div class="num">100%</div><div class="label">White-label كامل</div></div>
            <div class="stat-card"><div class="num">3</div><div class="label">لغات مدعومة</div></div>
        </div>
    </div>
</section>

<!-- FEATURES -->
<section id="features">
    <div class="section-header" style="text-align:center;">
        <div class="section-label">✨ الميزات</div>
        <h2 class="section-title">كل ما تحتاجه في منصة واحدة</h2>
        <p class="section-sub" style="margin:0 auto;">من إدارة الطلاب إلى العقود الإلكترونية، نوفر لك أدوات احترافية تختصر وقتك وتضاعف إنتاجيتك.</p>
    </div>
    <div class="features-grid">
        <div class="feature-card"><div class="feature-icon">🌐</div><h3>موقع White-label كامل</h3><p>موقعك الخاص بنطاقك واسمك وألوانك وشعارك. لا يعرف أحد أنك تستخدم منصتنا.</p></div>
        <div class="feature-card"><div class="feature-icon">👥</div><h3>إدارة الطلاب</h3><p>تتبع كل طالب من لحظة تسجيله حتى وصوله للجامعة. ملفات منظمة وإحصائيات فورية.</p></div>
        <div class="feature-card"><div class="feature-icon">📄</div><h3>عقود إلكترونية</h3><p>أنشئ وأرسل العقود الرسمية وقم بطباعتها أو حفظها PDF بضغطة واحدة.</p></div>
        <div class="feature-card"><div class="feature-icon">📊</div><h3>لوحة تحكم ذكية</h3><p>إحصائيات فورية، تقارير مفصلة، وإدارة كاملة للوكالة من مكان واحد.</p></div>
        <div class="feature-card"><div class="feature-icon">🎫</div><h3>نظام تذاكر الدعم</h3><p>تواصل مباشر وفوري بين طلابك وفريقك. لا يضيع أي سؤال أو طلب.</p></div>
        <div class="feature-card"><div class="feature-icon">✈️</div><h3>متابعة الفيزا والمطار</h3><p>نظام متخصص لمتابعة إجراءات التأشيرة واستقبال الطلاب من المطار.</p></div>
    </div>
</section>

<!-- HOW IT WORKS -->
<section id="how" style="background:rgba(255,255,255,0.02);margin:0;border-radius:0;">
    <div class="section-header" style="text-align:center;">
        <div class="section-label">🚀 كيف يعمل؟</div>
        <h2 class="section-title">ابدأ في 4 خطوات بسيطة</h2>
    </div>
    <div class="steps">
        <div class="step"><div class="step-num">1</div><h3>اختر باقتك</h3><p>اختر الباقة المناسبة لحجم وكالتك واحتياجاتك.</p></div>
        <div class="step"><div class="step-num">2</div><h3>أنشئ وكالتك</h3><p>أضف اسم وكالتك، شعارك، ألوانك — في دقائق.</p></div>
        <div class="step"><div class="step-num">3</div><h3>شارك الرابط</h3><p>شارك رابط وكالتك مع طلابك ليسجلوا مباشرة.</p></div>
        <div class="step"><div class="step-num">4</div><h3>تابع وأدِر</h3><p>أدر ملفات طلابك، عقودك، ومدفوعاتك بسهولة تامة.</p></div>
    </div>
</section>

<!-- PRICING -->
<section id="pricing">
    <div class="section-header" style="text-align:center;">
        <div class="section-label">💳 الباقات والأسعار</div>
        <h2 class="section-title">أسعار شفافة بدون مفاجآت</h2>
        <p class="section-sub" style="margin:0 auto 30px;">ابدأ بفترة تجريبية مجانية 14 يوماً، لا بطاقة بنكية مطلوبة.</p>
    </div>
    <div class="pricing-toggle">
        <span class="toggle-label active" id="lbl-m">شهري</span>
        <div class="toggle-switch" id="tog" onclick="togglePrice()"></div>
        <span class="toggle-label" id="lbl-a">سنوي</span>
        <span class="save-badge">وفّر 25%</span>
    </div>
    <div class="pricing-grid">

        <!-- BASIC -->
        <div class="pricing-card">
            <div class="plan-name">🥉 الباقة الأساسية</div>
            <div class="plan-price price-monthly">20$ <span>/ شهر</span></div>
            <div class="plan-price price-annual">180$ <span>/ سنة</span></div>
            <div class="plan-yearly">
                <span class="note-annual"><strong>وفّرت 60$</strong> · </span>
                فترة تجريبية 14 يوماً مجاناً
            </div>
            <hr class="plan-divider">
            <ul class="plan-features">
                <li><i class='bx bx-check-circle'></i> موقع White-label كامل</li>
                <li><i class='bx bx-check-circle'></i> حتى <strong>50 طالب</strong></li>
                <li><i class='bx bx-check-circle'></i> لوحة تحكم الوكالة</li>
                <li><i class='bx bx-check-circle'></i> إدارة الملفات والعقود</li>
                <li><i class='bx bx-check-circle'></i> دعم عبر البريد الإلكتروني</li>
                <li class="muted"><i class='bx bx-x'></i> Subdomain مخصص</li>
                <li class="muted"><i class='bx bx-x'></i> نطاق خاص (Custom Domain)</li>
            </ul>
            <a href="https://wa.me/79523783412?text=أريد الاشتراك في الباقة الأساسية" target="_blank" class="btn-plan btn-outline">ابدأ مجاناً</a>
        </div>

        <!-- ADVANCED -->
        <div class="pricing-card featured">
            <div class="popular-badge">⭐ الأكثر طلباً</div>
            <div class="plan-name" style="color:#93c5fd;">🥈 الباقة المتقدمة</div>
            <div class="plan-price price-monthly">50$ <span>/ شهر</span></div>
            <div class="plan-price price-annual">450$ <span>/ سنة</span></div>
            <div class="plan-yearly">
                <span class="note-annual"><strong>وفّرت 150$</strong> · </span>
                فترة تجريبية 14 يوماً مجاناً
            </div>
            <hr class="plan-divider">
            <ul class="plan-features">
                <li><i class='bx bx-check-circle'></i> موقع White-label كامل</li>
                <li><i class='bx bx-check-circle'></i> حتى <strong>200 طالب</strong></li>
                <li><i class='bx bx-check-circle'></i> لوحة تحكم متقدمة + تقارير</li>
                <li><i class='bx bx-check-circle'></i> <strong>Subdomain مخصص</strong></li>
                <li><i class='bx bx-check-circle'></i> نظام تذاكر الدعم</li>
                <li><i class='bx bx-check-circle'></i> دعم ذو أولوية</li>
                <li class="muted"><i class='bx bx-x'></i> نطاق خاص (Custom Domain)</li>
            </ul>
            <a href="https://wa.me/79523783412?text=أريد الاشتراك في الباقة المتقدمة" target="_blank" class="btn-plan btn-filled">ابدأ مجاناً</a>
        </div>

        <!-- PREMIUM -->
        <div class="pricing-card">
            <div class="plan-name" style="color:var(--gold);">🥇 باقة البريميوم</div>
            <div class="plan-price price-monthly">100$ <span>/ شهر</span></div>
            <div class="plan-price price-annual">900$ <span>/ سنة</span></div>
            <div class="plan-yearly">
                <span class="note-annual"><strong>وفّرت 300$</strong> · </span>
                فترة تجريبية 14 يوماً مجاناً
            </div>
            <hr class="plan-divider">
            <ul class="plan-features">
                <li><i class='bx bx-check-circle'></i> موقع White-label كامل</li>
                <li><i class='bx bx-check-circle'></i> <strong>طلاب غير محدودين</strong></li>
                <li><i class='bx bx-check-circle'></i> لوحة تحكم متقدمة + تقارير</li>
                <li><i class='bx bx-check-circle'></i> <strong>Subdomain مخصص</strong></li>
                <li><i class='bx bx-check-circle'></i> <strong>نطاق خاص (Custom Domain)</strong></li>
                <li><i class='bx bx-check-circle'></i> نظام تذاكر الدعم</li>
                <li><i class='bx bx-check-circle'></i> <strong>دعم فني على مدار الساعة</strong></li>
            </ul>
            <a href="https://wa.me/79523783412?text=أريد الاشتراك في باقة البريميوم" target="_blank" class="btn-plan btn-outline" style="border-color:var(--gold);color:var(--gold);">ابدأ مجاناً</a>
        </div>
    </div>
</section>

<!-- CTA -->
<section style="padding:60px 5%;">
    <div class="cta-box">
        <h2>جاهز لبدء وكالتك الرقمية؟ 🚀</h2>
        <p>انضم الآن واحصل على 14 يوماً تجريبية مجانية. لا بطاقة بنكية، لا التزام مسبق.</p>
        <a href="https://wa.me/79523783412?text=مرحباً، أريد الاشتراك في منصة RU-DZ Connect" target="_blank" class="btn-primary" style="font-size:1.1rem;padding:18px 44px;display:inline-flex;">
            <i class='bx bxl-whatsapp'></i> تواصل معنا الآن على واتساب
        </a>
    </div>
</section>

<footer>
    <p>© 2024 RU-DZ Connect · جميع الحقوق محفوظة · منصة متخصصة في إدارة وكالات الدراسة في الخارج</p>
</footer>

<script>
let annual = false;
function togglePrice() {
    annual = !annual;
    document.getElementById('tog').classList.toggle('annual', annual);
    document.getElementById('lbl-m').classList.toggle('active', !annual);
    document.getElementById('lbl-a').classList.toggle('active', annual);
    document.querySelectorAll('.price-monthly').forEach(e => e.style.display = annual ? 'none' : 'block');
    document.querySelectorAll('.price-annual').forEach(e => e.style.display = annual ? 'block' : 'none');
    document.querySelectorAll('.note-annual').forEach(e => e.style.display = annual ? 'inline' : 'none');
}
document.querySelectorAll('a[href^="#"]').forEach(a => {
    a.addEventListener('click', e => {
        e.preventDefault();
        const t = document.querySelector(a.getAttribute('href'));
        if (t) t.scrollIntoView({behavior:'smooth'});
    });
});
</script>
</body>
</html>
