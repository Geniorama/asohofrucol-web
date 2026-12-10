<h4><?php echo __("Editar Inversion"); ?></h4>

<form id="inversiones-editando" name="inversiones-editando" class="form-horizontal" method="post" action="<?php echo PATO; ?>inversiones/editando/<?php echo $this->valor[0]; ?>/" enctype="multipart/form-data">

	<div class="row">
		<div class="col-12">&nbsp;</div>
	</div>

	<div class="row">
		<div class="col-12">


			<div class="form-group row">
				<label for="ano" class="col-2"><?php echo __("Año"); ?></label>
				<div class="col-7"><input id="ano" name="ano" type="text" value="<?php echo $sale->fields["ano"]; ?>" class="form-control" data-placement="right" data-original-title="<?php echo __("Dato requerido"); ?>" data-content="<?php echo __("Por favor escriba el Año"); ?>" /></div>
			</div>

			<center>
				<h1>Resultados de Ejecución FNFH
			</center>
			</h1>
			<div class="form-group row">
				<label for="numProyectosAsofrucol" class="col-2"><?php echo __("Número de Proyectos Asohofrucol"); ?></label>
				<div class="col-7">
					<input id="numProyectosAsofrucol" name="numProyectosAsofrucol" type="text" value="<?php echo $sale->fields["numProyectosAsofrucol"]; ?>" class="form-control" data-placement="right" data-original-title="<?php echo __("Dato requerido"); ?>" data-content="<?php echo __("Por favor escriba el numProyectosAsofrucol"); ?>" onKeyPress="return notxt(event)" />
				</div>
			</div>


			<div class="form-group row">
				<label for="numProyectosOtros" class="col-2"><?php echo __("Número de Proyectos Otros"); ?></label>
				<div class="col-7">

					<input id="numProyectosOtros" name="numProyectosOtros" type="text" value="<?php echo $sale->fields["numProyectosAsofrucol"]; ?>" class="form-control" data-placement="right" data-original-title="<?php echo __("Dato requerido"); ?>" data-content="<?php echo __("Por favor escriba el numProyectosOtros"); ?>" onKeyPress="return notxt(event)" />
				</div>
			</div>


			<div class="form-group row">
				<label for="areaIntervenidaha" class="col-2"><?php echo __("Área intervenida ha"); ?></label>
				<div class="col-7"><input id="areaIntervenidaha" name="areaIntervenidaha" type="text" value="<?php echo $sale->fields["areaIntervenidaha"]; ?>" class="form-control" data-placement="right" data-original-title="<?php echo __("Dato requerido"); ?>" data-content="<?php echo __("Por favor escriba la Área intervenida ha"); ?>" onKeyPress="return notxt(event)" /></div>
			</div>


			<div class="form-group row">
				<label for="beneficiarios" class="col-2"><?php echo __("Beneficiarios"); ?></label>
				<div class="col-7"><input id="beneficiarios" name="beneficiarios" type="text" value="<?php echo $sale->fields["beneficiarios"]; ?>" class="form-control" data-placement="right" data-original-title="<?php echo __("Dato requerido"); ?>" data-content="<?php echo __("Por favor escriba el Beneficiarios"); ?>" onKeyPress="return notxt(event)" /></div>
			</div>


			<div class="form-group row">
				<label for="municipios" class="col-2"><?php echo __("Municipios"); ?></label>
				<div class="col-7"><input id="municipios" name="municipios" type="text" value="<?php echo $sale->fields["municipios"]; ?>" class="form-control" data-placement="right" data-original-title="<?php echo __("Dato requerido"); ?>" data-content="<?php echo __("Por favor escriba el Municipios"); ?>" /></div>
			</div>


			<div class="form-group row">
				<label for="departamentos" class="col-2"><?php echo __("Departamentos"); ?></label>
				<div class="col-7"><input id="departamentos" name="departamentos" type="text" value="<?php echo $sale->fields["departamentos"]; ?>" class="form-control" data-placement="right" data-original-title="<?php echo __("Dato requerido"); ?>" data-content="<?php echo __("Por favor escriba el Departamento"); ?>" /></div>
			</div>


			<div class="form-group row">
				<label for="valorfnfh" class="col-2"><?php echo __("Valor de los proyectos  FNFH"); ?></label>
				<div class="col-7"><input id="valorfnfh" name="valorfnfh" type="text" value="<?php echo $sale->fields["valorfnfh"]; ?>" class="form-control" data-placement="right" data-original-title="<?php echo __("Dato requerido"); ?>" data-content="<?php echo __("Por favor escriba el valorfnfh"); ?>" /></div>
			</div>


			<div class="form-group row">
				<label for="valorotros" class="col-2"><?php echo __("Valor de los proyectos  Otros"); ?></label>
				<div class="col-7"><input id="valorotros" name="valorotros" type="text" value="<?php echo $sale->fields["valorotros"]; ?>" class="form-control" data-placement="right" data-original-title="<?php echo __("Dato requerido"); ?>" data-content="<?php echo __("Por favor escriba el valorotros"); ?>" /></div>
			</div>


			<div class="form-group row">
				<label for="objetivosfnfh" class="col-2"><?php echo __("Objetivos del FNFH (separados por comas)"); ?></label>
				<div class="col-7"><input id="objetivosfnfh" name="objetivosfnfh" type="text" value="<?php echo $sale->fields["valorotros"]; ?>" class="form-control" data-placement="right" data-original-title="<?php echo __("Dato requerido"); ?>" data-content="<?php echo __("Por favor escriba el objetivosfnfh"); ?>" /></textarea></div>
			</div>

			<center>
				<h1>Resultados Desarrollo Tecnológico
			</center>
			</h1>
			<div class="form-group row">
				<label for="visitasat" class="col-2"><?php echo __("Visitas AT realizadas"); ?></label>
				<div class="col-7"><input id="visitasat" name="visitasat" type="text" value="<?php echo $sale->fields["visitasat"]; ?>" class="form-control" data-placement="right" data-original-title="<?php echo __("Dato requerido"); ?>" data-content="<?php echo __("Por favor escriba el Visitas AT realizadas"); ?>" onKeyPress="return notxt(event)" /></div>
			</div>


			<div class="form-group row">
				<label for="productoresasistenciatecnica" class="col-2"><?php echo __("Productores con asistencia técnica"); ?></label>
				<div class="col-7"><input id="productoresasistenciatecnica" name="productoresasistenciatecnica" type="text" value="<?php echo $sale->fields["productoresasistenciatecnica"]; ?>" class="form-control" data-placement="right" data-original-title="<?php echo __("Dato requerido"); ?>" data-content="<?php echo __("Por favor escriba la Productores con asistencia técnica"); ?>" onKeyPress="return notxt(event)" /></div>
			</div>


			<div class="form-group row">
				<label for="tallerestecnicos" class="col-2"><?php echo __("Talleres técnicos"); ?></label>
				<div class="col-7"><input id="tallerestecnicos" name="tallerestecnicos" type="text" value="<?php echo $sale->fields["tallerestecnicos"]; ?>" class="form-control" data-placement="right" data-original-title="<?php echo __("Dato requerido"); ?>" data-content="<?php echo __("Por favor escriba el Talleres técnicos"); ?>" onKeyPress="return notxt(event)" /></div>
			</div>


			<div class="form-group row">
				<label for="entregakitspba" class="col-2"><?php echo __("Entrega de kits PBA-Insumos"); ?></label>
				<div class="col-7"><input id="entregakitspba" name="entregakitspba" type="text" value="<?php echo $sale->fields["entregakitspba"]; ?>" class="form-control" data-placement="right" data-original-title="<?php echo __("Dato requerido"); ?>" data-content="<?php echo __("Por favor escriba el Entrega de kits PBA-Insumos"); ?>" onKeyPress="return notxt(event)" /></div>
			</div>


			<div class="form-group row">
				<label for="gruposeca" class="col-2"><?php echo __("Grupos ECA conformados"); ?></label>
				<div class="col-7"><input id="gruposeca" name="gruposeca" type="text" value="<?php echo $sale->fields["gruposeca"]; ?>" class="form-control" data-placement="right" data-original-title="<?php echo __("Dato requerido"); ?>" data-content="<?php echo __("Por favor escriba el Grupos ECA conformados"); ?>" onKeyPress="return notxt(event)" /></div>
			</div>


			<div class="form-group row">
				<label for="diascampo" class="col-2"><?php echo __("Días de campo"); ?></label>
				<div class="col-7">
					<input id="diascampo" name="diascampo" type="text" value="<?php echo $sale->fields["diascampo"]; ?>" class="form-control" data-placement="right" data-original-title="<?php echo __("Dato requerido"); ?>" data-content="<?php echo __("Por favor escriba el diascampo"); ?>" onKeyPress="return notxt(event)" />
				</div>
			</div>


			<div class="form-group row">
				<label for="girastecnicas" class="col-2"><?php echo __("Giras técnicas"); ?></label>
				<div class="col-7"><input id="girastecnicas" name="girastecnicas" type="text" value="<?php echo $sale->fields["girastecnicas"]; ?>" class="form-control" data-placement="right" data-original-title="<?php echo __("Dato requerido"); ?>" data-content="<?php echo __("Por favor escriba el girastecnicas"); ?>" onKeyPress="return notxt(event)" /></div>
			</div>


			<div class="form-group row">
				<label for="eventoscapacitacion" class="col-2"><?php echo __("Eventos de capacitación"); ?></label>
				<div class="col-7"><input id="eventoscapacitacion" name="eventoscapacitacion" type="text" value="<?php echo $sale->fields["eventoscapacitacion"]; ?>" class="form-control" data-placement="right" data-original-title="<?php echo __("Dato requerido"); ?>" data-content="<?php echo __("Por favor escriba el eventoscapacitacion"); ?>" onKeyPress="return notxt(event)" /></div>
			</div>


			<div class="form-group row">
				<label for="incrementoareas" class="col-2"><?php echo __("Incremento de áreas"); ?></label>
				<div class="col-7"><input id="incrementoareas" name="incrementoareas" type="text" value="<?php echo $sale->fields["incrementoareas"]; ?>" class="form-control" data-placement="right" data-original-title="<?php echo __("Dato requerido"); ?>" data-content="<?php echo __("Por favor escriba el Incremento de áreas"); ?>" /></div>
			</div>


			<div class="form-group row">
				<label for="peoductoresrendimiento" class="col-2"><?php echo __("Productores que incrementan rendimiento"); ?></label>
				<div class="col-7"><input id="peoductoresrendimiento" name="peoductoresrendimiento" type="text" value="<?php echo $sale->fields["peoductoresrendimiento"]; ?>" class="form-control" data-placement="right" data-original-title="<?php echo __("Dato requerido"); ?>" data-content="<?php echo __("Por favor escriba el Productores que incrementan rendimiento"); ?>" /></div>
			</div>


			<div class="form-group row">
				<label for="modelostecnologicos" class="col-2"><?php echo __("Modelos tecnológicos"); ?></label>
				<div class="col-7"><input id="modelostecnologicos" name="modelostecnologicos" type="text" value="<?php echo $sale->fields["modelostecnologicos"]; ?>" class="form-control" data-placement="right" data-original-title="<?php echo __("Dato requerido"); ?>" data-content="<?php echo __("Por favor escriba el modelostecnologicos"); ?>" /></div>
			</div>


			<div class="form-group row">
				<label for="parcelasdemostrativas" class="col-2"><?php echo __("Parcelas demostrativas"); ?></label>
				<div class="col-7"><input id="parcelasdemostrativas" name="parcelasdemostrativas" type="text" value="<?php echo $sale->fields["parcelasdemostrativas"]; ?>" class="form-control" data-placement="right" data-original-title="<?php echo __("Dato requerido"); ?>" data-content="<?php echo __("Por favor escriba el Parcelas demostrativas"); ?>" /></div>
			</div>


			<div class="form-group row">
				<label for="prediosenprocesos" class="col-2"><?php echo __("Predios en procesos: implementación BPA"); ?></label>
				<div class="col-7"><input id="prediosenprocesos" name="prediosenprocesos" type="text" value="<?php echo $sale->fields["prediosenprocesos"]; ?>" class="form-control" data-placement="right" data-original-title="<?php echo __("Dato requerido"); ?>" data-content="<?php echo __("Por favor escriba el Predios en procesos: implementación BPA"); ?>" /></div>
			</div>


			<div class="form-group row">
				<label for="prediosdeaguacate" class="col-2"><?php echo __("Predios de aguacate monitoreados"); ?></label>
				<div class="col-7"><input id="prediosdeaguacate" name="prediosdeaguacate" type="text" value="<?php echo $sale->fields["prediosdeaguacate"]; ?>" class="form-control" data-placement="right" data-original-title="<?php echo __("Dato requerido"); ?>" data-content="<?php echo __("Por favor escriba el Predios de aguacate monitoreados"); ?>" /></div>
			</div>


			<div class="form-group row">
				<label for="estudios" class="col-2"><?php echo __("Estudios"); ?></label>
				<div class="col-7"><textarea id="estudios" name="estudios" class="form-control" data-placement="right" data-original-title="<?php echo __("Dato requerido"); ?>" data-content="<?php echo __("Por favor escriba el Estudios"); ?>"><?php echo $sale->fields["estudios"]; ?></textarea></div>
			</div>

			<div class="form-group row">
				<label for="img" class="col-2"><?php echo __("Imagen Estudios"); ?></label>
				<div class="col-6"><input type="file" id="imgestudios" name="imgestudios" accept="image/*" /></div>
				<div class="col-2"><?php if (isset($sale->fields["imgestudios"]) && !empty($sale->fields["imgestudios"])) { ?><img src="<?php echo $sale->fields["imgestudios"]; ?>" class="img-fluid" /><?php } else {
																																																			echo "No hay imagen";
																																																		} ?></div>
			</div>


			<div class="form-group row">
				<label for="bparesolucionespredios" class="col-2"><?php echo __("BPA Resoluciones 30021 Predios"); ?></label>
				<div class="col-7"><input id="bparesolucionespredios" name="bparesolucionespredios" type="text" value="<?php echo $sale->fields["bparesolucionespredios"]; ?>" class="form-control" data-placement="right" data-original-title="<?php echo __("Dato requerido"); ?>" data-content="<?php echo __("Por favor escriba el BPA Resoluciones 30021 Predios"); ?>" /></div>
			</div>


			<div class="form-group row">
				<label for="bparesolucioneshectareas" class="col-2"><?php echo __("BPA Resoluciones 30021 Hectáreas"); ?></label>
				<div class="col-7"><input id="bparesolucioneshectareas" name="bparesolucioneshectareas" type="text" value="<?php echo $sale->fields["bparesolucioneshectareas"]; ?>" class="form-control" data-placement="right" data-original-title="<?php echo __("Dato requerido"); ?>" data-content="<?php echo __("Por favor escriba el BPA Resoluciones 30021 Hectáreas"); ?>" /></div>
			</div>


			<div class="form-group row">
				<label for="localgappredios" class="col-2"><?php echo __("Local GAP Predios"); ?></label>
				<div class="col-7"><input id="localgappredios" name="localgappredios" type="text" value="<?php echo $sale->fields["localgappredios"]; ?>" class="form-control" data-placement="right" data-original-title="<?php echo __("Dato requerido"); ?>" data-content="<?php echo __("Por favor escriba el Local GAP Predios"); ?>" /></div>
			</div>


			<div class="form-group row">
				<label for="localgaphectareas" class="col-2"><?php echo __("Local GAP Hectáreas"); ?></label>
				<div class="col-7"><input id="localgaphectareas" name="localgaphectareas" type="text" value="<?php echo $sale->fields["localgaphectareas"]; ?>" class="form-control" data-placement="right" data-original-title="<?php echo __("Dato requerido"); ?>" data-content="<?php echo __("Por favor escriba el Local GAP Hectáreas"); ?>" /></div>
			</div>


			<div class="form-group row">
				<label for="certificacionorganicospredios" class="col-2"><?php echo __("Certificación Orgánicos Predios"); ?></label>
				<div class="col-7"><input id="certificacionorganicospredios" name="certificacionorganicospredios" type="text" value="<?php echo $sale->fields["certificacionorganicospredios"]; ?>" class="form-control" data-placement="right" data-original-title="<?php echo __("Dato requerido"); ?>" data-content="<?php echo __("Por favor escriba el Certificación Orgánicos Predios"); ?>" /></div>
			</div>


			<div class="form-group row">
				<label for="certificacionorganicoshectareas" class="col-2"><?php echo __("Certificación Orgánicos Hectáreas"); ?></label>
				<div class="col-7"><input id="certificacionorganicoshectareas" name="certificacionorganicoshectareas" type="text" value="<?php echo $sale->fields["certificacionorganicoshectareas"]; ?>" class="form-control" data-placement="right" data-original-title="<?php echo __("Dato requerido"); ?>" data-content="<?php echo __("Por favor escriba el Certificación Orgánicos Hectáreas"); ?>" /></div>
			</div>


			<div class="form-group row">
				<label for="porcentajecertificaciones" class="col-2"><?php echo __("Certificaciones representadas"); ?></label>
				<div class="col-7"><input id="porcentajecertificaciones" name="porcentajecertificaciones" type="text" value="<?php echo $sale->fields["porcentajecertificaciones"]; ?>" class="form-control" data-placement="right" data-original-title="<?php echo __("Dato requerido"); ?>" data-content="<?php echo __("Por favor escriba el Certificaciones representadas"); ?>" /></div>
			</div>


			<div class="form-group row">
				<label for="texticertificaciones" class="col-2"><?php echo __("Texto Certificaciones representadas"); ?></label>
				<div class="col-7"><textarea id="texticertificaciones" name="texticertificaciones" class="form-control" data-placement="right" data-original-title="<?php echo __("Dato requerido"); ?>" data-content="<?php echo __("Por favor escriba el Texto Certificaciones representadas"); ?>"><?php echo $sale->fields["texticertificaciones"]; ?></textarea></div>
			</div>


			<div class="form-group row">
				<label for="lineasproductivas" class="col-2"><?php echo __("Líneas productivas (separadas por comas)"); ?></label>
				<div class="col-7"><input id="lineasproductivas" name="lineasproductivas" type="text" value="<?php echo $sale->fields["lineasproductivas"]; ?>" class="form-control" data-placement="right" data-original-title="<?php echo __("Dato requerido"); ?>" data-content="<?php echo __("Por favor escriba lineasproductivas"); ?>" /></div>
			</div>


			<div class="form-group row">
				<label for="img" class="col-2"><?php echo __("Imagen Líneas productivas"); ?></label>
				<div class="col-6"><input type="file" id="imglineas" name="imglineas" accept="image/*" /></div>
				<div class="col-2"><?php if (isset($sale->fields["imglineas"]) && !empty($sale->fields["imglineas"])) { ?><img src="<?php echo $sale->fields["imglineas"]; ?>" class="img-fluid" /><?php } else {
																																																	echo "No hay imagen";
																																																} ?></div>
			</div>



			<div class="form-group row">
				<label for="fnfhmillones" class="col-2"><?php echo __("Proyectos en Millones"); ?></label>
				<div class="col-7"><input id="fnfhmillones" name="fnfhmillones" type="text" value="<?php echo $sale->fields["fnfhmillones"]; ?>" class="form-control" data-placement="right" data-original-title="<?php echo __("Dato requerido"); ?>" data-content="<?php echo __("Por favor escriba el Proyectos en Millones"); ?>" /></div>
			</div>


			<div class="form-group row">
				<label for="otrosmillones" class="col-2"><?php echo __("Proyectos en Millones Otros"); ?></label>
				<div class="col-7"><input id="otrosmillones" name="otrosmillones" type="text" value="<?php echo $sale->fields["otrosmillones"]; ?>" class="form-control" data-placement="right" data-original-title="<?php echo __("Dato requerido"); ?>" data-content="<?php echo __("Por favor escriba el Proyectos en Millones Otros"); ?>" /></div>
			</div>

			<center>
				<h1>Mercadeo y Comercialización
			</center>
			</h1>
			<div class="form-group row">
				<label for="organizaacionesatendidas" class="col-2"><?php echo __("Organizaciones atendidas"); ?></label>
				<div class="col-7"><input id="organizaacionesatendidas" name="organizaacionesatendidas" type="text" value="<?php echo $sale->fields["organizaacionesatendidas"]; ?>" class="form-control" data-placement="right" data-original-title="<?php echo __("Dato requerido"); ?>" data-content="<?php echo __("Por favor escriba el Organizaciones atendidas"); ?>" /></div>
			</div>


			<div class="form-group row">
				<label for="diagnosticoideo" class="col-2"><?php echo __("Diagnóstico iDEO organizaciones"); ?></label>
				<div class="col-7"><input id="diagnosticoideo" name="diagnosticoideo" type="text" value="<?php echo $sale->fields["diagnosticoideo"]; ?>" class="form-control" data-placement="right" data-original-title="<?php echo __("Dato requerido"); ?>" data-content="<?php echo __("Por favor escriba el Diagnóstico iDEO organizaciones"); ?>" /></div>
			</div>


			<div class="form-group row">
				<label for="tallerdefortalecimiento" class="col-2"><?php echo __("Talleres de fortalecimiento"); ?></label>
				<div class="col-7"><input id="tallerdefortalecimiento" name="tallerdefortalecimiento" type="text" value="<?php echo $sale->fields["tallerdefortalecimiento"]; ?>" class="form-control" data-placement="right" data-original-title="<?php echo __("Dato requerido"); ?>" data-content="<?php echo __("Por favor escriba el Talleres de fortalecimiento"); ?>" /></div>
			</div>


			<div class="form-group row">
				<label for="planesdefortalecimiento" class="col-2"><?php echo __("Planes de fortalecimiento"); ?></label>
				<div class="col-7"><input id="planesdefortalecimiento" name="planesdefortalecimiento" type="text" value="<?php echo $sale->fields["planesdefortalecimiento"]; ?>" class="form-control" data-placement="right" data-original-title="<?php echo __("Dato requerido"); ?>" data-content="<?php echo __("Por favor escriba el Planes de fortalecimiento"); ?>" /></div>
			</div>


			<div class="form-group row">
				<label for="ventanacional" class="col-2"><?php echo __("Venta Conjunta Nacional"); ?></label>
				<div class="col-7"><input id="ventanacional" name="ventanacional" type="text" value="<?php echo $sale->fields["ventanacional"]; ?>" class="form-control" data-placement="right" data-original-title="<?php echo __("Dato requerido"); ?>" data-content="<?php echo __("Por favor escriba el Venta Conjunta Nacional"); ?>" /></div>
			</div>


			<div class="form-group row">
				<label for="ventainternacional" class="col-2"><?php echo __("Venta Conjunta Internacional"); ?></label>
				<div class="col-7"><input id="ventainternacional" name="ventainternacional" type="text" value="<?php echo $sale->fields["ventainternacional"]; ?>" class="form-control" data-placement="right" data-original-title="<?php echo __("Dato requerido"); ?>" data-content="<?php echo __("Por favor escriba el Venta Conjunta Internacional"); ?>" /></div>
			</div>


			<div class="form-group row">
				<label for="cuotaparafiscal" class="col-2"><?php echo __("Recaudo de la Cuota Parafiscal"); ?></label>
				<div class="col-7"><input id="cuotaparafiscal" name="cuotaparafiscal" type="text" value="<?php echo $sale->fields["cuotaparafiscal"]; ?>" class="form-control" data-placement="right" data-original-title="<?php echo __("Dato requerido"); ?>" data-content="<?php echo __("Por favor escriba el Recaudo de la Cuota Parafiscal"); ?>" /></div>
			</div>


			<div class="form-group row">
				<label for="organizacionesaguacatemango" class="col-2"><?php echo __("Organizaciones aguacate y mango"); ?></label>
				<div class="col-7"><input id="organizacionesaguacatemango" name="organizacionesaguacatemango" type="text" value="<?php echo $sale->fields["organizacionesaguacatemango"]; ?>" class="form-control" data-placement="right" data-original-title="<?php echo __("Dato requerido"); ?>" data-content="<?php echo __("Por favor escriba el Organizaciones aguacate y mango"); ?>" /></div>
			</div>


			<div class="form-group row">
				<label for="certificacionesprodpredios" class="col-2"><?php echo __("Global G.A.P. Predios"); ?></label>
				<div class="col-7"><input id="certificacionesprodpredios" name="certificacionesprodpredios" type="text" value="<?php echo $sale->fields["certificacionesprodpredios"]; ?>" class="form-control" data-placement="right" data-original-title="<?php echo __("Dato requerido"); ?>" data-content="<?php echo __("Por favor escriba el Global G.A.P. Predios"); ?>" /></div>
			</div>


			<div class="form-group row">
				<label for="certificacionesprodhectareas" class="col-2"><?php echo __("Global G.A.P. Hectáreas"); ?></label>
				<div class="col-7"><input id="certificacionesprodhectareas" name="certificacionesprodhectareas" type="text" value="<?php echo $sale->fields["certificacionesprodhectareas"]; ?>" class="form-control" data-placement="right" data-original-title="<?php echo __("Dato requerido"); ?>" data-content="<?php echo __("Por favor escriba el Global G.A.P. Hectáreas"); ?>" /></div>
			</div>


			<div class="form-group row">
				<label for="registropredioexportado" class="col-2"><?php echo __("Registro Predio Exportado"); ?></label>
				<div class="col-7"><input id="registropredioexportado" name="registropredioexportado" type="text" value="<?php echo $sale->fields["registropredioexportado"]; ?>" class="form-control" data-placement="right" data-original-title="<?php echo __("Dato requerido"); ?>" data-content="<?php echo __("Por favor escriba el Registro Predio Exportado"); ?>" /></div>
			</div>


			<div class="form-group row">
				<label for="registrohecareaexportado" class="col-2"><?php echo __("Registro Predio Exportado Hectáreas"); ?></label>
				<div class="col-7"><input id="registrohecareaexportado" name="registrohecareaexportado" type="text" value="<?php echo $sale->fields["registrohecareaexportado"]; ?>" class="form-control" data-placement="right" data-original-title="<?php echo __("Dato requerido"); ?>" data-content="<?php echo __("Por favor escriba el Registro Predio Exportado Hectáreas"); ?>" /></div>
			</div>


			<div class="form-group row">
				<label for="proyectomillonesfnfh" class="col-2"><?php echo __("Proyectos en Millones FNFH"); ?></label>
				<div class="col-7"><input id="proyectomillonesfnfh" name="proyectomillonesfnfh" type="text" value="<?php echo $sale->fields["proyectomillonesfnfh"]; ?>" class="form-control" data-placement="right" data-original-title="<?php echo __("Dato requerido"); ?>" data-content="<?php echo __("Por favor escriba el Proyectos en Millones FNFH"); ?>" /></div>
			</div>


			<div class="form-group row">
				<label for="proyectomillonesotros" class="col-2"><?php echo __("Proyectos en Millones FNFH Otros"); ?></label>
				<div class="col-7"><input id="proyectomillonesotros" name="proyectomillonesotros" type="text" value="<?php echo $sale->fields["proyectomillonesotros"]; ?>" class="form-control" data-placement="right" data-original-title="<?php echo __("Dato requerido"); ?>" data-content="<?php echo __("Por favor escriba el Proyectos en Millones FNFH Otros"); ?>" /></div>
			</div>


			<div class="form-group row">
				<label for="adecuacion1" class="col-2"><?php echo __("Adecuación de Plantas Agroindustriales 1"); ?></label>
				<div class="col-7"><textarea id="adecuacion1" name="adecuacion1" class="form-control" data-placement="right" data-original-title="<?php echo __("Dato requerido"); ?>" data-content="<?php echo __("Por favor escriba el Adecuación de Plantas Agroindustriales 1"); ?>"><?php echo $sale->fields["adecuacion1"]; ?></textarea></div>
			</div>


			<div class="form-group row">
				<label for="adecuacion2" class="col-2"><?php echo __("Adecuación de Plantas Agroindustriales 2"); ?></label>
				<div class="col-7"><textarea id="adecuacion2" name="adecuacion2" class="form-control" data-placement="right" data-original-title="<?php echo __("Dato requerido"); ?>" data-content="<?php echo __("Por favor escriba el Adecuación de Plantas Agroindustriales 2"); ?>"><?php echo $sale->fields["adecuacion2"]; ?></textarea></div>
			</div>


			<div class="form-group row">
				<label for="adecuacion3" class="col-2"><?php echo __("Adecuación de Plantas Agroindustriales 3"); ?></label>
				<div class="col-7"><textarea id="adecuacion3" name="adecuacion3" class="form-control" data-placement="right" data-original-title="<?php echo __("Dato requerido"); ?>" data-content="<?php echo __("Por favor escriba el Adecuación de Plantas Agroindustriales 3"); ?>"><?php echo $sale->fields["adecuacion3"]; ?></textarea></div>
			</div>


			<div class="form-group row">
				<label for="adecuacion4" class="col-2"><?php echo __("Adecuación de Plantas Agroindustriales 4"); ?></label>
				<div class="col-7"><textarea id="adecuacion4" name="adecuacion4" class="form-control" data-placement="right" data-original-title="<?php echo __("Dato requerido"); ?>" data-content="<?php echo __("Por favor escriba el Adecuación de Plantas Agroindustriales 4"); ?>"><?php echo $sale->fields["adecuacion4"]; ?></textarea></div>
			</div>


			<div class="form-group row">
				<label for="adecuacion5" class="col-2"><?php echo __("Adecuación de Plantas Agroindustriales 5"); ?></label>
				<div class="col-7"><textarea id="adecuacion5" name="adecuacion5" class="form-control" data-placement="right" data-original-title="<?php echo __("Dato requerido"); ?>" data-content="<?php echo __("Por favor escriba el Adecuación de Plantas Agroindustriales 5"); ?>"><?php echo $sale->fields["adecuacion5"]; ?></textarea></div>
			</div>


			<div class="form-group row">
				<label for="adecuacion6" class="col-2"><?php echo __("Adecuación de Plantas Agroindustriales 6"); ?></label>
				<div class="col-7"><textarea id="adecuacion6" name="adecuacion6" class="form-control" data-placement="right" data-original-title="<?php echo __("Dato requerido"); ?>" data-content="<?php echo __("Por favor escriba el Adecuación de Plantas Agroindustriales 6"); ?>"><?php echo $sale->fields["adecuacion6"]; ?></textarea></div>
			</div>

			<center>
				<h1>Área Económica y Difusión de Información
			</center>
			</h1>
			<div class="form-group row">
				<label for="numrevistas" class="col-2"><?php echo __("Numero de Revistas"); ?></label>
				<div class="col-7"><input id="numrevistas" name="numrevistas" type="text" value="<?php echo $sale->fields["numrevistas"]; ?>" class="form-control" data-placement="right" data-original-title="<?php echo __("Dato requerido"); ?>" data-content="<?php echo __("Por favor escriba el Numero de Revistas"); ?>" /></div>
			</div>



			<div class="form-group row">
				<label for="img" class="col-2"><?php echo __("Imagen Proyectos"); ?></label>
				<div class="col-6"><input type="file" id="imgproyectos" name="imgproyectos" accept="image/*" /></div>
				<div class="col-2"><?php if (isset($sale->fields["imgproyectos"]) && !empty($sale->fields["imgproyectos"])) { ?><img src="<?php echo $sale->fields["imgproyectos"]; ?>" class="img-fluid" /><?php } else {
																																																			echo "No hay imagen";
																																																		} ?></div>
			</div>


			<div class="form-group row">
				<div class="col-2"><a class="btn btn-secondary btn-block mt-2" href="<?php echo PATO.MODULO; ?>"><i class="fas fa-chevron-left"></i>&nbsp;&nbsp;<?php echo __("Volver"); ?></a></div>
				<div class="col-5"><button type="submit" class="btn btn-primary btn-block mt-2" data-loading-text="Verificando..."><i class="fas fa-save"></i>&nbsp;&nbsp;<?php echo __("Guardar"); ?></button></div>
			</div>

		</div>
	</div>

</form>

<script type="application/javascript">
	var pavem = 0;
	$(function() {

		$("#inversiones-editando").submit(function() {
			var err = 0;
			$(".has-error").removeClass("has-error");
			$(".popover").hide();
			$("[type=submit]").button("loading");


			if (err == 0) {
				return true;
			} else {
				$("[type=submit]").button("reset");
				return false;
			}
		});
	});
</script>