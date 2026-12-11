<!DOCTYPE html>
<html lang="es" class="scroll-smooth">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>Reunión Familiar Navideña — 27 de Diciembre 2026</title>
    <!-- Tailwind CSS -->
    <script src="https://cdn.tailwindcss.com"></script>
    <!-- Google Fonts: Cormorant Garamond & Plus Jakarta Sans -->
    <link rel="preconnect" href="https://fonts.googleapis.com">
    <link rel="preconnect" href="https://fonts.gstatic.com" crossorigin>
    <link href="https://fonts.googleapis.com/css2?family=Cormorant+Garamond:ital,wght@0,500;0,600;0,700;1,400;1,600&family=Plus+Jakarta+Sans:wght@400;500;600;700&display=swap" rel="stylesheet">
    
    <script>
        tailwind.config = {
            theme: {
                extend: {
                    fontFamily: {
                        serif: ['"Cormorant Garamond"', 'Georgia', 'serif'],
                        sans: ['"Plus Jakarta Sans"', 'sans-serif'],
                    },
                    colors: {
                        snow: {
                            50: '#FFFCF9',
                            100: '#FDF7F2',
                            200: '#F7ECE1',
                            300: '#EAD8C6',
                        },
                        crimson: {
                            100: '#FDE8E8',
                            200: '#FBD5D5',
                            500: '#C81E1E',
                            600: '#9B1C1C',
                            700: '#7F1D1D',
                            800: '#5E1313',
                            900: '#420B0B',
                        },
                        pine: {
                            100: '#E6F0EC',
                            200: '#C3DCD2',
                            500: '#2D6A4F',
                            600: '#1B4332',
                            700: '#143627',
                            800: '#0D261B',
                            900: '#081811',
                        },
                        gold: {
                            200: '#F7E7B4',
                            300: '#EED27E',
                            400: '#DFB64B',
                            500: '#C59B27',
                            600: '#9E7918',
                        }
                    },
                    animation: {
                        'sway-slow': 'sway 6s ease-in-out infinite',
                        'sway-reverse': 'swayReverse 7s ease-in-out infinite',
                        'fade-in-up': 'fadeInUp 0.9s cubic-bezier(0.16, 1, 0.3, 1) forwards',
                        'twinkle': 'twinkle 3s ease-in-out infinite',
                    },
                    keyframes: {
                        sway: {
                            '0%, 100%': { transform: 'rotate(0deg) translateY(0px)' },
                            '50%': { transform: 'rotate(2.2deg) translateY(-2px)' },
                        },
                        swayReverse: {
                            '0%, 100%': { transform: 'rotate(0deg) translateY(0px)' },
                            '50%': { transform: 'rotate(-2.2deg) translateY(-2px)' },
                        },
                        fadeInUp: {
                            '0%': { opacity: '0', transform: 'translateY(24px)' },
                            '100%': { opacity: '1', transform: 'translateY(0)' },
                        },
                        twinkle: {
                            '0%, 100%': { opacity: '0.4', transform: 'scale(0.95)' },
                            '50%': { opacity: '1', transform: 'scale(1.15)' },
                        }
                    }
                }
            }
        }
    </script>
</head>
<body class="bg-gradient-to-br from-pine-900 via-pine-800 to-crimson-900 text-pine-900 font-sans antialiased selection:bg-gold-300 selection:text-pine-900 min-h-screen flex justify-center relative overflow-x-hidden">

    <!-- Canvas de copos de nieve cayendo en toda la pantalla -->
    <canvas id="snowflakes-canvas" class="fixed inset-0 pointer-events-none z-30"></canvas>

    <!-- Contenedor principal estilo Tarjeta Digital Navideña Mobile-First -->
    <main class="w-full max-w-md sm:max-w-lg bg-snow-50/95 backdrop-blur-md min-h-screen shadow-[0_25px_75px_-10px_rgba(0,0,0,0.65)] relative overflow-hidden border-x border-gold-300/60 z-10">
        
        <!-- Resplandores cálidos navideños -->
        <div class="absolute -top-24 -left-24 w-72 h-72 bg-gold-300/25 rounded-full blur-3xl pointer-events-none"></div>
        <div class="absolute top-64 -right-24 w-72 h-72 bg-crimson-200/30 rounded-full blur-3xl pointer-events-none"></div>
        <div class="absolute bottom-20 -left-20 w-64 h-64 bg-pine-200/35 rounded-full blur-3xl pointer-events-none"></div>

        <!-- SERIE NAVIDEÑA CON CAMBIO AUTOMÁTICO DE SECUENCIAS -->
        <div class="w-full overflow-hidden pointer-events-none select-none relative z-20 pt-0.5">
            <svg id="christmas-lights-svg" viewBox="0 0 440 46" class="w-full h-auto overflow-visible" fill="none" xmlns="http://www.w3.org/2000/svg">
                <!-- Cable oscuro curvo de la serie -->
                <path d="M-5,4 Q55,26 110,8 T220,10 T330,8 T445,4" stroke="#143627" stroke-width="2.2" fill="none"/>
                <g id="lights-bulbs-container"></g>
            </svg>
        </div>

        <!-- GUIRNALDA NAVIDEÑA SUPERIOR CON PINOS, ESFERAS Y NOCHEBUENA (SVG DETALLADO) -->
        <div class="w-full overflow-hidden pointer-events-none select-none relative -mt-3">
            <svg viewBox="0 0 440 175" class="w-full h-auto drop-shadow-md" fill="none" xmlns="http://www.w3.org/2000/svg">
                <!-- Hilo dorado luminoso de arco -->
                <path d="M-10,14 Q220,118 450,14" stroke="#C59B27" stroke-width="1.5" stroke-dasharray="4 3" opacity="0.8"/>

                <!-- Lucecitas cálidas colgantes en el arco -->
                <circle cx="65" cy="46" r="3.5" fill="#F7E7B4" class="animate-twinkle"/>
                <circle cx="145" cy="70" r="3.5" fill="#EED27E" class="animate-twinkle"/>
                <circle cx="295" cy="70" r="3.5" fill="#EED27E" class="animate-twinkle"/>
                <circle cx="375" cy="46" r="3.5" fill="#F7E7B4" class="animate-twinkle"/>

                <!-- RAMA DE PINO IZQUIERDA -->
                <g class="origin-top-left animate-sway-slow">
                    <!-- Ramas de pino -->
                    <path d="M-8,10 C55,50 115,74 178,64" stroke="#1B4332" stroke-width="4" stroke-linecap="round"/>
                    <path d="M10,2 C68,30 112,42 156,30" stroke="#2D6A4F" stroke-width="3.2" stroke-linecap="round"/>
                    <path d="M0,34 C46,76 90,98 134,95" stroke="#143627" stroke-width="3.2" stroke-linecap="round"/>

                    <!-- Agujas de pino estilizadas -->
                    <g stroke="#2D6A4F" stroke-width="1.6" stroke-linecap="round">
                        <path d="M25,24 L35,12 M35,29 L47,16 M48,36 L60,23 M62,43 L74,30 M76,49 L88,36 M90,54 L103,41 M106,58 L119,45 M122,61 L135,48 M138,63 L151,51"/>
                        <path d="M28,32 L36,46 M42,39 L50,53 M56,46 L64,60 M70,52 L78,66 M85,57 L93,71 M100,61 L108,75 M116,64 L124,78 M132,65 L140,79"/>
                        <path d="M35,62 L48,54 M50,73 L63,65 M66,82 L79,74 M82,89 L95,81 M98,94 L111,86"/>
                    </g>

                    <!-- Bayas rojas de acebo -->
                    <circle cx="72" cy="42" r="4" fill="#9B1C1C"/>
                    <circle cx="79" cy="46" r="3.5" fill="#C81E1E"/>
                    <circle cx="73" cy="50" r="3.5" fill="#7F1D1D"/>
                    <circle cx="135" cy="56" r="3.8" fill="#C81E1E"/>
                    <circle cx="141" cy="61" r="3.2" fill="#9B1C1C"/>

                    <!-- Esfera Dorada Colgante Izquierda -->
                    <line x1="108" y1="62" x2="108" y2="92" stroke="#C59B27" stroke-width="1.2"/>
                    <rect x="104" y="91" width="8" height="4" rx="1" fill="#9E7918"/>
                    <circle cx="108" cy="106" r="12" fill="url(#goldBall)" stroke="#9E7918" stroke-width="0.8"/>
                    <ellipse cx="104" cy="102" rx="3" ry="1.8" transform="rotate(-30 104 102)" fill="#FFFBEB" opacity="0.75"/>

                    <!-- Esfera Roja Pequeña -->
                    <line x1="158" y1="64" x2="158" y2="82" stroke="#C59B27" stroke-width="1"/>
                    <circle cx="158" cy="91" r="8.5" fill="url(#redBall)"/>
                    <circle cx="155" cy="88" r="2" fill="#FFFFFF" opacity="0.65"/>
                </g>

                <!-- RAMA DE PINO DERECHA -->
                <g class="origin-top-right animate-sway-reverse">
                    <path d="M448,10 C385,50 325,74 262,64" stroke="#1B4332" stroke-width="4" stroke-linecap="round"/>
                    <path d="M430,2 C372,30 328,42 284,30" stroke="#2D6A4F" stroke-width="3.2" stroke-linecap="round"/>
                    <path d="M440,34 C394,76 350,98 306,95" stroke="#143627" stroke-width="3.2" stroke-linecap="round"/>

                    <g stroke="#2D6A4F" stroke-width="1.6" stroke-linecap="round">
                        <path d="M415,24 L405,12 M405,29 L393,16 M392,36 L380,23 M378,43 L366,30 M364,49 L352,36 M350,54 L337,41 M334,58 L321,45 M318,61 L305,48 M302,63 L289,51"/>
                        <path d="M412,32 L404,46 M398,39 L390,53 M384,46 L376,60 M370,52 L362,66 M355,57 L347,71 M340,61 L332,75 M324,64 L316,78 M308,65 L300,79"/>
                        <path d="M405,62 L392,54 M390,73 L377,65 M374,82 L361,74 M358,89 L345,81 M342,94 L329,86"/>
                    </g>

                    <!-- Bayas rojas de acebo -->
                    <circle cx="368" cy="42" r="4" fill="#9B1C1C"/>
                    <circle cx="361" cy="46" r="3.5" fill="#C81E1E"/>
                    <circle cx="367" cy="50" r="3.5" fill="#7F1D1D"/>
                    <circle cx="305" cy="56" r="3.8" fill="#C81E1E"/>
                    <circle cx="299" cy="61" r="3.2" fill="#9B1C1C"/>

                    <!-- Esfera Dorada Colgante Derecha -->
                    <line x1="332" y1="62" x2="332" y2="92" stroke="#C59B27" stroke-width="1.2"/>
                    <rect x="328" y="91" width="8" height="4" rx="1" fill="#9E7918"/>
                    <circle cx="332" cy="106" r="12" fill="url(#goldBall)" stroke="#9E7918" stroke-width="0.8"/>
                    <ellipse cx="328" cy="102" rx="3" ry="1.8" transform="rotate(-30 328 102)" fill="#FFFBEB" opacity="0.75"/>

                    <!-- Esfera Roja Pequeña -->
                    <line x1="282" y1="64" x2="282" y2="82" stroke="#C59B27" stroke-width="1"/>
                    <circle cx="282" cy="91" r="8.5" fill="url(#redBall)"/>
                    <circle cx="279" cy="88" r="2" fill="#FFFFFF" opacity="0.65"/>
                </g>

                <!-- FLOR DE NOCHEBUENA CENTRAL -->
                <g transform="translate(220, 62)">
                    <!-- Hojas verdes base -->
                    <path d="M0,0 C-14,-10 -24,-6 -26,2 C-18,8 -8,6 0,0 Z" fill="#1B4332"/>
                    <path d="M0,0 C14,-10 24,-6 26,2 C18,8 8,6 0,0 Z" fill="#1B4332"/>
                    <!-- Pétalos rojos de Nochebuena -->
                    <path d="M0,0 C-6,-14 -4,-24 0,-28 C4,-24 6,-14 0,0 Z" fill="#C81E1E"/>
                    <path d="M0,0 C-6,14 -4,24 0,28 C4,24 6,14 0,0 Z" fill="#9B1C1C"/>
                    <path d="M0,0 C-14,-6 -24,-4 -28,0 C-24,4 -14,6 0,0 Z" fill="#9B1C1C"/>
                    <path d="M0,0 C14,-6 24,-4 28,0 C24,4 14,6 0,0 Z" fill="#C81E1E"/>
                    <path d="M0,0 C-12,-12 -18,-18 -20,-20 C-14,-18 -6,-12 0,0 Z" fill="#B91C1C"/>
                    <path d="M0,0 C12,-12 18,-18 20,-20 C14,-18 6,-12 0,0 Z" fill="#B91C1C"/>
                    <path d="M0,0 C-12,12 -18,18 -20,20 C-14,18 -6,12 0,0 Z" fill="#7F1D1D"/>
                    <path d="M0,0 C12,12 18,18 20,20 C14,18 6,12 0,0 Z" fill="#7F1D1D"/>
                    <!-- Centro dorado -->
                    <circle cx="-2" cy="-2" r="2.2" fill="#F7E7B4"/>
                    <circle cx="2.5" cy="-1.5" r="2" fill="#DFB64B"/>
                    <circle cx="0" cy="2.5" r="2.2" fill="#EED27E"/>
                </g>

                <!-- Definición de degradados para esferas -->
                <defs>
                    <radialGradient id="goldBall" cx="35%" cy="30%" r="70%">
                        <stop offset="0%" stop-color="#FFFBEB"/>
                        <stop offset="45%" stop-color="#EED27E"/>
                        <stop offset="100%" stop-color="#9E7918"/>
                    </radialGradient>
                    <radialGradient id="redBall" cx="35%" cy="30%" r="70%">
                        <stop offset="0%" stop-color="#FCA5A5"/>
                        <stop offset="40%" stop-color="#C81E1E"/>
                        <stop offset="100%" stop-color="#5E1313"/>
                    </radialGradient>
                </defs>
            </svg>
        </div>

        <!-- SECCIÓN HERO: Encabezado Navideño y Fecha Principal -->
        <header class="px-6 -mt-3 pb-8 text-center relative animate-fade-in-up">
            <span class="inline-flex items-center gap-2 px-4 py-1.5 rounded-full bg-crimson-100 text-crimson-700 text-[11px] font-bold tracking-[0.22em] uppercase mb-4 border border-gold-400/60 shadow-sm">
                <span class="text-gold-600">🎄</span>
                Reunión Familiar Navideña
                <span class="text-gold-600">✨</span>
            </span>

            <h1 class="font-serif text-5xl sm:text-6xl font-bold text-pine-900 tracking-tight leading-[1.05] mb-3">
                Nos Volvemos a <span class="italic font-semibold bg-gradient-to-r from-crimson-600 via-crimson-500 to-gold-600 bg-clip-text text-transparent">Encontrar</span>
            </h1>

            <p class="font-serif italic text-xl sm:text-2xl text-pine-700 max-w-xs mx-auto leading-snug mb-7">
                “En esta época de paz y amor, reunámonos para recordar, compartir y celebrar en familia”
            </p>

            <!-- Tarjeta de Fecha Destacada con marco dorado navideño -->
            <div class="bg-white/95 backdrop-blur-md rounded-3xl p-1.5 shadow-[0_12px_35px_-10px_rgba(127,29,29,0.22)] border border-gold-400/60 max-w-xs mx-auto">
                <div class="rounded-[20px] border border-crimson-500/30 py-4 px-5 bg-gradient-to-b from-white to-snow-100">
                    <div class="flex items-center justify-center gap-3 text-pine-800">
                        <span class="text-xs font-bold tracking-widest uppercase text-pine-700 border-y border-gold-500/60 py-1 px-2.5">
                            Domingo
                        </span>
                        <div class="text-center px-2">
                            <span class="block font-serif text-5xl sm:text-6xl font-bold bg-gradient-to-b from-crimson-600 to-crimson-800 bg-clip-text text-transparent leading-none">
                                27
                            </span>
                        </div>
                        <span class="text-xs font-bold tracking-widest uppercase text-pine-700 border-y border-gold-500/60 py-1 px-2.5">
                            Diciembre
                        </span>
                    </div>
                    <p class="text-xs font-bold tracking-[0.28em] text-gold-600 uppercase mt-2.5">
                        2026
                    </p>
                </div>
            </div>
        </header>

        <!-- CONTADOR REGRESIVO NAVIDEÑO EN TIEMPO REAL -->
        <section class="px-6 pb-8">
            <div class="bg-gradient-to-br from-pine-800 via-pine-700 to-crimson-800 text-snow-50 rounded-3xl p-5 shadow-[0_15px_35px_-10px_rgba(8,24,17,0.5)] relative overflow-hidden border border-gold-400/45">
                <!-- Brillos decorativos -->
                <div class="absolute -right-10 -top-10 w-32 h-32 rounded-full bg-gold-400/20 blur-xl pointer-events-none"></div>
                <div class="absolute -left-8 -bottom-8 w-28 h-28 rounded-full bg-crimson-500/25 blur-xl pointer-events-none"></div>

                <p class="text-center text-[11px] uppercase tracking-[0.22em] text-gold-200 font-semibold mb-3.5">
                    ⭐ Cuenta regresiva para vernos ⭐
                </p>

                <div id="countdown-grid" class="grid grid-cols-4 gap-2.5 text-center relative z-10">
                    <div class="bg-white/10 backdrop-blur-md rounded-2xl py-3 px-1 border border-gold-300/25 shadow-inner">
                        <span id="cd-days" class="block font-serif text-2xl sm:text-3xl font-bold text-white leading-none">00</span>
                        <span class="text-[10px] uppercase tracking-wider text-gold-200 mt-1.5 block">Días</span>
                    </div>
                    <div class="bg-white/10 backdrop-blur-md rounded-2xl py-3 px-1 border border-gold-300/25 shadow-inner">
                        <span id="cd-hours" class="block font-serif text-2xl sm:text-3xl font-bold text-white leading-none">00</span>
                        <span class="text-[10px] uppercase tracking-wider text-gold-200 mt-1.5 block">Horas</span>
                    </div>
                    <div class="bg-white/10 backdrop-blur-md rounded-2xl py-3 px-1 border border-gold-300/25 shadow-inner">
                        <span id="cd-minutes" class="block font-serif text-2xl sm:text-3xl font-bold text-white leading-none">00</span>
                        <span class="text-[10px] uppercase tracking-wider text-gold-200 mt-1.5 block">Min</span>
                    </div>
                    <div class="bg-crimson-600/40 backdrop-blur-md rounded-2xl py-3 px-1 border border-gold-300/50 shadow-inner">
                        <span id="cd-seconds" class="block font-serif text-2xl sm:text-3xl font-bold text-gold-200 leading-none">00</span>
                        <span class="text-[10px] uppercase tracking-wider text-gold-200 mt-1.5 block">Seg</span>
                    </div>
                </div>
                <p id="countdown-status" class="hidden text-center font-serif italic text-lg text-gold-200 mt-2">
                    ¡Hoy es el gran día de nuestra reunión familiar!
                </p>
            </div>
        </section>

        <!-- SEPARADOR NAVIDEÑO CON ACEBO Y ESTRELLA -->
        <div class="flex items-center justify-center gap-3 px-8 pb-6">
            <div class="h-px bg-gradient-to-r from-transparent via-gold-500 to-crimson-500 flex-1"></div>
            <svg class="w-12 h-7" viewBox="0 0 64 32" fill="none">
                <!-- Hojas de acebo -->
                <path d="M28,16 C20,10 12,12 8,16 C12,20 20,22 28,16 Z" fill="#1B4332"/>
                <path d="M36,16 C44,10 52,12 56,16 C52,20 44,22 36,16 Z" fill="#2D6A4F"/>
                <!-- Bayas rojas -->
                <circle cx="32" cy="14" r="3.2" fill="#C81E1E"/>
                <circle cx="29.5" cy="18.5" r="2.8" fill="#9B1C1C"/>
                <circle cx="34.5" cy="18.5" r="2.8" fill="#9B1C1C"/>
            </svg>
            <div class="h-px bg-gradient-to-l from-transparent via-gold-500 to-crimson-500 flex-1"></div>
        </div>

        <!-- ITINERARIO DE ACTIVIDADES -->
        <section class="px-6 pb-8">
            <div class="text-center mb-6">
                <h2 class="font-serif text-3xl sm:text-4xl font-bold text-pine-900">Itinerario del Día</h2>
                <p class="text-sm text-pine-600 mt-1">Acompáñanos en cada momento especial</p>
            </div>

            <div class="space-y-5 relative">
                <!-- ACTIVIDAD 1: Rezo en el Panteón -->
                <article class="bg-white/95 backdrop-blur-sm rounded-3xl p-6 shadow-[0_10px_30px_-10px_rgba(27,67,50,0.16)] border border-pine-200 hover:border-gold-400 transition-all relative overflow-hidden group">
                    <div class="absolute -right-4 -bottom-4 w-20 h-20 rounded-full bg-pine-100/80 pointer-events-none group-hover:scale-110 transition-transform"></div>

                    <div class="flex items-start gap-4 relative z-10">
                        <!-- Icono Vela Navideña / Oración -->
                        <div class="w-13 h-13 p-3 rounded-2xl bg-gradient-to-br from-pine-600 to-pine-800 text-gold-200 flex items-center justify-center shrink-0 border border-gold-400/40 shadow-sm">
                            <svg class="w-6 h-6" fill="none" stroke="currentColor" stroke-width="1.8" viewBox="0 0 24 24">
                                <path stroke-linecap="round" stroke-linejoin="round" d="M12 3c.5 1.5 2 2.5 2 4a2 2 0 11-4 0c0-1.5 1.5-2.5 2-4z" />
                                <rect x="9" y="10" width="6" height="10" rx="1.5" />
                                <path stroke-linecap="round" d="M7 20h10" />
                            </svg>
                        </div>

                        <div class="flex-1">
                            <div class="flex flex-wrap items-center justify-between gap-2 mb-1">
                                <span class="inline-flex items-center gap-1.5 px-3.5 py-1 rounded-full text-xs font-bold bg-pine-100 text-pine-800 border border-pine-200">
                                    <svg class="w-3.5 h-3.5 text-pine-600" fill="none" stroke="currentColor" stroke-width="2" viewBox="0 0 24 24">
                                        <circle cx="12" cy="12" r="10"/><path d="M12 6v6l4 2"/>
                                    </svg>
                                    8:00 AM
                                </span>
                                <span class="text-xs font-semibold text-pine-600">Mañana</span>
                            </div>

                            <h3 class="font-serif text-2xl sm:text-3xl font-bold text-pine-900 mt-1.5">
                                Rezo en el Panteón
                            </h3>
                            <p class="text-sm text-pine-700 mt-1.5 leading-relaxed">
                                Nos reuniremos con mucho cariño para elevar una oración y honrar la memoria de nuestra querida Mama Lola que siempre vive en nuestro corazón.
                            </p>
                        </div>
                    </div>
                </article>

                <!-- ACTIVIDAD 2: Desayuno en Casita Café -->
                <article class="bg-white/95 backdrop-blur-sm rounded-3xl p-6 shadow-[0_10px_30px_-10px_rgba(197,155,39,0.18)] border border-gold-300 hover:border-gold-500 transition-all relative overflow-hidden group">
                    <div class="absolute -right-4 -bottom-4 w-20 h-20 rounded-full bg-gold-200/40 pointer-events-none group-hover:scale-110 transition-transform"></div>

                    <div class="flex items-start gap-4 relative z-10">
                        <!-- Icono Taza de Café -->
                        <div class="w-13 h-13 p-3 rounded-2xl bg-gradient-to-br from-gold-400 to-gold-600 text-pine-900 flex items-center justify-center shrink-0 border border-gold-300 shadow-sm">
                            <svg class="w-6 h-6" fill="none" stroke="currentColor" stroke-width="1.8" viewBox="0 0 24 24">
                                <path stroke-linecap="round" stroke-linejoin="round" d="M18 8h1a4 4 0 010 8h-1M2 8h16v9a4 4 0 01-4 4H6a4 4 0 01-4-4V8zm4-7v3m4-3v3m4-3v3"/>
                            </svg>
                        </div>

                        <div class="flex-1">
                            <div class="flex flex-wrap items-center justify-between gap-2 mb-1">
                                <span class="inline-flex items-center gap-1.5 px-3.5 py-1 rounded-full text-xs font-bold bg-gold-200/70 text-pine-900 border border-gold-400/50">
                                    <svg class="w-3.5 h-3.5 text-gold-600" fill="none" stroke="currentColor" stroke-width="2" viewBox="0 0 24 24">
                                        <circle cx="12" cy="12" r="10"/><path d="M12 6v6l4 2"/>
                                    </svg>
                                    9:30 AM
                                </span>
                                <span class="text-xs font-semibold text-gold-600">Mañana</span>
                            </div>

                            <h3 class="font-serif text-2xl sm:text-3xl font-bold text-pine-900 mt-1.5">
                                Desayuno Familiar
                            </h3>
                            <p class="text-sm font-bold text-gold-600 mt-0.5">
                                "Casita Café"
                            </p>
                            <p class="text-sm text-pine-700 mt-1.5 leading-relaxed">
                                Disfrutaremos de un rico café calientito y un delicioso desayuno para seguir conviviendo en familia.
                            </p>
                        </div>
                    </div>
                </article>

                <!-- ACTIVIDAD 3: Misa -->
                <article class="bg-white/95 backdrop-blur-sm rounded-3xl p-6 shadow-[0_10px_30px_-10px_rgba(27,67,50,0.16)] border border-pine-200 hover:border-gold-400 transition-all relative overflow-hidden group">
                    <div class="absolute -right-4 -bottom-4 w-20 h-20 rounded-full bg-pine-100/80 pointer-events-none group-hover:scale-110 transition-transform"></div>

                    <div class="flex items-start gap-4 relative z-10">
                        <!-- Icono Iglesia / Cruz -->
                        <div class="w-13 h-13 p-3 rounded-2xl bg-gradient-to-br from-pine-600 to-pine-800 text-gold-200 flex items-center justify-center shrink-0 border border-gold-400/40 shadow-sm">
                            <svg class="w-6 h-6" fill="none" stroke="currentColor" stroke-width="1.8" viewBox="0 0 24 24">
                                <path stroke-linecap="round" stroke-linejoin="round" d="M12 2v5m-2-3h4m-7 6l5-3 5 3v11H7V10zm5 11v-5"/>
                            </svg>
                        </div>

                        <div class="flex-1">
                            <div class="flex flex-wrap items-center justify-between gap-2 mb-1">
                                <span class="inline-flex items-center gap-1.5 px-3.5 py-1 rounded-full text-xs font-bold bg-pine-100 text-pine-800 border border-pine-200">
                                    <svg class="w-3.5 h-3.5 text-pine-600" fill="none" stroke="currentColor" stroke-width="2" viewBox="0 0 24 24">
                                        <circle cx="12" cy="12" r="10"/><path d="M12 6v6l4 2"/>
                                    </svg>
                                    12:00 PM
                                </span>
                                <span class="text-xs font-semibold text-pine-600">Mediodía</span>
                            </div>

                            <h3 class="font-serif text-2xl sm:text-3xl font-bold text-pine-900 mt-1.5">
                                Santa Misa
                            </h3>
                            <p class="text-sm text-pine-700 mt-1.5 leading-relaxed">
                                Acompáñanos a dar gracias juntos en la Santa Misa pidiendo bendiciones y unión para toda la familia.
                            </p>
                        </div>
                    </div>
                </article>

                <!-- ACTIVIDAD 4: Comida Familiar -->
                <article class="bg-white/95 backdrop-blur-sm rounded-3xl p-6 shadow-[0_10px_30px_-10px_rgba(155,28,28,0.18)] border border-crimson-200 hover:border-gold-400 transition-all relative overflow-hidden group">
                    <div class="absolute -right-4 -bottom-4 w-20 h-20 rounded-full bg-crimson-100/70 pointer-events-none group-hover:scale-110 transition-transform"></div>

                    <div class="flex items-start gap-4 relative z-10">
                        <!-- Icono Cena / Banquete Navideño -->
                        <div class="w-13 h-13 p-3 rounded-2xl bg-gradient-to-br from-crimson-600 to-crimson-800 text-gold-200 flex items-center justify-center shrink-0 border border-gold-400/40 shadow-sm">
                            <svg class="w-6 h-6" fill="none" stroke="currentColor" stroke-width="1.8" viewBox="0 0 24 24">
                                <path stroke-linecap="round" stroke-linejoin="round" d="M3 13h18M5 13a7 7 0 0114 0M12 4v2m-7 11h14a2 2 0 01-2 2H7a2 2 0 01-2-2z"/>
                            </svg>
                        </div>

                        <div class="flex-1">
                            <div class="flex flex-wrap items-center justify-between gap-2 mb-1">
                                <span class="inline-flex items-center gap-1.5 px-3.5 py-1 rounded-full text-xs font-bold bg-crimson-100 text-crimson-800 border border-crimson-200">
                                    <svg class="w-3.5 h-3.5 text-crimson-600" fill="none" stroke="currentColor" stroke-width="2" viewBox="0 0 24 24">
                                        <circle cx="12" cy="12" r="10"/><path d="M12 6v6l4 2"/>
                                    </svg>
                                    3:00 PM
                                </span>
                                <span class="text-xs font-semibold text-crimson-600">Tarde</span>
                            </div>

                            <h3 class="font-serif text-2xl sm:text-3xl font-bold text-pine-900 mt-1.5">
                                Comida Familiar
                            </h3>
                            <p class="text-sm font-bold text-crimson-700 mt-0.5">
                                Restaurante "Mamá Quina"
                            </p>
                            <p class="text-sm text-pine-700 mt-1.5 leading-relaxed">
                                Compartiremos la mesa, anécdotas y alegría navideña en una deliciosa comida para celebrar nuestra unión familiar en Petaquillas, Guerrero.
                            </p>

                            <!-- Botón de Ubicación -->
                            <div class="mt-4 pt-3.5 border-t border-snow-300 flex items-center justify-between gap-2">
                                <span class="text-xs font-medium text-pine-700 flex items-center gap-1">
                                    <svg class="w-4 h-4 text-crimson-600 shrink-0" fill="none" stroke="currentColor" stroke-width="2" viewBox="0 0 24 24">
                                        <path stroke-linecap="round" stroke-linejoin="round" d="M17.657 16.657L13.414 20.9a1.998 1.998 0 01-2.827 0l-4.244-4.243a8 8 0 1111.314 0z"/>
                                        <path stroke-linecap="round" stroke-linejoin="round" d="M15 11a3 3 0 11-6 0 3 3 0 016 0z"/>
                                    </svg>
                                    Petaquillas, Guerrero
                                </span>
                                <a href="https://www.google.com.mx/maps/place/Restaurante+Mam%C3%A1+Quina/@17.498127,-99.4678565,1173a,75y,22.35h,92.22t/data=!3m7!1e1!3m5!1sT1W9cncOnY3G4DIJH1QslQ!2e0!6shttps:%2F%2Fstreetviewpixels-pa.clients6.google.com%2Fv1%2Fthumbnail%3Fcb_client%3Dmaps_sv.tactile%26w%3D900%26h%3D600%26pitch%3D-2.2211479717400664%26panoid%3DT1W9cncOnY3G4DIJH1QslQ%26yaw%3D22.346719264459026!7i16384!8i8192!4m6!3m5!1s0x85cbebd4ffb8f981:0x10194bb59fa6ea15!8m2!3d17.4982719!4d-99.4677272!16s%2Fg%2F11s0jr49qc?entry=ttu&g_ep=EgoyMDI2MTIwMi4wIKXMDSoASAFQAw%3D%3D" 
                                   target="_blank" 
                                   rel="noopener noreferrer"
                                   class="inline-flex items-center gap-1.5 px-4 py-2 rounded-xl bg-gradient-to-r from-crimson-600 to-crimson-800 hover:from-crimson-700 hover:to-crimson-900 text-white text-xs font-semibold transition-all shadow-sm hover:shadow border border-gold-400/30">
                                    <span>Ver Mapa</span>
                                    <svg class="w-3.5 h-3.5" fill="none" stroke="currentColor" stroke-width="2" viewBox="0 0 24 24">
                                        <path stroke-linecap="round" stroke-linejoin="round" d="M10 6H6a2 2 0 00-2 2v10a2 2 0 002 2h10a2 2 0 002-2v-4M14 4h6m0 0v6m0-6L10 14"/>
                                    </svg>
                                </a>
                            </div>
                        </div>
                    </div>
                </article>
            </div>
        </section>

        <!-- SECCIÓN DESTACADA NAVIDEÑA: ¡TRAE TU MEJOR TRAJE, JUEGOS Y SORPRESAS! -->
        <section class="px-6 pb-8">
            <div class="relative rounded-3xl p-6 bg-gradient-to-br from-crimson-700 via-crimson-800 to-pine-800 text-white shadow-[0_18px_40px_-10px_rgba(94,19,19,0.5)] border-2 border-gold-400/60 overflow-hidden">
                <!-- Destellos dorados navideños -->
                <div class="absolute -top-12 -right-12 w-40 h-40 rounded-full bg-gold-400/25 blur-2xl pointer-events-none"></div>
                <div class="absolute -bottom-12 -left-12 w-36 h-36 rounded-full bg-pine-500/35 blur-2xl pointer-events-none"></div>

                <div class="text-center relative z-10 mb-5">
                    <span class="inline-flex items-center gap-1.5 px-3.5 py-1 rounded-full bg-gold-400/20 text-gold-200 text-[10px] font-bold uppercase tracking-[0.24em] border border-gold-300/50">
                        🎄 Espíritu Navideño 🎁
                    </span>
                    <h2 class="font-serif text-3xl sm:text-4xl font-bold text-white mt-2 leading-tight">
                        ¡Una Tarde Inolvidable!
                    </h2>
                </div>

                <div class="grid grid-cols-1 gap-3.5 relative z-10">
                    <!-- Tarjeta: Trae tu mejor traje -->
                    <div class="bg-white/12 backdrop-blur-md rounded-2xl p-4 border border-gold-300/30 flex items-center gap-4 hover:bg-white/15 transition-all">
                        <div class="w-12 h-12 rounded-2xl bg-gradient-to-br from-gold-300 to-gold-500 text-pine-900 flex items-center justify-center shrink-0 shadow-md">
                            <!-- Icono Gala / Estrellas -->
                            <svg class="w-6 h-6" fill="none" stroke="currentColor" stroke-width="2" viewBox="0 0 24 24">
                                <path stroke-linecap="round" stroke-linejoin="round" d="M5 3v4M3 5h4M6 17v4m-2-2h4m5-16l2.286 6.857L21 12l-5.714 2.143L13 21l-2.286-6.857L5 12l5.714-2.143L13 3z"/>
                            </svg>
                        </div>
                        <div>
                            <h3 class="font-serif text-xl sm:text-2xl font-bold text-gold-200 leading-tight">
                                ¡Trae tu mejor traje!
                            </h3>
                            <p class="text-xs sm:text-sm text-snow-100/95 mt-0.5 leading-snug">
                                Vístete de gala navideña y prepárate para las fotos familiares del recuerdo.
                            </p>
                        </div>
                    </div>

                    <!-- Tarjeta: Juegos y Sorpresas -->
                    <div class="bg-white/12 backdrop-blur-md rounded-2xl p-4 border border-gold-300/30 flex items-center gap-4 hover:bg-white/15 transition-all">
                        <div class="w-12 h-12 rounded-2xl bg-gradient-to-br from-pine-500 to-pine-700 text-gold-200 border border-gold-300/40 flex items-center justify-center shrink-0 shadow-md">
                            <!-- Icono Regalo Navideño / Sorpresas -->
                            <svg class="w-6 h-6" fill="none" stroke="currentColor" stroke-width="2" viewBox="0 0 24 24">
                                <path stroke-linecap="round" stroke-linejoin="round" d="M12 8v13m0-13V6a2 2 0 112 2h-2zm0 0V5.5A2.5 2.5 0 109.5 8H12zm-7 4h14M5 12a2 2 0 110-4h14a2 2 0 110 4M5 12v7a2 2 0 002 2h10a2 2 0 002-2v-7"/>
                            </svg>
                        </div>
                        <div>
                            <h3 class="font-serif text-xl sm:text-2xl font-bold text-gold-200 leading-tight">
                                ¡Habrá Juegos y Sorpresas!
                            </h3>
                            <p class="text-xs sm:text-sm text-snow-100/95 mt-0.5 leading-snug">
                                Dinámicas navideñas, regalos y momentos llenos de alegría para chicos y grandes.
                            </p>
                        </div>
                    </div>
                </div>
            </div>
        </section>

        <!-- SECCIÓN INTERACTIVA: CONFIRMACIÓN DE ASISTENCIA (RSVP) -->
        <section class="px-6 pb-10">
            <div class="bg-white/95 backdrop-blur-md rounded-3xl p-6 shadow-[0_15px_40px_-12px_rgba(27,67,50,0.22)] border border-gold-400/60 relative overflow-hidden">
                <!-- Cinta superior navideña -->
                <div class="absolute top-0 inset-x-0 h-1.5 bg-gradient-to-r from-pine-600 via-gold-400 to-crimson-600"></div>

                <div class="text-center mb-5 pt-1">
                    <span class="text-[11px] font-bold uppercase tracking-[0.2em] text-crimson-600">Te esperamos con cariño</span>
                    <h2 class="font-serif text-3xl sm:text-4xl font-bold text-pine-900 mt-1">Confirma tu Asistencia</h2>
                    <p class="text-xs text-pine-600 mt-1">Ayúdanos a organizar los lugares para toda la familia</p>
                </div>

                <form id="rsvp-form" class="space-y-4" onsubmit="handleRSVP(event)">
                    <!-- Nombre del Familiar -->
                    <div>
                        <label for="guest-name" class="block text-xs font-semibold text-pine-800 mb-1.5">
                            Tu nombre o familia *
                        </label>
                        <input type="text" id="guest-name" required placeholder="Ej. Familia Pérez / María García"
                               class="w-full px-4 py-3 rounded-xl bg-snow-50 border border-snow-300 text-sm text-pine-900 placeholder-pine-500/60 focus:outline-none focus:ring-2 focus:ring-crimson-500 focus:border-transparent transition-all">
                    </div>

                    <!-- Número de asistentes -->
                    <div>
                        <label for="guest-count" class="block text-xs font-semibold text-pine-800 mb-1.5">
                            ¿Cuántas personas asisten?
                        </label>
                        <div class="flex items-center gap-3">
                            <button type="button" onclick="adjustGuests(-1)" aria-label="Restar persona"
                                    class="w-11 h-11 rounded-xl bg-pine-100 hover:bg-pine-200 text-pine-800 font-bold text-lg flex items-center justify-center transition-colors border border-pine-200">
                                −
                            </button>
                            <input type="number" id="guest-count" value="1" min="1" max="20" readonly
                                   class="flex-1 text-center py-2.5 rounded-xl bg-snow-50 border border-snow-300 text-base font-bold text-pine-900">
                            <button type="button" onclick="adjustGuests(1)" aria-label="Sumar persona"
                                    class="w-11 h-11 rounded-xl bg-pine-100 hover:bg-pine-200 text-pine-800 font-bold text-lg flex items-center justify-center transition-colors border border-pine-200">
                                +
                            </button>
                        </div>
                    </div>

                    <!-- Botón de Acción RSVP -->
                    <div class="pt-2">
                        <button type="submit"
                                class="w-full py-3.5 px-5 rounded-2xl bg-gradient-to-r from-pine-600 via-pine-700 to-pine-800 hover:from-pine-700 hover:to-pine-900 text-white font-semibold text-sm shadow-lg shadow-pine-900/25 border border-gold-400/40 flex items-center justify-center gap-2 transition-all active:scale-[0.98]">
                            <!-- Icono WhatsApp SVG -->
                            <svg class="w-5 h-5 fill-current text-gold-200" viewBox="0 0 24 24">
                                <path d="M12.031 6.172c-3.181 0-5.767 2.586-5.768 5.766-.001 1.298.38 2.27 1.019 3.287l-.582 2.128 2.182-.573c.978.58 1.911.928 3.145.929 3.178 0 5.767-2.587 5.768-5.766.001-3.187-2.575-5.77-5.764-5.771zm3.392 8.244c-.144.405-.837.774-1.17.824-.299.045-.677.063-1.092-.069-.252-.08-.575-.187-.988-.365-1.739-.751-2.874-2.502-2.961-2.617-.087-.116-.708-.94-.708-1.793s.448-1.273.607-1.446c.159-.173.346-.217.462-.217l.332.006c.106.005.249-.04.39.298.144.347.491 1.2.534 1.287.043.087.072.188.014.304-.058.116-.087.188-.173.289l-.26.304c-.087.086-.177.18-.076.354.101.174.449.741.964 1.201.662.591 1.221.774 1.394.86s.274.072.376-.043c.101-.116.433-.506.549-.68.116-.173.231-.145.39-.087s1.011.477 1.184.564.289.13.332.202c.045.072.045.419-.1.824z"/>
                            </svg>
                            <span>Confirmar por WhatsApp</span>
                        </button>
                    </div>
                </form>
            </div>
        </section>

        <!-- Notificación flotante tipo Toast (Reemplaza alert) -->
        <div id="toast" class="fixed bottom-5 left-1/2 -translate-x-1/2 z-50 bg-pine-900 text-snow-50 text-xs font-medium px-4 py-3 rounded-full shadow-xl border border-gold-400/50 opacity-0 pointer-events-none transition-all duration-300 flex items-center gap-2 max-w-[90vw]">
            <span class="w-2 h-2 rounded-full bg-gold-400 shrink-0"></span>
            <span id="toast-message">Mensaje copiado</span>
        </div>

    </main>

    <!-- Lógica Interactiva en JavaScript -->
    <script>
        // 1. CONTADOR REGRESIVO HACIA EL 27 DE DICIEMBRE DE 2026 A LAS 08:00 AM
        const targetDate = new Date('2026-12-27T08:00:00').getTime();

        function updateCountdown() {
            const now = new Date().getTime();
            const distance = targetDate - now;

            if (distance <= 0) {
                document.getElementById('countdown-grid').classList.add('hidden');
                document.getElementById('countdown-status').classList.remove('hidden');
                return;
            }

            const days = Math.floor(distance / (1000 * 60 * 60 * 24));
            const hours = Math.floor((distance % (1000 * 60 * 60 * 24)) / (1000 * 60 * 60));
            const minutes = Math.floor((distance % (1000 * 60 * 60)) / (1000 * 60));
            const seconds = Math.floor((distance % (1000 * 60)) / 1000);

            document.getElementById('cd-days').textContent = String(days).padStart(2, '0');
            document.getElementById('cd-hours').textContent = String(hours).padStart(2, '0');
            document.getElementById('cd-minutes').textContent = String(minutes).padStart(2, '0');
            document.getElementById('cd-seconds').textContent = String(seconds).padStart(2, '0');
        }

        updateCountdown();
        setInterval(updateCountdown, 1000);

        // 2. SISTEMA DE NOTIFICACIONES TOAST (SIN ALERT)
        let toastTimeout;
        function showToast(message) {
            const toast = document.getElementById('toast');
            const toastMsg = document.getElementById('toast-message');
            toastMsg.textContent = message;
            
            toast.classList.remove('opacity-0', 'translate-y-2');
            toast.classList.add('opacity-100', 'translate-y-0');

            clearTimeout(toastTimeout);
            toastTimeout = setTimeout(() => {
                toast.classList.remove('opacity-100', 'translate-y-0');
                toast.classList.add('opacity-0', 'translate-y-2');
            }, 3200);
        }

        // 3. CONTROL DE CANTIDAD DE ASISTENTES
        function adjustGuests(delta) {
            const input = document.getElementById('guest-count');
            let current = parseInt(input.value, 10) || 1;
            current = Math.max(1, Math.min(20, current + delta));
            input.value = current;
        }

        // 4. OBTENER DATOS DEL FORMULARIO RSVP Y ENVIAR POR WHATSAPP
        function getRSVPData() {
            const name = document.getElementById('guest-name').value.trim();
            const count = document.getElementById('guest-count').value;
            return { name, count };
        }

        // Enviar confirmación directa por WhatsApp al 747 172 9916
        function handleRSVP(event) {
            event.preventDefault();
            const data = getRSVPData();
            if (!data.name) {
                showToast('Por favor escribe tu nombre o familia.');
                document.getElementById('guest-name').focus();
                return;
            }

            const personaText = data.count === '1' ? '1 persona' : `${data.count} personas`;
            let message = `🎄 ¡Hola familia! Confirmo nuestra asistencia para la *Reunión Familiar Navideña* del *Domingo 27 de diciembre de 2026*:\n\n`;
            message += `👤 *Nombre:* ${data.name}\n`;
            message += `👨‍👩‍👧‍👦 *Asistentes:* ${personaText}\n`;
            message += `\n✨ ¡Nos vemos pronto!`;

            const whatsappUrl = `https://wa.me/527471729916?text=${encodeURIComponent(message)}`;
            window.open(whatsappUrl, '_blank', 'noopener,noreferrer');
            showToast('Abriendo WhatsApp para confirmar al 747 172 9916...');
        }

        // 5. ANIMACIÓN AMBIENTAL DE COPOS DE NIEVE Y DESTELLOS DORADOS CAYENDO
        function initSnowAnimation() {
            const canvas = document.getElementById('snowflakes-canvas');
            if (!canvas) return;
            const ctx = canvas.getContext('2d');
            let width, height;
            let snowflakes = [];

            function resize() {
                width = canvas.width = window.innerWidth;
                height = canvas.height = window.innerHeight;
            }

            class Snowflake {
                constructor() {
                    this.reset(true);
                }
                reset(initial = false) {
                    this.x = Math.random() * width;
                    this.y = initial ? Math.random() * height : -18;
                    this.radius = 2.4 + Math.random() * 4.5;
                    this.speedY = 0.65 + Math.random() * 1.15;
                    this.speedX = (Math.random() - 0.5) * 0.4;
                    this.swayOffset = Math.random() * Math.PI * 2;
                    this.opacity = 0.7 + Math.random() * 0.3;
                    this.isDetailed = this.radius > 3.8;
                    this.isGoldSparkle = !this.isDetailed && Math.random() < 0.22;
                    this.angle = Math.random() * Math.PI * 2;
                    this.spin = (Math.random() - 0.5) * 0.018;
                }
                update(time) {
                    this.y += this.speedY;
                    this.x += this.speedX + Math.sin(time * 0.0012 + this.swayOffset) * 0.45;
                    this.angle += this.spin;
                    if (this.y > height + 20) {
                        this.reset();
                    }
                    if (this.x > width + 20) this.x = -20;
                    if (this.x < -20) this.x = width + 20;
                }
                draw() {
                    ctx.save();
                    ctx.translate(this.x, this.y);
                    ctx.rotate(this.angle);

                    ctx.shadowColor = this.isGoldSparkle ? 'rgba(223, 182, 75, 0.55)' : 'rgba(27, 67, 50, 0.3)';
                    ctx.shadowBlur = 4;

                    if (this.isDetailed) {
                        // Copo cristalino de 6 puntas blanco nieve
                        ctx.strokeStyle = `rgba(255, 255, 255, ${this.opacity})`;
                        ctx.lineWidth = 1.4;
                        ctx.lineCap = 'round';
                        const r = this.radius * 1.5;
                        for (let i = 0; i < 6; i++) {
                            ctx.rotate(Math.PI / 3);
                            ctx.beginPath();
                            ctx.moveTo(0, 0);
                            ctx.lineTo(0, -r);
                            ctx.moveTo(0, -r * 0.55);
                            ctx.lineTo(-r * 0.28, -r * 0.8);
                            ctx.moveTo(0, -r * 0.55);
                            ctx.lineTo(r * 0.28, -r * 0.8);
                            ctx.stroke();
                        }
                    } else if (this.isGoldSparkle) {
                        // Destello dorado navideño
                        const gradient = ctx.createRadialGradient(0, 0, 0, 0, 0, this.radius);
                        gradient.addColorStop(0, `rgba(255, 251, 235, ${this.opacity})`);
                        gradient.addColorStop(0.55, `rgba(238, 210, 126, ${this.opacity * 0.85})`);
                        gradient.addColorStop(1, 'rgba(223, 182, 75, 0)');
                        ctx.fillStyle = gradient;
                        ctx.beginPath();
                        ctx.arc(0, 0, this.radius, 0, Math.PI * 2);
                        ctx.fill();
                    } else {
                        // Copo suave de nieve
                        const gradient = ctx.createRadialGradient(0, 0, 0, 0, 0, this.radius);
                        gradient.addColorStop(0, `rgba(255, 255, 255, ${this.opacity})`);
                        gradient.addColorStop(0.6, `rgba(247, 236, 225, ${this.opacity * 0.8})`);
                        gradient.addColorStop(1, 'rgba(255, 255, 255, 0)');
                        ctx.fillStyle = gradient;
                        ctx.beginPath();
                        ctx.arc(0, 0, this.radius, 0, Math.PI * 2);
                        ctx.fill();
                    }

                    ctx.restore();
                }
            }

            function initSnow() {
                resize();
                const count = Math.max(48, Math.min(80, Math.floor(width / 8)));
                snowflakes = Array.from({ length: count }, () => new Snowflake());
            }

            function animate(time) {
                ctx.clearRect(0, 0, width, height);
                for (const flake of snowflakes) {
                    flake.update(time);
                    flake.draw();
                }
                requestAnimationFrame(animate);
            }

            window.addEventListener('resize', resize);
            initSnow();
            requestAnimationFrame(animate);
        }

        // 6. SERIE NAVIDEÑA INTERACTIVA CON DIFERENTES SECUENCIAS DE ENCENDIDO
        function initChristmasLights() {
            const container = document.getElementById('lights-bulbs-container');
            if (!container) return;

            const bulbPositions = [
                { x: 22, y: 12, angle: 12 },
                { x: 55, y: 17, angle: 0 },
                { x: 88, y: 12, angle: -12 },
                { x: 122, y: 6, angle: 10 },
                { x: 155, y: 13, angle: 5 },
                { x: 188, y: 15, angle: -5 },
                { x: 220, y: 10, angle: 0 },
                { x: 252, y: 6, angle: 8 },
                { x: 285, y: 12, angle: -8 },
                { x: 318, y: 10, angle: 6 },
                { x: 352, y: 15, angle: 0 },
                { x: 385, y: 14, angle: -10 },
                { x: 418, y: 7, angle: -14 }
            ];

            const palette = [
                { on: '#FF3B30', glow: 'rgba(255, 59, 48, 0.95)', off: '#5E1313' },   // Rojo intenso
                { on: '#FFD60A', glow: 'rgba(255, 214, 10, 0.95)', off: '#6E530B' },  // Dorado cálido
                { on: '#30D158', glow: 'rgba(48, 209, 88, 0.95)', off: '#143627' },   // Verde esmeralda
                { on: '#38BDF8', glow: 'rgba(56, 189, 248, 0.95)', off: '#163B50' },  // Azul hielo
                { on: '#FF9F0A', glow: 'rgba(255, 159, 10, 0.95)', off: '#663C08' }   // Ámbar festivo
            ];

            const bulbs = bulbPositions.map((pos, idx) => {
                const color = palette[idx % palette.length];
                const g = document.createElementNS('http://www.w3.org/2000/svg', 'g');
                g.setAttribute('transform', `translate(${pos.x}, ${pos.y}) rotate(${pos.angle})`);

                // Casquillo del foco
                const socket = document.createElementNS('http://www.w3.org/2000/svg', 'rect');
                socket.setAttribute('x', '-3');
                socket.setAttribute('y', '0');
                socket.setAttribute('width', '6');
                socket.setAttribute('height', '5');
                socket.setAttribute('rx', '1');
                socket.setAttribute('fill', '#1B4332');

                // Halo de luz
                const halo = document.createElementNS('http://www.w3.org/2000/svg', 'circle');
                halo.setAttribute('cx', '0');
                halo.setAttribute('cy', '12');
                halo.setAttribute('r', '13');
                halo.setAttribute('fill', color.glow);
                halo.style.transition = 'opacity 0.28s ease';

                // Bulbo del foco
                const bulb = document.createElementNS('http://www.w3.org/2000/svg', 'ellipse');
                bulb.setAttribute('cx', '0');
                bulb.setAttribute('cy', '12');
                bulb.setAttribute('rx', '4.8');
                bulb.setAttribute('ry', '7.2');
                bulb.style.transition = 'fill 0.25s ease, filter 0.25s ease';

                // Brillo blanco interior
                const shine = document.createElementNS('http://www.w3.org/2000/svg', 'ellipse');
                shine.setAttribute('cx', '-1.4');
                shine.setAttribute('cy', '9.5');
                shine.setAttribute('rx', '1.3');
                shine.setAttribute('ry', '2.5');
                shine.setAttribute('fill', '#FFFFFF');
                shine.style.transition = 'opacity 0.25s ease';

                g.appendChild(halo);
                g.appendChild(socket);
                g.appendChild(bulb);
                g.appendChild(shine);
                container.appendChild(g);

                return { bulb, halo, shine, color };
            });

            function setBulbState(item, isOn) {
                if (isOn) {
                    item.bulb.setAttribute('fill', item.color.on);
                    item.bulb.style.filter = `drop-shadow(0 0 6px ${item.color.glow})`;
                    item.halo.style.opacity = '0.45';
                    item.shine.style.opacity = '0.85';
                } else {
                    item.bulb.setAttribute('fill', item.color.off);
                    item.bulb.style.filter = 'none';
                    item.halo.style.opacity = '0';
                    item.shine.style.opacity = '0.15';
                }
            }

            let mode = 0; // 0: Todas encendidas, 1: Intercaladas pares/impares, 2: Ola secuencial, 3: Destello doble
            let step = 0;

            // Cambiar de sintonía/secuencia cada 4 segundos
            setInterval(() => {
                mode = (mode + 1) % 4;
                step = 0;
            }, 4000);

            // Actualizar el estado de los foquitos cada 380ms según la sintonía activa
            setInterval(() => {
                bulbs.forEach((item, idx) => {
                    let isOn = false;
                    if (mode === 0) {
                        // Todas encendidas con suave respiro
                        isOn = true;
                    } else if (mode === 1) {
                        // Intercaladas (pares e impares alternando)
                        isOn = (idx % 2) === (step % 2);
                    } else if (mode === 2) {
                        // Efecto ola corriendo de izquierda a derecha
                        isOn = ((idx - step) % 3 + 3) % 3 === 0 || ((idx - step) % 3 + 3) % 3 === 1;
                    } else {
                        // Parpadeo festivo en bloques de dos
                        isOn = (Math.floor(idx / 2) % 2) === (step % 2);
                    }
                    setBulbState(item, isOn);
                });
                step++;
            }, 380);
        }

        if (document.readyState === 'complete') {
            initSnowAnimation();
            initChristmasLights();
        } else {
            window.addEventListener('load', () => {
                initSnowAnimation();
                initChristmasLights();
            });
        }
    </script>
</body>
</html>