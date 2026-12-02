@props(['message' => 'Loading your workspace', 'idle' => false])
{{-- Loading screen (owner, 2026-12-03).

     The full splash covers the page the first time the portal opens in a
     browser session (and right after signing in): the Castilla seal inside a
     red and a gold ring turning opposite ways, the portal's name, a sliding
     bar in the seal's colours. resources/js/app.js lifts it once Alpine has
     drawn the page (no sooner than about a second, so it never just flickers)
     and remembers that the session has booted; after that, moving between
     screens shows only the thin bar along the top (.cst-topbar).

     It is plain markup and CSS, so it paints before any script runs, and a CSS
     failsafe hides it after 8 seconds even if the script never does. `idle`
     renders it hidden, for a page that raises it itself (sign-in, on success).
     Hidden when printing; no turning or sliding with reduced motion. --}}
<div id="cst-splash" @class(['cst-splash', 'is-idle' => $idle]) role="status" aria-live="polite">
    <div class="cst-splash__inner">
        <div class="cst-splash__mark">
            <svg class="cst-splash__ring" viewBox="0 0 120 120" aria-hidden="true">
                <circle class="cst-splash__track" cx="60" cy="60" r="55" />
                <circle class="cst-splash__arc cst-splash__arc--red" cx="60" cy="60" r="55" />
                <circle class="cst-splash__arc cst-splash__arc--gold" cx="60" cy="60" r="47" />
            </svg>
            <img src="{{ asset('images/castilla/castilla-seal-128.png') }}" alt="" class="cst-splash__seal" width="74" height="74">
        </div>
        <p class="cst-splash__name">Castilla LGU</p>
        <p class="cst-splash__sub">Administrative Portal</p>
        <div class="cst-splash__bar" aria-hidden="true"><span></span></div>
        <p class="cst-splash__msg"><span data-splash-message>{{ $message }}</span><span class="cst-splash__dots" aria-hidden="true"><i>.</i><i>.</i><i>.</i></span></p>
    </div>
    <div class="cst-splash__stripe seal-stripe" aria-hidden="true"></div>
</div>
<div class="cst-topbar" aria-hidden="true"><span></span></div>
