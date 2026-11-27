@props([
    'variant' => 'solid',
])

@php
    $isPhotoVariant = $variant === 'photo';
    $minorStrokeClass = $isPhotoVariant ? 'stroke-surface/6' : 'stroke-surface/10';
    $majorStrokeClass = $isPhotoVariant ? 'stroke-surface/8' : 'stroke-surface/14';
@endphp

<svg
    {{ $attributes->merge([
        'class' => 'pointer-events-none absolute inset-0 z-0 h-full w-full fill-none',
    ]) }}
    viewBox="0 0 1440 760"
    preserveAspectRatio="xMidYMid slice"
    aria-hidden="true"
    focusable="false"
>
    <defs>
        <linearGradient id="hero-contour-sweep" x1="0%" y1="50%" x2="100%" y2="22%">
            <stop offset="0%" stop-color="white" stop-opacity="0.45" />
            <stop offset="52%" stop-color="white" stop-opacity="0.72" />
            <stop offset="85%" stop-color="white" stop-opacity="1" />
        </linearGradient>
        <radialGradient id="hero-contour-text-fade" cx="50%" cy="56%" r="44%">
            <stop offset="0%" stop-color="black" stop-opacity="0.78" />
            <stop offset="55%" stop-color="black" stop-opacity="0.48" />
            <stop offset="100%" stop-color="black" stop-opacity="0" />
        </radialGradient>
        <mask id="hero-contour-mask">
            <rect width="1440" height="760" fill="url(#hero-contour-sweep)" />
            <rect width="1440" height="760" fill="url(#hero-contour-text-fade)" />
        </mask>
    </defs>

    <g mask="url(#hero-contour-mask)" stroke-linecap="round" stroke-linejoin="round">
        <path
            class="{{ $minorStrokeClass }}"
            stroke-width="1"
            vector-effect="non-scaling-stroke"
            d="M -40 96 C 280 86, 540 168, 820 202 C 960 220, 1030 330, 1185 358 C 1315 382, 1400 330, 1480 278"
        />
        <path
            class="{{ $minorStrokeClass }} hidden sm:block"
            stroke-width="1"
            vector-effect="non-scaling-stroke"
            d="M -40 172 C 280 164, 550 248, 825 280 C 965 296, 1040 392, 1195 418 C 1325 438, 1405 388, 1480 338"
        />
        <path
            class="{{ $minorStrokeClass }}"
            stroke-width="1"
            vector-effect="non-scaling-stroke"
            d="M -40 258 C 290 250, 565 334, 840 364 C 980 380, 1055 456, 1205 478 C 1335 496, 1410 448, 1480 402"
        />
        <path
            class="{{ $majorStrokeClass }}"
            stroke-width="1.75"
            vector-effect="non-scaling-stroke"
            d="M -40 352 C 300 344, 585 422, 860 448 C 1000 462, 1080 520, 1225 538 C 1350 554, 1415 512, 1480 472"
        />
        <path
            class="{{ $minorStrokeClass }} hidden sm:block"
            stroke-width="1"
            vector-effect="non-scaling-stroke"
            d="M -40 448 C 310 440, 610 508, 885 528 C 1025 538, 1110 582, 1250 596 C 1365 608, 1425 572, 1480 540"
        />
        <path
            class="{{ $minorStrokeClass }}"
            stroke-width="1"
            vector-effect="non-scaling-stroke"
            d="M -40 546 C 320 538, 635 596, 915 612 C 1055 620, 1145 648, 1280 658 C 1380 666, 1435 636, 1480 612"
        />
        <path
            class="{{ $minorStrokeClass }} hidden sm:block"
            stroke-width="1"
            vector-effect="non-scaling-stroke"
            d="M -40 638 C 340 632, 665 678, 955 686 C 1100 690, 1195 704, 1320 708 C 1410 710, 1445 688, 1480 670"
        />
        <path
            class="{{ $majorStrokeClass }}"
            stroke-width="1.75"
            vector-effect="non-scaling-stroke"
            d="M -40 720 C 360 714, 700 746, 995 746 C 1155 746, 1275 750, 1480 728"
        />
        <path
            class="{{ $minorStrokeClass }}"
            stroke-width="1"
            vector-effect="non-scaling-stroke"
            d="M 580 -20 C 690 54, 815 122, 950 184 C 1068 238, 1126 304, 1246 314 C 1356 324, 1422 276, 1480 218"
        />
        <path
            class="{{ $minorStrokeClass }}"
            stroke-width="1"
            vector-effect="non-scaling-stroke"
            d="M 780 -20 C 845 58, 912 128, 992 186 C 1072 246, 1145 278, 1244 278 C 1344 278, 1418 228, 1480 162"
        />
        <path
            class="{{ $minorStrokeClass }} hidden sm:block"
            stroke-width="1"
            vector-effect="non-scaling-stroke"
            d="M 1044 156 C 1058 96, 1148 72, 1244 82 C 1346 92, 1404 142, 1390 194 C 1376 238, 1296 254, 1198 240 C 1106 226, 1032 208, 1044 156 Z"
        />
        <path
            class="{{ $majorStrokeClass }} hidden sm:block"
            stroke-width="1.75"
            vector-effect="non-scaling-stroke"
            d="M 1094 158 C 1106 114, 1174 98, 1246 106 C 1318 114, 1358 150, 1346 186 C 1334 218, 1274 228, 1204 216 C 1138 206, 1084 192, 1094 158 Z"
        />
        <path
            class="{{ $minorStrokeClass }} hidden sm:block"
            stroke-width="1"
            vector-effect="non-scaling-stroke"
            d="M 1144 162 C 1152 134, 1198 124, 1244 130 C 1288 136, 1314 158, 1304 180 C 1294 198, 1252 206, 1206 196 C 1164 188, 1138 182, 1144 162 Z"
        />
        <path
            class="{{ $minorStrokeClass }} hidden sm:block"
            stroke-width="1"
            vector-effect="non-scaling-stroke"
            d="M 1190 164 C 1195 150, 1220 146, 1240 150 C 1258 154, 1266 164, 1260 174 C 1254 182, 1228 184, 1208 178 C 1194 174, 1187 172, 1190 164 Z"
        />
    </g>
</svg>
