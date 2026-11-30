<?php

if (!defined('ABSPATH')) {
    exit;
}

/**
 * Dense botanical cherry blossom backdrop for "Journeys Worth Remembering".
 * Anchors at the bottom-right and creeps diagonally to the top-left on scroll.
 */

// Leaves & double-leaf sprigs: [x, y, type('pair'|'single'), rotationDeg, scale, revealProgress(0..1)]
$sakura_leaves = array(
    // Far-right & lower-right canopy
    array(1395, 675, 'pair',   -30, 1.05, 0.16),
    array(1345, 635, 'single',  35, 1.00, 0.20),
    array(1410, 520, 'pair',   -42, 0.98, 0.26),
    array(1335, 515, 'single',  28, 0.95, 0.28),
    array(1398, 405, 'pair',    38, 0.95, 0.34),
    array(1292, 465, 'pair',   -48, 0.94, 0.32),
    array(1352, 310, 'single',  42, 0.90, 0.42),
    array(1388, 205, 'pair',   -25, 0.88, 0.54),
    array(1258, 595, 'pair',    22, 1.02, 0.24),
    array(1218, 495, 'single', -36, 0.95, 0.36),
    array(1172, 445, 'pair',   -28, 0.92, 0.42),
    array(1245, 360, 'pair',    30, 0.92, 0.46),

    // Mid-right arching canopy
    array(1152, 558, 'pair',   -22, 1.02, 0.28),
    array(1118, 488, 'single',  32, 0.96, 0.34),
    array(1165, 398, 'pair',    44, 0.95, 0.44),
    array(1218, 345, 'single',  26, 0.88, 0.52),
    array(1135, 305, 'pair',    38, 0.92, 0.52),
    array(1195, 215, 'pair',   -20, 0.88, 0.60),
    array(1078, 365, 'pair',   -38, 0.96, 0.44),
    array(1038, 285, 'single',  25, 0.92, 0.50),
    array(982,  255, 'pair',   -42, 0.90, 0.56),
    array(1072, 178, 'pair',    34, 0.88, 0.60),
    array(1112, 108, 'single',  22, 0.84, 0.68),
    array(1002, 138, 'pair',   -30, 0.86, 0.64),
    array(976,  72,  'single', -18, 0.82, 0.72),

    // Lower-middle sweeping bough
    array(1005, 558, 'pair',    18, 1.00, 0.34),
    array(935,  595, 'pair',   -32, 0.95, 0.44),
    array(865,  665, 'single',  35, 0.90, 0.56),
    array(858,  598, 'pair',    24, 0.94, 0.48),
    array(772,  652, 'pair',   -28, 0.90, 0.58),
    array(715,  615, 'single',  20, 0.92, 0.58),
    array(628,  592, 'pair',   -35, 0.88, 0.66),
    array(555,  568, 'single', -22, 0.84, 0.72),
    array(602,  658, 'pair',    28, 0.86, 0.68),

    // Center & upper-center canopy
    array(895,  482, 'pair',   -30, 1.00, 0.40),
    array(818,  415, 'pair',    28, 0.96, 0.48),
    array(742,  358, 'single', -40, 0.92, 0.56),
    array(668,  302, 'pair',   -24, 0.90, 0.64),
    array(832,  295, 'pair',    36, 0.92, 0.60),
    array(895,  238, 'single',  22, 0.86, 0.68),
    array(778,  248, 'pair',   -34, 0.92, 0.62),
    array(838,  165, 'pair',    30, 0.86, 0.70),
    array(712,  192, 'pair',   -42, 0.90, 0.66),
    array(625,  148, 'pair',   -26, 0.88, 0.74),
    array(668,  98,  'single',  20, 0.84, 0.76),
    array(618,  52,  'pair',   -32, 0.80, 0.82),

    // Mid-left trailing bough
    array(598,  368, 'pair',   -20, 0.95, 0.58),
    array(505,  395, 'pair',    26, 0.92, 0.66),
    array(445,  445, 'single', -34, 0.88, 0.72),
    array(385,  475, 'pair',    18, 0.84, 0.78),
    array(408,  368, 'pair',   -38, 0.88, 0.72),
    array(328,  335, 'single',  28, 0.84, 0.80),
    array(322,  422, 'pair',   -16, 0.84, 0.78),
    array(232,  452, 'pair',    24, 0.80, 0.84),

    // Upper-left crown reaching corner
    array(522,  292, 'pair',   -32, 0.94, 0.64),
    array(445,  232, 'pair',    28, 0.90, 0.70),
    array(458,  135, 'pair',    36, 0.86, 0.78),
    array(378,  158, 'pair',   -40, 0.88, 0.76),
    array(312,  95,  'single',  24, 0.84, 0.82),
    array(245,  68,  'pair',   -30, 0.82, 0.86),
    array(312,  212, 'pair',    20, 0.88, 0.78),
    array(215,  228, 'pair',   -26, 0.84, 0.84),
    array(135,  275, 'single',  30, 0.80, 0.88),
    array(218,  152, 'pair',   -34, 0.84, 0.84),
    array(128,  148, 'pair',    18, 0.80, 0.90),
    array(145,  98,  'pair',   -28, 0.82, 0.88),
    array(76,   56,  'single',  22, 0.76, 0.93),
);

// Blossoms, rich bouquets & buds:
// [x, y, type('clA'|'clB'|'lg'|'sm'|'bud'), scale, rotationDeg, revealProgress(0..1)]
$sakura_blooms = array(
    // Far-right edge canopy (heavy early bloom)
    array(1418, 705, 'clA', 1.05,  14, 0.14),
    array(1372, 650, 'clB', 1.00, -22, 0.18),
    array(1395, 578, 'clA', 1.08,  18, 0.22),
    array(1348, 548, 'lg',  1.10, -14, 0.26),
    array(1412, 468, 'clA', 1.04, -18, 0.28),
    array(1368, 445, 'clB', 0.98,  26, 0.32),
    array(1422, 368, 'clA', 1.02,  10, 0.36),
    array(1382, 342, 'clB', 0.96, -24, 0.38),
    array(1335, 272, 'clA', 0.98,  20, 0.44),
    array(1312, 232, 'sm',  0.94, -15, 0.50),
    array(1398, 225, 'clB', 0.96,  16, 0.52),
    array(1408, 138, 'clA', 0.92, -12, 0.60),
    array(1366, 172, 'bud', 0.94, -30, 0.56),

    // Lower-right sweeping bough & inner twigs
    array(1296, 632, 'clA', 1.06, -16, 0.22),
    array(1264, 565, 'clB', 1.02,  24, 0.26),
    array(1288, 502, 'clA', 1.08,  -8, 0.30),
    array(1228, 472, 'clA', 1.02,  18, 0.36),
    array(1178, 438, 'clB', 0.96, -20, 0.42),
    array(1142, 418, 'lg',  0.96,  12, 0.48),
    array(1278, 428, 'clB', 1.00, -26, 0.36),
    array(1242, 378, 'clA', 1.02,  14, 0.44),
    array(1192, 312, 'clB', 0.96, -18, 0.52),
    array(1332, 368, 'clA', 1.04,  22, 0.42),
    array(1368, 285, 'lg',  1.00, -14, 0.50),

    // Mid-right tall arching branch & offshoots
    array(1162, 592, 'clB', 1.02,  12, 0.28),
    array(1126, 526, 'clA', 1.06, -18, 0.32),
    array(1105, 452, 'clB', 1.02,  20, 0.38),
    array(1158, 412, 'clA', 1.04, -10, 0.44),
    array(1208, 362, 'clA', 1.00,  26, 0.50),
    array(1248, 322, 'sm',  0.94, -14, 0.58),
    array(1088, 368, 'clA', 1.08,  14, 0.44),
    array(1132, 304, 'clB', 1.00, -22, 0.52),
    array(1178, 242, 'clA', 0.98,  18, 0.58),
    array(1222, 178, 'clB', 0.92, -16, 0.64),
    array(1062, 306, 'clB', 1.04, -12, 0.48),
    array(1012, 268, 'clA', 1.04,  20, 0.54),
    array(958,  234, 'clB', 0.98, -24, 0.60),
    array(898,  196, 'clA', 0.96,  12, 0.66),
    array(1038, 228, 'clA', 1.04, -18, 0.54),
    array(1078, 172, 'clB', 0.96,  24, 0.62),
    array(1108, 118, 'clA', 0.92, -10, 0.68),
    array(1134, 72,  'sm',  0.88,  18, 0.74),
    array(1012, 152, 'clA', 0.98,  16, 0.62),
    array(988,  96,  'clB', 0.92, -22, 0.68),
    array(966,  48,  'lg',  0.90,  14, 0.74),

    // Lower-middle sweeping branch (framing right/bottom behind cards)
    array(1022, 558, 'clA', 1.04, -14, 0.34),
    array(952,  574, 'clA', 1.02,  22, 0.40),
    array(908,  624, 'clB', 0.98, -20, 0.48),
    array(866,  672, 'clA', 0.96,  14, 0.56),
    array(825,  706, 'sm',  0.92, -18, 0.62),
    array(882,  588, 'clA', 1.04,  10, 0.46),
    array(818,  634, 'clB', 0.98, -26, 0.54),
    array(756,  676, 'clA', 0.96,  18, 0.62),
    array(704,  708, 'lg',  0.92, -12, 0.68),
    array(778,  612, 'clA', 1.00, -16, 0.54),
    array(692,  618, 'clB', 0.98,  20, 0.60),
    array(622,  596, 'clA', 0.96, -22, 0.66),
    array(552,  570, 'clB', 0.92,  14, 0.72),
    array(512,  554, 'sm',  0.88, -18, 0.76),
    array(634,  652, 'clB', 0.94,  24, 0.66),
    array(564,  674, 'clA', 0.92, -14, 0.72),
    array(496,  684, 'sm',  0.86,  18, 0.78),

    // Main central bough & upper-center arch
    array(925,  495, 'clB', 1.02, -20, 0.38),
    array(855,  462, 'clA', 1.06,  16, 0.44),
    array(802,  392, 'clA', 1.06, -12, 0.50),
    array(744,  346, 'clB', 1.00,  22, 0.56),
    array(682,  308, 'clA', 0.98, -18, 0.62),
    array(626,  274, 'sm',  0.92,  14, 0.68),
    array(784,  325, 'clA', 1.06,  18, 0.54),
    array(842,  278, 'clB', 0.98, -22, 0.60),
    array(896,  234, 'clA', 0.96,  12, 0.66),
    array(930,  210, 'bud', 0.90,  28, 0.72),
    array(762,  255, 'clA', 1.04, -16, 0.58),
    array(812,  198, 'clB', 0.96,  20, 0.66),
    array(858,  136, 'clA', 0.94, -18, 0.72),
    array(884,  96,  'sm',  0.88,  14, 0.78),
    array(732,  202, 'clA', 1.04,  12, 0.62),
    array(672,  166, 'clB', 0.98, -24, 0.68),
    array(612,  134, 'clA', 0.96,  18, 0.74),
    array(552,  102, 'lg',  0.92, -12, 0.80),
    array(692,  138, 'clA', 1.00, -14, 0.68),
    array(654,  88,  'clB', 0.94,  22, 0.74),
    array(618,  48,  'clA', 0.90, -16, 0.80),
    array(592,  24,  'bud', 0.86, -32, 0.84),

    // Mid-left trailing bough
    array(612,  362, 'clA', 1.02,  14, 0.58),
    array(534,  380, 'clA', 1.00, -18, 0.64),
    array(476,  426, 'clB', 0.96,  20, 0.70),
    array(418,  466, 'clA', 0.94, -14, 0.76),
    array(362,  496, 'sm',  0.88,  18, 0.82),
    array(456,  394, 'clA', 0.98,  12, 0.68),
    array(396,  366, 'clB', 0.94, -22, 0.74),
    array(342,  338, 'clA', 0.92,  16, 0.80),
    array(294,  314, 'lg',  0.88, -14, 0.84),
    array(366,  416, 'clB', 0.94, -16, 0.74),
    array(292,  436, 'clA', 0.92,  22, 0.80),
    array(225,  456, 'clB', 0.88, -18, 0.84),
    array(170,  466, 'sm',  0.84,  12, 0.88),

    // Upper-left reaching crown (fills top-left corner richly)
    array(536,  302, 'clB', 1.00, -20, 0.62),
    array(472,  265, 'clA', 1.04,  16, 0.66),
    array(432,  212, 'clA', 1.00, -12, 0.70),
    array(460,  138, 'clB', 0.94,  24, 0.76),
    array(496,  82,  'clA', 0.90, -16, 0.82),
    array(522,  38,  'sm',  0.86,  14, 0.88),
    array(382,  148, 'clA', 0.98,  18, 0.74),
    array(334,  96,  'clB', 0.94, -22, 0.78),
    array(278,  40,  'clA', 0.92,  12, 0.84),
    array(295,  94,  'clB', 0.92, -16, 0.80),
    array(234,  66,  'clA', 0.90,  20, 0.84),
    array(176,  40,  'lg',  0.88, -14, 0.90),
    array(368,  208, 'clA', 0.98, -18, 0.74),
    array(292,  218, 'clB', 0.94,  16, 0.78),
    array(216,  230, 'clA', 0.92, -20, 0.82),
    array(146,  262, 'clB', 0.88,  22, 0.86),
    array(94,   288, 'clA', 0.86, -12, 0.90),
    array(42,   314, 'sm',  0.82,  18, 0.94),
    array(262,  156, 'clA', 0.96,  14, 0.80),
    array(188,  152, 'clB', 0.92, -22, 0.84),
    array(118,  148, 'clA', 0.90,  16, 0.88),
    array(50,   144, 'lg',  0.84, -14, 0.94),
    array(172,  112, 'clA', 0.92, -18, 0.86),
    array(116,  78,  'clB', 0.88,  20, 0.90),
    array(66,   46,  'clA', 0.86, -12, 0.93),
    array(30,   24,  'sm',  0.82,  16, 0.96),
);

// Drifting sakura petals across the breeze
$sakura_petals = array(
    array(1320, 175,  32, 0.95, 0.46),
    array(1245, 255, -24, 0.90, 0.50),
    array(1180, 125,  45, 0.88, 0.58),
    array(1110, 480, -35, 0.92, 0.42),
    array(1040, 390,  22, 0.90, 0.48),
    array(965,  140, -40, 0.86, 0.64),
    array(920,  345,  48, 0.92, 0.54),
    array(875,  525, -18, 0.90, 0.52),
    array(795,  465,  36, 0.88, 0.58),
    array(755,  545, -28, 0.86, 0.62),
    array(710,  275,  20, 0.88, 0.64),
    array(645,  465, -42, 0.85, 0.68),
    array(610,  215,  30, 0.86, 0.70),
    array(535,  175, -22, 0.84, 0.74),
    array(495,  525,  40, 0.84, 0.76),
    array(445,  310, -34, 0.85, 0.74),
    array(395,  245,  26, 0.84, 0.78),
    array(345,  185, -18, 0.82, 0.80),
    array(285,  365,  44, 0.82, 0.84),
    array(235,  290, -30, 0.80, 0.86),
    array(195,  195,  18, 0.80, 0.88),
    array(140,  215, -38, 0.78, 0.90),
    array(95,   105,  32, 0.78, 0.92),
    array(55,   225, -24, 0.75, 0.94),
);
?>

<div class="bs-sakura-backdrop" data-sakura-backdrop aria-hidden="true">
    <svg
        class="bs-sakura-svg"
        viewBox="0 0 1440 820"
        preserveAspectRatio="xMaxYMax slice"
        xmlns="http://www.w3.org/2000/svg"
    >
        <defs>
            <!-- Soft sakura petal gradients -->
            <radialGradient id="bs-petal-grad" cx="50%" cy="82%" r="72%">
                <stop offset="0%" stop-color="#d46b88" />
                <stop offset="44%" stop-color="#f2a7bc" />
                <stop offset="100%" stop-color="#fff0f4" />
            </radialGradient>

            <radialGradient id="bs-petal-soft" cx="50%" cy="80%" r="75%">
                <stop offset="0%" stop-color="#e0869f" />
                <stop offset="52%" stop-color="#f8c6d4" />
                <stop offset="100%" stop-color="#fff6f8" />
            </radialGradient>

            <linearGradient id="bs-leaf-grad" x1="0%" y1="100%" x2="100%" y2="0%">
                <stop offset="0%" stop-color="#2c4e3d" />
                <stop offset="58%" stop-color="#4d755e" />
                <stop offset="100%" stop-color="#7aa087" />
            </linearGradient>

            <linearGradient id="bs-bark-grad" x1="100%" y1="100%" x2="0%" y2="0%">
                <stop offset="0%" stop-color="#2d1f1a" />
                <stop offset="52%" stop-color="#49342b" />
                <stop offset="100%" stop-color="#694d40" />
            </linearGradient>

            <!-- Reusable 5-petal large sakura blossom -->
            <g id="bs-blossom-lg">
                <g fill="url(#bs-petal-grad)" stroke="#dc889f" stroke-width="0.6">
                    <path d="M 0,-2 C -9,-10 -10,-25 -2,-28 L 0,-23 L 2,-28 C 10,-25 9,-10 0,-2 Z" />
                    <path d="M 0,-2 C -9,-10 -10,-25 -2,-28 L 0,-23 L 2,-28 C 10,-25 9,-10 0,-2 Z" transform="rotate(72)" />
                    <path d="M 0,-2 C -9,-10 -10,-25 -2,-28 L 0,-23 L 2,-28 C 10,-25 9,-10 0,-2 Z" transform="rotate(144)" />
                    <path d="M 0,-2 C -9,-10 -10,-25 -2,-28 L 0,-23 L 2,-28 C 10,-25 9,-10 0,-2 Z" transform="rotate(216)" />
                    <path d="M 0,-2 C -9,-10 -10,-25 -2,-28 L 0,-23 L 2,-28 C 10,-25 9,-10 0,-2 Z" transform="rotate(288)" />
                </g>
                <circle cx="0" cy="0" r="3.4" fill="#c45674" />
                <g stroke="#d4af6a" stroke-width="0.9" stroke-linecap="round">
                    <line x1="0" y1="0" x2="0" y2="-8" />
                    <line x1="0" y1="0" x2="7.5" y2="-2.5" />
                    <line x1="0" y1="0" x2="4.6" y2="6.4" />
                    <line x1="0" y1="0" x2="-4.6" y2="6.4" />
                    <line x1="0" y1="0" x2="-7.5" y2="-2.5" />
                </g>
                <g fill="#e6c47a">
                    <circle cx="0" cy="-8.5" r="1.2" />
                    <circle cx="8" cy="-2.6" r="1.2" />
                    <circle cx="4.9" cy="6.8" r="1.2" />
                    <circle cx="-4.9" cy="6.8" r="1.2" />
                    <circle cx="-8" cy="-2.6" r="1.2" />
                </g>
            </g>

            <!-- Reusable smaller 5-petal blossom -->
            <g id="bs-blossom-sm">
                <g fill="url(#bs-petal-soft)" stroke="#e298ac" stroke-width="0.5">
                    <path d="M 0,-1.5 C -6.5,-7 -7.5,-18 -1.5,-20 L 0,-16.5 L 1.5,-20 C 7.5,-18 6.5,-7 0,-1.5 Z" />
                    <path d="M 0,-1.5 C -6.5,-7 -7.5,-18 -1.5,-20 L 0,-16.5 L 1.5,-20 C 7.5,-18 6.5,-7 0,-1.5 Z" transform="rotate(72)" />
                    <path d="M 0,-1.5 C -6.5,-7 -7.5,-18 -1.5,-20 L 0,-16.5 L 1.5,-20 C 7.5,-18 6.5,-7 0,-1.5 Z" transform="rotate(144)" />
                    <path d="M 0,-1.5 C -6.5,-7 -7.5,-18 -1.5,-20 L 0,-16.5 L 1.5,-20 C 7.5,-18 6.5,-7 0,-1.5 Z" transform="rotate(216)" />
                    <path d="M 0,-1.5 C -6.5,-7 -7.5,-18 -1.5,-20 L 0,-16.5 L 1.5,-20 C 7.5,-18 6.5,-7 0,-1.5 Z" transform="rotate(288)" />
                </g>
                <circle cx="0" cy="0" r="2.4" fill="#d46c88" />
                <circle cx="0" cy="0" r="1.1" fill="#e6c47a" />
            </g>

            <!-- Reusable cherry bud -->
            <g id="bs-bud">
                <path d="M 0,0 C -5,-6 -5,-16 0,-21 C 5,-16 5,-6 0,0 Z" fill="#e58ca4" stroke="#cf6e89" stroke-width="0.6" />
                <path d="M -3,0 C -2,-4 2,-4 3,0 L 0,3 Z" fill="#466e58" />
            </g>

            <!-- Rich 3-flower + 2-bud bouquet cluster (for lush canopy density) -->
            <g id="bs-cluster-a">
                <use href="#bs-bud" transform="translate(-26, -12) rotate(-48) scale(0.75)" />
                <use href="#bs-bud" transform="translate(24, 10) rotate(52) scale(0.72)" />
                <use href="#bs-blossom-sm" transform="translate(-18, 12) rotate(-22) scale(0.95)" />
                <use href="#bs-blossom-sm" transform="translate(17, -14) rotate(28) scale(0.92)" />
                <use href="#bs-blossom-lg" transform="translate(0, 0) scale(0.98)" />
            </g>

            <!-- Medium 2-flower + 1-bud bouquet cluster -->
            <g id="bs-cluster-b">
                <use href="#bs-bud" transform="translate(18, -12) rotate(36) scale(0.76)" />
                <use href="#bs-blossom-sm" transform="translate(-14, -10) rotate(-18) scale(0.96)" />
                <use href="#bs-blossom-lg" transform="translate(8, 8) rotate(14) scale(0.88)" />
            </g>

            <!-- Reusable botanical cherry leaf -->
            <g id="bs-leaf">
                <path d="M 0,0 C -8,-10 -8,-28 0,-38 C 8,-28 8,-10 0,0 Z" fill="url(#bs-leaf-grad)" />
                <path d="M 0,-2 L 0,-34" stroke="rgba(245, 240, 230, 0.35)" stroke-width="0.9" stroke-linecap="round" />
            </g>

            <!-- Double-leaf sprig -->
            <g id="bs-leaf-pair">
                <use href="#bs-leaf" transform="rotate(-24) scale(0.92)" />
                <use href="#bs-leaf" transform="translate(3, -2) rotate(26) scale(0.78)" />
            </g>

            <!-- Reusable single floating petal -->
            <g id="bs-petal">
                <path d="M 0,0 C -5,-5 -6,-14 -1,-16 L 0,-13 L 1,-16 C 6,-14 5,-5 0,0 Z" fill="url(#bs-petal-soft)" />
            </g>
        </defs>

        <!-- BRANCHES & FINE TWIGS (34 paths drawn sequentially bottom-right -> top-left) -->
        <g class="bs-sakura-branches" fill="none" stroke="url(#bs-bark-grad)" stroke-linecap="round" stroke-linejoin="round">
            <!-- Tapered primary bough segments -->
            <path class="bs-sakura-branch" data-start="0.00" data-end="0.25" stroke-width="26"
                d="M 1460 840 C 1380 760, 1290 695, 1185 630" />
            <path class="bs-sakura-branch" data-start="0.20" data-end="0.50" stroke-width="17"
                d="M 1185 630 C 1075 562, 955 510, 820 445" />
            <path class="bs-sakura-branch" data-start="0.45" data-end="0.74" stroke-width="11"
                d="M 820 445 C 695 385, 585 335, 470 265" />
            <path class="bs-sakura-branch" data-start="0.68" data-end="0.94" stroke-width="5.5"
                d="M 470 265 C 355 205, 245 155, 115 80" />

            <!-- Far-right rising limb & twigs -->
            <path class="bs-sakura-branch" data-start="0.08" data-end="0.40" stroke-width="11"
                d="M 1340 730 C 1365 615, 1395 495, 1425 360" />
            <path class="bs-sakura-branch" data-start="0.24" data-end="0.46" stroke-width="4.5"
                d="M 1382 545 C 1340 500, 1310 470, 1275 435" />
            <path class="bs-sakura-branch" data-start="0.32" data-end="0.56" stroke-width="3.8"
                d="M 1405 440 C 1370 365, 1345 305, 1315 240" />

            <!-- Lower-right sweeping limb & twigs -->
            <path class="bs-sakura-branch" data-start="0.14" data-end="0.48" stroke-width="10.5"
                d="M 1255 675 C 1275 565, 1300 450, 1345 315" />
            <path class="bs-sakura-branch" data-start="0.28" data-end="0.52" stroke-width="4.8"
                d="M 1280 540 C 1235 490, 1195 460, 1145 425" />
            <path class="bs-sakura-branch" data-start="0.36" data-end="0.60" stroke-width="3.8"
                d="M 1308 425 C 1265 375, 1230 340, 1190 295" />
            <path class="bs-sakura-branch" data-start="0.42" data-end="0.68" stroke-width="3.6"
                d="M 1325 375 C 1365 290, 1390 210, 1405 130" />

            <!-- Mid-right tall arching limb & twigs -->
            <path class="bs-sakura-branch" data-start="0.24" data-end="0.60" stroke-width="9.5"
                d="M 1140 602 C 1105 490, 1075 355, 1020 195" />
            <path class="bs-sakura-branch" data-start="0.38" data-end="0.62" stroke-width="4.5"
                d="M 1105 465 C 1155 410, 1195 375, 1245 325" />
            <path class="bs-sakura-branch" data-start="0.46" data-end="0.70" stroke-width="3.6"
                d="M 1082 370 C 1135 300, 1175 245, 1220 175" />
            <path class="bs-sakura-branch" data-start="0.48" data-end="0.72" stroke-width="4.2"
                d="M 1068 325 C 1010 275, 960 240, 895 195" />
            <path class="bs-sakura-branch" data-start="0.54" data-end="0.76" stroke-width="3.0"
                d="M 1042 250 C 1075 180, 1100 130, 1130 75" />
            <path class="bs-sakura-branch" data-start="0.58" data-end="0.78" stroke-width="3.0"
                d="M 1020 195 C 1000 135, 985 95, 965 45" />

            <!-- Lower-middle sweeping limb & twigs -->
            <path class="bs-sakura-branch" data-start="0.30" data-end="0.66" stroke-width="8.2"
                d="M 1045 552 C 925 575, 795 610, 625 635" />
            <path class="bs-sakura-branch" data-start="0.42" data-end="0.66" stroke-width="4.0"
                d="M 945 572 C 910 620, 875 660, 825 705" />
            <path class="bs-sakura-branch" data-start="0.48" data-end="0.72" stroke-width="3.6"
                d="M 865 588 C 815 635, 765 675, 705 710" />
            <path class="bs-sakura-branch" data-start="0.56" data-end="0.78" stroke-width="3.4"
                d="M 760 612 C 675 605, 600 585, 515 555" />
            <path class="bs-sakura-branch" data-start="0.60" data-end="0.82" stroke-width="2.8"
                d="M 690 626 C 625 655, 565 675, 495 685" />

            <!-- Center-upper arching limb & twigs -->
            <path class="bs-sakura-branch" data-start="0.46" data-end="0.76" stroke-width="7.6"
                d="M 820 445 C 790 345, 750 235, 670 105" />
            <path class="bs-sakura-branch" data-start="0.54" data-end="0.76" stroke-width="3.5"
                d="M 798 375 C 735 335, 685 305, 625 275" />
            <path class="bs-sakura-branch" data-start="0.56" data-end="0.78" stroke-width="4.0"
                d="M 786 335 C 835 285, 875 250, 925 215" />
            <path class="bs-sakura-branch" data-start="0.62" data-end="0.82" stroke-width="3.2"
                d="M 762 260 C 810 200, 845 155, 880 100" />
            <path class="bs-sakura-branch" data-start="0.64" data-end="0.86" stroke-width="3.6"
                d="M 738 215 C 675 170, 620 140, 550 100" />
            <path class="bs-sakura-branch" data-start="0.70" data-end="0.88" stroke-width="2.8"
                d="M 702 155 C 660 95, 630 60, 595 25" />

            <!-- Mid-left trailing limb & twigs -->
            <path class="bs-sakura-branch" data-start="0.56" data-end="0.84" stroke-width="6.2"
                d="M 635 358 C 520 380, 410 415, 270 430" />
            <path class="bs-sakura-branch" data-start="0.66" data-end="0.86" stroke-width="3.4"
                d="M 525 380 C 470 430, 420 465, 360 495" />
            <path class="bs-sakura-branch" data-start="0.70" data-end="0.88" stroke-width="3.2"
                d="M 455 394 C 400 370, 350 345, 295 315" />
            <path class="bs-sakura-branch" data-start="0.76" data-end="0.92" stroke-width="2.6"
                d="M 365 415 C 295 445, 235 460, 170 465" />

            <!-- Upper-left reaching crown & top-left tips -->
            <path class="bs-sakura-branch" data-start="0.68" data-end="0.90" stroke-width="4.8"
                d="M 470 265 C 415 180, 355 110, 275 35" />
            <path class="bs-sakura-branch" data-start="0.74" data-end="0.92" stroke-width="3.0"
                d="M 412 195 C 455 135, 485 90, 520 40" />
            <path class="bs-sakura-branch" data-start="0.78" data-end="0.95" stroke-width="2.8"
                d="M 360 130 C 295 95, 240 70, 175 40" />
            <path class="bs-sakura-branch" data-start="0.76" data-end="0.94" stroke-width="3.6"
                d="M 355 205 C 270 215, 195 230, 110 250" />
            <path class="bs-sakura-branch" data-start="0.82" data-end="0.97" stroke-width="2.8"
                d="M 250 155 C 175 150, 115 148, 45 145" />
            <path class="bs-sakura-branch" data-start="0.84" data-end="0.98" stroke-width="2.4"
                d="M 215 225 C 150 265, 100 295, 40 315" />
            <path class="bs-sakura-branch" data-start="0.86" data-end="0.99" stroke-width="2.2"
                d="M 160 105 C 110 75, 75 50, 30 22" />
        </g>

        <!-- BOTANICAL LEAVES & SPRIGS -->
        <g class="bs-sakura-leaves">
            <?php foreach ($sakura_leaves as $leaf) :
                $leaf_symbol = $leaf[2] === 'pair' ? '#bs-leaf-pair' : '#bs-leaf';
                ?>
                <g transform="translate(<?php echo esc_attr((string) $leaf[0]); ?>, <?php echo esc_attr((string) $leaf[1]); ?>)">
                    <g
                        class="bs-sakura-leaf"
                        data-at="<?php echo esc_attr((string) $leaf[5]); ?>"
                        data-rot="<?php echo esc_attr((string) $leaf[3]); ?>"
                        data-scale="<?php echo esc_attr((string) $leaf[4]); ?>"
                    >
                        <use href="<?php echo esc_attr($leaf_symbol); ?>" />
                    </g>
                </g>
            <?php endforeach; ?>
        </g>

        <!-- DENSE CHERRY BLOSSOM BOUQUETS, FLOWERS & BUDS -->
        <g class="bs-sakura-blooms">
            <?php foreach ($sakura_blooms as $bloom) :
                switch ($bloom[2]) {
                    case 'clA':
                        $symbol = '#bs-cluster-a';
                        break;
                    case 'clB':
                        $symbol = '#bs-cluster-b';
                        break;
                    case 'sm':
                        $symbol = '#bs-blossom-sm';
                        break;
                    case 'bud':
                        $symbol = '#bs-bud';
                        break;
                    default:
                        $symbol = '#bs-blossom-lg';
                        break;
                }
                ?>
                <g transform="translate(<?php echo esc_attr((string) $bloom[0]); ?>, <?php echo esc_attr((string) $bloom[1]); ?>)">
                    <g
                        class="bs-sakura-bloom"
                        data-at="<?php echo esc_attr((string) $bloom[5]); ?>"
                        data-rot="<?php echo esc_attr((string) $bloom[4]); ?>"
                        data-scale="<?php echo esc_attr((string) $bloom[3]); ?>"
                    >
                        <use href="<?php echo esc_attr($symbol); ?>" />
                    </g>
                </g>
            <?php endforeach; ?>
        </g>

        <!-- FLOATING SAKURA PETALS -->
        <g class="bs-sakura-petals">
            <?php foreach ($sakura_petals as $petal) : ?>
                <g transform="translate(<?php echo esc_attr((string) $petal[0]); ?>, <?php echo esc_attr((string) $petal[1]); ?>)">
                    <g
                        class="bs-sakura-petal"
                        data-at="<?php echo esc_attr((string) $petal[4]); ?>"
                        data-rot="<?php echo esc_attr((string) $petal[2]); ?>"
                        data-scale="<?php echo esc_attr((string) $petal[3]); ?>"
                    >
                        <use href="#bs-petal" />
                    </g>
                </g>
            <?php endforeach; ?>
        </g>
    </svg>
</div>