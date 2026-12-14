/* ==========================================================================
   Ajustes medianos 2026 · Gráficas de barras (R07 Proyectos, R10 PNFH)
   Usa Chart.js 4 (window.Chart4) sin reemplazar el Chart.js 1 del sitio,
   que siguen usando las gráficas circulares y otras páginas.
   Recibe los datos en el mismo formato que ya generaba el PHP para Chart.js 1
   ({ labels: [...], datasets: [{ label, fillColor, data }] }).
   ========================================================================== */
(function (window) {
	'use strict';

	var esMovil = function () { return window.matchMedia('(max-width: 767px)').matches; };

	// Formato colombiano, sin redondear: conserva todos los decimales que tenga el dato.
	var formatoCompleto = function (v) {
		if (v === null || v === undefined || isNaN(v)) return '';
		return Number(v).toLocaleString('es-CO', { maximumFractionDigits: 20 });
	};

	// Eje Y en celular: notación compacta solo en las etiquetas del eje (no afecta los valores consultados).
	var formatoEje = function (v) {
		var n = Math.abs(v);
		if (n >= 1e12) return (v / 1e12).toLocaleString('es-CO', { maximumFractionDigits: 1 }) + ' B';
		if (n >= 1e9) return (v / 1e9).toLocaleString('es-CO', { maximumFractionDigits: 1 }) + ' mil M';
		if (n >= 1e6) return (v / 1e6).toLocaleString('es-CO', { maximumFractionDigits: 1 }) + ' M';
		return Number(v).toLocaleString('es-CO', { maximumFractionDigits: 2 });
	};

	// Parte una etiqueta larga en varias líneas de máximo "max" caracteres.
	var partirEtiqueta = function (texto, max) {
		var palabras = String(texto || '').split(/\s+/), lineas = [], linea = '';
		palabras.forEach(function (p) {
			if ((linea + ' ' + p).trim().length > max && linea) { lineas.push(linea); linea = p; }
			else { linea = (linea + ' ' + p).trim(); }
		});
		if (linea) lineas.push(linea);
		return lineas.length > 1 ? lineas : (lineas[0] || '');
	};

	var capitalizar = function (t) {
		t = String(t || '');
		return t.charAt(0).toUpperCase() + t.slice(1);
	};

	/**
	 * Dibuja una gráfica de barras responsive con leyenda debajo.
	 * @param {string} canvasId  id del canvas existente.
	 * @param {object} datos     formato Chart.js 1 { labels, datasets[{label, fillColor, data}] }.
	 * @param {object} opciones  { etiquetaVacia: 'Sin clasificar' }
	 */
	window.asBarChart = function (canvasId, datos, opciones) {
		opciones = opciones || {};
		var Chart4 = window.Chart4;
		var canvas = document.getElementById(canvasId);
		if (!Chart4 || !canvas) return null;

		// Contenedor con alto fijo por dispositivo para que la gráfica no se aplaste en móvil.
		var contenedor = canvas.parentNode;
		contenedor.classList.add('as-grafica-barras');

		var numero = function (v) { return v === '' || v === null || v === undefined ? null : Number(v); };
		var datasets = datos.datasets || [];

		// R07: se depuran los grupos sin nombre cuyos valores son todos 0 o vacíos
		// (no corresponden a un dato real). Si un grupo sin nombre sí tiene datos,
		// se muestra como "Sin clasificar" para no ocultar información.
		var indices = [];
		(datos.labels || []).forEach(function (l, i) {
			var vacio = String(l === null || l === undefined ? '' : l).trim() === '';
			var sinDatos = datasets.every(function (d) { var v = numero((d.data || [])[i]); return !v; });
			if (!(vacio && sinDatos)) indices.push(i);
		});

		var etiquetas = indices.map(function (i) {
			var l = datos.labels[i];
			var t = String(l === null || l === undefined ? '' : l).trim();
			return t === '' ? (opciones.etiquetaVacia || 'Sin clasificar') : t;
		});

		var series = datasets.map(function (d) {
			return {
				label: capitalizar(d.label),
				data: indices.map(function (i) { return numero((d.data || [])[i]); }),
				backgroundColor: d.fillColor,
				borderColor: d.strokeColor || d.fillColor,
				borderWidth: 0,
				borderRadius: 2,
				maxBarThickness: 48
			};
		});

		// R10: con muchas categorías (p. ej. 24 departamentos) las barras verticales no
		// caben en celular; ahí la gráfica pasa a barras horizontales con alto según el número de filas.
		var horizontal = function () { return opciones.horizontal === true || (esMovil() && etiquetas.length > 8); };

		var opcionesChart = function () {
			var movil = esMovil(), horiz = horizontal();
			var ejeCategorias = {
				grid: { display: false },
				ticks: {
					autoSkip: false,
					maxRotation: 0,
					minRotation: 0,
					font: { size: movil ? 10 : 12 },
					callback: function (valor, indice) {
						return partirEtiqueta(etiquetas[indice], horiz ? 16 : (movil ? 11 : 18));
					}
				}
			};
			var ejeValores = {
				beginAtZero: true,
				ticks: {
					// Menos etiquetas en celular; la escala no cambia.
					maxTicksLimit: movil ? (horiz ? 4 : 5) : 9,
					font: { size: movil ? 10 : 12 },
					callback: function (v) { return movil ? formatoEje(v) : formatoCompleto(v); }
				}
			};
			return {
				indexAxis: horiz ? 'y' : 'x',
				responsive: true,
				maintainAspectRatio: false,
				interaction: { mode: 'index', axis: horiz ? 'y' : 'x', intersect: false },
				plugins: {
					legend: {
						display: opciones.sinLeyenda !== true,
						position: 'bottom',
						align: movil ? 'start' : 'center',
						labels: { boxWidth: 14, boxHeight: 14, padding: movil ? 10 : 18, font: { size: movil ? 12 : 13 } }
					},
					tooltip: {
						callbacks: {
							title: function (items) { return items.length ? etiquetas[items[0].dataIndex] : ''; },
							label: function (ctx) { return ' ' + ctx.dataset.label + ': ' + formatoCompleto(ctx.raw); }
						}
					}
				},
				scales: horiz ? { y: ejeCategorias, x: ejeValores } : { x: ejeCategorias, y: ejeValores }
			};
		};

		var ajustarAlto = function () {
			// Alto por fila en horizontal; si no, el alto fijo del CSS (.as-grafica-barras).
			contenedor.style.height = horizontal() ? (etiquetas.length * 26 * Math.max(1, series.length * 0.7) + 90) + 'px' : '';
		};

		var crear = function () {
			ajustarAlto();
			return new Chart4(canvas, { type: 'bar', data: { labels: etiquetas, datasets: series }, options: opcionesChart() });
		};
		var grafica = crear();

		// Al cruzar el breakpoint se vuelve a crear (cambian orientación, letra y cortes de línea).
		var eraMovil = esMovil();
		window.addEventListener('resize', function () {
			if (esMovil() !== eraMovil) {
				eraMovil = esMovil();
				grafica.destroy();
				grafica = crear();
			}
		});
		return grafica;
	};
})(window);

/* R08: en las leyendas de las gráficas circulares se quitan los ítems sin nombre
   (programa vacío, sin datos), que solo mostraban el punto de color. */
document.addEventListener('DOMContentLoaded', function () {
	Array.prototype.forEach.call(document.querySelectorAll('.as-leyenda li'), function (li) {
		if (!li.textContent.trim()) li.parentNode.removeChild(li);
	});
});
