// Copia los assets de terceros desde node_modules a public/assets/vendor/
// para servirlos localmente (sin CDN). Ejecutar con: npm run copy:vendor
import { mkdirSync, copyFileSync, existsSync, cpSync } from 'node:fs';
import { dirname, join } from 'node:path';

const raiz = process.cwd();
const dest = join(raiz, 'public', 'assets', 'vendor');

function copiar(origen, destinoRel) {
  const o = join(raiz, 'node_modules', origen);
  const d = join(dest, destinoRel);
  if (!existsSync(o)) {
    console.warn('  ! no encontrado:', origen);
    return;
  }
  mkdirSync(dirname(d), { recursive: true });
  copyFileSync(o, d);
  console.log('  ok', destinoRel);
}

function copiarDir(origen, destinoRel) {
  const o = join(raiz, 'node_modules', origen);
  const d = join(dest, destinoRel);
  if (!existsSync(o)) { console.warn('  ! no encontrado:', origen); return; }
  mkdirSync(d, { recursive: true });
  cpSync(o, d, { recursive: true });
  console.log('  ok', destinoRel + '/');
}

console.log('Copiando vendor a public/assets/vendor/ ...');

// Bootstrap JS (offcanvas, dropdown, modal, tabs)
copiar('bootstrap/dist/js/bootstrap.bundle.min.js', 'bootstrap/bootstrap.bundle.min.js');

// Lucide (iconos generales, sin logos de marca)
copiar('lucide/dist/umd/lucide.min.js', 'lucide/lucide.min.js');

// Font Awesome Free (solo set brands: WhatsApp, Instagram, TikTok, Facebook, YouTube)
copiar('@fortawesome/fontawesome-free/css/fontawesome.min.css', 'fontawesome/css/fontawesome.min.css');
copiar('@fortawesome/fontawesome-free/css/brands.min.css', 'fontawesome/css/brands.min.css');
copiar('@fortawesome/fontawesome-free/webfonts/fa-brands-400.woff2', 'fontawesome/webfonts/fa-brands-400.woff2');
copiar('@fortawesome/fontawesome-free/webfonts/fa-brands-400.ttf', 'fontawesome/webfonts/fa-brands-400.ttf');

// Chart.js (graficos del panel)
copiar('chart.js/dist/chart.umd.js', 'chartjs/chart.umd.js');

// Leaflet (mapas) + CSS + imagenes de marcadores
copiar('leaflet/dist/leaflet.js', 'leaflet/leaflet.js');
copiar('leaflet/dist/leaflet.css', 'leaflet/leaflet.css');
copiarDir('leaflet/dist/images', 'leaflet/images');

console.log('Listo.');
