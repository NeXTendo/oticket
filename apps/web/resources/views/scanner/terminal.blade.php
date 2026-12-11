<!DOCTYPE html>
<html lang="{{ str_replace('_', '-', app()->getLocale()) }}" class="h-full bg-[#121211]">
<head>
    <meta charset="utf-8">
    <meta name="viewport" content="width=device-width, initial-scale=1, maximum-scale=1, user-scalable=0">
    <meta name="csrf-token" content="{{ csrf_token() }}">
    <title>Gate Terminal — {{ $event->name }}</title>
    <link rel="preconnect" href="https://api.fontshare.com" crossorigin>
    <link href="https://api.fontshare.com/v2/css?f[]=outfit@300,400,500&display=swap" rel="stylesheet">
    <link rel="preconnect" href="https://fonts.googleapis.com">
    <link rel="preconnect" href="https://fonts.gstatic.com" crossorigin>
    <link href="https://fonts.googleapis.com/css2?family=Manrope:wght@400;600;700;800;900&family=JetBrains+Mono:wght@500;700;800&display=swap" rel="stylesheet">
    @vite(['resources/css/app.css', 'resources/js/app.js'])
    @livewireStyles
    <script src="https://unpkg.com/html5-qrcode@2.3.8/html5-qrcode.min.js"></script>
    <script src="https://cdn.jsdelivr.net/npm/jsqr@1.4.0/dist/jsQR.min.js"></script>
    <style>
        [x-cloak] { display: none !important; }
        #qr-video-region {
            width: 100% !important;
            background: #000;
        }
        #qr-video-region video {
            width: 100% !important;
            height: 100% !important;
            object-fit: cover !important;
            border-radius: 1rem !important;
            -webkit-transform: translateZ(0);
        }
        @keyframes scanLaser {
            0% { top: 8%; opacity: 0.6; }
            50% { top: 88%; opacity: 1; }
            100% { top: 8%; opacity: 0.6; }
        }
        .laser-line {
            animation: scanLaser 1.8s ease-in-out infinite;
        }
        @keyframes pulseSuccess {
            0% { box-shadow: 0 0 0 0 rgba(63, 107, 74, 0.7); }
            70% { box-shadow: 0 0 0 20px rgba(63, 107, 74, 0); }
            100% { box-shadow: 0 0 0 0 rgba(63, 107, 74, 0); }
        }
        .hud-pulse-success {
            animation: pulseSuccess 0.8s ease-out;
        }
        @keyframes pulseFail {
            0% { box-shadow: 0 0 0 0 rgba(166, 74, 67, 0.7); }
            70% { box-shadow: 0 0 0 20px rgba(166, 74, 67, 0); }
            100% { box-shadow: 0 0 0 0 rgba(166, 74, 67, 0); }
        }
        .hud-pulse-fail {
            animation: pulseFail 0.8s ease-out;
        }
    </style>
</head>
<body class="h-full flex flex-col text-[#FAF9F5] font-sans antialiased bg-[#121211] select-none"
      x-data="scannerApp()"
      x-init="init()"
      @click="unlockAudioContext()">

    {{-- ── TOP BAR: Event & Staff Identity ───────────────────────────────── --}}
    <header class="shrink-0 bg-[#1A1A18] border-b border-white/10 px-4 py-3">
        <div class="max-w-md mx-auto flex items-center justify-between gap-3">
            <div class="min-w-0">
                <div class="flex items-center gap-2">
                    <span class="text-[10px] font-extrabold uppercase tracking-widest text-[#E5A93C] truncate">
                        {{ $event->name }}
                    </span>
                    <span class="w-1.5 h-1.5 rounded-full shrink-0"
                          :class="isOnline ? 'bg-[#3F6B4A]' : 'bg-[#A64A43] animate-ping'"></span>
                </div>
                <div class="text-sm font-extrabold text-white flex items-center gap-1.5 truncate">
                    <span>{{ $staff->zone }}</span>
                    <span class="text-white/30 text-xs">•</span>
                    <span class="text-xs text-white/70 font-semibold">{{ $staff->name }}</span>
                </div>
            </div>

            <div class="flex items-center gap-2 shrink-0">
                <span class="px-2 py-0.5 rounded text-[10px] font-bold uppercase tracking-wider bg-white/10 text-white/70 border border-white/10">
                    {{ ucfirst(str_replace('_', ' ', $staff->role)) }}
                </span>
                <form method="POST" action="{{ route('scanner.logout') }}">
                    @csrf
                    <button type="submit"
                            title="Sign out of scanner"
                            class="p-1.5 rounded-lg text-white/40 hover:text-white hover:bg-white/10 transition-colors">
                        <svg class="w-4 h-4" fill="none" stroke="currentColor" stroke-width="2" viewBox="0 0 24 24">
                            <path stroke-linecap="round" stroke-linejoin="round" d="M15.75 9V5.25A2.25 2.25 0 0013.5 3h-6a2.25 2.25 0 00-2.25 2.25v13.5A2.25 2.25 0 007.5 21h6a2.25 2.25 0 002.25-2.25V15m3 0 3-3m0 0-3-3m3 3H9"/>
                        </svg>
                    </button>
                </form>
            </div>
        </div>
    </header>

    {{-- ── MAIN BODY ─────────────────────────────────────────────────────── --}}
    <main class="flex-1 overflow-y-auto max-w-md w-full mx-auto p-4 flex flex-col justify-between space-y-4">

        <div class="space-y-4">

            {{-- 1. Scan Progress Gauge with Live Gate Sync --}}
            <div class="bg-[#1A1A18] border border-white/10 rounded-2xl p-4 shadow-sm">
                <div class="flex items-center justify-between text-xs font-bold mb-2">
                    <div class="flex items-center gap-1.5">
                        <span class="text-white/60 uppercase tracking-wider text-[10px]">Total Event Attendance</span>
                        <span class="w-1.5 h-1.5 rounded-full bg-[#3F6B4A]" title="Live Sync Active"></span>
                    </div>
                    <span class="font-mono text-white">
                        <span x-text="checkedInCount"></span> / <span x-text="totalTickets"></span>
                        (<span x-text="percentage"></span>%)
                    </span>
                </div>
                <div class="w-full bg-white/10 rounded-full h-2 overflow-hidden">
                    <div class="bg-[#3F6B4A] h-2 rounded-full transition-all duration-300"
                         :style="`width: ${percentage}%`"></div>
                </div>
                <div class="flex items-center justify-between text-[11px] text-white/40 mt-2 font-medium">
                    <span>Device: {{ $device->device_name }}</span>
                    <span>My Scans: <strong class="text-white font-mono" x-text="myScans"></strong></span>
                </div>
            </div>

            {{-- 2. HIGH-SPEED CONTINUOUS CAMERA QR SCANNER --}}
            <div class="bg-[#1A1A18] border border-white/10 rounded-2xl overflow-hidden shadow-xl relative">
                
                {{-- Header & Camera Toggles --}}
                <div class="px-4 py-3 bg-[#1F1F1D] border-b border-white/10 flex items-center justify-between">
                    <div class="flex items-center gap-2">
                        <span class="w-2 h-2 rounded-full"
                              :class="cameraActive ? 'bg-[#3F6B4A] animate-ping' : 'bg-white/30'"></span>
                        <span class="text-xs font-extrabold uppercase tracking-wider text-white">
                            Continuous Camera Scanner
                        </span>
                    </div>

                    <div class="flex items-center gap-2">
                        {{-- Switch Camera (Front/Back) --}}
                        <template x-if="cameraActive">
                            <button type="button"
                                    @click="switchCamera()"
                                    title="Switch Camera (Front/Back)"
                                    class="p-1.5 rounded-lg bg-white/10 text-white/80 hover:text-white hover:bg-white/20 text-xs">
                                <svg class="w-3.5 h-3.5" fill="none" stroke="currentColor" stroke-width="2" viewBox="0 0 24 24">
                                    <path stroke-linecap="round" stroke-linejoin="round" d="M16.023 9.348h4.992v-.001M2.985 19.644v-4.992m0 0h4.992m-4.993 0 3.181 3.183a8.25 8.25 0 0 0 13.803-3.7M4.031 9.865a8.25 8.25 0 0 1 13.803-3.7l3.181 3.182m0-4.991v4.99"/>
                                </svg>
                            </button>
                        </template>

                        {{-- Instant Snap Button (100% reliable on iOS Safari even over plain HTTP) --}}
                        <input type="file"
                               x-ref="photoInput"
                               @change="onPhotoCaptured($event)"
                               accept="image/*"
                               class="hidden">

                        <button type="button"
                                @click="$refs.photoInput.click()"
                                title="Instant Camera Snap (works on all iOS & Android browsers)"
                                class="p-1.5 rounded-lg bg-white/10 text-white/80 hover:text-white hover:bg-white/20 text-xs flex items-center gap-1 font-bold">
                            <svg class="w-3.5 h-3.5 text-[#E5A93C]" fill="none" stroke="currentColor" stroke-width="2" viewBox="0 0 24 24"><path stroke-linecap="round" stroke-linejoin="round" d="M6.827 6.175A2.31 2.31 0 0 1 5.186 7.23c-.38.054-.757.112-1.134.175C2.999 7.58 2.25 8.507 2.25 9.574V18a2.25 2.25 0 0 0 2.25 2.25h15A2.25 2.25 0 0 0 21.75 18V9.574c0-1.067-.75-1.994-1.802-2.169a47.865 47.865 0 0 0-1.134-.175 2.31 2.31 0 0 1-1.64-1.055l-.822-1.316a2.192 2.192 0 0 0-1.736-1.039 48.774 48.774 0 0 0-5.232 0 2.192 2.192 0 0 0-1.736 1.039l-.821 1.316Z"/><path stroke-linecap="round" stroke-linejoin="round" d="M16.5 12.75a4.5 4.5 0 1 1-9 0 4.5 4.5 0 0 1 9 0ZM18.75 10.5h.008v.008h-.008V10.5Z"/></svg>
                            <span class="hidden sm:inline">Snap</span>
                        </button>

                        {{-- Toggle Button --}}
                        <button type="button"
                                @click="toggleCamera()"
                                :class="cameraActive ? 'bg-red-500/20 text-red-300 border-red-500/30' : 'bg-[#E5A93C] text-black border-transparent font-black'"
                                class="px-3 py-1 rounded-lg text-xs font-bold border transition-colors flex items-center gap-1.5 shadow-xs cursor-pointer">
                            <template x-if="!cameraActive">
                                <span class="flex items-center gap-1.5">
                                    <svg class="w-3.5 h-3.5" fill="none" stroke="currentColor" stroke-width="2.5" viewBox="0 0 24 24">
                                        <path stroke-linecap="round" stroke-linejoin="round" d="M6.827 6.175A2.31 2.31 0 0 1 5.186 7.23c-.38.054-.757.112-1.134.175C2.999 7.58 2.25 8.507 2.25 9.574V18a2.25 2.25 0 0 0 2.25 2.25h15A2.25 2.25 0 0 0 21.75 18V9.574c0-1.067-.75-1.994-1.802-2.169a47.865 47.865 0 0 0-1.134-.175 2.31 2.31 0 0 1-1.64-1.055l-.822-1.316a2.192 2.192 0 0 0-1.736-1.039 48.774 48.774 0 0 0-5.232 0 2.192 2.192 0 0 0-1.736 1.039l-.821 1.316Z"/>
                                        <path stroke-linecap="round" stroke-linejoin="round" d="M16.5 12.75a4.5 4.5 0 1 1-9 0 4.5 4.5 0 0 1 9 0ZM18.75 10.5h.008v.008h-.008V10.5Z"/>
                                    </svg>
                                    <span>Live Video Scanner</span>
                                </span>
                            </template>
                            <template x-if="cameraActive">
                                <span>Stop Camera</span>
                            </template>
                        </button>
                    </div>
                </div>

                {{-- Live Viewfinder Box --}}
                <div class="relative bg-black min-h-[260px] flex items-center justify-center overflow-hidden">
                    
                    {{-- HTML5 QR Code Video Target Region --}}
                    <div id="qr-video-region" class="w-full aspect-square max-h-[320px] overflow-hidden"></div>

                    {{-- Continuous Aiming Reticle (Active during camera streaming) --}}
                    <div x-show="cameraActive" class="absolute inset-0 pointer-events-none flex items-center justify-center">
                        <div class="relative w-52 h-52 border-2 border-dashed border-[#E5A93C]/80 rounded-2xl shadow-2xl flex items-center justify-center">
                            {{-- Reticle Corners --}}
                            <div class="absolute -top-1 -left-1 w-5 h-5 border-t-4 border-l-4 border-[#E5A93C] rounded-tl"></div>
                            <div class="absolute -top-1 -right-1 w-5 h-5 border-t-4 border-r-4 border-[#E5A93C] rounded-tr"></div>
                            <div class="absolute -bottom-1 -left-1 w-5 h-5 border-b-4 border-l-4 border-[#E5A93C] rounded-bl"></div>
                            <div class="absolute -bottom-1 -right-1 w-5 h-5 border-b-4 border-r-4 border-[#E5A93C] rounded-br"></div>
                            {{-- Continuous Laser Beam --}}
                            <div class="absolute left-2 right-2 h-0.5 bg-gradient-to-r from-transparent via-[#E5A93C] to-transparent laser-line shadow-glow"></div>
                        </div>

                        {{-- In-Flight Scan Indicator --}}
                        <template x-if="loading">
                            <div class="absolute top-3 px-3 py-1 bg-black/80 rounded-full text-[11px] font-bold text-white flex items-center gap-1.5 border border-white/20">
                                <span class="w-2.5 h-2.5 border-2 border-white border-t-transparent rounded-full animate-spin"></span>
                                <span>Verifying...</span>
                            </div>
                        </template>
                    </div>

                    {{-- Camera Inactive Screen --}}
                    <div x-show="!cameraActive && !cameraError" class="p-8 text-center space-y-3">
                        <div class="w-14 h-14 rounded-2xl bg-white/5 border border-white/10 flex items-center justify-center mx-auto text-[#E5A93C]">
                            <svg class="w-7 h-7" fill="none" stroke="currentColor" stroke-width="2" viewBox="0 0 24 24">
                                <path stroke-linecap="round" stroke-linejoin="round" d="M3.75 4.875c0-.621.504-1.125 1.125-1.125h4.5c.621 0 1.125.504 1.125 1.125v4.5c0 .621-.504 1.125-1.125 1.125h-4.5A1.125 1.125 0 013.75 9.375v-4.5zM3.75 14.625c0-.621.504-1.125 1.125-1.125h4.5c.621 0 1.125.504 1.125 1.125v4.5c0 .621-.504 1.125-1.125 1.125h-4.5a1.125 1.125 0 01-1.125-1.125v-4.5zM13.5 4.875c0-.621.504-1.125 1.125-1.125h4.5c.621 0 1.125.504 1.125 1.125v4.5c0 .621-.504 1.125-1.125 1.125h-4.5A1.125 1.125 0 0113.5 9.375v-4.5z"/>
                                <path stroke-linecap="round" stroke-linejoin="round" d="M6.75 6.75h.008v.008H6.75V6.75zM6.75 16.5h.008v.008H6.75V16.5zM16.5 6.75h.008v.008H16.5V6.75z"/>
                            </svg>
                        </div>
                        <div>
                            <h3 class="text-sm font-extrabold text-white">Gate QR Scanner</h3>
                            <p class="text-xs text-white/50 mt-1 max-w-xs mx-auto">
                                Point camera at attendee passes one after another without reloading the page.
                            </p>
                        </div>
                        <div class="flex flex-col sm:flex-row items-center justify-center gap-2 pt-1">
                            <button type="button"
                                    @click="startCamera()"
                                    class="w-full sm:w-auto px-5 py-2.5 rounded-xl bg-[#FAF9F5] text-[#121211] font-black text-xs hover:bg-[#F1EBE1] transition-all shadow-md inline-flex items-center justify-center gap-2">
                                <span>Live Video Scanner</span>
                                <svg class="w-3.5 h-3.5" fill="none" stroke="currentColor" stroke-width="2.5" viewBox="0 0 24 24"><path stroke-linecap="round" stroke-linejoin="round" d="M13.5 4.5 21 12m0 0-7.5 7.5M21 12H3"/></svg>
                            </button>

                            <button type="button"
                                    @click="$refs.photoInput.click()"
                                    class="w-full sm:w-auto px-4 py-2.5 rounded-xl bg-[#E5A93C] text-black font-black text-xs hover:bg-[#d6982b] transition-all shadow-md inline-flex items-center justify-center gap-1.5">
                                <svg class="w-4 h-4" fill="none" stroke="currentColor" stroke-width="2" viewBox="0 0 24 24"><path stroke-linecap="round" stroke-linejoin="round" d="M6.827 6.175A2.31 2.31 0 0 1 5.186 7.23c-.38.054-.757.112-1.134.175C2.999 7.58 2.25 8.507 2.25 9.574V18a2.25 2.25 0 0 0 2.25 2.25h15A2.25 2.25 0 0 0 21.75 18V9.574c0-1.067-.75-1.994-1.802-2.169a47.865 47.865 0 0 0-1.134-.175 2.31 2.31 0 0 1-1.64-1.055l-.822-1.316a2.192 2.192 0 0 0-1.736-1.039 48.774 48.774 0 0 0-5.232 0 2.192 2.192 0 0 0-1.736 1.039l-.821 1.316Z"/><path stroke-linecap="round" stroke-linejoin="round" d="M16.5 12.75a4.5 4.5 0 1 1-9 0 4.5 4.5 0 0 1 9 0ZM18.75 10.5h.008v.008h-.008V10.5Z"/></svg>
                                <span>Snap with Camera (iOS/HTTP)</span>
                            </button>
                        </div>
                    </div>

                    {{-- Comprehensive Android & iOS Permission Guidance Screen --}}
                    <div x-show="cameraError"
                         x-cloak
                         class="absolute inset-0 bg-[#161614] p-5 flex flex-col items-center justify-center text-center z-20 overflow-y-auto">
                        <div class="w-10 h-10 rounded-full bg-red-500/20 text-red-400 flex items-center justify-center mb-1.5 shrink-0">
                            <svg class="w-5 h-5" fill="none" stroke="currentColor" stroke-width="2.5" viewBox="0 0 24 24"><path stroke-linecap="round" stroke-linejoin="round" d="M12 9v3.75m9-.75a9 9 0 11-18 0 9 9 0 0118 0zm-9 3.75h.008v.008H12v-.008z"/></svg>
                        </div>
                        <h4 class="text-xs font-black text-white uppercase tracking-wider mb-1">Camera Notice</h4>
                        <p class="text-xs text-red-200/90 mb-2.5 max-w-xs" x-text="cameraError"></p>

                        {{-- Specific Instructions for iOS and Android --}}
                        <div class="bg-black/50 rounded-xl p-3 text-[11px] text-white/70 text-left max-w-xs mb-3 space-y-1.5 border border-white/10 font-sans">
                            <div class="font-bold text-white flex items-center gap-1.5">
                                <span>📱 Troubleshooting Safari / iOS:</span>
                            </div>
                            <div class="space-y-1 text-white/60">
                                <div>• <strong>HTTP vs HTTPS:</strong> Apple Safari blocks live video on unencrypted local Wi-Fi IPs (like <code>http://192.168.x.x</code>). Tap the <strong>Snap with Camera</strong> button below to bypass this restriction!</div>
                                <div>• <strong>Site Permission:</strong> In Safari, tap the <strong>aA</strong> icon in the address bar &rarr; <em>Website Settings</em> &rarr; <em>Camera</em> &rarr; <em>Allow</em>.</div>
                            </div>
                        </div>

                        <div class="flex flex-wrap items-center justify-center gap-2">
                            <button type="button"
                                    @click="$refs.photoInput.click()"
                                    class="px-4 py-2 bg-[#E5A93C] text-black font-black rounded-lg text-xs hover:bg-[#d6982b] flex items-center gap-1.5 shadow-md">
                                <svg class="w-3.5 h-3.5" fill="none" stroke="currentColor" stroke-width="2" viewBox="0 0 24 24"><path stroke-linecap="round" stroke-linejoin="round" d="M6.827 6.175A2.31 2.31 0 0 1 5.186 7.23c-.38.054-.757.112-1.134.175C2.999 7.58 2.25 8.507 2.25 9.574V18a2.25 2.25 0 0 0 2.25 2.25h15A2.25 2.25 0 0 0 21.75 18V9.574c0-1.067-.75-1.994-1.802-2.169a47.865 47.865 0 0 0-1.134-.175 2.31 2.31 0 0 1-1.64-1.055l-.822-1.316a2.192 2.192 0 0 0-1.736-1.039 48.774 48.774 0 0 0-5.232 0 2.192 2.192 0 0 0-1.736 1.039l-.821 1.316Z"/></svg>
                                <span>Snap QR with Camera</span>
                            </button>
                            <button type="button"
                                    @click="startCamera()"
                                    class="px-3 py-2 bg-white/10 text-white font-bold rounded-lg text-xs hover:bg-white/20">
                                Retry Live Stream
                            </button>
                            <button type="button"
                                    @click="cameraError = null"
                                    class="px-3 py-2 bg-white/5 text-white/60 font-bold rounded-lg text-xs hover:bg-white/10">
                                Manual Code
                            </button>
                        </div>
                    </div>

                </div>

                {{-- FLOATING HEADS-UP DISPLAY (HUD) BANNER (Appears immediately on scan) --}}
                <template x-if="hud">
                    <div class="absolute bottom-2 inset-x-2 z-30 p-3 rounded-xl border-2 transition-all shadow-2xl backdrop-blur-md"
                         :class="{
                             'bg-[#122416]/95 border-[#3F6B4A] text-white hud-pulse-success': hud.ok,
                             'bg-[#2A1D13]/95 border-[#9A7235] text-white': !hud.ok && hud.status === 'already_checked_in',
                             'bg-[#2B1514]/95 border-[#A64A43] text-white hud-pulse-fail': !hud.ok && hud.status !== 'already_checked_in'
                         }">
                        <div class="flex items-center justify-between gap-2">
                            <div class="flex items-center gap-2 min-w-0">
                                <span class="w-6 h-6 rounded-full flex items-center justify-center text-xs font-black shrink-0"
                                      :class="hud.ok ? 'bg-[#3F6B4A] text-white' : (hud.status === 'already_checked_in' ? 'bg-[#9A7235] text-white' : 'bg-[#A64A43] text-white')"
                                      x-text="hud.ok ? '✓' : '✕'"></span>
                                <div class="min-w-0">
                                    <div class="text-xs font-black uppercase tracking-wider truncate"
                                         x-text="hud.ok ? (hud.holderName || 'ADMITTED') : (hud.status === 'already_checked_in' ? 'ALREADY SCANNED' : 'ENTRY REJECTED')"></div>
                                    <div class="text-[10px] text-white/70 truncate"
                                         x-text="hud.message"></div>
                                </div>
                            </div>
                            <span class="text-[10px] font-mono text-white/50 shrink-0" x-text="hud.time"></span>
                        </div>
                    </div>
                </template>

            </div>

            {{-- 3. MANUAL KEYBOARD / BARCODE GUN FALLBACK INPUT --}}
            <div class="bg-[#1F1F1D] border border-white/10 rounded-2xl p-4 shadow-lg">
                <form @submit.prevent="submitCode(code)" method="POST" action="{{ route('scanner.scan') }}" class="space-y-3">
                    @csrf
                    <div class="flex items-center justify-between">
                        <label for="scanner-input" class="block text-[11px] font-bold uppercase tracking-wider text-white/50">
                            Manual Code Entry / Barcode Gun
                        </label>
                        <span class="text-[10px] text-white/40 font-mono">Press Enter to Admit</span>
                    </div>

                    <div class="relative">
                        <input type="text"
                               name="ticket_code"
                               x-ref="codeField"
                               x-model="code"
                               autocomplete="off"
                               autocapitalize="characters"
                               placeholder="e.g. TKT-UVSTMEAO"
                               class="w-full bg-[#121211] border-2 border-white/20 focus:border-[#E5A93C] text-white font-mono text-xl sm:text-2xl font-black uppercase tracking-wider px-4 py-3 rounded-xl outline-none text-center transition-colors placeholder:text-white/20 placeholder:text-base placeholder:font-normal placeholder:tracking-normal"
                               :disabled="loading"
                               id="scanner-input">
                    </div>

                    <button type="submit"
                            :disabled="loading || !code.trim()"
                            class="w-full py-3 px-4 bg-[#FAF9F5] text-[#1F1F1D] hover:bg-[#F1EBE1] disabled:opacity-40 font-extrabold text-sm rounded-xl transition-all shadow-md flex items-center justify-center gap-2 cursor-pointer">
                        <template x-if="loading">
                            <span class="inline-block w-4 h-4 border-2 border-black border-t-transparent rounded-full animate-spin"></span>
                        </template>
                        <template x-if="!loading">
                            <span class="flex items-center gap-2">
                                <span>Verify &amp; Admit Ticket</span>
                                <svg class="w-4 h-4" fill="none" stroke="currentColor" stroke-width="2.5" viewBox="0 0 24 24">
                                    <path stroke-linecap="round" stroke-linejoin="round" d="m4.5 12.75 6 6 9-13.5"/>
                                </svg>
                            </span>
                        </template>
                    </button>
                </form>
            </div>

            {{-- 4. DETAILED RESULT DETAILS CARD (Persistent audit) --}}
            <template x-if="result">
                <div class="rounded-2xl p-5 border-2 transition-all shadow-xl animate-scale-up"
                     :class="{
                         'bg-[#122416] border-[#3F6B4A] text-white': result.ok,
                         'bg-[#2A1D13] border-[#9A7235] text-white': !result.ok && result.status === 'already_checked_in',
                         'bg-[#2B1514] border-[#A64A43] text-white': !result.ok && result.status !== 'already_checked_in'
                     }">

                    <div class="flex items-center justify-between pb-3 border-b border-white/10 mb-3">
                        <div class="flex items-center gap-2">
                            <span class="w-7 h-7 rounded-full flex items-center justify-center text-sm font-black shadow"
                                  :class="result.ok ? 'bg-[#3F6B4A] text-white' : (result.status === 'already_checked_in' ? 'bg-[#9A7235] text-white' : 'bg-[#A64A43] text-white')"
                                  x-text="result.ok ? '✓' : '✕'"></span>
                            <span class="font-black uppercase tracking-wider text-xs"
                                  x-text="result.ok ? 'VALID TICKET — ADMITTED' : (result.status === 'already_checked_in' ? 'ALREADY SCANNED' : 'ENTRY REJECTED')">
                            </span>
                        </div>
                        <span class="text-xs font-mono text-white/60" x-text="resultTime"></span>
                    </div>

                    <div class="space-y-2">
                        <template x-if="result.ticket">
                            <div>
                                <div class="text-2xl font-black text-white" x-text="result.ticket.holder_name || (result.ticket.user ? result.ticket.user.name : 'Ticket Holder')"></div>
                                <div class="text-xs text-white/80 font-bold mt-0.5" x-text="result.ticket.ticket_type ? result.ticket.ticket_type.name : 'Standard Access'"></div>
                                <div class="text-xs font-mono text-white/50 mt-1">Ticket Code: <strong class="font-mono text-white" :class="result.status === 'already_checked_in' ? 'text-amber-300 line-through opacity-70' : ''" x-text="result.ticket.ticket_code"></strong></div>
                            </div>
                        </template>

                        <template x-if="result.status === 'already_checked_in'">
                            <div class="bg-black/40 rounded-xl p-3 text-xs text-amber-200/90 space-y-1 border border-amber-500/20">
                                <div class="font-bold flex items-center gap-1.5">
                                    <svg class="w-4 h-4 text-amber-400" fill="none" stroke="currentColor" stroke-width="2" viewBox="0 0 24 24"><path stroke-linecap="round" stroke-linejoin="round" d="M12 9v3.75m9-.75a9 9 0 11-18 0 9 9 0 0118 0zm-9 3.75h.008v.008H12v-.008z"/></svg>
                                    <span>Duplicate Entry Attempt</span>
                                </div>
                                <p x-text="result.message"></p>
                            </div>
                        </template>

                        <template x-if="!result.ok && result.status !== 'already_checked_in'">
                            <div class="text-xs text-red-200 font-semibold" x-text="result.message"></div>
                        </template>
                    </div>

                    {{-- Supervisor Reversal Action --}}
                    @if($staff->isSupervisor())
                        <template x-if="result.ok && result.ticket">
                            <div class="mt-4 pt-3 border-t border-white/10 flex justify-end">
                                <button type="button"
                                        @click="reverseCheckin(result.ticket.id)"
                                        class="text-xs font-bold text-red-300 hover:text-red-200 underline">
                                    Reverse this Check-in (Mistake)
                                </button>
                            </div>
                        </template>
                    @endif
                </div>
            </template>

        </div>

        {{-- 5. RECENT SCANS ACTIVITY STREAM --}}
        <div class="mt-6 pt-4 border-t border-white/10">
            <div class="flex items-center justify-between text-[11px] font-bold uppercase tracking-wider text-white/40 mb-2.5">
                <span>Recent Scans on this Device</span>
                <span>Audit Stream</span>
            </div>

            <div class="space-y-1.5 max-h-48 overflow-y-auto">
                <template x-for="item in recent" :key="item.id">
                    <div class="flex items-center justify-between px-3 py-2 rounded-xl bg-[#1A1A18] text-xs font-mono">
                        <div class="flex items-center gap-2 min-w-0">
                            <span :class="item.result === 'success' ? 'text-[#3F6B4A] font-black' : 'text-[#A64A43] font-black'"
                                  x-text="item.result === 'success' ? '✓' : '✕'"></span>
                            <span class="text-white font-bold truncate" x-text="item.ticket_code_scanned"></span>
                        </div>
                        <div class="text-[11px] text-white/40 shrink-0" x-text="item.time"></div>
                    </div>
                </template>

                <template x-if="recent.length === 0">
                    <div class="text-center py-4 text-xs text-white/30 italic">
                        No tickets scanned on this device yet. Ready for first scan.
                    </div>
                </template>
            </div>
        </div>

    </main>

    {{-- Footer --}}
    <footer class="shrink-0 bg-[#161614] border-t border-white/5 py-2.5 px-4 text-center text-[10px] text-white/30 font-mono">
        Terminal bound to {{ $staff->staff_code }} &middot; Gate: {{ $staff->zone }}
    </footer>

    {{-- ── Script Logic ─────────────────────────────────────────────────── --}}
    <script>
    function scannerApp() {
        return {
            code: '',
            loading: false,
            result: null,
            resultTime: '',
            hud: null,
            hudTimer: null,
            totalTickets: {{ $totalTickets }},
            checkedInCount: {{ $checkedInCount }},
            myScans: {{ $staff->scans_count }},
            cameraActive: false,
            cameraError: null,
            html5QrCode: null,
            facingMode: 'environment', // Default to back camera on iOS & Android
            lastScannedCode: null,
            lastScannedTime: 0,
            isOnline: true,
            audioCtx: null,
            csrfToken: document.querySelector('meta[name="csrf-token"]')?.getAttribute('content') || '',
            recent: [
                @foreach($recentScans as $scan)
                {
                    id: {{ $scan->id }},
                    ticket_code_scanned: '{{ $scan->ticket_code_scanned }}',
                    result: '{{ $scan->result }}',
                    time: '{{ $scan->scanned_at->format('H:i:s') }}'
                },
                @endforeach
            ],
            get percentage() {
                if (this.totalTickets <= 0) return 0;
                return Math.round((this.checkedInCount / this.totalTickets) * 100);
            },
            init() {
                this.$nextTick(() => {
                    if (this.$refs.codeField) {
                        this.$refs.codeField.focus();
                    }
                });

                // Auto-ping server every 40s to keep session alive, refresh CSRF, and sync other gates
                setInterval(() => {
                    this.pingServer();
                }, 40000);

                // Online/offline window events
                window.addEventListener('online', () => { this.isOnline = true; });
                window.addEventListener('offline', () => { this.isOnline = false; });
            },
            unlockAudioContext() {
                if (!this.audioCtx) {
                    const AudioContext = window.AudioContext || window.webkitAudioContext;
                    if (AudioContext) {
                        this.audioCtx = new AudioContext();
                    }
                }
                if (this.audioCtx && this.audioCtx.state === 'suspended') {
                    this.audioCtx.resume();
                }
            },
            playAudioFeedback(success) {
                try {
                    this.unlockAudioContext();
                    if (!this.audioCtx) return;

                    const now = this.audioCtx.currentTime;

                    if (success) {
                        // Two-tone high chime (valid ticket)
                        const osc = this.audioCtx.createOscillator();
                        const gain = this.audioCtx.createGain();
                        osc.type = 'sine';
                        osc.frequency.setValueAtTime(587.33, now); // D5
                        osc.frequency.setValueAtTime(880.00, now + 0.1); // A5
                        gain.gain.setValueAtTime(0.25, now);
                        gain.gain.exponentialRampToValueAtTime(0.01, now + 0.35);
                        osc.connect(gain);
                        gain.connect(this.audioCtx.destination);
                        osc.start(now);
                        osc.stop(now + 0.35);

                        if ('vibrate' in navigator) {
                            navigator.vibrate(120);
                        }
                    } else {
                        // Low warning buzz (rejected / duplicate)
                        const osc = this.audioCtx.createOscillator();
                        const gain = this.audioCtx.createGain();
                        osc.type = 'sawtooth';
                        osc.frequency.setValueAtTime(170, now);
                        gain.gain.setValueAtTime(0.35, now);
                        gain.gain.exponentialRampToValueAtTime(0.01, now + 0.35);
                        osc.connect(gain);
                        gain.connect(this.audioCtx.destination);
                        osc.start(now);
                        osc.stop(now + 0.35);

                        if ('vibrate' in navigator) {
                            navigator.vibrate([100, 60, 100]);
                        }
                    }
                } catch (e) {}
            },
            cleanScannedCode(raw) {
                let text = (raw || '').trim().toUpperCase();
                const tktMatch = text.match(/(TKT-[A-Z0-9]+)/);
                if (tktMatch) return tktMatch[1];
                const otkMatch = text.match(/(OTK-[A-Z0-9]+)/);
                if (otkMatch) return otkMatch[1];
                if (text.startsWith('OTK:')) return text.substring(4);
                return text;
            },
            showHud(data, fallbackCode) {
                if (this.hudTimer) clearTimeout(this.hudTimer);

                const holderName = data.ticket
                    ? (data.ticket.holder_name || (data.ticket.user ? data.ticket.user.name : 'Attendee'))
                    : '';

                this.hud = {
                    ok: data.ok,
                    status: data.status,
                    holderName: holderName,
                    message: data.message || (data.ok ? 'Admitted Successfully' : 'Entry Rejected'),
                    code: fallbackCode,
                    time: new Date().toLocaleTimeString()
                };

                // Auto-clear HUD after 3.2s
                this.hudTimer = setTimeout(() => {
                    this.hud = null;
                }, 3200);
            },
            async submitCode(inputCode) {
                const targetCode = this.cleanScannedCode(inputCode || this.code);
                if (!targetCode) return;

                if (this.loading) return; // Prevent in-flight collisions
                this.loading = true;

                try {
                    const response = await fetch('{{ route('scanner.scan') }}', {
                        method: 'POST',
                        headers: {
                            'Content-Type': 'application/json',
                            'Accept': 'application/json',
                            'X-CSRF-TOKEN': this.csrfToken
                        },
                        body: JSON.stringify({ ticket_code: targetCode })
                    });

                    // If session expired
                    if (response.status === 401) {
                        window.location.href = '{{ route('scanner.login') }}';
                        return;
                    }

                    // If CSRF token expired (419), refresh token and retry once
                    if (response.status === 419) {
                        await this.pingServer();
                        const retryResponse = await fetch('{{ route('scanner.scan') }}', {
                            method: 'POST',
                            headers: {
                                'Content-Type': 'application/json',
                                'Accept': 'application/json',
                                'X-CSRF-TOKEN': this.csrfToken
                            },
                            body: JSON.stringify({ ticket_code: targetCode })
                        });
                        const retryData = await retryResponse.json();
                        this.processScanResponse(retryData, targetCode);
                        return;
                    }

                    const data = await response.json();
                    this.processScanResponse(data, targetCode);

                } catch (err) {
                    this.playAudioFeedback(false);
                    const errorData = {
                        ok: false,
                        status: 'network_error',
                        message: 'Connection issue or network timeout. Please check wifi/mobile data.'
                    };
                    this.result = errorData;
                    this.resultTime = new Date().toLocaleTimeString();
                    this.showHud(errorData, targetCode);
                } finally {
                    this.loading = false;
                }
            },
            processScanResponse(data, targetCode) {
                this.result = data;
                this.resultTime = new Date().toLocaleTimeString();
                this.showHud(data, targetCode);
                this.playAudioFeedback(data.ok);

                if (data.ok) {
                    this.checkedInCount++;
                    this.myScans++;
                }

                // Prepend to audit stream
                this.recent.unshift({
                    id: Date.now(),
                    ticket_code_scanned: targetCode,
                    result: data.ok ? 'success' : 'rejected',
                    time: new Date().toLocaleTimeString()
                });

                if (this.recent.length > 20) {
                    this.recent.pop();
                }

                // Clear input
                this.code = '';
                this.$nextTick(() => {
                    if (this.$refs.codeField) {
                        this.$refs.codeField.focus();
                    }
                });
            },
            async pingServer() {
                try {
                    const res = await fetch('{{ route('scanner.ping') }}', {
                        headers: { 'Accept': 'application/json' }
                    });
                    if (res.ok) {
                        const data = await res.json();
                        if (data.csrf_token) {
                            this.csrfToken = data.csrf_token;
                            document.querySelector('meta[name="csrf-token"]')?.setAttribute('content', data.csrf_token);
                        }
                        if (data.checked_in_count !== undefined) {
                            this.checkedInCount = data.checked_in_count;
                        }
                        if (data.total_tickets !== undefined) {
                            this.totalTickets = data.total_tickets;
                        }
                        this.isOnline = true;
                    } else if (res.status === 401) {
                        window.location.href = '{{ route('scanner.login') }}';
                    }
                } catch (e) {
                    this.isOnline = false;
                }
            },
            async toggleCamera() {
                this.unlockAudioContext();
                if (this.cameraActive) {
                    await this.stopCamera();
                } else {
                    await this.startCamera();
                }
            },
            async onPhotoCaptured(event) {
                const file = event.target.files && event.target.files[0];
                if (!file) return;

                this.loading = true;
                this.cameraError = null;

                try {
                    let decodedText = null;

                    // 1. Universal multi-tier decoder (Native BarcodeDetector + multi-scale jsQR + binarization)
                    if (window.decodeQrFromImage) {
                        try {
                            decodedText = await window.decodeQrFromImage(file);
                        } catch (decoderErr) {
                            console.warn('decodeQrFromImage pass:', decoderErr);
                        }
                    }

                    // 2. Direct fallback multi-scale scan with jsQR
                    if (!decodedText && window.jsQR) {
                        try {
                            decodedText = await this.fallbackScanWithJsQr(file);
                        } catch (jsQrErr) {
                            console.warn('Fallback jsQR pass:', jsQrErr);
                        }
                    }

                    // 3. Html5Qrcode scanFile fallback without DOM interference
                    if (!decodedText && window.Html5Qrcode) {
                        try {
                            const tempId = 'temp-fallback-region-' + Date.now();
                            const div = document.createElement('div');
                            div.id = tempId;
                            div.style.display = 'none';
                            document.body.appendChild(div);
                            const tempScanner = new window.Html5Qrcode(tempId, { verbose: false });
                            decodedText = await tempScanner.scanFile(file, false);
                            tempScanner.clear();
                            div.remove();
                        } catch (html5Err) {
                            console.warn('html5QrCode scanFile pass:', html5Err);
                        }
                    }

                    if (decodedText) {
                        this.submitCode(decodedText);
                    } else {
                        throw new Error('No QR code detected');
                    }
                } catch (err) {
                    this.playAudioFeedback(false);
                    this.cameraError = 'Could not find a valid QR code in the captured photo. Please hold the phone closer so the QR code fills the frame with good lighting.';
                } finally {
                    this.loading = false;
                    event.target.value = '';
                }
            },
            async fallbackScanWithJsQr(file) {
                return new Promise((resolve) => {
                    const reader = new FileReader();
                    reader.onload = (e) => {
                        const img = new Image();
                        img.onload = () => {
                            const scales = [1200, 800, 1600, 600];
                            for (const maxDim of scales) {
                                let w = img.naturalWidth || img.width;
                                let h = img.naturalHeight || img.height;
                                if (w <= 0 || h <= 0) continue;
                                if (w > maxDim || h > maxDim) {
                                    if (w > h) { h = Math.round((h * maxDim) / w); w = maxDim; }
                                    else { w = Math.round((w * maxDim) / h); h = maxDim; }
                                }
                                const canvas = document.createElement('canvas');
                                canvas.width = w; canvas.height = h;
                                const ctx = canvas.getContext('2d', { willReadFrequently: true });
                                if (!ctx) continue;
                                ctx.drawImage(img, 0, 0, w, h);
                                const imgData = ctx.getImageData(0, 0, w, h);
                                const code = window.jsQR(imgData.data, w, h, { inversionAttempts: 'attemptBoth' });
                                if (code && code.data) { resolve(code.data); return; }
                            }
                            resolve(null);
                        };
                        img.onerror = () => resolve(null);
                        img.src = e.target.result;
                    };
                    reader.onerror = () => resolve(null);
                    reader.readAsDataURL(file);
                });
            },
            async startCamera() {
                this.cameraError = null;
                this.unlockAudioContext();

                // Detect if navigator.mediaDevices exists
                if (!navigator.mediaDevices || !navigator.mediaDevices.getUserMedia) {
                    this.cameraError = 'Apple Safari disables live WebRTC video on plain HTTP local network addresses. Please tap "Snap with Camera" above, or access your app over HTTPS.';
                    return;
                }

                const QrScannerClass = window.Html5Qrcode;
                if (!QrScannerClass) {
                    this.cameraError = 'Scanner library is loading. Please tap Retry.';
                    return;
                }

                try {
                    if (!this.html5QrCode) {
                        this.html5QrCode = new QrScannerClass('qr-video-region', {
                            verbose: false,
                            formatsToSupport: [0] // QR_CODE
                        });
                    }

                    // iOS Safari-safe configuration (NO fixed aspectRatio: 1.0 which causes OverconstrainedError on iPhone lenses)
                    const config = {
                        fps: 12,
                        qrbox: (viewWidth, viewHeight) => {
                            const minEdge = Math.min(viewWidth, viewHeight);
                            const boxSize = Math.floor(minEdge * 0.72);
                            return { width: boxSize, height: boxSize };
                        },
                        videoConstraints: {
                            facingMode: { ideal: this.facingMode }
                        }
                    };

                    await this.html5QrCode.start(
                        { facingMode: this.facingMode },
                        config,
                        (decodedText) => {
                            this.onQrCodeScanned(decodedText);
                        },
                        (errorMessage) => {
                            // Frame scanned without QR — expected continuous flow
                        }
                    );

                    // Force playsinline and muted on iOS Safari WebKit video element
                    const videoEl = document.querySelector('#qr-video-region video');
                    if (videoEl) {
                        videoEl.setAttribute('playsinline', 'true');
                        videoEl.setAttribute('webkit-playsinline', 'true');
                        videoEl.setAttribute('muted', 'true');
                    }

                    this.cameraActive = true;
                } catch (err) {
                    this.cameraActive = false;
                    const errName = err.name || '';
                    if (errName === 'NotAllowedError' || errName === 'PermissionDeniedError') {
                        this.cameraError = 'Camera access was blocked by Safari. Tap the "aA" icon in Safari address bar > Website Settings > Camera > Allow.';
                    } else if (errName === 'OverconstrainedError') {
                        // Fallback retry without specific facingMode
                        try {
                            await this.html5QrCode.start(
                                true,
                                { fps: 10 },
                                (decodedText) => { this.onQrCodeScanned(decodedText); },
                                () => {}
                            );
                            this.cameraActive = true;
                            return;
                        } catch (fallbackErr) {
                            this.cameraError = 'Camera lens constraint error on iOS. Tap "Snap with Camera" to scan passes directly.';
                        }
                    } else if (errName === 'NotFoundError' || errName === 'DevicesNotFoundError') {
                        this.cameraError = 'No camera hardware detected on this device.';
                    } else if (errName === 'NotReadableError' || errName === 'TrackStartError') {
                        this.cameraError = 'Camera is in use by another app or browser tab. Please close other camera apps and retry.';
                    } else {
                        this.cameraError = 'Safari camera notice: ' + (err.message || 'Check camera permissions or use Snap with Camera button');
                    }
                }
            },
            async stopCamera() {
                if (this.html5QrCode && this.cameraActive) {
                    try {
                        await this.html5QrCode.stop();
                    } catch (e) {}
                }
                this.cameraActive = false;
            },
            async switchCamera() {
                this.facingMode = (this.facingMode === 'environment') ? 'user' : 'environment';
                await this.stopCamera();
                await this.startCamera();
            },
            onQrCodeScanned(decodedText) {
                const now = Date.now();
                const code = this.cleanScannedCode(decodedText);
                if (!code) return;

                // Cooldown: prevent the exact same ticket from repeating within 2.2 seconds
                if (code === this.lastScannedCode && (now - this.lastScannedTime) < 2200) {
                    return;
                }

                // If currently processing a scan, ignore
                if (this.loading) return;

                this.lastScannedCode = code;
                this.lastScannedTime = now;

                // CONTINUOUS SCAN: Do NOT stop camera! Verify immediately in background
                this.submitCode(code);
            },
            async reverseCheckin(ticketId) {
                const reason = prompt('Enter supervisor reason for reversing this check-in:');
                if (!reason) return;

                try {
                    const response = await fetch(`/scanner/reverse/${ticketId}`, {
                        method: 'POST',
                        headers: {
                            'Content-Type': 'application/json',
                            'Accept': 'application/json',
                            'X-CSRF-TOKEN': this.csrfToken
                        },
                        body: JSON.stringify({ reason: reason })
                    });

                    const data = await response.json();
                    alert(data.message || 'Check-in reversed.');
                    this.result = null;
                    if (this.checkedInCount > 0) this.checkedInCount--;
                } catch (e) {
                    alert('Error reversing check-in.');
                }
            }
        };
    }
    </script>
    @livewireScripts
</body>
</html>
