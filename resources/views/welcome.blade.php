<!DOCTYPE html>
<html lang="fr-MA">
<head>
    <meta charset="utf-8">
    <meta name="viewport" content="width=device-width, initial-scale=1">
    <meta name="theme-color" content="#050505">
    <title>{{ config('app.name', 'Nador Bus Online') }}</title>
    <style>
        :root{
            --bg:#050505;
            --panel:rgba(10,10,12,.72);
            --panel-border:rgba(255,255,255,.1);
            --text:#fff6e9;
            --soft:rgba(255,244,220,.72);
            --gold:#ffd25c;
            --amber:#ff9d1a;
        }
        *{box-sizing:border-box}
        html,body{width:100%;height:100%;margin:0}
        body{
            background:
                radial-gradient(circle at 50% 20%, rgba(255,214,120,.12), transparent 22%),
                linear-gradient(180deg,#000 0%,#050505 40%,#0a0706 100%);
            color:var(--text);
            font-family:"Bahnschrift","Trebuchet MS","Segoe UI",sans-serif;
            overflow:hidden;
        }
        body::before{
            content:"";
            position:fixed;
            inset:0;
            background:
                linear-gradient(transparent 0 96%, rgba(255,255,255,.03) 96% 100%),
                repeating-linear-gradient(90deg, rgba(255,255,255,.014) 0 1px, transparent 1px 78px);
            pointer-events:none;
            opacity:.28;
            mix-blend-mode:screen;
        }
        body::after{
            content:"";
            position:fixed;
            inset:-10%;
            background:
                radial-gradient(circle at 50% 48%, rgba(255,236,184,.16), transparent 10%),
                radial-gradient(circle at 50% 48%, rgba(255,181,51,.08), transparent 26%);
            opacity:0;
            transition:opacity .9s ease;
            pointer-events:none;
        }
        body.reveal::after{opacity:1}
        body.fade::after{
            opacity:.72;
        }
        body.blackout::after{
            opacity:1;
        }

        .page{position:relative;min-height:100vh;isolation:isolate}
        .video-stage{
            position:fixed;
            inset:0;
            z-index:0;
            overflow:hidden;
            background:#000;
            transform:scale(1);
            opacity:1;
            transition:transform 1500ms ease, opacity 1500ms ease, filter 1500ms ease, height 1200ms ease;
        }
        .video-stage::before{
            content:"";
            position:absolute;
            inset:0;
            background:
                linear-gradient(180deg, rgba(0,0,0,.55) 0%, rgba(0,0,0,.26) 18%, rgba(0,0,0,.68) 100%),
                radial-gradient(circle at 50% 58%, rgba(255,204,102,.16), transparent 18%);
            z-index:2;
            pointer-events:none;
        }
        .video-stage::after{
            content:"";
            position:absolute;
            inset:0;
            background:
                linear-gradient(90deg, rgba(0,0,0,.76), rgba(0,0,0,.18) 28%, rgba(0,0,0,.12) 72%, rgba(0,0,0,.82)),
                radial-gradient(circle at 50% 58%, transparent 0 56%, rgba(0,0,0,.72) 100%);
            z-index:3;
            pointer-events:none;
        }
        video{
            position:absolute;
            inset:0;
            width:100%;
            height:100%;
            object-fit:cover;
            object-position:center center;
            transform:scale(1.04);
            filter:saturate(.92) contrast(1.04);
            transition:transform 1500ms ease, filter 1500ms ease;
        }
        .grain{
            position:absolute;
            inset:-40%;
            z-index:4;
            background-image:radial-gradient(circle, rgba(255,255,255,.08) 0 1px, transparent 1px);
            background-size:3px 3px;
            opacity:.07;
            mix-blend-mode:soft-light;
            animation:grain 1s steps(2) infinite;
            pointer-events:none;
        }
        .blackout-cover{
            position:fixed;
            inset:0;
            z-index:6;
            pointer-events:none;
            background:#000;
            opacity:0;
            transition:opacity 420ms ease;
        }
        body.blackout .blackout-cover{
            opacity:1;
        }
        body.reveal .blackout-cover{
            opacity:0;
        }
        .reveal-sweep{
            position:fixed;
            inset:-20% -10%;
            z-index:2;
            pointer-events:none;
            background:
                radial-gradient(circle at 50% 58%, rgba(255,235,185,.18), transparent 16%),
                linear-gradient(90deg, transparent 0 42%, rgba(255,255,255,.15) 48%, rgba(255,255,255,.36) 50%, rgba(255,255,255,.12) 52%, transparent 58%);
            mix-blend-mode:screen;
            opacity:0;
            filter:blur(8px);
            transform:scale(.98);
        }
        body.reveal .reveal-sweep{
            opacity:1;
            animation:sweep 1.9s cubic-bezier(.12,.78,.12,1) 1;
        }
        body.fade .reveal-sweep{
            opacity:.55;
        }
        body.fade .video-stage{
            opacity:.52;
            transform:scale(1.05);
            filter:blur(1.4px) saturate(.82);
        }
        body.compact .video-stage,
        body.reveal.compact .video-stage{
            position:fixed;
            top:0;
            left:0;
            right:0;
            height:24vh;
            opacity:1;
            transform:none;
            filter:none;
            z-index:4;
            border-bottom:1px solid rgba(255,255,255,.08);
            box-shadow:0 18px 60px rgba(0,0,0,.45);
        }
        body.compact video,
        body.reveal.compact video{
            transform:scale(1.02);
            filter:saturate(.86) contrast(1.02) brightness(.95);
        }
        body.compact .video-stage::before,
        body.reveal.compact .video-stage::before{
            background:
                linear-gradient(180deg, rgba(0,0,0,.38) 0%, rgba(0,0,0,.18) 18%, rgba(0,0,0,.48) 100%),
                radial-gradient(circle at 50% 58%, rgba(255,204,102,.12), transparent 18%);
        }
        body.compact .video-stage::after,
        body.reveal.compact .video-stage::after{
            background:
                linear-gradient(90deg, rgba(0,0,0,.62), rgba(0,0,0,.14) 28%, rgba(0,0,0,.1) 72%, rgba(0,0,0,.7)),
                radial-gradient(circle at 50% 58%, transparent 0 58%, rgba(0,0,0,.58) 100%);
        }
        body.compact .hero,
        body.reveal.compact .hero{
            min-height:auto;
            padding-top:26vh;
        }
        body.compact .content,
        body.reveal.compact .content{
            padding-top:1rem;
        }
        body.compact .overlay-title,
        body.reveal.compact .overlay-title{
            opacity:1;
            transform:translateY(0);
        }
        body.blackout .video-stage{
            opacity:0;
            transform:scale(1.12);
            filter:blur(5px) saturate(.55);
        }
        body.blackout .reveal-sweep{
            opacity:0;
        }
        body.blackout .hero{
            filter:brightness(0.9);
        }
        body.reveal .video-stage{
            opacity:.16;
            transform:scale(1.1);
            filter:blur(2.6px) saturate(.78);
        }
        body.reveal video{
            transform:scale(1.16);
            filter:saturate(.62) contrast(.92) brightness(.72);
        }
        body.reveal .video-stage::before{
            background:
                linear-gradient(180deg, rgba(0,0,0,.86) 0%, rgba(0,0,0,.44) 18%, rgba(0,0,0,.96) 100%),
                radial-gradient(circle at 50% 58%, rgba(255,204,102,.32), transparent 15%);
        }
        body.reveal .video-stage::after{
            background:
                linear-gradient(90deg, rgba(0,0,0,.96), rgba(0,0,0,.42) 28%, rgba(0,0,0,.26) 72%, rgba(0,0,0,.98)),
                radial-gradient(circle at 50% 58%, transparent 0 48%, rgba(0,0,0,.94) 100%);
        }
        body.fade .video-stage::before{
            background:
                linear-gradient(180deg, rgba(0,0,0,.78) 0%, rgba(0,0,0,.36) 18%, rgba(0,0,0,.82) 100%),
                radial-gradient(circle at 50% 58%, rgba(255,204,102,.22), transparent 16%);
        }
        body.fade .video-stage::after{
            background:
                linear-gradient(90deg, rgba(0,0,0,.86), rgba(0,0,0,.26) 28%, rgba(0,0,0,.2) 72%, rgba(0,0,0,.92)),
                radial-gradient(circle at 50% 58%, transparent 0 52%, rgba(0,0,0,.82) 100%);
        }

        .hero{
            position:relative;
            z-index:5;
            min-height:100vh;
            display:grid;
            grid-template-rows:auto 1fr auto;
            padding:clamp(1rem,2vw,1.5rem);
            gap:1rem;
            background:linear-gradient(180deg, rgba(0,0,0,.04), rgba(0,0,0,.14));
            backdrop-filter:none;
        }
        .topbar{
            display:flex;
            align-items:center;
            justify-content:space-between;
            gap:1rem;
        }
        .brand{
            display:flex;
            align-items:center;
            gap:.85rem;
        }
        .mark{
            width:2.9rem;
            height:2.9rem;
            border-radius:1rem;
            background:linear-gradient(180deg,#ffd44d,#f29a16 70%,#7d3c00);
            box-shadow:inset 0 1px 0 rgba(255,255,255,.38),0 18px 36px rgba(0,0,0,.34);
            flex:none;
        }
        .brand h1{
            margin:0;
            font-size:.98rem;
            letter-spacing:.18em;
            text-transform:uppercase;
        }
        .brand p{
            margin:.16rem 0 0;
            color:var(--soft);
            font-size:.88rem;
        }
        .pill{
            display:inline-flex;
            align-items:center;
            gap:.5rem;
            padding:.7rem .95rem;
            border:1px solid rgba(255,255,255,.12);
            border-radius:999px;
            background:rgba(8,8,8,.64);
            backdrop-filter:blur(16px);
            color:var(--soft);
            white-space:nowrap;
        }
        .pill .dot{
            width:.55rem;height:.55rem;border-radius:50%;
            background:linear-gradient(180deg,var(--gold),var(--amber));
            box-shadow:0 0 16px rgba(255,214,102,.55);
        }

        .content{
            display:grid;
            grid-template-columns:minmax(0,1.1fr) minmax(320px,.9fr);
            align-items:end;
            gap:clamp(1rem,3vw,2rem);
            padding-top:clamp(3rem,12vh,8rem);
        }
        .copy{
            max-width:44rem;
            transform:translateY(12px);
            opacity:0;
            transition:opacity .9s ease, transform .9s ease;
        }
        body.reveal .copy{
            opacity:1;
            transform:translateY(0);
            animation:liftIn 1400ms cubic-bezier(.2,.8,.2,1) both;
        }
        .eyebrow{
            margin:0 0 .85rem;
            color:rgba(255,220,143,.74);
            text-transform:uppercase;
            letter-spacing:.4em;
            font-size:.72rem;
        }
        .copy h2{
            margin:0;
            font-size:clamp(2.5rem,5.8vw,5.8rem);
            line-height:.88;
            letter-spacing:-.05em;
            text-wrap:balance;
            text-shadow:0 0 26px rgba(255,198,74,.1);
        }
        .copy p{
            margin:1rem 0 0;
            max-width:34rem;
            color:var(--soft);
            line-height:1.8;
            font-size:1.02rem;
        }
        .actions{
            margin-top:1.4rem;
            display:flex;
            gap:.8rem;
            flex-wrap:wrap;
        }
        .btn{
            border:1px solid rgba(255,255,255,.1);
            border-radius:999px;
            padding:.95rem 1.2rem;
            text-decoration:none;
            transition:transform .2s ease, border-color .2s ease, background .2s ease;
        }
        .btn:hover{transform:translateY(-1px)}
        .btn.primary{
            background:linear-gradient(180deg,var(--gold),var(--amber));
            color:#261500;
            font-weight:700;
        }
        .btn.ghost{
            background:rgba(12,12,12,.58);
            color:var(--text);
        }

        .panel{
            display:grid;
            gap:.9rem;
            opacity:0;
            transform:translateY(14px);
            transition:opacity .9s ease, transform .9s ease;
        }
        body.reveal .panel{
            opacity:1;
            transform:translateY(0);
        }
        body.reveal .big-card{animation:cardPop 1250ms cubic-bezier(.2,.8,.2,1) both}
        body.reveal .card:nth-of-type(2){animation:cardPop 1250ms cubic-bezier(.2,.8,.2,1) .12s both}
        body.reveal .card:nth-of-type(3){animation:cardPop 1250ms cubic-bezier(.2,.8,.2,1) .24s both}
        body.reveal .card:nth-of-type(4){animation:cardPop 1250ms cubic-bezier(.2,.8,.2,1) .36s both}
        body.reveal .card:nth-of-type(5){animation:cardPop 1250ms cubic-bezier(.2,.8,.2,1) .48s both}
        .card{
            padding:1rem 1.05rem;
            border-radius:22px;
            background:var(--panel);
            border:1px solid var(--panel-border);
            box-shadow:0 18px 42px rgba(0,0,0,.34);
            backdrop-filter:blur(16px);
        }
        .card strong{
            display:block;
            margin-bottom:.26rem;
            color:#fff2cf;
            font-size:.96rem;
        }
        .card span{
            color:var(--soft);
            line-height:1.55;
            font-size:.92rem;
        }
        .big-card{
            display:grid;
            gap:.75rem;
            padding:1.15rem;
            border-radius:26px;
            background:linear-gradient(180deg, rgba(20,18,20,.82), rgba(8,8,8,.74));
            border:1px solid rgba(255,255,255,.08);
            box-shadow:0 24px 68px rgba(0,0,0,.38);
        }
        .big-card h3{
            margin:0;
            font-size:1.25rem;
            letter-spacing:-.03em;
        }
        .timeline{
            display:flex;
            gap:.5rem;
            align-items:center;
        }
        .bar{
            flex:1;
            height:.45rem;
            border-radius:999px;
            background:rgba(255,255,255,.08);
            overflow:hidden;
        }
        .bar > span{
            display:block;
            height:100%;
            width:0;
            border-radius:inherit;
            background:linear-gradient(90deg,var(--gold),var(--amber));
            transition:width 5s linear;
        }
        body.playing .bar > span{width:100%}
        .meta{
            display:flex;
            justify-content:space-between;
            gap:1rem;
            color:var(--soft);
            font-size:.86rem;
        }

        .controls{
            display:flex;
            align-items:flex-end;
            justify-content:space-between;
            gap:1rem;
            opacity:0;
            transform:translateY(10px);
            transition:opacity .9s ease, transform .9s ease;
        }
        body.reveal .controls{
            opacity:1;
            transform:translateY(0);
            animation:liftIn 1300ms cubic-bezier(.2,.8,.2,1) .28s both;
        }
        .sound{
            display:grid;
            gap:.7rem;
            align-content:start;
            justify-items:start;
        }
        .sound button,
        .skip{
            border:0;
            border-radius:999px;
            padding:.88rem 1rem;
            cursor:pointer;
            font:inherit;
        }
        .sound button{
            background:linear-gradient(180deg,var(--gold),var(--amber));
            color:#261500;
            font-weight:700;
        }
        .skip{
            color:var(--text);
            background:rgba(12,12,12,.58);
            border:1px solid rgba(255,255,255,.12);
        }
        .note{
            margin:0;
            color:rgba(255,255,255,.52);
            font-size:.82rem;
            line-height:1.45;
            max-width:17rem;
        }

        .overlay-title{
            position:absolute;
            left:clamp(1rem,2vw,1.5rem);
            bottom:clamp(1rem,2vw,1.5rem);
            z-index:5;
            width:min(32rem,88vw);
            opacity:0;
            transform:translateY(12px);
            transition:opacity .9s ease, transform .9s ease;
            pointer-events:none;
        }
        body.reveal .overlay-title{
            opacity:1;
            transform:translateY(0);
            animation:liftIn 1300ms cubic-bezier(.2,.8,.2,1) .42s both;
        }
        .overlay-title p{
            margin:0;
            color:rgba(255,255,255,.8);
            font-size:.9rem;
        }

        @keyframes grain{
            0%{transform:translate3d(0,0,0)}
            100%{transform:translate3d(-2%,2%,0)}
        }
        @keyframes sweep{
            0%{transform:translateX(-4%) scale(.98);opacity:0}
            18%{opacity:1}
            100%{transform:translateX(4%) scale(1.02);opacity:0}
        }
        @keyframes liftIn{
            from{opacity:0;transform:translateY(18px);filter:blur(6px)}
            to{opacity:1;transform:translateY(0);filter:blur(0)}
        }
        @keyframes cardPop{
            from{opacity:0;transform:translateY(18px) scale(.98);filter:blur(8px)}
            to{opacity:1;transform:translateY(0) scale(1);filter:blur(0)}
        }

        @media (max-width: 980px){
            body{overflow:auto}
            .hero{min-height:100vh;height:auto;grid-template-rows:auto auto auto}
            .content{grid-template-columns:1fr;padding-top:4rem}
            .controls{flex-direction:column;align-items:flex-start}
            .overlay-title{position:static;margin-top:1rem}
            .panel{max-width:38rem}
            body.compact .video-stage,
            body.reveal.compact .video-stage{
                height:22vh;
            }
            body.compact .hero,
            body.reveal.compact .hero{
                padding-top:24vh;
            }
        }
        @media (max-width: 700px){
            .topbar{flex-direction:column;align-items:flex-start}
            .pill{white-space:normal}
            .copy h2{font-size:clamp(2rem,11vw,3.9rem)}
            body.compact .video-stage,
            body.reveal.compact .video-stage{
                height:20vh;
            }
            body.compact .hero,
            body.reveal.compact .hero{
                padding-top:22vh;
            }
        }
        @media (prefers-reduced-motion: reduce){
            *,*::before,*::after{animation:none !important;transition:none !important;scroll-behavior:auto !important}
        }
    </style>
</head>
<body>
    <main class="page">
        <section class="video-stage" aria-hidden="true">
            <video id="introVideo" muted playsinline preload="auto" poster="">
                <source src="{{ asset('video.mp4') }}" type="video/mp4">
            </video>
            <div class="grain"></div>
        </section>
        <div class="blackout-cover" aria-hidden="true"></div>
        <div class="reveal-sweep" aria-hidden="true"></div>

        <section class="hero">
            <header class="topbar">
                <div class="brand">
                    <div class="mark" aria-hidden="true"></div>
                    <div>
                        <h1>Nador Bus Online</h1>
                        <p>Digital transport platform</p>
                    </div>
                </div>
                <div class="pill"><span class="dot"></span><span>Intro from 1:47 to 1:52</span></div>
            </header>

            <div class="content">
                <div class="copy">
                    <p class="eyebrow">Cinematic opening</p>
                    <h2>The bus comes in, stops, and the platform reveals itself.</h2>
                    <p>
                        A sharper welcome screen built around your video clip.
                        The intro plays the exact street approach, then fades into the project identity.
                    </p>
                    <div class="actions">
                        <a class="btn primary" href="#project">Explore project</a>
                        <button class="btn ghost" type="button" id="skipIntroTop">Skip intro</button>
                    </div>
                </div>

                <div class="panel" id="project">
                    <div class="big-card">
                        <h3>Clip progress</h3>
                        <div class="timeline">
                            <div class="bar"><span></span></div>
                            <span id="timeLabel">0.0s</span>
                        </div>
                        <div class="meta">
                            <span>Scene: bus approach</span>
                            <span>Reveal: after 5 seconds</span>
                        </div>
                    </div>

                    <article class="card">
                        <strong>Tickets</strong>
                        <span>Buy online, generate QR tickets, and track purchase history.</span>
                    </article>
                    <article class="card">
                        <strong>Recharge</strong>
                        <span>Top up the bus card remotely and check balance at any time.</span>
                    </article>
                    <article class="card">
                        <strong>Lines</strong>
                        <span>View routes, stops, schedules, and estimated passing times.</span>
                    </article>
                    <article class="card">
                        <strong>Support</strong>
                        <span>Complaints, contact, and user support in one place.</span>
                    </article>
                </div>
            </div>

            <div class="controls">
                <div class="sound">
                    <button id="soundBtn" type="button">Unmute video</button>
                    <p class="note">Autoplay starts muted. Click once to enable audio from the clip.</p>
                </div>
                <button class="skip" id="skipIntro" type="button">Skip intro</button>
            </div>
        </section>

        <div class="overlay-title">
            <p>Built for Nador, designed for a cleaner bus experience.</p>
        </div>
    </main>

    <script>
        (() => {
            const body = document.body;
            const video = document.getElementById('introVideo');
            const soundBtn = document.getElementById('soundBtn');
            const skipIntro = document.getElementById('skipIntro');
            const skipIntroTop = document.getElementById('skipIntroTop');
            const timeLabel = document.getElementById('timeLabel');
            const reduced = matchMedia('(prefers-reduced-motion: reduce)').matches;
            const start = 107;
            const end = 111.5;
            const fadeAt = 1000;
            const blackoutAt = 1900;
            const revealAt = 3000;

            let revealed = false;
            let fadeTimer = null;
            let blackoutTimer = null;
            let revealTimer = null;
            let waitingForReveal = false;

            const clearTimers = () => {
                if (fadeTimer) {
                    clearTimeout(fadeTimer);
                    fadeTimer = null;
                }
                if (blackoutTimer) {
                    clearTimeout(blackoutTimer);
                    blackoutTimer = null;
                }
                if (revealTimer) {
                    clearTimeout(revealTimer);
                    revealTimer = null;
                }
            };

            const setReveal = () => {
                if (revealed) return;
                revealed = true;
                waitingForReveal = false;
                clearTimers();
                body.classList.add('reveal', 'compact');
                body.classList.remove('playing', 'fade', 'blackout');
            };

            const playSegment = async () => {
                if (!video) return;
                try {
                    video.currentTime = start;
                    body.classList.add('playing');
                    if (video.paused) {
                        await video.play();
                    }
                } catch {
                    // Autoplay can fail; the intro still reveals through the skip path or metadata handler.
                }
            };

            const clampToEnd = () => {
                if (video.currentTime >= end) {
                    waitingForReveal = true;
                    video.pause();
                }
            };

            video.addEventListener('loadedmetadata', () => {
                if (reduced) {
                    setReveal();
                    return;
                }
                playSegment();
                waitingForReveal = true;
                fadeTimer = setTimeout(() => {
                    body.classList.add('fade');
                }, fadeAt);
                blackoutTimer = setTimeout(() => {
                    body.classList.add('blackout');
                }, blackoutAt);
                revealTimer = setTimeout(() => {
                    waitingForReveal = false;
                    video.pause();
                    setReveal();
                }, revealAt);
            });

            video.addEventListener('timeupdate', () => {
                timeLabel.textContent = `${(video.currentTime - start).toFixed(1)}s`;
                clampToEnd();
            });

            video.addEventListener('pause', () => {
                if (!revealed && !video.ended && !reduced && !waitingForReveal) {
                    // If the browser pauses unexpectedly, keep the reveal path safe.
                    setTimeout(setReveal, 300);
                }
            });

            const enableSound = async () => {
                try {
                    video.muted = false;
                    await video.play();
                    soundBtn.textContent = 'Sound on';
                    soundBtn.disabled = true;
                } catch {
                    soundBtn.textContent = 'Tap video';
                }
            };

            const skip = () => {
                clearTimers();
                waitingForReveal = false;
                if (!video.paused) {
                    video.pause();
                }
                setReveal();
                body.classList.add('reveal');
            };

            soundBtn.addEventListener('click', enableSound);
            skipIntro.addEventListener('click', skip);
            skipIntroTop.addEventListener('click', skip);

            if (reduced) {
                setReveal();
            }

            document.addEventListener('visibilitychange', () => {
                if (document.hidden && !revealed) {
                    video.pause();
                }
            });
        })();
    </script>
</body>
</html>
