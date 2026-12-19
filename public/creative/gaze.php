<?php if(!defined('STATE'))exit; ?>
<!-- Eye geometry is local to the bundled 1254px portrait. Keep the render intact
     under this layer for reduced motion, failures and the initial paint. -->
<svg class="gaze" viewBox="0 0 1254 1254" aria-hidden="true">
    <defs>
        <clipPath id="lids">
            <path d="M150 172 C210 144 405 145 458 207 Q472 266 409 274 Q321 290 216 269 Q141 253 150 172 Z
                     M681 222 C708 175 909 178 982 214 Q982 295 893 299 Q765 304 705 282 Q672 268 681 222Z"/>
        </clipPath>
        <radialGradient id="white">
            <stop stop-color="#fff8f5"/><stop offset=".72" stop-color="#ffe5da"/><stop offset="1" stop-color="#eac5b3"/>
        </radialGradient>
        <radialGradient id="brown" cy=".68" r=".55">
            <stop stop-color="#834221"/><stop offset=".64" stop-color="#401c0d"/><stop offset="1" stop-color="#160906"/>
        </radialGradient>
        <linearGradient id="shade" x2="0" y2="1">
            <stop stop-color="#32130a" stop-opacity=".58"/><stop offset=".32" stop-color="#32130a" stop-opacity="0"/>
        </linearGradient>
        <g id="iris">
            <circle r="76" fill="url(#brown)" stroke="#150908" stroke-width="5"/>
            <circle r="35" fill="#0c0504"/>
            <ellipse cx="24" cy="-16" rx="14" ry="11" fill="white"/>
        </g>
    </defs>
    <g transform="translate(450 360) scale(.333333)">
        <g clip-path="url(#lids)">
            <ellipse cx="305" cy="216" rx="162" ry="107" fill="url(#white)"/>
            <ellipse cx="831" cy="240" rx="160" ry="109" fill="url(#white)"/>
            <g class="irises">
                <use href="#iris" x="333" y="192"/>
                <use href="#iris" x="798" y="213"/>
            </g>
            <path d="M143 135H466V315H143Z" fill="url(#shade)"/>
            <path d="M676 170H990V350H676Z" fill="url(#shade)"/>
        </g>
    </g>
</svg>
