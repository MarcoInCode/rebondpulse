#!/usr/bin/env bash
# Transcodifica el video de 14s de Rebond Pulse con keyframes cada 15 frames para scroll fluido
set -e
INPUT="${1:-media-raw/hero-scroll-raw.mp4}"
OUTPUT="wp-content/themes/hello-theme-child-master/assets/video/hero-scroll-scrub.mp4"

mkdir -p "$(dirname "$OUTPUT")"
ffmpeg -y -i "$INPUT" -c:v libx264 -crf 20 -g 15 -keyint_min 15 -sc_threshold 0 -movflags +faststart -pix_fmt yuv420p -an "$OUTPUT"
echo "Video optimizado generado en: $OUTPUT"
