<!DOCTYPE html>
<html lang="ru">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1">
    <title>АвтоЛоад — автозагрузка на Авито под ключ</title>
    <meta name="description" content="Формируем файл автозагрузки из вашего ассортимента, загружаем товары на Авито и обучаем вашу команду. Больше объявлений — больше клиентов.">

    <!-- ===== Канонический URL и цвет темы ===== -->
    <link rel="canonical" href="https://service-plitka.ru/">
    <meta name="theme-color" content="#2563eb">

    <!-- ===== Open Graph: Telegram, WhatsApp, VK, Facebook ===== -->
    <meta property="og:type" content="website">
    <meta property="og:site_name" content="АвтоЛоад">
    <meta property="og:locale" content="ru_RU">
    <meta property="og:url" content="https://service-plitka.ru/">
    <meta property="og:title" content="АвтоЛоад — автозагрузка на Авито под ключ">
    <meta property="og:description" content="Формируем файл автозагрузки из вашего ассортимента, публикуем товары на Авито и обучаем команду. Больше объявлений — больше заявок.">
    <meta property="og:image" content="https://service-plitka.ru/og-image.jpg">
    <meta property="og:image:type" content="image/jpeg">
    <meta property="og:image:width" content="1200">
    <meta property="og:image:height" content="630">
    <meta property="og:image:alt" content="АвтоЛоад — автозагрузка на Авито: файл, публикация, обучение">

    <!-- ===== Twitter / X ===== -->
    <meta name="twitter:card" content="summary_large_image">
    <meta name="twitter:title" content="АвтоЛоад — автозагрузка на Авито под ключ">
    <meta name="twitter:description" content="Формируем файл автозагрузки из вашего ассортимента, публикуем товары на Авито и обучаем команду.">
    <meta name="twitter:image" content="https://service-plitka.ru/og-image.jpg">
    <meta name="twitter:image:alt" content="АвтоЛоад — автозагрузка на Авито">

    <link rel="preconnect" href="https://fonts.googleapis.com">
    <link rel="preconnect" href="https://fonts.gstatic.com" crossorigin>
    <link href="https://fonts.googleapis.com/css2?family=Inter:wght@400;500;600;700;800&display=swap" rel="stylesheet">
    <style>
        /* ============ БАЗА ============ */
        :root{
            --bg:#ffffff;
            --bg-soft:#f6f8fc;
            --ink:#0b1220;
            --ink-2:#334155;
            --muted:#64748b;
            --line:#e6eaf2;
            --brand:#2563eb;
            --brand-2:#7c3aed;
            --grad:linear-gradient(120deg,#2563eb 0%,#6d28d9 55%,#7c3aed 100%);
            --radius:18px;
            --shadow:0 18px 40px -22px rgba(15,23,42,.35);
            --shadow-sm:0 8px 24px -14px rgba(15,23,42,.28);
        }
        *{box-sizing:border-box}
        html{scroll-behavior:smooth}
        body{
            margin:0;
            font-family:'Inter',-apple-system,BlinkMacSystemFont,'Segoe UI',Roboto,sans-serif;
            color:var(--ink);
            background:var(--bg);
            -webkit-font-smoothing:antialiased;
            line-height:1.6;
            overflow-x:hidden;
        }
        a{color:inherit;text-decoration:none}
        img{max-width:100%;display:block}
        h1,h2,h3,h4{margin:0;line-height:1.15;letter-spacing:-.02em;font-weight:700}
        p{margin:0}
        .wrap{width:100%;max-width:1140px;margin:0 auto;padding:0 24px}
        .section{padding:96px 0;position:relative}
        .section--soft{background:var(--bg-soft)}

        /* ============ КНОПКИ ============ */
        .btn{
            display:inline-flex;align-items:center;justify-content:center;gap:10px;
            padding:15px 28px;border-radius:14px;font-weight:600;font-size:15px;
            border:1px solid transparent;cursor:pointer;transition:.25s ease;
            white-space:nowrap;font-family:inherit;
        }
        .btn--primary{
            background:var(--grad);color:#fff;
            box-shadow:0 14px 30px -12px rgba(76,29,149,.6);
        }
        .btn--primary:hover{transform:translateY(-2px);box-shadow:0 20px 38px -14px rgba(76,29,149,.7)}
        .btn--ghost{background:#fff;color:var(--ink);border-color:var(--line);box-shadow:var(--shadow-sm)}
        .btn--ghost:hover{border-color:#c7d2e8;transform:translateY(-2px)}
        .btn--block{width:100%}

        /* ============ ХЕДЕР ============ */
        .header{
            position:fixed;top:0;left:0;right:0;z-index:100;
            transition:.3s ease;padding:14px 0;
        }
        .header.scrolled{
            background:rgba(255,255,255,.82);
            backdrop-filter:blur(16px);-webkit-backdrop-filter:blur(16px);
            border-bottom:1px solid var(--line);
            padding:10px 0;
        }
        .header__inner{display:flex;align-items:center;justify-content:space-between;gap:24px}
        .logo{display:flex;align-items:center;gap:11px;font-weight:800;font-size:19px;letter-spacing:-.03em}
        .logo__mark{
            width:38px;height:38px;border-radius:11px;background:var(--grad);
            display:grid;place-items:center;color:#fff;flex:none;
            box-shadow:0 8px 20px -8px rgba(76,29,149,.7);
        }
        .nav{display:flex;align-items:center;gap:30px}
        .nav a{font-size:14.5px;font-weight:500;color:var(--ink-2);transition:.2s;position:relative}
        .nav a:hover{color:var(--brand)}
        .header__cta{display:flex;align-items:center;gap:14px}
        .header__phone{font-weight:600;font-size:14.5px}
        .burger{display:none;background:none;border:0;padding:8px;cursor:pointer}
        .burger span{display:block;width:22px;height:2px;background:var(--ink);border-radius:2px;margin:5px 0;transition:.3s}

        /* ============ HERO ============ */
        .hero{position:relative;padding:160px 0 100px;overflow:hidden}
        .hero::before{
            content:"";position:absolute;inset:0;z-index:-2;
            background:
                radial-gradient(700px 420px at 78% 8%,rgba(124,58,237,.14),transparent 62%),
                radial-gradient(620px 400px at 12% 0%,rgba(37,99,235,.13),transparent 60%),
                radial-gradient(500px 380px at 50% 105%,rgba(37,99,235,.07),transparent 65%);
        }
        .hero__grid{display:grid;grid-template-columns:1.05fr .95fr;gap:64px;align-items:center}
        .badge{
            display:inline-flex;align-items:center;gap:10px;
            background:#fff;border:1px solid var(--line);border-radius:999px;
            padding:7px 16px 7px 10px;font-size:13px;font-weight:500;color:var(--ink-2);
            box-shadow:var(--shadow-sm);margin-bottom:26px;
        }
        .dots{display:inline-flex;gap:4px}
        .dots i{width:7px;height:7px;border-radius:50%;display:block}
        .dots i:nth-child(1){background:#00AAFF}
        .dots i:nth-child(2){background:#04E061}
        .dots i:nth-child(3){background:#FFA900}
        .dots i:nth-child(4){background:#965EEB}
        .dots i:nth-child(5){background:#FF6163}
        .hero h1{font-size:clamp(34px,4.6vw,58px);font-weight:800;letter-spacing:-.035em}
        .hero h1 .grad{
            background:var(--grad);-webkit-background-clip:text;background-clip:text;color:transparent;
        }
        .hero__sub{
            margin-top:22px;font-size:clamp(16px,1.3vw,18.5px);color:var(--muted);
            max-width:520px;line-height:1.65;
        }
        .hero__actions{display:flex;gap:14px;margin-top:34px;flex-wrap:wrap}
        .hero__stats{display:flex;gap:40px;margin-top:48px;flex-wrap:wrap}
        .stat b{display:block;font-size:26px;font-weight:800;letter-spacing:-.03em;background:var(--grad);-webkit-background-clip:text;background-clip:text;color:transparent}
        .stat span{font-size:13.5px;color:var(--muted)}

        /* —— карточка-визуал —— */
        .hero__visual{position:relative}
        .filecard{
            background:#fff;border:1px solid var(--line);border-radius:20px;
            box-shadow:0 40px 80px -40px rgba(15,23,42,.4);
            overflow:hidden;position:relative;
        }
        .filecard__top{
            display:flex;align-items:center;gap:10px;padding:14px 18px;
            border-bottom:1px solid var(--line);background:#fbfcfe;
        }
        .filecard__top .dots i{width:9px;height:9px}
        .filecard__name{
            margin-left:6px;font-size:12.5px;font-weight:600;color:var(--ink-2);
            background:#fff;border:1px solid var(--line);border-radius:7px;padding:3px 10px;
        }
        .filecard__body{padding:8px 6px 4px}
        table.mock{width:100%;border-collapse:collapse;font-size:12.5px}
        table.mock th{
            text-align:left;color:var(--muted);font-weight:600;font-size:11px;
            text-transform:uppercase;letter-spacing:.05em;padding:9px 12px;
        }
        table.mock td{padding:11px 12px;border-top:1px solid #f1f4fa;color:var(--ink-2);font-weight:500}
        table.mock td:first-child{font-weight:600;color:var(--ink)}
        .ok{display:inline-flex;align-items:center;gap:5px;color:#059669;font-weight:600;font-size:11.5px}
        .ok::before{content:"";width:6px;height:6px;border-radius:50%;background:#10b981}
        .filecard__foot{padding:14px 18px 18px}
        .progress{height:7px;border-radius:999px;background:#eef1f8;overflow:hidden}
        .progress i{display:block;height:100%;width:100%;border-radius:999px;background:linear-gradient(90deg,#2563eb,#7c3aed);animation:fill 2s ease both}
        @keyframes fill{from{width:0}}
        .filecard__meta{display:flex;justify-content:space-between;font-size:11.5px;color:var(--muted);margin-top:9px;font-weight:500}
        .float-badge{
            position:absolute;right:-14px;bottom:38px;background:#fff;border:1px solid var(--line);
            border-radius:14px;padding:11px 16px;box-shadow:var(--shadow);
            display:flex;align-items:center;gap:9px;font-size:13px;font-weight:600;
            animation:float 4s ease-in-out infinite;
        }
        .float-badge .ic{width:26px;height:26px;border-radius:8px;background:#e8f9f1;display:grid;place-items:center;color:#059669}
        @keyframes float{0%,100%{transform:translateY(0)}50%{transform:translateY(-8px)}}

        /* ============ ЗАГОЛОВКИ СЕКЦИЙ ============ */
        .sec-head{max-width:640px;margin:0 auto 56px;text-align:center}
        .sec-tag{
            display:inline-block;font-size:12.5px;font-weight:700;letter-spacing:.09em;
            text-transform:uppercase;color:var(--brand);margin-bottom:14px;
        }
        .sec-head h2{font-size:clamp(28px,3.3vw,42px);letter-spacing:-.035em}
        .sec-head p{margin-top:16px;color:var(--muted);font-size:16.5px}

        /* ============ УСЛУГИ ============ */
        .cards{display:grid;grid-template-columns:repeat(3,1fr);gap:24px}
        .card{
            background:#fff;border:1px solid var(--line);border-radius:var(--radius);
            padding:34px 28px;transition:.3s ease;position:relative;overflow:hidden;
        }
        .card::after{
            content:"";position:absolute;inset:0 0 auto 0;height:3px;background:var(--grad);
            opacity:0;transition:.3s;
        }
        .card:hover{transform:translateY(-6px);box-shadow:var(--shadow);border-color:#dbe3f3}
        .card:hover::after{opacity:1}
        .card__ic{
            width:52px;height:52px;border-radius:14px;display:grid;place-items:center;
            background:linear-gradient(140deg,#eef2ff,#f5f0ff);color:var(--brand);margin-bottom:22px;
        }
        .card h3{font-size:19px;margin-bottom:12px;letter-spacing:-.02em}
        .card p{color:var(--muted);font-size:14.8px;line-height:1.65}
        .card ul{list-style:none;padding:0;margin:16px 0 0;display:grid;gap:9px}
        .card li{font-size:14px;color:var(--ink-2);display:flex;gap:9px;align-items:flex-start}
        .card li::before{
            content:"";flex:none;width:5px;height:5px;border-radius:50%;
            background:var(--brand);margin-top:8px;
        }

        /* ============ ШАГИ ============ */
        .steps{display:grid;grid-template-columns:repeat(4,1fr);gap:20px;counter-reset:s}
        .step{
            background:#fff;border:1px solid var(--line);border-radius:var(--radius);
            padding:30px 24px;position:relative;transition:.3s;
        }
        .step:hover{transform:translateY(-5px);box-shadow:var(--shadow);border-color:#dbe3f3}
        .step__num{
            width:42px;height:42px;border-radius:12px;background:var(--grad);color:#fff;
            display:grid;place-items:center;font-weight:800;font-size:16px;margin-bottom:18px;
            box-shadow:0 10px 22px -10px rgba(76,29,149,.7);
        }
        .step h4{font-size:16.5px;margin-bottom:9px}
        .step p{font-size:14px;color:var(--muted);line-height:1.6}

        /* ============ ПРЕИМУЩЕСТВА ============ */
        .feats{display:grid;grid-template-columns:repeat(3,1fr);gap:22px}
        .feat{display:flex;gap:16px;padding:24px;border-radius:16px;background:#fff;border:1px solid var(--line);transition:.3s}
        .feat:hover{border-color:#dbe3f3;box-shadow:var(--shadow-sm);transform:translateY(-3px)}
        .feat__ic{
            flex:none;width:42px;height:42px;border-radius:11px;display:grid;place-items:center;
            background:linear-gradient(140deg,#eef2ff,#f5f0ff);color:var(--brand);
        }
        .feat h4{font-size:15.5px;margin-bottom:6px}
        .feat p{font-size:13.8px;color:var(--muted);line-height:1.6}

        /* ============ ТАРИФЫ ============ */
        .prices{display:grid;grid-template-columns:repeat(3,1fr);gap:24px;align-items:stretch}
        .price{
            background:#fff;border:1px solid var(--line);border-radius:20px;padding:36px 30px;
            display:flex;flex-direction:column;transition:.3s;position:relative;
        }
        .price:hover{transform:translateY(-5px);box-shadow:var(--shadow)}
        .price--hot{
            border:0;background:linear-gradient(#fff,#fff) padding-box,var(--grad) border-box;
            border:2px solid transparent;box-shadow:0 26px 60px -30px rgba(76,29,149,.55);
        }
        .price__tag{
            position:absolute;top:-13px;left:50%;transform:translateX(-50%);
            background:var(--grad);color:#fff;font-size:11.5px;font-weight:700;
            letter-spacing:.06em;text-transform:uppercase;padding:6px 16px;border-radius:999px;
            white-space:nowrap;
        }
        .price h4{font-size:17px;margin-bottom:6px}
        .price__desc{font-size:13.5px;color:var(--muted);min-height:40px}
        .price__sum{font-size:34px;font-weight:800;letter-spacing:-.04em;margin:18px 0 4px}
        .price__sum small{font-size:14px;font-weight:500;color:var(--muted);letter-spacing:0}
        .price ul{list-style:none;padding:0;margin:22px 0 28px;display:grid;gap:11px;flex:1}
        .price li{font-size:14px;color:var(--ink-2);display:flex;gap:10px;align-items:flex-start}
        .price li svg{flex:none;margin-top:3px;color:#059669}

        /* ============ FAQ ============ */
        .faq{max-width:800px;margin:0 auto;display:grid;gap:12px}
        .faq-item{background:#fff;border:1px solid var(--line);border-radius:14px;overflow:hidden;transition:.3s}
        .faq-item.open{border-color:#c9d6f5;box-shadow:var(--shadow-sm)}
        .faq-q{
            width:100%;background:none;border:0;padding:22px 26px;text-align:left;
            font-family:inherit;font-size:15.5px;font-weight:600;color:var(--ink);
            cursor:pointer;display:flex;justify-content:space-between;align-items:center;gap:16px;
        }
        .faq-q .plus{
            flex:none;width:26px;height:26px;border-radius:8px;background:var(--bg-soft);
            display:grid;place-items:center;transition:.3s;color:var(--brand);
        }
        .faq-item.open .plus{transform:rotate(45deg);background:var(--brand);color:#fff}
        .faq-a{max-height:0;overflow:hidden;transition:max-height .35s ease}
        .faq-a p{padding:0 26px 22px;color:var(--muted);font-size:14.5px;line-height:1.7}

        /* ============ CTA / ФОРМА ============ */
        .cta{
            background:linear-gradient(135deg,#0b1220 0%,#1a1a4a 55%,#2a1050 100%);
            border-radius:28px;padding:64px;position:relative;overflow:hidden;color:#fff;
        }
        .cta::before{
            content:"";position:absolute;width:520px;height:520px;border-radius:50%;
            background:radial-gradient(circle,rgba(124,58,237,.45),transparent 68%);
            top:-220px;right:-160px;pointer-events:none;
        }
        .cta::after{
            content:"";position:absolute;width:420px;height:420px;border-radius:50%;
            background:radial-gradient(circle,rgba(37,99,235,.4),transparent 68%);
            bottom:-200px;left:-140px;pointer-events:none;
        }
        .cta__grid{display:grid;grid-template-columns:1fr 1fr;gap:56px;position:relative;z-index:1;align-items:center}
        .cta h2{font-size:clamp(26px,3vw,38px);letter-spacing:-.035em;line-height:1.2}
        .cta p{margin-top:18px;color:rgba(255,255,255,.72);font-size:16px;line-height:1.7}
        .cta__list{list-style:none;padding:0;margin:28px 0 0;display:grid;gap:12px}
        .cta__list li{display:flex;gap:11px;align-items:center;font-size:14.5px;color:rgba(255,255,255,.86)}
        .cta__list svg{flex:none;color:#4ade80}

        .form{
            background:#fff;border-radius:20px;padding:34px;color:var(--ink);
            box-shadow:0 30px 70px -30px rgba(0,0,0,.6);
        }
        .form h3{font-size:20px;margin-bottom:6px}
        .form__sub{font-size:13.5px;color:var(--muted);margin-bottom:22px}
        .field{margin-bottom:14px}
        .field label{display:block;font-size:12.5px;font-weight:600;color:var(--ink-2);margin-bottom:7px}
        .field input,.field textarea{
            width:100%;font-family:inherit;font-size:14.5px;padding:13px 15px;
            border:1px solid var(--line);border-radius:11px;background:#fbfcfe;color:var(--ink);
            transition:.2s;outline:none;resize:vertical;
        }
        .field input:focus,.field textarea:focus{
            border-color:var(--brand);background:#fff;box-shadow:0 0 0 4px rgba(37,99,235,.1);
        }
        .field input::placeholder,.field textarea::placeholder{color:#9aa7bd}
        .form__note{font-size:11.5px;color:var(--muted);margin-top:12px;text-align:center;line-height:1.5}
        .form__ok{
            display:none;text-align:center;padding:26px 10px;
        }
        .form__ok.show{display:block}
        .form__ok .ic{
            width:56px;height:56px;border-radius:50%;background:#e8f9f1;color:#059669;
            display:grid;place-items:center;margin:0 auto 16px;
        }
        .form__ok b{display:block;font-size:17px;margin-bottom:6px}
        .form__ok p{font-size:14px;color:var(--muted)}

        /* ============ ФУТЕР ============ */
        .footer{background:#0b1220;color:#fff;padding:60px 0 30px}
        .footer__grid{display:grid;grid-template-columns:1.4fr 1fr 1fr;gap:40px}
        .footer .logo{color:#fff;margin-bottom:16px}
        .footer p{color:rgba(255,255,255,.55);font-size:14px;max-width:300px;line-height:1.7}
        .footer h5{font-size:13px;text-transform:uppercase;letter-spacing:.08em;color:rgba(255,255,255,.45);margin:0 0 18px;font-weight:700}
        .footer ul{list-style:none;padding:0;margin:0;display:grid;gap:11px}
        .footer ul a,.footer ul li{color:rgba(255,255,255,.75);font-size:14px;transition:.2s}
        .footer ul a:hover{color:#fff}
        .footer__bottom{
            margin-top:48px;padding-top:24px;border-top:1px solid rgba(255,255,255,.1);
            display:flex;justify-content:space-between;gap:16px;flex-wrap:wrap;
            font-size:13px;color:rgba(255,255,255,.4);
        }

        /* ============ АНИМАЦИЯ ПОЯВЛЕНИЯ ============ */
        .reveal{opacity:0;transform:translateY(22px);transition:opacity .7s cubic-bezier(.2,.7,.2,1),transform .7s cubic-bezier(.2,.7,.2,1)}
        .reveal.in{opacity:1;transform:none}

        /* ============ АДАПТИВ ============ */
        @media(max-width:980px){
            .hero__grid{grid-template-columns:1fr;gap:48px}
            .hero{padding:130px 0 80px}
            .hero__sub{max-width:100%}
            .cards,.feats,.prices{grid-template-columns:1fr 1fr}
            .steps{grid-template-columns:1fr 1fr}
            .cta__grid{grid-template-columns:1fr;gap:40px}
            .cta{padding:44px 32px}
            .footer__grid{grid-template-columns:1fr 1fr}
        }
        @media(max-width:760px){
            .nav{display:none}
            .header__phone{display:none}
            .burger{display:block}
            .section{padding:70px 0}
            .cards,.feats,.prices,.steps{grid-template-columns:1fr}
            .hero__stats{gap:28px}
            .float-badge{right:6px;bottom:-14px}
            .cta{padding:36px 22px;border-radius:22px}
            .form{padding:26px 20px}
            .footer__grid{grid-template-columns:1fr}
            .price--hot{order:-1}
        }
        @media(max-width:420px){
            .hero h1{font-size:31px}
            .btn{padding:14px 20px;font-size:14px}
        }
    </style>
</head>
<body>

<!-- ================= ХЕДЕР ================= -->
<header class="header" id="header">
    <div class="wrap header__inner">
        <a href="#" class="logo">
      <span class="logo__mark">
        <svg width="19" height="19" viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="2.2" stroke-linecap="round" stroke-linejoin="round">
          <path d="M12 3v12"/><path d="m7 10 5 5 5-5"/><path d="M4 19h16"/>
        </svg>
      </span>
            АвтоЛоад
        </a>

        <nav class="nav">
            <a href="#services">Услуги</a>
            <a href="#how">Как работаем</a>
            <a href="#benefits">Преимущества</a>
            <a href="#prices">Тарифы</a>
            <a href="#faq">Вопросы</a>
        </nav>

        <div class="header__cta">
            <a href="tel:+70000000000" class="header__phone">+7 (000) 000-00-00</a>
            <a href="#contact" class="btn btn--primary">Оставить заявку</a>
            <button class="burger" id="burger" aria-label="Меню">
                <span></span><span></span><span></span>
            </button>
        </div>
    </div>
</header>

<!-- ================= HERO ================= -->
<section class="hero">
    <div class="wrap hero__grid">
        <div class="hero__text">
            <div class="badge">
                <span class="dots"><i></i><i></i><i></i><i></i><i></i></span>
                Официальная автозагрузка на Авито
            </div>

            <h1>Автозагрузка на Авито, <span class="grad">которая работает за вас</span></h1>

            <p class="hero__sub">
                Формируем файл автозагрузки из вашего ассортимента, публикуем товары на Авито
                и обучаем вашу команду обновлять объявления самостоятельно.
                Больше объявлений — больше входящих заявок.
            </p>

            <div class="hero__actions">
                <a href="#contact" class="btn btn--primary">
                    Получить расчёт
                    <svg width="16" height="16" viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="2.4" stroke-linecap="round" stroke-linejoin="round"><path d="M5 12h14"/><path d="m13 6 6 6-6 6"/></svg>
                </a>
                <a href="#services" class="btn btn--ghost">Что мы делаем</a>
            </div>

            <div class="hero__stats">
                <div class="stat"><b>10 000+</b><span>объявлений загружено</span></div>
                <div class="stat"><b>от 2 дней</b><span>до запуска</span></div>
                <div class="stat"><b>100%</b><span>по правилам Авито</span></div>
            </div>
        </div>

        <div class="hero__visual">
            <div class="filecard">
                <div class="filecard__top">
                    <span class="dots"><i></i><i></i><i></i><i></i><i></i></span>
                    <span class="filecard__name">catalog_avito.xlsx</span>
                </div>
                <div class="filecard__body">
                    <table class="mock">
                        <thead>
                        <tr><th>Товар</th><th>Цена</th><th>Остаток</th><th>Статус</th></tr>
                        </thead>
                        <tbody>
                        <tr><td>Диван «Осло»</td><td>34 900 ₽</td><td>12</td><td><span class="ok">Опубликовано</span></td></tr>
                        <tr><td>Кресло «Милан»</td><td>12 500 ₽</td><td>8</td><td><span class="ok">Опубликовано</span></td></tr>
                        <tr><td>Стол «Лофт»</td><td>8 900 ₽</td><td>23</td><td><span class="ok">Опубликовано</span></td></tr>
                        <tr><td>Шкаф «Норд»</td><td>21 400 ₽</td><td>5</td><td><span class="ok">Опубликовано</span></td></tr>
                        </tbody>
                    </table>
                </div>
                <div class="filecard__foot">
                    <div class="progress"><i></i></div>
                    <div class="filecard__meta"><span>Загрузка объявлений</span><span>1 284 / 1 284</span></div>
                </div>
            </div>
            <div class="float-badge">
        <span class="ic">
          <svg width="14" height="14" viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="3" stroke-linecap="round" stroke-linejoin="round"><path d="m5 12 5 5L20 7"/></svg>
        </span>
                Модерация пройдена
            </div>
        </div>
    </div>
</section>

<!-- ================= УСЛУГИ ================= -->
<section class="section" id="services">
    <div class="wrap">
        <div class="sec-head reveal">
            <span class="sec-tag">Что мы делаем</span>
            <h2>Три услуги, которые закрывают задачу целиком</h2>
            <p>Берём на себя техническую часть — вы получаете работающий магазин на Авито и понятный процесс обновления.</p>
        </div>

        <div class="cards">
            <div class="card reveal">
                <div class="card__ic">
                    <svg width="24" height="24" viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="2" stroke-linecap="round" stroke-linejoin="round">
                        <path d="M14 2H6a2 2 0 0 0-2 2v16a2 2 0 0 0 2 2h12a2 2 0 0 0 2-2V8z"/><path d="M14 2v6h6"/><path d="M8 13h8"/><path d="M8 17h5"/>
                    </svg>
                </div>
                <h3>Файл автозагрузки</h3>
                <p>Собираем файл из вашего каталога в формате, который принимает Авито.</p>
                <ul>
                    <li>Принимаем данные из Excel, 1С, CRM или сайта</li>
                    <li>Проверяем и чистим ассортимент</li>
                    <li>Готовим корректные категории и атрибуты</li>
                    <li>Тестируем загрузку до передачи</li>
                </ul>
            </div>

            <div class="card reveal">
                <div class="card__ic">
                    <svg width="24" height="24" viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="2" stroke-linecap="round" stroke-linejoin="round">
                        <path d="M12 3v12"/><path d="m7 10 5 5 5-5"/><path d="M4 19h16"/>
                    </svg>
                </div>
                <h3>Загрузка на Авито</h3>
                <p>Публикуем объявления через автозагрузку и доводим их до статуса «Опубликовано».</p>
                <ul>
                    <li>Настройка автозагрузки в личном кабинете</li>
                    <li>Публикация всего ассортимента</li>
                    <li>Контроль модерации и правки</li>
                    <li>Автообновление цен и остатков</li>
                </ul>
            </div>

            <div class="card reveal">
                <div class="card__ic">
                    <svg width="24" height="24" viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="2" stroke-linecap="round" stroke-linejoin="round">
                        <path d="M22 10 12 5 2 10l10 5 10-5Z"/><path d="M6 12v5c0 1.7 2.7 3 6 3s6-1.3 6-3v-5"/>
                    </svg>
                </div>
                <h3>Обучение команды</h3>
                <p>Показываем, как управлять объявлениями без нас — с инструкциями и разбором.</p>
                <ul>
                    <li>Созвон с записью и разбором</li>
                    <li>Пошаговая инструкция по обновлению</li>
                    <li>Шаблон файла для самостоятельной работы</li>
                    <li>Поддержка после запуска</li>
                </ul>
            </div>
        </div>
    </div>
</section>

<!-- ================= КАК РАБОТАЕМ ================= -->
<section class="section section--soft" id="how">
    <div class="wrap">
        <div class="sec-head reveal">
            <span class="sec-tag">Процесс</span>
            <h2>Как мы работаем</h2>
            <p>Четыре понятных шага от заявки до первых заявок с Авито.</p>
        </div>

        <div class="steps">
            <div class="step reveal">
                <div class="step__num">1</div>
                <h4>Заявка и созвон</h4>
                <p>Обсуждаем ваш ассортимент, объём и задачи. Отвечаем на вопросы и оцениваем сроки.</p>
            </div>
            <div class="step reveal">
                <div class="step__num">2</div>
                <h4>Аудит каталога</h4>
                <p>Смотрим, в каком виде у вас есть товары, что можно загрузить сразу, а что нужно доработать.</p>
            </div>
            <div class="step reveal">
                <div class="step__num">3</div>
                <h4>Файл и публикация</h4>
                <p>Формируем файл автозагрузки, загружаем объявления и проходим модерацию.</p>
            </div>
            <div class="step reveal">
                <div class="step__num">4</div>
                <h4>Обучение и поддержка</h4>
                <p>Передаём инструкции вашей команде и остаёмся на связи для правок и доработок.</p>
            </div>
        </div>
    </div>
</section>

<!-- ================= ПРЕИМУЩЕСТВА ================= -->
<section class="section" id="benefits">
    <div class="wrap">
        <div class="sec-head reveal">
            <span class="sec-tag">Результат</span>
            <h2>Что вы получаете в итоге</h2>
            <p>Не просто разовую загрузку, а управляемый магазин на Авито.</p>
        </div>

        <div class="feats">
            <div class="feat reveal">
                <div class="feat__ic"><svg width="20" height="20" viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="2.2" stroke-linecap="round" stroke-linejoin="round"><circle cx="12" cy="12" r="9"/><path d="M12 7v5l3 2"/></svg></div>
                <div><h4>Экономия времени</h4><p>Ручная загрузка сотен объявлений заменяется одной загрузкой файла.</p></div>
            </div>
            <div class="feat reveal">
                <div class="feat__ic"><svg width="20" height="20" viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="2.2" stroke-linecap="round" stroke-linejoin="round"><path d="M3 12a9 9 0 1 0 3-6.7"/><path d="M3 4v5h5"/></svg></div>
                <div><h4>Актуальные цены и остатки</h4><p>Обновление происходит автоматически — данные на Авито не расходятся с учётом.</p></div>
            </div>
            <div class="feat reveal">
                <div class="feat__ic"><svg width="20" height="20" viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="2.2" stroke-linecap="round" stroke-linejoin="round"><path d="M3 3v18h18"/><path d="m7 14 4-4 3 3 5-6"/></svg></div>
                <div><h4>Больше объявлений</h4><p>Весь ассортимент в выдаче, а не только популярные позиции.</p></div>
            </div>
            <div class="feat reveal">
                <div class="feat__ic"><svg width="20" height="20" viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="2.2" stroke-linecap="round" stroke-linejoin="round"><path d="M12 22s8-4 8-10V5l-8-3-8 3v7c0 6 8 10 8 10Z"/><path d="m9 12 2 2 4-4"/></svg></div>
                <div><h4>Без блокировок</h4><p>Файл собран по требованиям Авито — меньше отклонённых объявлений.</p></div>
            </div>
            <div class="feat reveal">
                <div class="feat__ic"><svg width="20" height="20" viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="2.2" stroke-linecap="round" stroke-linejoin="round"><path d="M17 21v-2a4 4 0 0 0-4-4H5a4 4 0 0 0-4 4v2"/><circle cx="9" cy="7" r="4"/><path d="M23 21v-2a4 4 0 0 0-3-3.87"/><path d="M16 3.13a4 4 0 0 1 0 7.75"/></svg></div>
                <div><h4>Независимость от подрядчика</h4><p>После обучения команда сама обновляет каталог в пару кликов.</p></div>
            </div>
            <div class="feat reveal">
                <div class="feat__ic"><svg width="20" height="20" viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="2.2" stroke-linecap="round" stroke-linejoin="round"><path d="M21 15a2 2 0 0 1-2 2H7l-4 4V5a2 2 0 0 1 2-2h14a2 2 0 0 1 2 2z"/></svg></div>
                <div><h4>Поддержка на связи</h4><p>Отвечаем на вопросы и помогаем, если что-то пошло не так.</p></div>
            </div>
        </div>
    </div>
</section>

<!-- ================= ТАРИФЫ ================= -->
<section class="section section--soft" id="prices">
    <div class="wrap">
        <div class="sec-head reveal">
            <span class="sec-tag">Стоимость</span>
            <h2>Тарифы</h2>
            <p>Точная цена зависит от объёма ассортимента — назовём после короткого созвона.</p>
        </div>

        <div class="prices">
            <div class="price reveal">
                <h4>Старт</h4>
                <p class="price__desc">Для тех, кто загрузит объявления сам</p>
                <div class="price__sum">от 5 000 ₽</div>
                <ul>
                    <li><svg width="15" height="15" viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="3" stroke-linecap="round" stroke-linejoin="round"><path d="m5 12 5 5L20 7"/></svg>Файл автозагрузки под ваш каталог</li>
                    <li><svg width="15" height="15" viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="3" stroke-linecap="round" stroke-linejoin="round"><path d="m5 12 5 5L20 7"/></svg>Проверка и чистка данных</li>
                    <li><svg width="15" height="15" viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="3" stroke-linecap="round" stroke-linejoin="round"><path d="m5 12 5 5L20 7"/></svg>Инструкция по загрузке</li>
                </ul>
                <a href="#contact" class="btn btn--ghost btn--block">Выбрать</a>
            </div>

            <div class="price price--hot reveal">
                <span class="price__tag">Выбирают чаще</span>
                <h4>Бизнес</h4>
                <p class="price__desc">Файл + загрузка под ключ</p>
                <div class="price__sum">от 12 000 ₽</div>
                <ul>
                    <li><svg width="15" height="15" viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="3" stroke-linecap="round" stroke-linejoin="round"><path d="m5 12 5 5L20 7"/></svg>Всё из тарифа «Старт»</li>
                    <li><svg width="15" height="15" viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="3" stroke-linecap="round" stroke-linejoin="round"><path d="m5 12 5 5L20 7"/></svg>Настройка автозагрузки в кабинете</li>
                    <li><svg width="15" height="15" viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="3" stroke-linecap="round" stroke-linejoin="round"><path d="m5 12 5 5L20 7"/></svg>Публикация и контроль модерации</li>
                    <li><svg width="15" height="15" viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="3" stroke-linecap="round" stroke-linejoin="round"><path d="m5 12 5 5L20 7"/></svg>Правки до полной публикации</li>
                </ul>
                <a href="#contact" class="btn btn--primary btn--block">Выбрать</a>
            </div>

            <div class="price reveal">
                <h4>Под ключ</h4>
                <p class="price__desc">Всё вместе + обучение команды</p>
                <div class="price__sum">от 20 000 ₽</div>
                <ul>
                    <li><svg width="15" height="15" viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="3" stroke-linecap="round" stroke-linejoin="round"><path d="m5 12 5 5L20 7"/></svg>Всё из тарифа «Бизнес»</li>
                    <li><svg width="15" height="15" viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="3" stroke-linecap="round" stroke-linejoin="round"><path d="m5 12 5 5L20 7"/></svg>Обучение команды с записью</li>
                    <li><svg width="15" height="15" viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="3" stroke-linecap="round" stroke-linejoin="round"><path d="m5 12 5 5L20 7"/></svg>Шаблон для самостоятельных обновлений</li>
                    <li><svg width="15" height="15" viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="3" stroke-linecap="round" stroke-linejoin="round"><path d="m5 12 5 5L20 7"/></svg>Поддержка 30 дней после запуска</li>
                </ul>
                <a href="#contact" class="btn btn--ghost btn--block">Выбрать</a>
            </div>
        </div>
    </div>
</section>

<!-- ================= FAQ ================= -->
<section class="section" id="faq">
    <div class="wrap">
        <div class="sec-head reveal">
            <span class="sec-tag">Вопросы</span>
            <h2>Частые вопросы</h2>
        </div>

        <div class="faq">
            <div class="faq-item reveal">
                <button class="faq-q">Что такое файл автозагрузки?<span class="plus">+</span></button>
                <div class="faq-a"><p>Это таблица с вашим ассортиментом (обычно в формате XLSX), оформленная по требованиям Авито. Вы загружаете её в личный кабинет — и все товары из файла публикуются автоматически. При повторной загрузке цены и остатки обновляются без ручной правки каждого объявления.</p></div>
            </div>
            <div class="faq-item reveal">
                <button class="faq-q">В каком виде у меня должен быть каталог?<span class="plus">+</span></button>
                <div class="faq-a"><p>Подойдёт выгрузка из 1С, CRM, Excel или таблица с сайта. Если данные «в разнобой» — приведём к нужному виду сами: подскажем, какие поля не хватает, и поможем их заполнить.</p></div>
            </div>
            <div class="faq-item reveal">
                <button class="faq-q">Сколько объявлений можно загрузить?<span class="plus">+</span></button>
                <div class="faq-a"><p>Ограничения зависят от тарифа и лимитов вашего аккаунта на Авито. Мы работаем и с небольшими каталогами, и с ассортиментом в несколько тысяч позиций — стоимость рассчитываем по объёму.</p></div>
            </div>
            <div class="faq-item reveal">
                <button class="faq-q">Нужен ли отдельный аккаунт на Авито?<span class="plus">+</span></button>
                <div class="faq-a"><p>Нет, мы работаем с вашим существующим аккаунтом и магазином. Доступы передаются по защищённому каналу и используются только для выполнения работ.</p></div>
            </div>
            <div class="faq-item reveal">
                <button class="faq-q">Что если у меня нет каталога в Excel?<span class="plus">+</span></button>
                <div class="faq-a"><p>Не проблема. Соберём данные с вашего сайта, из карточек товаров или из прайса — главное, чтобы была информация о наименованиях, ценах и наличии.</p></div>
            </div>
            <div class="faq-item reveal">
                <button class="faq-q">Сколько времени занимает запуск?<span class="plus">+</span></button>
                <div class="faq-a"><p>В среднем от 2 до 5 рабочих дней в зависимости от объёма каталога и скорости согласований. Точный срок называем после аудита ассортимента.</p></div>
            </div>
        </div>
    </div>
</section>

<!-- ================= CTA + ФОРМА ================= -->
<section class="section" id="contact">
    <div class="wrap">
        <div class="cta reveal">
            <div class="cta__grid">
                <div>
                    <h2>Обсудим ваш ассортимент и посчитаем стоимость</h2>
                    <p>Оставьте заявку — свяжемся в течение рабочего дня, зададим пару вопросов и предложим подходящий формат работы.</p>
                    <ul class="cta__list">
                        <li><svg width="17" height="17" viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="3" stroke-linecap="round" stroke-linejoin="round"><path d="m5 12 5 5L20 7"/></svg>Бесплатная консультация</li>
                        <li><svg width="17" height="17" viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="3" stroke-linecap="round" stroke-linejoin="round"><path d="m5 12 5 5L20 7"/></svg>Расчёт под ваш объём</li>
                        <li><svg width="17" height="17" viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="3" stroke-linecap="round" stroke-linejoin="round"><path d="m5 12 5 5L20 7"/></svg>Без навязчивых звонков</li>
                    </ul>
                </div>

                <div class="form">
                    <form id="leadForm">
                        <h3>Оставить заявку</h3>
                        <p class="form__sub">Ответим в течение рабочего дня</p>

                        <div class="field">
                            <label for="name">Имя</label>
                            <input type="text" id="name" name="name" placeholder="Как к вам обращаться" required>
                        </div>
                        <div class="field">
                            <label for="phone">Телефон или Telegram</label>
                            <input type="text" id="phone" name="phone" placeholder="+7 (___) ___-__-__ или @username" required>
                        </div>
                        <div class="field">
                            <label for="link">Ссылка на магазин или каталог</label>
                            <input type="text" id="link" name="link" placeholder="Необязательно">
                        </div>
                        <div class="field">
                            <label for="comment">Комментарий</label>
                            <textarea id="comment" name="comment" rows="3" placeholder="Сколько позиций, из какой системы выгружаете товары"></textarea>
                        </div>

                        <button type="submit" class="btn btn--primary btn--block">Отправить заявку</button>
                        <p class="form__note">Нажимая кнопку, вы соглашаетесь с политикой обработки персональных данных</p>
                    </form>

                    <div class="form__ok" id="formOk">
                        <div class="ic">
                            <svg width="26" height="26" viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="2.6" stroke-linecap="round" stroke-linejoin="round"><path d="m5 12 5 5L20 7"/></svg>
                        </div>
                        <b>Заявка отправлена!</b>
                        <p>Свяжемся с вами в ближайшее рабочее время.</p>
                    </div>
                </div>
            </div>
        </div>
    </div>
</section>

<!-- ================= ФУТЕР ================= -->
<footer class="footer">
    <div class="wrap">
        <div class="footer__grid">
            <div>
                <div class="logo">
          <span class="logo__mark">
            <svg width="19" height="19" viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="2.2" stroke-linecap="round" stroke-linejoin="round"><path d="M12 3v12"/><path d="m7 10 5 5 5-5"/><path d="M4 19h16"/></svg>
          </span>
                    АвтоЛоад
                </div>
                <p>Помогаем компаниям продавать на Авито: файл автозагрузки, публикация объявлений и обучение команды.</p>
            </div>
            <div>
                <h5>Навигация</h5>
                <ul>
                    <li><a href="#services">Услуги</a></li>
                    <li><a href="#how">Как работаем</a></li>
                    <li><a href="#prices">Тарифы</a></li>
                    <li><a href="#faq">Вопросы</a></li>
                </ul>
            </div>
            <div>
                <h5>Контакты</h5>
                <ul>
                    <li><a href="tel:+70000000000">+7 (000) 000-00-00</a></li>
                    <li><a href="mailto:hello@example.ru">hello@example.ru</a></li>
                    <li><a href="https://t.me/username" target="_blank" rel="noopener">Telegram</a></li>
                </ul>
            </div>
        </div>
        <div class="footer__bottom">
            <span>© 2025 АвтоЛоад. Все права защищены.</span>
            <span>Не является официальным сервисом Авито</span>
        </div>
    </div>
</footer>

<script>
    /* ---------- Хедер при скролле ---------- */
    const header = document.getElementById('header');
    const onScroll = () => header.classList.toggle('scrolled', window.scrollY > 20);
    onScroll();
    window.addEventListener('scroll', onScroll, {passive:true});

    /* ---------- Появление блоков ---------- */
    const io = new IntersectionObserver((entries) => {
        entries.forEach((e, i) => {
            if (e.isIntersecting) {
                e.target.style.transitionDelay = (i % 4) * 70 + 'ms';
                e.target.classList.add('in');
                io.unobserve(e.target);
            }
        });
    }, {threshold: 0.12, rootMargin: '0px 0px -40px 0px'});

    document.querySelectorAll('.reveal').forEach(el => io.observe(el));

    /* ---------- FAQ ---------- */
    document.querySelectorAll('.faq-item').forEach(item => {
        const btn = item.querySelector('.faq-q');
        const ans = item.querySelector('.faq-a');
        btn.addEventListener('click', () => {
            const isOpen = item.classList.contains('open');
            document.querySelectorAll('.faq-item.open').forEach(o => {
                o.classList.remove('open');
                o.querySelector('.faq-a').style.maxHeight = null;
            });
            if (!isOpen) {
                item.classList.add('open');
                ans.style.maxHeight = ans.scrollHeight + 'px';
            }
        });
    });

    /* ---------- Бургер ---------- */
    const burger = document.getElementById('burger');
    burger.addEventListener('click', () => {
        const nav = document.querySelector('.nav');
        const open = nav.style.display === 'flex';
        if (open) {
            nav.style.display = '';
        } else {
            Object.assign(nav.style, {
                display:'flex', position:'absolute', top:'100%', left:'0', right:'0',
                flexDirection:'column', background:'#fff', padding:'20px 24px',
                borderBottom:'1px solid #e6eaf2', gap:'16px', boxShadow:'0 20px 40px -20px rgba(15,23,42,.3)'
            });
        }
    });

    /* ---------- Форма ---------- */
    const form = document.getElementById('leadForm');
    form.addEventListener('submit', (e) => {
        e.preventDefault();
        // TODO: подключите отправку — Formspree, Telegram-бот, CRM или почта
        form.style.display = 'none';
        document.getElementById('formOk').classList.add('show');
    });
</script>
</body>
</html>
