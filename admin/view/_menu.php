<?php if($_SESSION['JC_Perfil'] == 100){ ?>
	<li class="nav-item">
		<a class="nav-link<?php if(MODULO == "admins")echo ' active'; ?>" href="<?php echo PATO; ?>admins/">
			<i class="fas fa-user-shield nav-icon"></i>
			<p><?php echo __("Administradores"); ?></p>
		</a>
	</li>
	<li class="nav-item">
		<a class="nav-link<?php if(MODULO == "perfiles")echo ' active'; ?>" href="<?php echo PATO; ?>perfiles/">
			<i class="fas fa-user-shield nav-icon"></i>
			<p><?php echo __("Perfiles"); ?></p>
		</a>
	</li>
	<li class="nav-item">
		<a class="nav-link<?php if(MODULO == "usuarios")echo ' active'; ?>" href="<?php echo PATO; ?>usuarios/">
			<i class="fas fa-user nav-icon"></i>
			<p><?php echo __("Usuarios"); ?></p>
		</a>
	</li>
	<li class="nav-item">
		<a class="nav-link<?php if(MODULO == "configuraciones")echo ' active'; ?>" href="<?php echo PATO; ?>configuraciones/">
			<i class="fas fa-link nav-icon"></i>
			<p><?php echo __("Vinculos"); ?></p>
		</a>
	</li>
	<li class="nav-item dropdown">
		<a class="nav-link dropdown-toggle" href="#" role="button" data-toggle="dropdown" aria-expanded="false"><i class="fas fa-child nav-icon"></i> Niños</a>
		<div class="dropdown-menu" style="background-color:#666;">
			<a class="dropdown-item<?php if(MODULO == "recetas")echo ' active'; ?>" style="color:#EEE;" href="<?php echo PATO; ?>recetas/"></i><?php echo __("Recetas Divertidas"); ?></a>
		</div>
	</li>
	<li class="nav-item dropdown">
		<a class="nav-link dropdown-toggle" href="#" role="button" data-toggle="dropdown" aria-expanded="false"><i class="fas fa-female nav-icon"></i> Mujeres</a>
		<div class="dropdown-menu" style="background-color:#666;">
			<a class="dropdown-item<?php if(MODULO == "mrurales")echo ' active'; ?>" style="color:#EEE;" href="<?php echo PATO; ?>mrurales/"></i><?php echo __("Mujeres Rurales"); ?></a>
			<a class="dropdown-item<?php if(MODULO == "mprotagonistas")echo ' active'; ?>" style="color:#EEE;" href="<?php echo PATO; ?>mprotagonistas/"><?php echo __("Mujeres Protagonistas"); ?></a>
			<a class="dropdown-item<?php if(MODULO == "mujeresatendidas")echo ' active'; ?>" style="color:#EEE;" href="<?php echo PATO; ?>mujeresatendidas/"><?php echo __("Mujeres Atendidas"); ?></a>
			<a class="dropdown-item<?php if(MODULO == "mujerestrabajan")echo ' active'; ?>" style="color:#EEE;" href="<?php echo PATO; ?>mujerestrabajan/"><?php echo __("Mujeres que Trabajan"); ?></a>
		</div>
	</li>
<?php } ?>

<?php if(($_SESSION['JC_Perfil'] ?? 0) == 100 || ($_SESSION['perfil_id'] ?? 0) == 7){ ?>

<li class="nav-item dropdown">
    <a class="nav-link dropdown-toggle" href="#" role="button" data-toggle="dropdown" aria-expanded="false">
        <i class="fas fa-child nav-icon"></i> Niños
    </a>
    <div class="dropdown-menu" style="background-color:#666;">
        <a class="dropdown-item<?php if(MODULO == "recetas") echo ' active'; ?>" 
           style="color:#EEE;" 
           href="<?php echo PATO; ?>recetas/">
           <?php echo __("Recetas Divertidas"); ?>
        </a>
    </div>
</li>

<li class="nav-item dropdown">
    <a class="nav-link dropdown-toggle" href="#" role="button" data-toggle="dropdown" aria-expanded="false">
        <i class="fas fa-female nav-icon"></i> Mujeres
    </a>
    <div class="dropdown-menu" style="background-color:#666;">
        <a class="dropdown-item<?php if(MODULO == "mrurales") echo ' active'; ?>" style="color:#EEE;" href="<?php echo PATO; ?>mrurales/">
            <?php echo __("Mujeres Rurales"); ?>
        </a>
        <a class="dropdown-item<?php if(MODULO == "mprotagonistas") echo ' active'; ?>" style="color:#EEE;" href="<?php echo PATO; ?>mprotagonistas/">
            <?php echo __("Mujeres Protagonistas"); ?>
        </a>
        <a class="dropdown-item<?php if(MODULO == "mujeresatendidas") echo ' active'; ?>" style="color:#EEE;" href="<?php echo PATO; ?>mujeresatendidas/">
            <?php echo __("Mujeres Atendidas"); ?>
        </a>
        <a class="dropdown-item<?php if(MODULO == "mujerestrabajan") echo ' active'; ?>" style="color:#EEE;" href="<?php echo PATO; ?>mujerestrabajan/">
            <?php echo __("Mujeres que Trabajan"); ?>
        </a>
    </div>
</li>

<?php } ?>









<li class="nav-item">
	<a class="nav-link<?php if(MODULO == "contenidos")echo ' active'; ?>" href="<?php echo PATO; ?>contenidos/">
		<i class="fas fa-file-code nav-icon"></i>
		<p><?php echo __("Contenidos"); ?></p>
	</a>
</li>
<?php if($_SESSION['JC_Perfil'] == 100 or $_SESSION['home'] == 1){ ?>
	<li class="nav-item">
		<a class="nav-link<?php if(MODULO == "aliados")echo ' active'; ?>" href="<?php echo PATO; ?>aliados/">
			<i class="fas fa-user-friends nav-icon"></i>
			<p><?php echo __("Nuestros aliados"); ?></p>
		</a>
	</li>
<?php } ?>
<li class="nav-item">
	<a class="nav-link<?php if(MODULO == "archivosGenerales")echo ' active'; ?>" href="<?php echo PATO; ?>archivosGenerales/">
		<i class="fas fa-file nav-icon"></i>
		<p><?php echo __("Archivos Generales"); ?></p>
	</a>
</li>
<?php if ( (($_SESSION['JC_Perfil'] ?? 0) == 100)
        || (($_SESSION['agricultura'] ?? 0) == 1)
        || (($_SESSION['proyectos']   ?? 0) == 1)
        || (($_SESSION['perfil_id']   ?? 0) == 7) ) { ?>
    <li class="nav-item">
        <a class="nav-link<?php if(MODULO == "archivosAgricultura") echo ' active'; ?>"
           href="<?php echo PATO; ?>archivosAgricultura/">
            <i class="fas fa-seedling nav-icon"></i>
            <p><?php echo __("Archivos Agricultura"); ?></p>
        </a>
    </li>
<?php } ?>



		<!-- correccion para linea error es Undefined index:-->

<!--<?php if($_SESSION['JC_Perfil'] == 100 || $_SESSION['agricultura'] == 1 || $_SESSION['proyectos'] == 1 || $_SESSION['perfil_id'] == 7){ ?>
	<li class="nav-item">
		<a class="nav-link<?php if(MODULO == "archivosAgricultura")echo ' active'; ?>" href="<?php echo PATO; ?>archivosAgricultura/">
			<i class="fas fa-seedling nav-icon"></i>
			<p><?php echo __("Archivos Agricultura"); ?></p>
		</a>
	</li>
<?php } ?>-->





<?php if($_SESSION['JC_Perfil'] == 100 or $_SESSION['recaudo'] == 1){ ?>
	<li class="nav-item">
		<a class="nav-link<?php if(MODULO == "leyesydecretos")echo ' active'; ?>" href="<?php echo PATO; ?>leyesydecretos/">
			<i class="fas fa-file nav-icon"></i>
			<p><?php echo __("Leyes y Decretos"); ?></p>
		</a>
	</li>
<?php } ?>
<?php if($_SESSION['JC_Perfil'] == 100 or $_SESSION['trabaje'] == 1){ ?>
	<li class="nav-item">
		<a class="nav-link<?php if(MODULO == "archivosconvocatorias")echo ' active'; ?>" href="<?php echo PATO; ?>archivosconvocatorias/">
			<i class="fas fa-file nav-icon"></i>
			<p><?php echo __("Archivos Convocatorias"); ?></p>
		</a>
	</li>
<?php } ?>
<?php if($_SESSION['JC_Perfil'] == 100 or $_SESSION['proyectos'] == 1){ ?>
	<li class="nav-item">
		<a class="nav-link<?php if(MODULO == "informeproyectos")echo ' active'; ?>" href="<?php echo PATO; ?>informeproyectos/">
			<i class="fas fa-file nav-icon"></i>
			<p><?php echo __("Seguimiento y Control"); ?></p>
		</a>
	</li>
<?php } ?>
<?php if($_SESSION['JC_Perfil'] == 100 or $_SESSION['proyectos'] == 1){ ?>
	<li class="nav-item">
		<a class="nav-link<?php if(MODULO == "estadisticas" && PROCESO == "agregarproyectosplano")echo ' active'; ?>" href="<?php echo PATO; ?>estadisticas/agregarproyectosplano/">
			<i class="fas fa-file nav-icon"></i>
			<p><?php echo __("Reporte Proyectos"); ?></p>
		</a>
	</li>
<?php } ?>
<?php if($_SESSION['JC_Perfil'] == 100 or $_SESSION['pnfh'] == 1 or $_SESSION['contactenos'] == 1){ ?>
	<li class="nav-item">
		<a class="nav-link<?php if(MODULO == "directoriooficinas")echo ' active'; ?>" href="<?php echo PATO; ?>directoriooficinas/">
			<i class="fas fa-map-marker nav-icon"></i>
			<p><?php echo __("Directorio de Oficinas"); ?></p>
		</a>
	</li>
<?php } ?>
<?php if($_SESSION['JC_Perfil'] == 100 or $_SESSION['pnfh'] == 1 or $_SESSION['contactenos'] == 1){ ?>
	<li class="nav-item">
		<a class="nav-link<?php if(MODULO == "mapas")echo ' active'; ?>" href="<?php echo PATO; ?>mapas/">
			<i class="fas fa-map-marker nav-icon"></i>
			<p><?php echo __("Mapas PNFH"); ?></p>
		</a>
	</li>
<?php } ?>
<?php if($_SESSION['JC_Perfil'] == 100 or $_SESSION['pnfh'] == 1){ ?>
	<li class="nav-item">
		<a class="nav-link<?php if(MODULO == "estadisticas" && PROCESO == "agregarareasplano")echo ' active'; ?>" href="<?php echo PATO; ?>estadisticas/agregarareasplano/">
			<i class="fas fa-map-marker nav-icon"></i>
			<p><?php echo __("Áreas atendidas"); ?></p>
		</a>
	</li>
<?php } ?>
<?php if($_SESSION['JC_Perfil'] == 100 or $_SESSION['pnfh'] == 1){ ?>
	<li class="nav-item">
		<a class="nav-link<?php if(MODULO == "estadisticas" && PROCESO == "agregararcaracteplano")echo ' active'; ?>" href="<?php echo PATO; ?>estadisticas/agregararcaracteplano/">
			<i class="fas fa-map-marker nav-icon"></i>
			<p><?php echo __("Caract. de Productores"); ?></p>
		</a>
	</li>
<?php } ?>
<?php if($_SESSION['JC_Perfil'] == 100 or $_SESSION['contactenos'] == 1){ ?>
	<li class="nav-item">
		<a class="nav-link<?php if(MODULO == "asodirectorios")echo ' active'; ?>" href="<?php echo PATO; ?>asodirectorios/">
			<i class="fas fa-map-marker nav-icon"></i>
			<p><?php echo __("Directorio asohofrucol"); ?></p>
		</a>
	</li>
<?php } ?>
<?php if($_SESSION['JC_Perfil'] == 100 or $_SESSION['leytrasparencia'] == 1){ ?>
	<li class="nav-item">
		<a class="nav-link<?php if(MODULO == "directoriocompletos")echo ' active'; ?>" href="<?php echo PATO; ?>directoriocompletos/">
			<i class="fas fa-map-marker nav-icon"></i>
			<p><?php echo __("Directorio + Completo"); ?></p>
		</a>
	</li>
<?php } ?>
<?php if($_SESSION['JC_Perfil'] == 100 or $_SESSION['recaudo'] == 1){ ?>
	<li class="nav-item">
		<a class="nav-link<?php if(MODULO == "preguntasfrecuentes")echo ' active'; ?>" href="<?php echo PATO; ?>preguntasfrecuentes/">
			<i class="fas fa-question nav-icon"></i>
			<p><?php echo __("Preguntas Frecuentes"); ?></p>
		</a>
	</li>
<?php } ?>
<?php if($_SESSION['JC_Perfil'] == 100 or $_SESSION['recaudo'] == 1){ ?>
	<li class="nav-item">
		<a class="nav-link<?php if(MODULO == "certificados")echo ' active'; ?>" href="<?php echo PATO; ?>certificados/">
			<i class="fas fa-file nav-icon"></i>
			<p><?php echo __("Certificado de traslado"); ?></p>
		</a>
	</li>
<?php } ?>
<?php if($_SESSION['JC_Perfil'] == 100 or $_SESSION['recaudo'] == 1){ ?>
	<li class="nav-item">
		<a class="nav-link<?php if(MODULO == "instructivosyvideos")echo ' active'; ?>" href="<?php echo PATO; ?>instructivosyvideos/">
			<i class="fas fa-file nav-icon"></i>
			<p><?php echo __("Instructivos y Videos"); ?></p>
		</a>
	</li>
<?php } ?>
<?php if($_SESSION['JC_Perfil'] == 100 or $_SESSION['biblioteca'] == 1){ ?>
	<li class="nav-item">
		<a class="nav-link<?php if(MODULO == "videoypodcasts")echo ' active'; ?>" href="<?php echo PATO; ?>videoypodcasts/">
			<i class="fas fa-video nav-icon"></i>
			<p><?php echo __("Videos y podcast"); ?></p>
		</a>
	</li>
<?php } ?>
<?php if($_SESSION['JC_Perfil'] == 100 or $_SESSION['comasano'] == 1){ ?>
	<li class="nav-item">
		<a class="nav-link<?php if(MODULO == "comasanovideos")echo ' active'; ?>" href="<?php echo PATO; ?>comasanovideos/">
			<i class="fas fa-video nav-icon"></i>
			<p><?php echo __("Coma Sano Videos"); ?></p>
		</a>
	</li>
<?php } ?>
<?php if($_SESSION['JC_Perfil'] == 100 or $_SESSION['comasano'] == 1){ ?>
	<li class="nav-item">
		<a class="nav-link<?php if(MODULO == "comasanodocumentos")echo ' active'; ?>" href="<?php echo PATO; ?>comasanodocumentos/">
			<i class="fas fa-file nav-icon"></i>
			<p><?php echo __("Coma Sano Docs."); ?></p>
		</a>
	</li>
<?php } ?>
<?php if($_SESSION['JC_Perfil'] == 100 or $_SESSION['quienes'] == 1){ ?>
	<li class="nav-item">
		<a class="nav-link<?php if(MODULO == "juntadirectivanacionals")echo ' active'; ?>" href="<?php echo PATO; ?>juntadirectivanacionals/">
			<i class="fas fa-users nav-icon"></i>
			<p><?php echo __("Junta Directiva"); ?></p>
		</a>
	</li>
<?php } ?>
<?php if($_SESSION['JC_Perfil'] == 100 or $_SESSION['fnfh'] == 1){ ?>
	<li class="nav-item">
		<a class="nav-link<?php if(MODULO == "marcolegals")echo ' active'; ?>" href="<?php echo PATO; ?>marcolegals/">
			<i class="fas fa-file nav-icon"></i>
			<p><?php echo __("Marco Legal"); ?></p>
		</a>
	</li>
<?php } ?>
<?php if($_SESSION['JC_Perfil'] == 100 or $_SESSION['recaudo'] == 1){ ?>
	<li class="nav-item">
		<a class="nav-link<?php if(MODULO == "comunicados")echo ' active'; ?>" href="<?php echo PATO; ?>comunicados/">
			<i class="fas fa-file nav-icon"></i>
			<p><?php echo __("Comunicados"); ?></p>
		</a>
	</li>
<?php } ?>
<?php if($_SESSION['JC_Perfil'] == 100 or $_SESSION['fnfh'] == 1){ ?>
	<li class="nav-item">
		<a class="nav-link<?php if(MODULO == "formatos")echo ' active'; ?>" href="<?php echo PATO; ?>formatos/">
			<i class="fas fa-file nav-icon"></i>
			<p><?php echo __("Formatos de solicitudes"); ?></p>
		</a>
	</li>
<?php } ?>
<?php if($_SESSION['JC_Perfil'] == 100 or $_SESSION['fnfh'] == 1){ ?>
	<li class="nav-item">
		<a class="nav-link<?php if(MODULO == "inversiones")echo ' active'; ?>" href="<?php echo PATO; ?>inversiones/">
			<i class="fas fa-file nav-icon"></i>
			<p><?php echo __("Reporte Inversión"); ?></p>
		</a>
	</li>
<?php } ?>
<?php if($_SESSION['JC_Perfil'] == 100 or $_SESSION['fnfh'] == 1){ ?>
	<li class="nav-item">
		<a class="nav-link<?php if(MODULO == "estadisticas")echo ' active'; ?>" href="<?php echo PATO; ?>estadisticas/">
			<i class="fas fa-file nav-icon"></i>
			<p><?php echo __("Estadisticas del Sector"); ?></p>
		</a>
	</li>
<?php } ?>
<?php if($_SESSION['JC_Perfil'] == 100 or $_SESSION['leytrasparencia'] == 1){ ?>
	<li class="nav-item">
		<a class="nav-link<?php if(MODULO == "contractuals")echo ' active'; ?>" href="<?php echo PATO; ?>contractuals/">
			<i class="fas fa-file nav-icon"></i>
			<p><?php echo __("Archivos Leyes"); ?></p>
		</a>
	</li>
<?php } ?>
<?php if($_SESSION['JC_Perfil'] == 100 or $_SESSION['quienes'] == 1){ ?>
	<li class="nav-item">
		<a class="nav-link<?php if(MODULO == "comitesDepartamentales")echo ' active'; ?>" href="<?php echo PATO; ?>comitesDepartamentales/">
			<i class="fas fa-users nav-icon"></i>
			<p><?php echo __("Comites Departamen."); ?></p>
		</a>
	</li>
<?php } ?>
<?php if($_SESSION['JC_Perfil'] == 100 or $_SESSION['recaudo'] == 1){ ?>
	<li class="nav-item">
		<a class="nav-link<?php if(MODULO == "gestores")echo ' active'; ?>" href="<?php echo PATO; ?>gestores/">
			<i class="fas fa-users nav-icon"></i>
			<p><?php echo __("Gestores de recaudo"); ?></p>
		</a>
	</li>
<?php } ?>
<?php if($_SESSION['JC_Perfil'] == 100 or $_SESSION['recaudo'] == 1){ ?>
	<li class="nav-item">
		<a class="nav-link<?php if(MODULO == "frutas")echo ' active'; ?>" href="<?php echo PATO; ?>frutas/">
			<i class="fas fa-circle nav-icon"></i>
			<p><?php echo __("Frutas y Hortalizas"); ?></p>
		</a>
	</li>
<?php } ?>
<li class="nav-item">
	<a class="nav-link<?php if(MODULO == "bannershome")echo ' active'; ?>" href="<?php echo PATO; ?>bannershome/">
		<i class="fas fa-image nav-icon"></i>
		<p><?php echo __("Banners"); ?></p>
	</a>
</li>
<?php if($_SESSION['JC_Perfil'] == 100 or $_SESSION['biblioteca'] == 1){ ?>
	<li class="nav-item">
		<a class="nav-link<?php if(MODULO == "galerias")echo ' active'; ?>" href="<?php echo PATO; ?>galerias/">
			<i class="fas fa-image nav-icon"></i>
			<p><?php echo __("Galeria Imagenes"); ?></p>
		</a>
	</li>
<?php } ?>
<?php if($_SESSION['JC_Perfil'] == 100 or $_SESSION['home'] == 1){ ?>
	<li class="nav-item">
		<a class="nav-link<?php if(MODULO == "sliders")echo ' active'; ?>" href="<?php echo PATO; ?>sliders/">
			<i class="fas fa-image nav-icon"></i>
			<p><?php echo __("Sliders"); ?></p>
		</a>
	</li>
<?php } ?>
<?php if($_SESSION['JC_Perfil'] == 100 or $_SESSION['noticias'] == 1){ ?>
	<li class="nav-item">
		<a class="nav-link<?php if(MODULO == "noticias")echo ' active'; ?>" href="<?php echo PATO; ?>noticias/">
			<i class="fas fa-newspaper nav-icon"></i>
			<p><?php echo __("Noticias"); ?></p>
		</a>
	</li>
	<li class="nav-item">
		<a class="nav-link<?php if(MODULO == "eventos")echo ' active'; ?>" href="<?php echo PATO; ?>eventos/">
			<i class="fas fa-calendar nav-icon"></i>
			<p><?php echo __("Eventos"); ?></p>
		</a>
	</li>
	<li class="nav-item"><!-- A·AS-6 -->
		<a class="nav-link<?php if(MODULO == "menu")echo ' active'; ?>" href="<?php echo PATO; ?>menu/">
			<i class="fas fa-bars nav-icon"></i>
			<p><?php echo __("Menú del sitio"); ?></p>
		</a>
	</li>
	<li class="nav-item"><!-- A·AS-7 -->
		<a class="nav-link<?php if(MODULO == "footer")echo ' active'; ?>" href="<?php echo PATO; ?>footer/">
			<i class="fas fa-shoe-prints nav-icon"></i>
			<p><?php echo __("Footer del sitio"); ?></p>
		</a>
	</li>
	<li class="nav-item"><!-- A·AS-13 · AD01 -->
		<a class="nav-link<?php if(MODULO == "memorias")echo ' active'; ?>" href="<?php echo PATO; ?>memorias/">
			<i class="fas fa-book-open nav-icon"></i>
			<p><?php echo __("Memorias de eventos"); ?></p>
		</a>
	</li>
	<li class="nav-item"><!-- A·AS-8 · G13 -->
		<a class="nav-link<?php if(MODULO == "convocatorias")echo ' active'; ?>" href="<?php echo PATO; ?>convocatorias/">
			<i class="fas fa-bullhorn nav-icon"></i>
			<p><?php echo __("Convocatorias"); ?></p>
		</a>
	</li>
	<li class="nav-item"><!-- A·AS-8 · G14 -->
		<a class="nav-link<?php if(MODULO == "plantillaproyectos")echo ' active'; ?>" href="<?php echo PATO; ?>plantillaproyectos/">
			<i class="fas fa-th-large nav-icon"></i>
			<p><?php echo __("Páginas de proyectos"); ?></p>
		</a>
	</li>
	<li class="nav-item"><!-- G08 -->
		<a class="nav-link<?php if(MODULO == "colores")echo ' active'; ?>" href="<?php echo PATO; ?>colores/">
			<i class="fas fa-palette nav-icon"></i>
			<p><?php echo __("Colores"); ?></p>
		</a>
	</li>
<?php } ?>
<?php if($_SESSION['JC_Perfil'] == 100 or $_SESSION['comasano'] == 1){ ?>
	<li class="nav-item">
		<a class="nav-link<?php if(MODULO == "comasano")echo ' active'; ?>" href="<?php echo PATO; ?>comasano/">
			<i class="fas fa-newspaper nav-icon"></i>
			<p><?php echo __("Coma Sano"); ?></p>
		</a>
	</li>
<?php } ?>
<?php if($_SESSION['JC_Perfil'] == 100 or $_SESSION['quienes'] == 1){ ?>
	<li class="nav-item">
		<a class="nav-link<?php if(MODULO == "certificaciones")echo ' active'; ?>" href="<?php echo PATO; ?>certificaciones/">
			<i class="fas fa-award nav-icon"></i>
			<p><?php echo __("Certificaciones"); ?></p>
		</a>
	</li>
<?php } ?>
<?php if($_SESSION['JC_Perfil'] == 100 or $_SESSION['home'] == 1){ ?>
	<li class="nav-item">
		<a class="nav-link<?php if(MODULO == "redes")echo ' active'; ?>" href="<?php echo PATO; ?>redes/">
			<i class="fas fa-circle nav-icon"></i>
			<p><?php echo __("Redes"); ?></p>
		</a>
	</li>
<?php } ?>
<?php if($_SESSION['JC_Perfil'] == 100 or $_SESSION['biblioteca'] == 1){ ?>
	<li class="nav-item">
		<a class="nav-link<?php if(MODULO == "revistas")echo ' active'; ?>" href="<?php echo PATO; ?>revistas/">
			<i class="fas fa-circle nav-icon"></i>
			<p><?php echo __("Revistas"); ?></p>
		</a>
	</li>
	<li class="nav-item">
		<a class="nav-link<?php if(MODULO == "boletines")echo ' active'; ?>" href="<?php echo PATO; ?>boletines/">
			<i class="fas fa-circle nav-icon"></i>
			<p><?php echo __("Boletines"); ?></p>
		</a>
	</li>		
	<li class="nav-item">
		<a class="nav-link<?php if(MODULO == "libros")echo ' active'; ?>" href="<?php echo PATO; ?>libros/">
			<i class="fas fa-book nav-icon"></i></i>
			<p><?php echo __("Libros"); ?></p>
		</a>
	</li>
<?php } ?>
