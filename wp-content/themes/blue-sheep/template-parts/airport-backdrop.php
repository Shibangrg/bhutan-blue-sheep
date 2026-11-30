<?php

if (!defined('ABSPATH')) {
    exit;
}
?>

<div class="bs-airport-backdrop" data-airport-backdrop aria-hidden="true">
    <svg
        class="bs-airport-svg"
        viewBox="0 0 1440 580"
        preserveAspectRatio="xMidYMid slice"
        xmlns="http://www.w3.org/2000/svg"
    >
        <defs>
            <linearGradient id="bs-valley-hill" x1="0%" y1="0%" x2="100%" y2="100%">
                <stop offset="0%" stop-color="#173d32" stop-opacity="0.05" />
                <stop offset="100%" stop-color="#173d32" stop-opacity="0.14" />
            </linearGradient>

            <linearGradient id="bs-paro-river" x1="0%" y1="0%" x2="100%" y2="0%">
                <stop offset="0%" stop-color="#4e8d80" stop-opacity="0.16" />
                <stop offset="50%" stop-color="#2c695c" stop-opacity="0.28" />
                <stop offset="100%" stop-color="#1e5347" stop-opacity="0.34" />
            </linearGradient>

            <linearGradient id="bs-runway-surface" x1="0%" y1="0%" x2="100%" y2="0%">
                <stop offset="0%" stop-color="#152e26" />
                <stop offset="50%" stop-color="#1d3d33" />
                <stop offset="100%" stop-color="#122921" />
            </linearGradient>

            <linearGradient id="bs-roof-red" x1="0%" y1="0%" x2="0%" y2="100%">
                <stop offset="0%" stop-color="#96392c" />
                <stop offset="50%" stop-color="#76271d" />
                <stop offset="100%" stop-color="#561b14" />
            </linearGradient>

            <radialGradient id="bs-beacon-glow" cx="50%" cy="50%" r="50%">
                <stop offset="0%" stop-color="#e4c37d" stop-opacity="0.78" />
                <stop offset="100%" stop-color="#e4c37d" stop-opacity="0" />
            </radialGradient>

            <g id="bs-airport-pine">
                <circle cx="0" cy="0" r="14" fill="#173d32" fill-opacity="0.24" />
                <circle cx="-3" cy="-2" r="9.5" fill="#235445" fill-opacity="0.34" />
                <circle cx="4" cy="3" r="7" fill="#2f6b58" fill-opacity="0.32" />
                <circle cx="0" cy="0" r="3" fill="#b89553" fill-opacity="0.26" />
            </g>

            <g id="bs-tashi-cloud" fill="none" stroke="#b89553" stroke-width="1.35" stroke-opacity="0.36" stroke-linecap="round">
                <path d="M 0,14 C 14,14 20,2 34,2 C 44,2 50,9 50,16 C 50,22 44,26 38,26 C 32,26 29,21 32,17 C 35,13 42,15 41,20" />
                <path d="M 46,16 C 58,10 74,12 80,22 C 84,28 78,34 71,32 C 66,31 65,25 70,23" />
                <path d="M 12,24 C 24,28 42,32 64,30" />
            </g>
        </defs>

        <path
            d="M 0,40 C 220,95 440,20 720,48 C 980,74 1210,16 1440,54 L 1440,580 L 0,580 Z"
            fill="url(#bs-valley-hill)"
        />
        <path
            d="M 520,580 C 720,470 960,440 1180,415 C 1310,400 1390,375 1440,350 L 1440,580 Z"
            fill="#173d32"
            fill-opacity="0.08"
        />

        <use href="#bs-tashi-cloud" transform="translate(86, 54) scale(1.25)" />
        <use href="#bs-tashi-cloud" transform="translate(1220, 44) scale(1.15) scale(-1, 1)" />

        <path
            d="M -20,478 C 210,448 390,506 640,486 C 890,466 1120,512 1460,456"
            fill="none"
            stroke="url(#bs-paro-river)"
            stroke-width="26"
            stroke-linecap="round"
        />
        <path
            d="M -20,478 C 210,448 390,506 640,486 C 890,466 1120,512 1460,456"
            fill="none"
            stroke="#f5f0e6"
            stroke-width="1.6"
            stroke-dasharray="16 22"
            stroke-opacity="0.46"
        />

        <g transform="translate(820, 326)">

            <path
                d="M -90,-36 C -64,-82 -26,-102 64,-102 L 320,-102 C 354,-102 374,-82 386,-36 L 352,-36 C 342,-66 326,-78 302,-78 L 70,-78 C -4,-78 -36,-62 -54,-36 Z"
                fill="#1e4237"
                fill-opacity="0.82"
                stroke="#b89553"
                stroke-width="1.2"
                stroke-opacity="0.46"
            />

            <rect
                x="18"
                y="-164"
                width="318"
                height="68"
                rx="10"
                fill="#1b3a30"
                fill-opacity="0.85"
                stroke="#b89553"
                stroke-width="1.2"
                stroke-opacity="0.48"
            />

            <path
                d="M -72,-36 C -48,-74 -12,-90 68,-90 L 308,-90 C 336,-90 354,-72 368,-36"
                fill="none"
                stroke="#e4c37d"
                stroke-width="1.5"
                stroke-dasharray="9 9"
                stroke-opacity="0.72"
            />
            <line x1="88" y1="-96" x2="88" y2="-146" stroke="#e4c37d" stroke-width="1.3" stroke-opacity="0.65" />
            <line x1="176" y1="-96" x2="176" y2="-146" stroke="#e4c37d" stroke-width="1.3" stroke-opacity="0.65" />
            <line x1="264" y1="-96" x2="264" y2="-146" stroke="#e4c37d" stroke-width="1.3" stroke-opacity="0.65" />
            <path d="M 176,-126 L 188,-116 L 176,-106 L 164,-116 Z" fill="none" stroke="#e4c37d" stroke-width="1.1" stroke-opacity="0.58" />

            <g transform="translate(176, -196)">
                <rect x="-148" y="-28" width="296" height="58" rx="6" fill="#ebe3d2" fill-opacity="0.78" stroke="#b89553" stroke-width="1.1" stroke-opacity="0.58" />

                <rect x="-132" y="-19" width="76" height="38" rx="2" fill="url(#bs-roof-red)" stroke="#e4c37d" stroke-width="1.3" />
                <line x1="-132" y1="0" x2="-56" y2="0" stroke="#e4c37d" stroke-width="1.4" />
                <circle cx="-94" cy="0" r="3.6" fill="#e4c37d" />

                <rect x="56" y="-19" width="76" height="38" rx="2" fill="url(#bs-roof-red)" stroke="#e4c37d" stroke-width="1.3" />
                <line x1="56" y1="0" x2="132" y2="0" stroke="#e4c37d" stroke-width="1.4" />
                <circle cx="94" cy="0" r="3.6" fill="#e4c37d" />

                <rect x="-50" y="-25" width="100" height="50" rx="3" fill="#173d32" stroke="#e4c37d" stroke-width="1.5" />
                <rect x="-38" y="-17" width="76" height="34" rx="2" fill="url(#bs-roof-red)" stroke="#e4c37d" stroke-width="1.2" />
                <line x1="-38" y1="0" x2="38" y2="0" stroke="#e4c37d" stroke-width="1.7" />
                <circle cx="0" cy="0" r="5.4" fill="#e4c37d" stroke="#173d32" stroke-width="1.3" />

                <g transform="translate(-166, 4)">
                    <polygon points="0,-15 11,-11 15,0 11,11 0,15 -11,11 -15,0 -11,-11" fill="#173d32" stroke="#e4c37d" stroke-width="1.35" />
                    <polygon points="0,-9 6.5,-6.5 9,0 6.5,6.5 0,9 -6.5,6.5 -9,0 -6.5,-6.5" fill="#7d2e24" stroke="#e4c37d" stroke-width="1" />
                    <circle cx="0" cy="0" r="2.6" fill="#e4c37d" />
                </g>
            </g>

            <rect
                x="-620"
                y="-42"
                width="1160"
                height="84"
                rx="6"
                fill="#10251e"
                fill-opacity="0.3"
                stroke="#b89553"
                stroke-width="1.2"
                stroke-opacity="0.46"
            />

            <rect
                x="-610"
                y="-35"
                width="1140"
                height="70"
                rx="4"
                fill="url(#bs-runway-surface)"
                stroke="#f5f0e6"
                stroke-width="1.25"
                stroke-opacity="0.46"
            />

            <g fill="#f5f0e6" fill-opacity="0.78">
                <rect x="-596" y="-27" width="28" height="4.2" rx="1" />
                <rect x="-596" y="-19" width="28" height="4.2" rx="1" />
                <rect x="-596" y="-11" width="28" height="4.2" rx="1" />
                <rect x="-596" y="6.8" width="28" height="4.2" rx="1" />
                <rect x="-596" y="14.8" width="28" height="4.2" rx="1" />
                <rect x="-596" y="22.8" width="28" height="4.2" rx="1" />
            </g>

            <g fill="#f5f0e6" fill-opacity="0.74">
                <rect x="490" y="-27" width="28" height="4.2" rx="1" />
                <rect x="490" y="-19" width="28" height="4.2" rx="1" />
                <rect x="490" y="-11" width="28" height="4.2" rx="1" />
                <rect x="490" y="6.8" width="28" height="4.2" rx="1" />
                <rect x="490" y="14.8" width="28" height="4.2" rx="1" />
                <rect x="490" y="22.8" width="28" height="4.2" rx="1" />
            </g>

            <text x="-538" y="7" transform="rotate(90 -538 0)" text-anchor="middle" fill="#f5f0e6" fill-opacity="0.74" font-family="Inter, sans-serif" font-size="16" font-weight="700" letter-spacing="2">15</text>
            <text x="462" y="7" transform="rotate(-90 462 0)" text-anchor="middle" fill="#f5f0e6" fill-opacity="0.68" font-family="Inter, sans-serif" font-size="16" font-weight="700" letter-spacing="2">33</text>

            <line
                x1="-504"
                y1="0"
                x2="430"
                y2="0"
                stroke="#f5f0e6"
                stroke-width="2.5"
                stroke-dasharray="26 20"
                stroke-opacity="0.8"
            />

            <g fill="#e4c37d" fill-opacity="0.76">
                <rect x="-320" y="-23" width="44" height="6.2" rx="1" />
                <rect x="-320" y="16.8" width="44" height="6.2" rx="1" />
                <rect x="196" y="-23" width="44" height="6.2" rx="1" />
                <rect x="196" y="16.8" width="44" height="6.2" rx="1" />
            </g>

            <g class="bs-runway-lights" fill="#e4c37d">
                <?php
                for ($lx = -580; $lx <= 500; $lx += 60) :
                    ?>
                    <circle cx="<?php echo esc_attr((string) $lx); ?>" cy="-38" r="2.2" />
                    <circle cx="<?php echo esc_attr((string) $lx); ?>" cy="38" r="2.2" />
                <?php endfor; ?>
            </g>

            <g class="bs-runway-beacon" data-runway-beacon transform="translate(216, 0)">
                <circle cx="0" cy="0" r="42" fill="url(#bs-beacon-glow)" />
                <circle cx="0" cy="0" r="20" fill="none" stroke="#e4c37d" stroke-width="1.5" stroke-dasharray="4 4" />
            </g>

            <text
                x="-592"
                y="60"
                fill="#173d32"
                fill-opacity="0.56"
                font-family="Inter, sans-serif"
                font-size="11"
                font-weight="600"
                letter-spacing="2.6"
            >
                PBH · PARO INTERNATIONAL VALLEY APPROACH · KINGDOM OF BHUTAN
            </text>

            <circle data-runway-approach cx="-580" cy="0" r="2" fill="none" opacity="0" />
            <circle data-runway-touchdown cx="216" cy="0" r="2" fill="none" opacity="0" />
        </g>

        <g class="bs-airport-scenery">
            <use href="#bs-airport-pine" transform="translate(152, 162) scale(1.05)" />
            <use href="#bs-airport-pine" transform="translate(194, 134) scale(0.82)" />
            <use href="#bs-airport-pine" transform="translate(724, 118) scale(1.1)" />
            <use href="#bs-airport-pine" transform="translate(766, 94) scale(0.85)" />
            <use href="#bs-airport-pine" transform="translate(1312, 128) scale(1.15)" />
            <use href="#bs-airport-pine" transform="translate(1356, 166) scale(0.9)" />
            <use href="#bs-airport-pine" transform="translate(1284, 424) scale(1.05)" />
            <use href="#bs-airport-pine" transform="translate(1238, 448) scale(0.84)" />
            <use href="#bs-airport-pine" transform="translate(412, 428) scale(0.95)" />

            <path d="M 656,118 Q 730,98 806,112" fill="none" stroke="#173d32" stroke-width="0.9" stroke-opacity="0.45" />
            <rect x="672" y="113" width="12" height="7.5" rx="1" fill="#2c6eb5" fill-opacity="0.72" transform="rotate(-10 672 113)" />
            <rect x="694" y="109" width="12" height="7.5" rx="1" fill="#f5f0e6" fill-opacity="0.88" stroke="#b89553" stroke-width="0.5" transform="rotate(-5 694 109)" />
            <rect x="716" y="107" width="12" height="7.5" rx="1" fill="#c64336" fill-opacity="0.72" transform="rotate(0 716 107)" />
            <rect x="738" y="107" width="12" height="7.5" rx="1" fill="#2b7a4b" fill-opacity="0.72" transform="rotate(4 738 107)" />
            <rect x="760" y="109" width="12" height="7.5" rx="1" fill="#e0a938" fill-opacity="0.78" transform="rotate(8 760 109)" />
        </g>
    </svg>
</div>