<script setup>
defineProps({ kind: { type: String, required: true } });
</script>

<template>
    <svg :class="['service-art', 'service-art--' + kind]" viewBox="0 0 480 360" xmlns="http://www.w3.org/2000/svg" aria-hidden="true" focusable="false">
        <rect x="30" y="30" width="420" height="300" rx="24" fill="currentColor" opacity=".025"/>
        <g fill="none" stroke="currentColor" opacity=".13" stroke-width="1">
            <path d="M30 90H450M30 150H450M30 210H450M30 270H450M90 30V330M150 30V330M210 30V330M270 30V330M330 30V330M390 30V330"/>
            <circle cx="240" cy="180" r="140" stroke-dasharray="4 12"/>
        </g>
        <g fill="none" stroke="currentColor" stroke-width="2.6" stroke-linecap="round" stroke-linejoin="round">
            <template v-if="kind === 'support'">
                <path d="M110 238V266H368V238M240 222V266M110 266V292M240 266V292M368 266V292" opacity=".65"/>
                <rect x="64" y="78" width="222" height="154" rx="11" class="panel"/>
                <rect x="76" y="90" width="198" height="120" rx="5" class="inner"/>
                <path d="M100 176H124L142 143L162 185L185 156H250" stroke-width="3.4"/>
                <path d="M152 232V249H198V232M136 249H214"/>
                <circle cx="175" cy="221" r="3" fill="currentColor" stroke="none"/>
                <rect x="314" y="82" width="108" height="150" rx="10" class="panel"/>
                <path d="M314 132H422M314 182H422"/>
                <g fill="currentColor"><circle cx="335" cy="108" r="4"/><circle cx="335" cy="157" r="4"/><circle cx="335" cy="206" r="4"/></g>
                <path d="M352 108H400M352 157H400M352 206H400" opacity=".55"/>
                <g class="panel"><rect x="89" y="285" width="42" height="23" rx="6"/><rect x="219" y="285" width="42" height="23" rx="6"/><rect x="347" y="285" width="42" height="23" rx="6"/></g>
                <path d="M100 296H120M230 296H250M358 296H378"/>
            </template>
            <template v-else-if="kind === 'web'">
                <rect x="54" y="66" width="330" height="222" rx="12" class="panel"/>
                <path d="M54 104H384"/>
                <g fill="currentColor" stroke="none"><circle cx="76" cy="85" r="3.5"/><circle cx="89" cy="85" r="3.5"/><circle cx="102" cy="85" r="3.5"/></g>
                <rect x="124" y="78" width="225" height="14" rx="7" class="inner"/>
                <rect x="78" y="126" width="282" height="57" rx="6" class="inner"/>
                <path d="M93 145H191M93 158H151M258 169L284 139L306 158L324 145L346 169" opacity=".8"/>
                <g class="inner"><rect x="78" y="199" width="76" height="64" rx="6"/><rect x="168" y="199" width="76" height="64" rx="6"/><rect x="258" y="199" width="76" height="64" rx="6"/></g>
                <path d="M96 247H135M186 247H225M276 247H315" opacity=".7"/>
                <path d="M105 236L116 218L128 236M194 236L206 218L218 236M284 236L296 218L308 236"/>
                <rect x="338" y="141" width="83" height="160" rx="12" class="panel"/>
                <path d="M366 152H393M369 290H391"/>
                <path d="M359 199H367L374 223H396L403 204H370" stroke-width="3"/>
                <circle cx="377" cy="233" r="3" fill="currentColor"/><circle cx="394" cy="233" r="3" fill="currentColor"/>
                <rect x="353" y="248" width="53" height="20" rx="6" class="inner"/>
            </template>
            <template v-else>
                <g opacity=".8" stroke-dasharray="6 5"><path d="M112 111H168V180H196M112 249H168V180M284 180H312V111H368M312 180V249H368"/></g>
                <g class="panel"><rect x="43" y="73" width="81" height="76" rx="12"/><rect x="43" y="211" width="81" height="76" rx="12"/><rect x="356" y="73" width="81" height="76" rx="12"/><rect x="356" y="211" width="81" height="76" rx="12"/></g>
                <rect x="186" y="127" width="108" height="106" rx="20" class="panel"/>
                <circle cx="240" cy="180" r="30" class="inner"/>
                <path d="M240 159L225 184H239L238 202L255 176H241Z" fill="currentColor" stroke="none"/>
                <path d="M72 96H96V126H72ZM78 104H90M78 111H90M78 118H86"/>
                <path d="M66 234H101V263H66Z M66 236L83.5 250L101 236"/>
                <path d="M377 101L387 119L415 93" stroke-width="4"/>
                <path d="M375 262V241M389 262V230M403 262V248M417 262V220" stroke-width="5"/>
                <g fill="currentColor" stroke="none"><circle cx="168" cy="180" r="5"/><circle cx="312" cy="180" r="5"/></g>
            </template>
        </g>
    </svg>
</template>

<style scoped>
.service-art { display: block; width: 100%; height: 100%; aspect-ratio: 4 / 3; color: var(--jmsync-accent, #4dd8e3); }
.service-art--support { color: #d6b454; }
.service-art--automation { color: #72a3ff; }
.panel { fill: #151a22; }
.inner { fill: currentColor; fill-opacity: .065; }
</style>