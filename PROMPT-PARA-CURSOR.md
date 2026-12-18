# Prompt Maestro para Ejecutar en Cursor Agent (Hello Elementor + Rebond Pulse)

Pega este bloque en **Cursor Composer / Agent** (`Ctrl+I` o `Cmd+I`) después de descomprimir este paquete en tu carpeta de trabajo y colocar tus archivos de `docs-contexto/` (`rebond-pulse-resumen-proyecto.md`, `rebond-pulse-acf-estructura.md`, `acf-destino.json`, `acf-paquetes.json`) y tu video de 14s en `media-raw/`:

```text
Analiza todos los archivos en `docs-contexto/` (`rebond-pulse-resumen-proyecto.md`, `rebond-pulse-acf-estructura.md`, `acf-destino.json`, `acf-paquetes.json`) junto con el tema hijo de Hello Elementor ya estructurado en `wp-content/themes/hello-theme-child-master/`.

Realiza las siguientes acciones paso a paso:
1. Lee `rebond-pulse-resumen-proyecto.md` y `rebond-pulse-acf-estructura.md` para verificar los nombres exactos de los Custom Post Types (`destino`, `paquetes`), taxonomías y campos ACF.
2. Copia `acf-destino.json` y `acf-paquetes.json` dentro de `wp-content/themes/hello-theme-child-master/acf-json/` para que Hello Elementor Child los sincronice automáticamente con ACF Pro.
3. Ajusta en `wp-content/themes/hello-theme-child-master/inc/cinema-video-secure-cors.php` el nombre exacto del campo ACF de video si difiere de `video_hero` según `acf-destino.json` y `acf-paquetes.json`.
4. Descarga `gsap.min.js` y `ScrollTrigger.min.js` (v3.12.5) en `wp-content/themes/hello-theme-child-master/assets/vendor/gsap/` para ejecución 100% local sin bloqueos CORS ni CSP externos.
5. Si existe un video en `media-raw/`, ejecuta `bash scripts/optimize-video.sh` con FFmpeg para generar `hero-scroll-scrub.mp4` con keyframes cada 15 frames.
6. Documenta en un `README.md` cómo insertar el shortcode `[cinema_video]` en una sección de Elementor (Ancho completo, Sin espacio entre columnas, `overflow: visible` en el contenedor padre para no romper `pin: true` de ScrollTrigger).
7. Inicializa el repositorio Git (`git init -b main`), verifica con `git status` que `.gitignore` excluya archivos pesados/sensibles, crea el commit inicial y súbelo a GitHub (`gh repo create` o al remoto que te indique).
```
