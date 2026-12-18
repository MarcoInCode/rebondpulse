# Rebond Pulse

Tema hijo de Hello Elementor con vídeo hero de 14s controlado por scroll (GSAP ScrollTrigger), cursor de cinema y campos ACF.

## Shortcode en Elementor

1. Crea una sección de **Ancho completo**.
2. En Diseño de la sección, deja el espacio entre columnas en **0** (Sin espacio entre columnas).
3. En el contenedor padre (sección y contenedor de Elementor), pon **Overflow: Visible**. Si queda en `hidden`, ScrollTrigger no puede fijar el bloque (`pin: true`) y el scrub se corta.
4. Evita el smooth-scroll propio de Elementor en esa sección y no envuelvas el vídeo en un contenedor con `overflow: hidden`.
5. Inserta un widget **Shortcode** (o HTML) con:

```text
[cinema_video]
```

Con vídeo explícito, sin leer ACF:

```text
[cinema_video src="https://rebondpulse.com/wp-content/uploads/hero-scroll-scrub.mp4" label="Scroll" scrub="true" pin="true" chapters="true"]
```

Atributos: `src`, `poster`, `label` (máx. 24 caracteres), `scrub`, `pin`, `chapters`. Si omites `src`, el shortcode usa el campo ACF `video_hero` del post actual (array con `url` o URL en texto).

El scroll recorre el vídeo de principio a fin (`scrub`), lo fija unos tres altos de viewport (`end: +=300%`) y cambia tres capítulos: Llegada (0–35%), Acción (36–72%) y Comunidad (73–100%).

## Vídeo

Coloca el master en `media-raw/` (esa carpeta no se sube a Git) y genera el archivo con keyframes cada 15 frames:

```bash
bash scripts/optimize-video.sh "media-raw/WhatsApp Video 2026-12-18 at 3.00.49 PM.mp4"
```

Salida: `wp-content/themes/hello-theme-child-master/assets/video/hero-scroll-scrub.mp4`.

Sube ese MP4 a la mediateca y asígnalo a `video_hero`, o pásalo en `src`. GSAP y ScrollTrigger 3.12.5 van en local en `assets/vendor/gsap/` para no depender de un CDN.

## ACF Free

El tema registra los tipos `destino` y `paquetes`, las taxonomías `zona` y `tipo_paquete`, y carga los grupos en `acf-json/` con ACF Free 6.8. El campo de vídeo se llama `video_hero` en los dos tipos. El itinerario del paquete es un campo WYSIWYG: ACF Free no tiene Repeater.

El HTML de Elementor (home, destinos Sevilla, Barcelona, Benidorm, Cádiz y Mojácar) no se modifica. El shortcode `[cinema_video]` se inserta aparte, en una sección de ancho completo.

## Backup

`backup-wp/rebondpulse-com-20261218-acf-free.wpress` es el export original más el tema hijo, ACF Free, el vídeo optimizado y las cabeceras de byte-range para MP4/WebM. El `.wpress` original se conserva. Ninguno de los dos entra en Git.
