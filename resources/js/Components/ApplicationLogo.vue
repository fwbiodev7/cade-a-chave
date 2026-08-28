<template>
    <svg viewBox="0 0 512 512" fill="none" xmlns="http://www.w3.org/2000/svg" class="w-full h-full">
        <defs>
            <linearGradient id="cadeAChaveTeal" x1="0%" y1="0%" x2="100%" y2="100%">
                <stop offset="0%" stop-color="#0ca596" />
                <stop offset="50%" stop-color="#088d80" />
                <stop offset="100%" stop-color="#046e63" />
            </linearGradient>
            <filter id="keyShadow" x="-10%" y="-10%" width="120%" height="120%">
                <feDropShadow dx="0" dy="4" stdDeviation="6" flood-color="#023b35" flood-opacity="0.35" />
            </filter>
        </defs>

        <!-- Main Teal Circle Background -->
        <circle cx="256" cy="256" r="236" fill="url(#cadeAChaveTeal)" />

        <!-- Key Group Rotated -40 deg -->
        <g transform="rotate(-40 256 256)" filter="url(#keyShadow)">
            <!-- Bow / Ornate Handle -->
            <!-- Outer main loop -->
            <path
                d="M 256 80
                   C 230 80, 210 98, 204 122
                   C 180 120, 160 140, 160 166
                   C 160 190, 178 208, 202 212
                   C 214 228, 234 238, 256 238
                   C 278 238, 298 228, 310 212
                   C 334 208, 352 190, 352 166
                   C 352 140, 332 120, 308 122
                   C 302 98, 282 80, 256 80 Z"
                fill="#FFFFFF"
            />

            <!-- Inner Cutouts for Ornate Trefoil -->
            <!-- Top cutout -->
            <circle cx="256" cy="118" r="19" fill="#088d80" />
            <!-- Left cutout -->
            <circle cx="198" cy="166" r="19" fill="#088d80" />
            <!-- Right cutout -->
            <circle cx="314" cy="166" r="19" fill="#088d80" />
            <!-- Center circular opening -->
            <circle cx="256" cy="166" r="28" fill="#088d80" />

            <!-- Decorative Collar / Rings -->
            <rect x="238" y="238" width="36" height="12" rx="6" fill="#FFFFFF" />
            <rect x="232" y="250" width="48" height="16" rx="8" fill="#FFFFFF" />
            <rect x="240" y="266" width="32" height="10" rx="5" fill="#FFFFFF" />

            <!-- Shaft / Shank -->
            <rect x="243" y="274" width="26" height="154" rx="12" fill="#FFFFFF" />

            <!-- Bottom tip / knob -->
            <circle cx="256" cy="428" r="13" fill="#FFFFFF" />

            <!-- Bit / Teeth (Flag) on the right side -->
            <path
                d="M 269 346
                   H 324
                   C 330 346, 334 350, 334 356
                   V 414
                   C 334 420, 330 424, 324 424
                   H 269
                   V 402
                   H 308
                   V 386
                   H 282
                   V 374
                   H 308
                   V 346 Z"
                fill="#FFFFFF"
            />
        </g>
    </svg>
</template>
