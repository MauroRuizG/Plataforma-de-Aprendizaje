<!DOCTYPE html>
<html lang="es">
    <head>
        <meta charset="utf-8">
        <meta name="viewport" content="width=device-width, initial-scale=1">
        <title>Certificado - {{ $student->name }} - {{ $course->title }}</title>

        <!-- Tailwind CSS -->
        @vite(['resources/css/app.css'])

        <style>
            /* Optimizaciones específicas para impresión */
            @media print {
                @page {
                    size: landscape;
                    margin: 0;
                }
                body {
                    -webkit-print-color-adjust: exact;
                    print-color-adjust: exact;
                    background-color: white !important;
                }
                .no-print {
                    display: none !important;
                }
                .print-container {
                    border: none !important;
                    box-shadow: none !important;
                    margin: 0 !important;
                    padding: 4rem !important;
                    width: 100vw !important;
                    height: 100vh !important;
                    display: flex !important;
                    flex-direction: column !important;
                    justify-content: center !important;
                }
            }
        </style>
    </head>
    <body class="bg-zinc-100 dark:bg-zinc-950 text-zinc-900 dark:text-zinc-150 min-h-screen flex items-center justify-center p-4">
        
        <!-- Botón superior para imprimir manualmente (invisible al imprimir) -->
        <div class="no-print absolute top-6 flex gap-3">
            <button onclick="window.print()" class="cursor-pointer inline-flex items-center justify-center rounded-md bg-indigo-650 px-4 py-2 text-sm font-semibold text-white shadow-xs hover:bg-indigo-500 transition-colors">
                🖨️ Imprimir / Guardar como PDF
            </button>
            <button onclick="window.close()" class="cursor-pointer inline-flex items-center justify-center rounded-md bg-white border border-zinc-300 dark:border-zinc-700 px-4 py-2 text-sm font-semibold text-zinc-700 dark:text-zinc-300 hover:bg-zinc-50 dark:hover:bg-zinc-800 transition-colors">
                Cerrar Ventana
            </button>
        </div>

        <!-- Contenedor del Certificado (Formato Horizontal Carta) -->
        <div class="print-container w-[1123px] h-[794px] bg-white dark:bg-zinc-900 border-[16px] border-zinc-800 dark:border-zinc-950 p-16 shadow-2xl relative flex flex-col justify-between overflow-hidden">
            
            <!-- Borde interior dorado/ámbar decorativo -->
            <div class="absolute inset-4 border-2 border-amber-500 pointer-events-none"></div>
            
            <!-- Decoraciones de esquinas clásicas -->
            <div class="absolute top-6 left-6 w-8 h-8 border-t-4 border-l-4 border-amber-500"></div>
            <div class="absolute top-6 right-6 w-8 h-8 border-t-4 border-r-4 border-amber-500"></div>
            <div class="absolute bottom-6 left-6 w-8 h-8 border-b-4 border-l-4 border-amber-500"></div>
            <div class="absolute bottom-6 right-6 w-8 h-8 border-b-4 border-r-4 border-amber-500"></div>

            <!-- Encabezado del Certificado -->
            <div class="text-center mt-6">
                <p class="text-xs font-semibold tracking-widest text-zinc-500 dark:text-zinc-400 uppercase">
                    Sistema Educativo de Excelencia
                </p>
                <h1 class="text-4xl font-serif font-extrabold text-zinc-900 dark:text-white mt-1">
                    PLATAFORMA DE APRENDIZAJE
                </h1>
                <div class="h-[2px] w-24 bg-amber-500 mx-auto mt-4"></div>
            </div>

            <!-- Cuerpo del Certificado -->
            <div class="text-center my-6">
                <p class="text-md italic text-zinc-500 dark:text-zinc-400">
                    Otorga la presente constancia de acreditación a:
                </p>
                
                <h2 class="text-4xl font-bold text-indigo-700 dark:text-indigo-400 mt-4 tracking-wide font-sans">
                    {{ $student->name }}
                </h2>

                <p class="text-sm text-zinc-600 dark:text-zinc-350 max-w-2xl mx-auto mt-6 leading-relaxed">
                    Por haber cursado y acreditado satisfactoriamente la materia presencial de:
                </p>
                
                <h3 class="text-2xl font-semibold text-zinc-800 dark:text-white mt-2">
                    "{{ $course->title }}"
                </h3>

                <p class="text-xs text-zinc-500 dark:text-zinc-450 mt-6 leading-normal">
                    Impartido por el/la docente: <span class="font-medium text-zinc-700 dark:text-zinc-350">{{ $course->teacher->name }}</span>
                    <br>
                    Ubicación presencial: <span class="font-medium text-zinc-700 dark:text-zinc-350">{{ $course->location }}</span>
                    <br>
                    Horario de impartición: <span class="font-medium text-zinc-700 dark:text-zinc-350">{{ $course->schedule }}</span>
                </p>
            </div>

            <!-- Firmas y Fecha -->
            <div class="flex items-end justify-between px-12 mb-6">
                
                <!-- Firma Docente -->
                <div class="text-center w-64">
                    <div class="h-10 flex items-center justify-center">
                        <span class="font-serif italic text-lg text-zinc-450 dark:text-zinc-500 select-none">{{ $course->teacher->name }}</span>
                    </div>
                    <div class="border-t border-zinc-400 dark:border-zinc-700 pt-2">
                        <p class="text-sm font-bold text-zinc-800 dark:text-white">{{ $course->teacher->name }}</p>
                        <p class="text-xs text-zinc-400 dark:text-zinc-500 font-medium">Docente del Curso</p>
                    </div>
                </div>

                <!-- Sello Ficticio en el Centro -->
                <div class="relative flex items-center justify-center h-24 w-24">
                    <div class="absolute rounded-full border-4 border-dashed border-amber-500/20 h-24 w-24 flex items-center justify-center animate-spin duration-1000"></div>
                    <div class="rounded-full border-2 border-amber-500 bg-amber-50/30 h-20 w-20 flex flex-col items-center justify-center text-center p-2 dark:bg-amber-950/20">
                        <span class="text-[9px] font-bold text-amber-600 dark:text-amber-500 tracking-tighter uppercase leading-3">Sello Oficial</span>
                        <span class="text-[7px] text-zinc-400 dark:text-zinc-500 mt-0.5">{{ date('Y') }}</span>
                    </div>
                </div>

                <!-- Firma Director/Administrador o Fecha -->
                <div class="text-center w-64">
                    <div class="h-10 flex items-center justify-center">
                        <span class="font-serif italic text-lg text-zinc-450 dark:text-zinc-500 select-none">Acreditado</span>
                    </div>
                    <div class="border-t border-zinc-400 dark:border-zinc-700 pt-2">
                        <p class="text-sm font-bold text-zinc-800 dark:text-white">
                            {{ $enrollment->pivot->certified_at ? \Carbon\Carbon::parse($enrollment->pivot->certified_at)->format('d/m/Y') : date('d/m/Y') }}
                        </p>
                        <p class="text-xs text-zinc-400 dark:text-zinc-500 font-medium">Fecha de Acreditación</p>
                    </div>
                </div>

            </div>

        </div>

        <!-- Script de Auto-impresión -->
        <script>
            window.addEventListener('DOMContentLoaded', () => {
                // Pequeña espera para asegurar que las fuentes y estilos terminen de cargar
                setTimeout(() => {
                    window.print();
                }, 500);
            });
        </script>
    </body>
</html>
