// Descarga las fuentes variables (woff2) a public/assets/fonts/ para autoalojarlas.
// Ejecutar UNA vez con red disponible: node scripts/descargar-fuentes.mjs
// Si no hay red, el sitio usa los fallbacks del stack (ver resources/scss/_tokens.scss).
import { mkdirSync, writeFileSync } from 'node:fs';
import { join } from 'node:path';

const dest = join(process.cwd(), 'public', 'assets', 'fonts');
mkdirSync(dest, { recursive: true });

// Fuentes variables desde el CDN de jsDelivr (@fontsource). Solo en build, no en runtime.
const fuentes = {
  // Quicksand: tipografia oficial de BioTour para CUERPOS (brandboard Agencia Maun).
  'quicksand-variable.woff2':
    'https://cdn.jsdelivr.net/npm/@fontsource-variable/quicksand@5.0.20/files/quicksand-latin-wght-normal.woff2',
  // Oswald: condensada para TITULOS (sustituto libre de "Roc Grotesk Compressed", comercial).
  'oswald-variable.woff2':
    'https://cdn.jsdelivr.net/npm/@fontsource-variable/oswald@5.0.18/files/oswald-latin-wght-normal.woff2',
  'inter-variable.woff2':
    'https://cdn.jsdelivr.net/npm/@fontsource-variable/inter@5.0.18/files/inter-latin-wght-normal.woff2',
  'fraunces-variable.woff2':
    'https://cdn.jsdelivr.net/npm/@fontsource-variable/fraunces@5.0.21/files/fraunces-latin-wght-normal.woff2',
  'caveat-variable.woff2':
    'https://cdn.jsdelivr.net/npm/@fontsource-variable/caveat@5.0.19/files/caveat-latin-wght-normal.woff2',
};

let ok = 0;
for (const [nombre, url] of Object.entries(fuentes)) {
  try {
    const r = await fetch(url);
    if (!r.ok) throw new Error('HTTP ' + r.status);
    const buf = Buffer.from(await r.arrayBuffer());
    writeFileSync(join(dest, nombre), buf);
    console.log('  ok', nombre, (buf.length / 1024).toFixed(0) + ' KB');
    ok++;
  } catch (e) {
    console.warn('  ! no se pudo descargar', nombre, '-', e.message);
  }
}
console.log(ok + '/' + Object.keys(fuentes).length + ' fuentes descargadas.');
if (ok === 0) console.log('Sin red: el sitio usara las fuentes de sistema (fallback). Ver docs/TODO.md B.2.');
