/* ==========================================================================
   A·AS-8 · G14 · Plantilla de Proyectos: gráficas administrables.
   Lee el JSON de cada <script class="pp-grafica-datos"> y dibuja con Chart.js 4
   (window.Chart4). Barras: reutiliza asBarChart (R07/R10, ajustes-graficas.js),
   que ya resuelve el móvil. Dona: Chart.js 4 con leyenda lateral o inferior.
   Los valores se muestran completos, sin redondear decimales.
   ========================================================================== */
(function (window, document) {
	'use strict';

	var PALETA = ['#B4E800', '#00C2D1', '#6C9BFF', '#FFE200', '#2DBE3C', '#00A0A6', '#FF8A3D', '#8C6DFF'];
	var esMovil = function () { return window.matchMedia('(max-width: 767px)').matches; };
	var formato = function (v) {
		if (v === null || v === undefined || isNaN(v)) return '';
		return Number(v).toLocaleString('es-CO', { maximumFractionDigits: 20 });
	};

	var dona = function (canvas, g) {
		var Chart4 = window.Chart4;
		var colores = g.etiquetas.map(function (e, i) { return g.colores[i] || PALETA[i % PALETA.length]; });
		var datos = g.series[0].datos;
		var total = datos.reduce(function (a, v) { return a + (Number(v) || 0); }, 0);
		var crear = function () {
			return new Chart4(canvas, {
				type: 'doughnut',
				data: { labels: g.etiquetas, datasets: [{ data: datos, backgroundColor: colores, borderWidth: 0 }] },
				options: {
					responsive: true,
					maintainAspectRatio: false,
					cutout: '45%',
					plugins: {
						legend: { position: esMovil() ? 'bottom' : 'right', labels: { boxWidth: 12, boxHeight: 12, usePointStyle: true, padding: 12, font: { size: 13 } } },
						tooltip: {
							callbacks: {
								label: function (ctx) {
									var pct = total ? ' (' + formato(Math.round(ctx.raw / total * 1000) / 10) + ' %)' : '';
									return ' ' + ctx.label + ': ' + formato(ctx.raw) + pct;
								}
							}
						}
					}
				}
			});
		};
		var graf = crear();
		var eraMovil = esMovil();
		window.addEventListener('resize', function () {
			if (esMovil() !== eraMovil) { eraMovil = esMovil(); graf.destroy(); graf = crear(); }
		});
	};

	var barras = function (canvas, g) {
		if (!window.asBarChart) return;
		var unaSerie = g.series.length === 1;
		var datasets = g.series.map(function (s, k) {
			return {
				label: s.nombre || '',
				fillColor: unaSerie ? g.etiquetas.map(function (e, i) { return g.colores[i] || s.color || PALETA[i % PALETA.length]; }) : (s.color || PALETA[k % PALETA.length]),
				data: s.datos
			};
		});
		// Una sola serie sin nombre: la leyenda no aporta
		window.asBarChart(canvas.id, { labels: g.etiquetas, datasets: datasets }, { horizontal: g.tipo === 'barras_h', sinLeyenda: unaSerie && !g.series[0].nombre });
	};


	var linea = function (canvas, g, relleno) {
		var Chart4 = window.Chart4;
		var datasets = g.series.map(function (s, k) {
			var col = s.color || PALETA[k % PALETA.length];
			return {
				label: s.nombre || ('Serie ' + (k + 1)),
				data: s.datos,
				borderColor: col,
				backgroundColor: relleno ? col + '33' : col,
				fill: !!relleno,
				tension: 0.3,
				pointRadius: 3,
				borderWidth: 2
			};
		});
		new Chart4(canvas, {
			type: 'line',
			data: { labels: g.etiquetas, datasets: datasets },
			options: {
				responsive: true,
				maintainAspectRatio: false,
				plugins: {
					legend: { position: esMovil() ? 'bottom' : 'top', labels: { boxWidth: 12, padding: 10, font: { size: 13 } } },
					tooltip: { callbacks: { label: function (ctx) { return ' ' + (ctx.dataset.label ? ctx.dataset.label + ': ' : '') + formato(ctx.raw); } } }
				},
				scales: {
					y: { beginAtZero: true, ticks: { callback: function (v) { return formato(v); } } },
					x: { ticks: { maxRotation: esMovil() ? 45 : 0, autoSkip: true } }
				}
			}
		});
	};

	var apiladas = function (canvas, g) {
		var Chart4 = window.Chart4;
		var datasets = g.series.map(function (s, k) {
			var col = s.color || PALETA[k % PALETA.length];
			return { label: s.nombre || ('Serie ' + (k + 1)), data: s.datos, backgroundColor: col, borderWidth: 0 };
		});
		new Chart4(canvas, {
			type: 'bar',
			data: { labels: g.etiquetas, datasets: datasets },
			options: {
				responsive: true,
				maintainAspectRatio: false,
				plugins: {
					legend: { position: esMovil() ? 'bottom' : 'top', labels: { boxWidth: 12, padding: 10, font: { size: 13 } } },
					tooltip: { callbacks: { label: function (ctx) { return ' ' + (ctx.dataset.label ? ctx.dataset.label + ': ' : '') + formato(ctx.raw); } } }
				},
				scales: {
					x: { stacked: true, ticks: { maxRotation: esMovil() ? 45 : 0, autoSkip: true } },
					y: { stacked: true, beginAtZero: true, ticks: { callback: function (v) { return formato(v); } } }
				}
			}
		});
	};


	var circular = function (canvas, g, tipo) {
		var Chart4 = window.Chart4;
		var colores = g.etiquetas.map(function (e, i) { return g.colores[i] || g.series[0].color || PALETA[i % PALETA.length]; });
		var datos = g.series[0].datos;
		var chartType = tipo === 'pastel' ? 'pie' : (tipo === 'polar' ? 'polarArea' : 'radar');
		var opts = {
			responsive: true,
			maintainAspectRatio: false,
			plugins: {
				legend: { position: esMovil() ? 'bottom' : 'right', labels: { boxWidth: 12, boxHeight: 12, padding: 10, font: { size: 13 } } },
				tooltip: { callbacks: { label: function (ctx) { return ' ' + ctx.label + ': ' + formato(ctx.raw); } } }
			}
		};
		if (chartType === 'radar') {
			opts.scales = { r: { beginAtZero: true, ticks: { callback: function (v) { return formato(v); } } } };
		}
		new Chart4(canvas, {
			type: chartType,
			data: { labels: g.etiquetas, datasets: [{ data: datos, backgroundColor: chartType === 'radar' ? (colores[0] + '33') : colores, borderColor: chartType === 'radar' ? colores[0] : colores, borderWidth: chartType === 'radar' ? 2 : 0, pointBackgroundColor: colores }] },
			options: opts
		});
	};

	var iniciar = function () {
		if (!window.Chart4) return;
		Array.prototype.forEach.call(document.querySelectorAll('script.pp-grafica-datos'), function (s) {
			var canvas = document.getElementById(s.getAttribute('data-canvas'));
			var g;
			try { g = JSON.parse(s.textContent); } catch (e) { return; }
			if (!canvas || !g || !g.series || !g.series.length) return;
			if (g.tipo === 'dona') dona(canvas, g);
			else if (g.tipo === 'linea') linea(canvas, g, false);
			else if (g.tipo === 'area') linea(canvas, g, true);
			else if (g.tipo === 'barras_apiladas') apiladas(canvas, g);
			else if (g.tipo === 'radar' || g.tipo === 'polar' || g.tipo === 'pastel') circular(canvas, g, g.tipo);
			else barras(canvas, g);
		});
	};

	if (document.readyState === 'loading') document.addEventListener('DOMContentLoaded', iniciar); else iniciar();
})(window, document);
