<?php

if (!defined('ABSPATH')) {
    exit;
}
?>

<div class="bs-flight-stage" data-flight-stage aria-hidden="true">
    <svg
        class="bs-flight-svg"
        data-flight-svg
        viewBox="0 0 1440 2000"
        preserveAspectRatio="none"
        xmlns="http://www.w3.org/2000/svg"
    >
        <defs>
            <linearGradient id="bs-jet-body" x1="0%" y1="0%" x2="0%" y2="100%">
                <stop offset="0%" stop-color="#d8d3c8" />
                <stop offset="26%" stop-color="#faf8f3" />
                <stop offset="50%" stop-color="#ffffff" />
                <stop offset="76%" stop-color="#eae5da" />
                <stop offset="100%" stop-color="#c3bdb0" />
            </linearGradient>

            <linearGradient id="bs-jet-wing-top" x1="0%" y1="0%" x2="100%" y2="100%">
                <stop offset="0%" stop-color="#f9f7f2" />
                <stop offset="58%" stop-color="#e8e4da" />
                <stop offset="100%" stop-color="#cfcabd" />
            </linearGradient>

            <linearGradient id="bs-jet-wing-bot" x1="0%" y1="100%" x2="100%" y2="0%">
                <stop offset="0%" stop-color="#f9f7f2" />
                <stop offset="58%" stop-color="#e3dfd4" />
                <stop offset="100%" stop-color="#c9c4b7" />
            </linearGradient>

            <linearGradient id="bs-jet-gold" x1="0%" y1="0%" x2="100%" y2="0%">
                <stop offset="0%" stop-color="#b89553" />
                <stop offset="50%" stop-color="#e4c37d" />
                <stop offset="100%" stop-color="#c49b4e" />
            </linearGradient>

            <linearGradient id="bs-jet-livery" x1="0%" y1="0%" x2="100%" y2="0%">
                <stop offset="0%" stop-color="#0f2c23" />
                <stop offset="60%" stop-color="#173d32" />
                <stop offset="100%" stop-color="#225546" />
            </linearGradient>

            <linearGradient id="bs-contrail-grad" x1="100%" y1="0%" x2="0%" y2="0%">
                <stop offset="0%" stop-color="#ffffff" stop-opacity="0.72" />
                <stop offset="45%" stop-color="#e4c37d" stop-opacity="0.32" />
                <stop offset="100%" stop-color="#f5f0e6" stop-opacity="0" />
            </linearGradient>

            <linearGradient id="bs-appear-grad" x1="100%" y1="0%" x2="0%" y2="0%">
                <stop data-appear-stop-solid offset="0%" stop-color="#ffffff" stop-opacity="1" />
                <stop data-appear-stop-fade offset="100%" stop-color="#ffffff" stop-opacity="1" />
            </linearGradient>

            <mask id="bs-plane-appear-mask" maskUnits="objectBoundingBox" maskContentUnits="objectBoundingBox" x="-0.25" y="-0.25" width="1.5" height="1.5">
                <rect x="-0.25" y="-0.25" width="1.5" height="1.5" fill="url(#bs-appear-grad)" />
            </mask>

            <filter id="bs-plane-shadow-blur" x="-40%" y="-40%" width="180%" height="180%">
                <feGaussianBlur stdDeviation="6" />
            </filter>

            <g id="bs-jet-silhouette">
                <path d="M 124,0 C 124,-11 96,-17 62,-17 L -88,-16 C -106,-14.5 -120,-6.5 -128,0 C -120,6.5 -106,14.5 -88,16 L 62,17 C 96,17 124,11 124,0 Z" />
                <path d="M 32,-15 L -34,-118 L -54,-118 L -18,-15 Z" />
                <path d="M 32,15 L -34,118 L -54,118 L -18,15 Z" />
                <path d="M -86,-11 L -122,-48 L -134,-48 L -112,-10 Z" />
                <path d="M -86,11 L -122,48 L -134,48 L -112,10 Z" />
                <rect x="6" y="-52" width="28" height="12.5" rx="6" />
                <rect x="6" y="39.5" width="28" height="12.5" rx="6" />
            </g>

            <g id="bs-jet-aircraft">
                <g class="bs-jet-contrails" data-plane-contrails opacity="0">
                    <path d="M 4,-45.5 L -230,-45.5" stroke="url(#bs-contrail-grad)" stroke-width="5.5" stroke-linecap="round" />
                    <path d="M 4,45.5 L -230,45.5" stroke="url(#bs-contrail-grad)" stroke-width="5.5" stroke-linecap="round" />
                </g>

                <g>
                    <rect x="6" y="-52" width="28" height="12.5" rx="6" fill="#d9d5cb" stroke="#9e998e" stroke-width="0.75" />
                    <path d="M 29.5,-52 C 33,-52 34,-49.2 34,-45.75 C 34,-42.3 33,-39.5 29.5,-39.5 Z" fill="#173d32" />
                    <line x1="28.5" y1="-51.4" x2="28.5" y2="-40.1" stroke="#e4c37d" stroke-width="1.2" />

                    <rect x="6" y="39.5" width="28" height="12.5" rx="6" fill="#d9d5cb" stroke="#9e998e" stroke-width="0.75" />
                    <path d="M 29.5,39.5 C 33,39.5 34,42.3 34,45.75 C 34,49.2 33,52 29.5,52 Z" fill="#173d32" />
                    <line x1="28.5" y1="40.1" x2="28.5" y2="51.4" stroke="#e4c37d" stroke-width="1.2" />
                </g>

                <path d="M 33,-14 L -34,-118 L -54,-118 L -18,-15 Z" fill="url(#bs-jet-wing-top)" stroke="#b8b3a6" stroke-width="0.9" stroke-linejoin="round" />
                <path d="M 33,14 L -34,118 L -54,118 L -18,15 Z" fill="url(#bs-jet-wing-bot)" stroke="#b8b3a6" stroke-width="0.9" stroke-linejoin="round" />

                <g stroke="#b4aea1" stroke-width="0.7" fill="none" opacity="0.88">
                    <line x1="16" y1="-23" x2="-41" y2="-112" />
                    <line x1="-11" y1="-23" x2="-49" y2="-114" />
                    <line x1="16" y1="23" x2="-41" y2="112" />
                    <line x1="-11" y1="23" x2="-49" y2="114" />
                    <line x1="-14" y1="-36" x2="-26" y2="-36" stroke-width="1.5" stroke="#a6a092" />
                    <line x1="-23" y1="-61" x2="-34" y2="-61" stroke-width="1.4" stroke="#a6a092" />
                    <line x1="-32" y1="-87" x2="-42" y2="-87" stroke-width="1.3" stroke="#a6a092" />
                    <line x1="-14" y1="36" x2="-26" y2="36" stroke-width="1.5" stroke="#a6a092" />
                    <line x1="-23" y1="61" x2="-34" y2="61" stroke-width="1.4" stroke="#a6a092" />
                    <line x1="-32" y1="87" x2="-42" y2="87" stroke-width="1.3" stroke="#a6a092" />
                </g>

                <path d="M -31,-111.5 L -34,-118 L -54,-118 L -51,-111.5 Z" fill="#b83b2a" />
                <line x1="-31" y1="-111" x2="-51" y2="-111" stroke="#e4c37d" stroke-width="1.2" />

                <path d="M -31,111.5 L -34,118 L -54,118 L -51,111.5 Z" fill="#b83b2a" />
                <line x1="-31" y1="111" x2="-51" y2="111" stroke="#e4c37d" stroke-width="1.2" />

                <text x="-24" y="-70" transform="rotate(-58 -24 -70)" fill="#52605a" font-family="Inter, sans-serif" font-size="6.4" font-weight="700" letter-spacing="0.9" opacity="0.72">A5-BBS</text>

                <path d="M -86,-10.5 L -122,-48 L -134,-48 L -111,-9.5 Z" fill="url(#bs-jet-wing-top)" stroke="#b8b3a6" stroke-width="0.8" stroke-linejoin="round" />
                <path d="M -86,10.5 L -122,48 L -134,48 L -111,9.5 Z" fill="url(#bs-jet-wing-bot)" stroke="#b8b3a6" stroke-width="0.8" stroke-linejoin="round" />
                <path d="M -118,-43.5 L -122,-48 L -134,-48 L -130.5,-43.5 Z" fill="#b83b2a" />
                <path d="M -118,43.5 L -122,48 L -134,48 L -130.5,43.5 Z" fill="#b83b2a" />

                <path
                    d="M 124,0 C 124,-11 96,-17 62,-17 L -88,-16 C -106,-14.5 -120,-6.5 -128,0 C -120,6.5 -106,14.5 -88,16 L 62,17 C 96,17 124,11 124,0 Z"
                    fill="url(#bs-jet-body)"
                    stroke="#b5b0a2"
                    stroke-width="0.95"
                />

                <path d="M -30,-15.8 C -58,-15.4 -90,-14.2 -111,-8.2 L -103,-4.8 C -84,-9.5 -56,-11.2 -30,-11.6 Z" fill="url(#bs-jet-livery)" />
                <path d="M -30,15.8 C -58,15.4 -90,14.2 -111,8.2 L -103,4.8 C -84,9.5 -56,11.2 -30,11.6 Z" fill="url(#bs-jet-livery)" />
                <path d="M -14,-11.8 C -46,-11.8 -82,-9.6 -107,-4.6" fill="none" stroke="url(#bs-jet-gold)" stroke-width="2" stroke-linecap="round" />
                <path d="M -14,11.8 C -46,11.8 -82,9.6 -107,4.6" fill="none" stroke="url(#bs-jet-gold)" stroke-width="2" stroke-linecap="round" />
                <path d="M -52,-8.8 C -74,-7.9 -94,-5.8 -111,-2.5" fill="none" stroke="#d9822b" stroke-width="1.35" stroke-linecap="round" opacity="0.92" />
                <path d="M -52,8.8 C -74,7.9 -94,5.8 -111,2.5" fill="none" stroke="#d9822b" stroke-width="1.35" stroke-linecap="round" opacity="0.92" />

                <path d="M 108,-10 C 105,-3 105,3 108,10" fill="none" stroke="#c3beb2" stroke-width="0.75" />
                <path d="M 101,-8.2 C 107,-5.8 109.5,-2.5 109.5,0 C 109.5,2.5 107,5.8 101,8.2 C 104,4.4 104,-4.4 101,-8.2 Z" fill="#173d32" />
                <path d="M 103,-5.8 C 106,-3.3 106,3.3 103,5.8" fill="none" stroke="#e4c37d" stroke-width="0.65" opacity="0.7" />

                <line x1="80" y1="0" x2="-48" y2="0" stroke="#ffffff" stroke-width="1.5" opacity="0.88" />
                <path d="M 30,0 L 23,-4.5 L 16,0 L 23,4.5 Z" fill="#173d32" opacity="0.88" />
                <path d="M 26.5,0 L 23,-2.2 L 19.5,0 L 23,2.2 Z" fill="#e4c37d" />

                <path d="M -70,0 C -85,-2.8 -106,-2.4 -127,0 C -106,2.4 -85,2.8 -70,0 Z" fill="#173d32" stroke="#e4c37d" stroke-width="0.8" />
                <line x1="-78" y1="0" x2="-122" y2="0" stroke="#e4c37d" stroke-width="1.2" stroke-linecap="round" />

                <circle class="bs-jet-navlight" cx="-44" cy="-117.5" r="2" fill="#d9463e" />
                <circle class="bs-jet-navlight" cx="-44" cy="117.5" r="2" fill="#38c486" />
            </g>
        </defs>

        <g class="bs-plane-shadow" data-plane-shadow filter="url(#bs-plane-shadow-blur)" opacity="0.22">
            <use href="#bs-jet-silhouette" fill="#0b221a" />
        </g>

        <g class="bs-plane-actor" data-plane>
            <use href="#bs-jet-aircraft" />
        </g>
    </svg>
</div>