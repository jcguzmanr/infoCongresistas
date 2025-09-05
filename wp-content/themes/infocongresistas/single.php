<?php
/**
 * @package WordPress
 * @subpackage HTML5-Reset-WordPress-Theme
 * @since HTML5 Reset 2.0
 */
 get_header(); ?>
 
<?php
$total_experiencia_parlamentaria = 0;
$total_eleccion_popular = 0;
$total_cargos_partidiarios = 0;
$total_afiliaciones_partidiarias = 0;
$total_sancion_servir = 0;
$total_sentencias_civiles = 0;
$total_sentencias_penales = 0;
$total_deuda_sunat = 0;
$total_aporte_electoral = 0;


// EDUCACION
$total_educ_primaria = 0;
$total_educ_postgrado = 0;
$total_educ_secundaria = 0;
$total_educ_superior_universistaria = 0;
$total_educ_superior_no_universistaria = 0;
$total_educ_tecnico_superior = 0;

$the_query = new WP_Query(array(
	'post_type' => 'post',
	"posts_per_page" => -1
));

$educacion_array = array();
 
// The Loop
if ( $the_query->have_posts() ) {
	while ( $the_query->have_posts() ) {
		$the_query->the_post();

		// EXPERIENCIA PARLAMENTARIA
		if( have_rows('experiencia_paralamentaria') ):
			while( have_rows('experiencia_paralamentaria') ) : the_row();
				if( have_rows('lista_experencias') ):
					 $total_experiencia_parlamentaria += 1;
				endif;
			endwhile;
		endif;

		// ELECCION POPULAR
		if( have_rows('experiencia_cargos_de_eleccion_popular') ):
			while( have_rows('experiencia_cargos_de_eleccion_popular') ) : the_row();
				if( have_rows('cargos') ):
					// echo "<h1 style='color:white'>".get_the_title()."</h1>";
					$total_eleccion_popular += 1;
				endif;
			endwhile;
		endif;

		// CARGOS PARTIDIARIOS
		if( have_rows('cargos_partidarios') ):
			while( have_rows('cargos_partidarios') ) : the_row();
				if( have_rows('cargos') ):
					// echo "<h1 style='color:white'>".get_the_title()."</h1>";
					$total_cargos_partidiarios += 1;
				endif;
			endwhile;
		endif;

		// AFILIACIONES PARTIDIARIAS
		if( have_rows('historial_de_afiliaciones_anteriores') ):
			while( have_rows('historial_de_afiliaciones_anteriores') ) : the_row();
				if( have_rows('afiliaciones') ):
					$total_afiliaciones_partidiarias += 1;
				endif;
			endwhile;
		endif;

		// SANCIÓN SERVIR
		if( have_rows('sancion_servir') ):
			while( have_rows('sancion_servir') ) : the_row();
				if( have_rows('lista_de_sanciones') ):
					$total_sancion_servir += 1;
				endif;
			endwhile;
		endif;

		// SENTENCIAS PENALES
		if( have_rows('sentencias_penales') ):
			while( have_rows('sentencias_penales') ) : the_row();
				if( have_rows('lista_de_sentecias') ):
					// echo "<h1 style='color:white'>".get_the_title()."</h1>";
					$total_sentencias_penales += 1;
					
				endif;
			endwhile;
		endif;

		// SENTENCIA CIVILES
		if( have_rows('sentencias_civiles') ):
			while( have_rows('sentencias_civiles') ) : the_row();
				if( have_rows('lista_de_sentecias') ):
					// echo "<h1 style='color:white'>".get_the_title()."</h1>";
					$total_sentencias_civiles += 1;
				endif;
			endwhile;
		endif;

		// DEUDA SUNAT
		if(get_field("deuda_sunat") > 0) {
			$total_deuda_sunat += 1;	
		}

		// APORTE ELECTORAL
		if(get_field("aporte_electoral") > 0) {
			$total_aporte_electoral += 1;	
		}

		// PROFESIÓN/OCUPACION
		$total_prof_ocup_abogado_a = 0;
		$total_prof_ocup_adminsitracion = 0;
		$total_prof_ocup_antropologo_a = 0;
		$total_prof_ocup_arquitecto_a = 0;
		$total_prof_ocup_asesor_a = 0;
		$total_prof_ocup_barrendero_a = 0;
		$total_prof_ocup_biologo_a = 0;
		$total_prof_ocup_chofer = 0;
		$total_prof_ocup_comunicador_a = 0;
		$total_prof_ocup_contador_a = 0;
		$total_prof_ocup_docente = 0;
		$total_prof_ocup_economista = 0;
		$total_prof_ocup_empresario_a = 0;
		$total_prof_ocup_estadistico_a = 0;
		$total_prof_ocup_estudiante = 0;
		$total_prof_ocup_funcionario_a = 0;
		$total_prof_ocup_gerente = 0;
		$total_prof_ocup_ingeniero = 0;
		$total_prof_ocup_militar = 0;
		$total_prof_ocup_medico = 0;
		$total_prof_ocup_obstetriz = 0;
		$total_prof_ocup_odontologo_a = 0;
		$total_prof_ocup_pastor = 0;
		$total_prof_ocup_policia = 0;
		$total_prof_ocup_politologa = 0;
		$total_prof_ocup_psicologo_a = 0;
		$total_prof_ocup_quimico = 0;
		$total_prof_ocup_relacionista = 0;
		$total_prof_ocup_terapista = 0;
		$total_prof_ocup_vicepresidenta = 0;
		$field_prof_ocup = get_field("profesion_ocupacion");

		if($field_prof_ocup) {
			switch ($field_prof_ocup) {
				case ("Abogado" || "Abogada"):
					$total_prof_ocup_abogado_a +=1;
			}
		}

		// EDUCACIÓN
		// $educ_array = array("Primaria","Postgrado","Secundaria","Superior Universitaria","Superior no Universitaria","Técnico Superior");
		$educacion = get_field("educacion_mayor_nivel");

		// array_push($educacion_array, $educacion);
		// echo "<h1>".get_the_title()." ".$educacion."</h1>";

		switch($educacion) {
			case "Primaria":
				$total_educ_primaria += 1;
				break;
			case "Postgrado":
				$total_educ_postgrado += 1;
				break;
			case "Secundaria":
				$total_educ_secundaria += 1;
				break;
			case "Superior Universitaria":
				$total_educ_superior_universistaria += 1;
				break;
			case "Superior no Universitaria":
				$total_educ_superior_no_universistaria += 1;
				break;
			case "Técnico Superior":
				$total_educ_tecnico_superior += 1;
				break;
		}
		
		// if($educacion == "Superior Universitaria") {
		// 	$counter++;
		// 	echo "<h1 style='color:white'>".get_the_title()."</h1>";
		// }

	}
}
//echo $total_educ_postgrado;
// echo "<div style='color: white'>".$total_sentencias_penales."</div>";
wp_reset_postdata();

// $aportes = array(25, 40, 38, 100, 150, 98);
// rsort($aportes);
// $valor_encontrado = array_search(40, $aportes);
// printobj($aportes);
// printobj($valor_encontrado);
?>

<div class="content-view">
	<article <?php post_class() ?> id="post-<?php the_ID(); ?>">
	<div class="container">
		<?php
			// printobj($educacion_array);
			// $vals = array_count_values($educacion_array);
			// printobj($vals);
		?>
		<?php
					// $link = "#";
					// require 'includes/return-share.php';
					?>
		<?php if (have_posts()) : while (have_posts()) : the_post(); ?>
				<div class="return-share flex space-between">
					<a href="#" class="return-view text-color5 underline style-btn-return-back">Regresar</a>
					
					<div class="relative multishare">
						<div class="icon-share pointer style-btn-return-back">
							<img src="<?php echo bloginfo('template_directory'); ?>/assets/images/icon-multi-share.svg" width="16" alt="Share">
						</div>
						<div class="list-share-popup flex align-item-center" style="flex-direction: column">
							<div class="lsp-item">
								<a href="http://twitter.com/share?text=ℹ️ infoCongresistas: Conoce la trayectoria profesional, política y parlamentaria <?php the_title(); ?>&url=<?php the_permalink(); ?>&url=<?php the_permalink(); ?>" title="Twitter" class="share-post">
									<svg xmlns="http://www.w3.org/2000/svg" width="30" height="30" viewBox="0 0 30 30">
										<g id="Grupo_51" data-name="Grupo 51" transform="translate(-18.939 -17)">
											<g id="Elipse_7" data-name="Elipse 7" transform="translate(18.939 17)" fill="#fff" stroke="#114b86" stroke-width="1">
												<circle cx="15" cy="15" r="15" stroke="none"/>
												<circle cx="15" cy="15" r="14.5" fill="none"/>
											</g>
											<path id="Icon_ionic-logo-twitter" data-name="Icon ionic-logo-twitter" d="M17.713,6.072a6.761,6.761,0,0,1-1.92.528,3.356,3.356,0,0,0,1.471-1.851,6.645,6.645,0,0,1-2.124.812A3.343,3.343,0,0,0,9.354,7.847a3.274,3.274,0,0,0,.086.763,9.477,9.477,0,0,1-6.894-3.5,3.351,3.351,0,0,0,1.04,4.47,3.266,3.266,0,0,1-1.52-.418V9.2A3.347,3.347,0,0,0,4.75,12.486a3.366,3.366,0,0,1-.881.117,3.155,3.155,0,0,1-.629-.062,3.349,3.349,0,0,0,3.126,2.325A6.7,6.7,0,0,1,2.211,16.3a6.778,6.778,0,0,1-.8-.048,9.347,9.347,0,0,0,5.119,1.513,9.458,9.458,0,0,0,9.523-9.526c0-.145,0-.29-.01-.432A6.807,6.807,0,0,0,17.713,6.072Z" transform="translate(23.976 21.876)" fill="#114b86"/>
										</g>
									</svg>
								</a>
							</div>
							<div class="lsp-item">
								<a href="https://api.whatsapp.com/send?text=<?php the_permalink(); ?>" title="Whatsapp" target="_blank">
									<svg xmlns="http://www.w3.org/2000/svg" width="30" height="30" viewBox="0 0 30 30">
										<g id="Grupo_52" data-name="Grupo 52" transform="translate(-18.939 -60)">
											<g id="Elipse_8" data-name="Elipse 8" transform="translate(18.939 60)" fill="#fff" stroke="#114b86" stroke-width="1">
												<circle cx="15" cy="15" r="15" stroke="none"/>
												<circle cx="15" cy="15" r="14.5" fill="none"/>
											</g>
											<path id="Icon_ionic-logo-whatsapp" data-name="Icon ionic-logo-whatsapp" d="M11.209,2.25a8.606,8.606,0,0,0-8.64,8.573,8.484,8.484,0,0,0,1.24,4.427l-1.559,4.6,4.783-1.52a8.654,8.654,0,0,0,12.816-7.507A8.606,8.606,0,0,0,11.209,2.25Zm4.3,11.829a2.232,2.232,0,0,1-1.528.985c-.405.021-.417.314-2.626-.646a9.014,9.014,0,0,1-3.642-3.444,4.237,4.237,0,0,1-.815-2.3,2.448,2.448,0,0,1,.841-1.8.846.846,0,0,1,.6-.252c.174,0,.287-.005.415,0s.322-.027.489.418.567,1.538.619,1.649a.4.4,0,0,1,0,.384,1.5,1.5,0,0,1-.234.357c-.115.124-.243.277-.345.371s-.235.219-.114.443a6.611,6.611,0,0,0,1.17,1.561,6.028,6.028,0,0,0,1.732,1.152c.217.118.346.1.48-.036s.575-.619.731-.832.3-.172.5-.091,1.263.65,1.48.768.361.178.413.271A1.814,1.814,0,0,1,15.505,14.079Z" transform="translate(23.139 63.124)" fill="#114b86"/>
										</g>
									</svg>
								</a>
							</div>
							<div class="lsp-item">
								<a href="https://www.facebook.com/sharer/sharer.php?u=<?php the_permalink(); ?>" title="Facebook" class="share-post">
									<svg xmlns="http://www.w3.org/2000/svg" width="30" height="30" viewBox="0 0 30 30">
										<g id="Grupo_53" data-name="Grupo 53" transform="translate(-18.939 -103)">
											<g id="Elipse_9" data-name="Elipse 9" transform="translate(18.939 103)" fill="#fff" stroke="#114b86" stroke-width="1">
												<circle cx="15" cy="15" r="15" stroke="none"/>
												<circle cx="15" cy="15" r="14.5" fill="none"/>
											</g>
											<path id="Icon_awesome-facebook" data-name="Icon awesome-facebook" d="M15.646,8.1a7.542,7.542,0,1,0-8.72,7.451v-5.27H5.01V8.1H6.926V6.443A2.661,2.661,0,0,1,9.774,3.509a11.607,11.607,0,0,1,1.688.147V5.511h-.951A1.09,1.09,0,0,0,9.283,6.689V8.1h2.092l-.335,2.18H9.283v5.27A7.545,7.545,0,0,0,15.646,8.1Z" transform="translate(25.903 110.697)" fill="#114b86"/>
										</g>
									</svg>
								</a>
							</div>
							<?php if(get_field("correo_electronico")): ?>
							<div class="lsp-item">
								<a href="mailto:<?php echo get_field("correo_electronico"); ?>" title="Email">
									<svg xmlns="http://www.w3.org/2000/svg" width="30" height="30" viewBox="0 0 30 30">
										<g id="Grupo_54" data-name="Grupo 54" transform="translate(-18.939 -147)">
											<g id="Elipse_6" data-name="Elipse 6" transform="translate(18.939 147)" fill="#fff" stroke="#114b86" stroke-width="1">
												<circle cx="15" cy="15" r="15" stroke="none"/>
												<circle cx="15" cy="15" r="14.5" fill="none"/>
											</g>
											<path id="Icon_material-email" data-name="Icon material-email" d="M17.841,6H4.649A1.647,1.647,0,0,0,3.008,7.649L3,17.543a1.654,1.654,0,0,0,1.649,1.649H17.841a1.654,1.654,0,0,0,1.649-1.649V7.649A1.654,1.654,0,0,0,17.841,6Zm0,3.3-6.6,4.122L4.649,9.3V7.649l6.6,4.122,6.6-4.122Z" transform="translate(22.389 149.494)" fill="#114b86"/>
										</g>
									</svg>
								</a>
							</div>
							<?php endif; ?>
						</div>
					</div>
				</div>
	<?php
			endwhile; 
		endif;
	?>
	<?php if (have_posts()) : while (have_posts()) : the_post(); ?>
				<div class="card info-top-single  ">
					<div class="info-top-single-in  relative">
						<div class="photo-name-congr flex align-item-center">
							<div class="pn-blue">
								<div class="pn-white">
									<?php	$image = get_the_post_thumbnail_url( $post->ID, 'single-congresista'); ?>
									<img src="<?php echo $image; ?>" alt="<?php the_title(); ?>" width="80" class="block img-center">
								</div>
							</div>
							<h2 class="text-color3">
								<?php the_title(); ?>
								<?php	if(get_field('fallecido') == "SI"): ?>
									<span class="fallecido">(fallecido)</span>
								<?php endif;	?>
							</h2>
						</div>
						<div class="photo-name">
							
							<div class="text-color3">
								
								<div class="more-info-share">
									<div class="more-info">
										<div class="mi-item mi-item-dni flex space-between align-item-center">
											<div class="mi-item-text">DNI</div>
											<div style="color: #1E3050"><?php echo get_field('dni'); ?></div>
										</div>
										<div class="mi-item mi-item-region flex space-between align-item-center">
											<div class="mi-item-text">Región</div>
											<div class="tag-region"><?php echo get_field('region'); ?></div>
										</div>
										<?php
											$terms = get_the_terms($post->ID, 'partido-politico');
											$logo_partido = get_field('logo_del_partido', $terms[0]);
											$color_partido = get_field('color_del_partido', $terms[0]);
											$url_logo_partido = $logo_partido['sizes']['thumb-partido'];
										?>
										<div class="mi-item mi-item-organizacion flex space-between align-item-center">
											<div class="mi-item-text">Organización Política</div>
											<a href="<?php echo get_term_link($terms[0]); ?>" class="tag-org" style="background-color: <?php echo $color_partido; ?>"><?php echo $terms[0]->name; ?></a>
										</div>
										
										<?php
											if(get_field('bancada_parlamentaria')):
										?>
										<div class="mi-item mi-item-bancada flex space-between align-item-center" style="text-align:left">
											<div class="mi-item-text">Bancada Parlamentaria</div>
											<span><?php echo get_field('bancada_parlamentaria'); ?></span>
										</div>
										<?php
											endif;
										?>
									</div>

									
								</div>
								<?php
									/*
								?>
								<div class="by-region">Congresista por la región <?php echo get_field('region'); ?></div>
								<?php
									*/
								?>
								<?php
									$terms = get_the_terms($post->ID, 'partido-politico');
									$taxonomy_color = get_field('color_del_partido', $terms[0]);
								?>
								<?php
									/*
								?>
								<div class="tag-partido" style="background-color: <?php echo $taxonomy_color; ?>"><?php echo $terms[0]->name; ?></div>
								<?php
									*/
								?>
							</div>
						</div>
						<?php
							if( have_rows('redes_sociales') ):
								while( have_rows('redes_sociales') ) : the_row();
									if(get_sub_field('red_social') == "SI"):
						?>
						<div class="share-single-view flex flex-direction-column">
							<?php	if(get_field("correo_electronico")):	?>
								<a href="mailto:<?php echo get_field("correo_electronico"); ?>" title="Email" class="flex align-item-center shadow1 hover_yellow">
								<svg xmlns="http://www.w3.org/2000/svg" width="14"  viewBox="0 0 20 16">
								<path id="Icon_material-email" data-name="Icon material-email" d="M21,6H5A2,2,0,0,0,3.01,8L3,20a2.006,2.006,0,0,0,2,2H21a2.006,2.006,0,0,0,2-2V8A2.006,2.006,0,0,0,21,6Zm0,4-8,5L5,10V8l8,5,8-5Z" transform="translate(-3 -6)" fill="#114b86"/></svg><span>Email</span></a>
							<?php	endif; ?>
							<?php
								/*
							?>
							<a href="mailto:tucorreo@dominio.com?Subject=Congresista" title="Email" class="flex align-item-center shadow1 hover_yellow">
								<svg xmlns="http://www.w3.org/2000/svg" width="14"  viewBox="0 0 20 16">
								<path id="Icon_material-email" data-name="Icon material-email" d="M21,6H5A2,2,0,0,0,3.01,8L3,20a2.006,2.006,0,0,0,2,2H21a2.006,2.006,0,0,0,2-2V8A2.006,2.006,0,0,0,21,6Zm0,4-8,5L5,10V8l8,5,8-5Z" transform="translate(-3 -6)" fill="#114b86"/></svg><span>Email</span></a>
								<?php
									*/
								?>
							<?php
								if( have_rows('lista_redes_sociales') ):
									while( have_rows('lista_redes_sociales') ) : the_row();
							?>
								<?php
									if(get_sub_field('nombre') == "Twitter"):
								?>
								<a href="<?php echo get_sub_field('link'); ?>" target="_blank" title="<?php echo get_sub_field('nombre'); ?>" class="flex align-item-center shadow1 hover_yellow">
									<svg xmlns="http://www.w3.org/2000/svg" width="13"  viewBox="0 0 20 16.275">
									<path id="Icon_ionic-logo-twitter" data-name="Icon ionic-logo-twitter" d="M21.413,6.428a8.3,8.3,0,0,1-2.356.648,4.118,4.118,0,0,0,1.805-2.272,8.153,8.153,0,0,1-2.606,1,4.1,4.1,0,0,0-7.1,2.806,4.017,4.017,0,0,0,.106.937A11.628,11.628,0,0,1,2.8,5.25a4.111,4.111,0,0,0,1.276,5.484,4.008,4.008,0,0,1-1.865-.513v.051A4.107,4.107,0,0,0,5.507,14.3a4.131,4.131,0,0,1-1.081.144,3.871,3.871,0,0,1-.771-.076,4.11,4.11,0,0,0,3.836,2.852,8.227,8.227,0,0,1-5.1,1.759,8.317,8.317,0,0,1-.979-.059,11.469,11.469,0,0,0,6.281,1.856A11.605,11.605,0,0,0,19.379,9.086c0-.178,0-.356-.013-.53A8.353,8.353,0,0,0,21.413,6.428Z" transform="translate(-1.413 -4.5)" fill="#165493"/></svg>
									<span>Twitter</span>
									<?php	if(get_sub_field() == "Si"): ?>
										<span class="verified"></span>
									<?php endif;	?>
								</a>
								<?php
									endif;
								?>
								<?php
									if(get_sub_field('nombre') == "Facebook"):
								?>
								<a href="<?php echo get_sub_field('link'); ?>" target="_blank" title="<?php echo get_sub_field('nombre'); ?>" class="flex align-item-center shadow1 hover_yellow">
									<svg xmlns="http://www.w3.org/2000/svg" width="11.79" height="11.79" viewBox="0 0 17.417 17.417">
									<path id="Icon_awesome-facebook-square" data-name="Icon awesome-facebook-square" d="M15.551,2.25H1.866A1.866,1.866,0,0,0,0,4.116V17.8a1.866,1.866,0,0,0,1.866,1.866H7.2V13.745H4.753V10.958H7.2V8.834a3.4,3.4,0,0,1,3.642-3.751A14.838,14.838,0,0,1,13,5.271V7.643H11.786a1.394,1.394,0,0,0-1.571,1.506v1.81h2.674l-.428,2.787H10.215v5.921h5.336A1.866,1.866,0,0,0,17.417,17.8V4.116A1.866,1.866,0,0,0,15.551,2.25Z" transform="translate(0 -2.25)" fill="#165493"/></svg>
									<span>Facebook</span>
									<?php	if(get_sub_field() == "Si"): ?>
										<span class="verified"></span>
									<?php endif;	?>
								</a>
								<?php
									endif;
								?>
							<?php
									endwhile;
								endif;
							?>
						</div>
						<?php
									endif;
								endwhile;
							endif;
						?>
					</div>
				</div>
				<?php
			endwhile; 
		endif;
	?>
			</div>
			<div class="bar-top-congresista bg-type5" id="bar-top-congresista">
				<div class="container">
					<div class="flex space-between align-item-center" style="height: 59px">
						<div class="flex align-item-center">
							<div class="photo-user relative">
								<?php
									$image = get_the_post_thumbnail_url( $post->ID, 'single-congresista');
								?>
								<div class="photo-user-in">
									<div class="frame-photo">
										<img src="<?php echo $image; ?>" alt="<?php the_title(); ?>" width="80" class="block img-center">
									</div>
								</div>
							</div>
							<h3><?php the_title(); ?></h3>
						</div>
						<div class="relative multishare">
							<div class="icon-share pointer ">
								<img src="<?php echo bloginfo('template_directory'); ?>/assets/images/icon-multi-share-y.svg" width="16" alt="Share">
							</div>
							<div class="list-share-popup flex align-item-center" style="flex-direction: column">
								<div class="lsp-item">
									<a href="http://twitter.com/share?text=ℹ️ infoCongresistas: Conoce la trayectoria profesional, política y parlamentaria <?php the_title(); ?>&url=<?php the_permalink(); ?>" title="Twitter" class="share-post">
										<svg xmlns="http://www.w3.org/2000/svg" width="30" height="30" viewBox="0 0 30 30">
											<g id="Grupo_51" data-name="Grupo 51" transform="translate(-18.939 -17)">
												<g id="Elipse_7" data-name="Elipse 7" transform="translate(18.939 17)" fill="#fff" stroke="#114b86" stroke-width="1">
													<circle cx="15" cy="15" r="15" stroke="none"/>
													<circle cx="15" cy="15" r="14.5" fill="none"/>
												</g>
												<path id="Icon_ionic-logo-twitter" data-name="Icon ionic-logo-twitter" d="M17.713,6.072a6.761,6.761,0,0,1-1.92.528,3.356,3.356,0,0,0,1.471-1.851,6.645,6.645,0,0,1-2.124.812A3.343,3.343,0,0,0,9.354,7.847a3.274,3.274,0,0,0,.086.763,9.477,9.477,0,0,1-6.894-3.5,3.351,3.351,0,0,0,1.04,4.47,3.266,3.266,0,0,1-1.52-.418V9.2A3.347,3.347,0,0,0,4.75,12.486a3.366,3.366,0,0,1-.881.117,3.155,3.155,0,0,1-.629-.062,3.349,3.349,0,0,0,3.126,2.325A6.7,6.7,0,0,1,2.211,16.3a6.778,6.778,0,0,1-.8-.048,9.347,9.347,0,0,0,5.119,1.513,9.458,9.458,0,0,0,9.523-9.526c0-.145,0-.29-.01-.432A6.807,6.807,0,0,0,17.713,6.072Z" transform="translate(23.976 21.876)" fill="#114b86"/>
											</g>
										</svg>
									</a>
								</div>
								<div class="lsp-item">
									<a href="https://api.whatsapp.com/send?text=<?php the_permalink(); ?>" title="Whatsapp" target="_blank">
										<svg xmlns="http://www.w3.org/2000/svg" width="30" height="30" viewBox="0 0 30 30">
											<g id="Grupo_52" data-name="Grupo 52" transform="translate(-18.939 -60)">
												<g id="Elipse_8" data-name="Elipse 8" transform="translate(18.939 60)" fill="#fff" stroke="#114b86" stroke-width="1">
													<circle cx="15" cy="15" r="15" stroke="none"/>
													<circle cx="15" cy="15" r="14.5" fill="none"/>
												</g>
												<path id="Icon_ionic-logo-whatsapp" data-name="Icon ionic-logo-whatsapp" d="M11.209,2.25a8.606,8.606,0,0,0-8.64,8.573,8.484,8.484,0,0,0,1.24,4.427l-1.559,4.6,4.783-1.52a8.654,8.654,0,0,0,12.816-7.507A8.606,8.606,0,0,0,11.209,2.25Zm4.3,11.829a2.232,2.232,0,0,1-1.528.985c-.405.021-.417.314-2.626-.646a9.014,9.014,0,0,1-3.642-3.444,4.237,4.237,0,0,1-.815-2.3,2.448,2.448,0,0,1,.841-1.8.846.846,0,0,1,.6-.252c.174,0,.287-.005.415,0s.322-.027.489.418.567,1.538.619,1.649a.4.4,0,0,1,0,.384,1.5,1.5,0,0,1-.234.357c-.115.124-.243.277-.345.371s-.235.219-.114.443a6.611,6.611,0,0,0,1.17,1.561,6.028,6.028,0,0,0,1.732,1.152c.217.118.346.1.48-.036s.575-.619.731-.832.3-.172.5-.091,1.263.65,1.48.768.361.178.413.271A1.814,1.814,0,0,1,15.505,14.079Z" transform="translate(23.139 63.124)" fill="#114b86"/>
											</g>
										</svg>
									</a>
								</div>
								<div class="lsp-item">
									<a href="https://www.facebook.com/sharer/sharer.php?u=<?php the_permalink(); ?>" title="Facebook" class="share-post">
										<svg xmlns="http://www.w3.org/2000/svg" width="30" height="30" viewBox="0 0 30 30">
											<g id="Grupo_53" data-name="Grupo 53" transform="translate(-18.939 -103)">
												<g id="Elipse_9" data-name="Elipse 9" transform="translate(18.939 103)" fill="#fff" stroke="#114b86" stroke-width="1">
													<circle cx="15" cy="15" r="15" stroke="none"/>
													<circle cx="15" cy="15" r="14.5" fill="none"/>
												</g>
												<path id="Icon_awesome-facebook" data-name="Icon awesome-facebook" d="M15.646,8.1a7.542,7.542,0,1,0-8.72,7.451v-5.27H5.01V8.1H6.926V6.443A2.661,2.661,0,0,1,9.774,3.509a11.607,11.607,0,0,1,1.688.147V5.511h-.951A1.09,1.09,0,0,0,9.283,6.689V8.1h2.092l-.335,2.18H9.283v5.27A7.545,7.545,0,0,0,15.646,8.1Z" transform="translate(25.903 110.697)" fill="#114b86"/>
											</g>
										</svg>
									</a>
								</div>
								<?php	if(get_field("correo_electronico")):	?>
								<div class="lsp-item">
									<a href="mailto:<?php echo get_field("correo_electronico"); ?>" title="Email">
										<svg xmlns="http://www.w3.org/2000/svg" width="30" height="30" viewBox="0 0 30 30">
											<g id="Grupo_54" data-name="Grupo 54" transform="translate(-18.939 -147)">
												<g id="Elipse_6" data-name="Elipse 6" transform="translate(18.939 147)" fill="#fff" stroke="#114b86" stroke-width="1">
													<circle cx="15" cy="15" r="15" stroke="none"/>
													<circle cx="15" cy="15" r="14.5" fill="none"/>
												</g>
												<path id="Icon_material-email" data-name="Icon material-email" d="M17.841,6H4.649A1.647,1.647,0,0,0,3.008,7.649L3,17.543a1.654,1.654,0,0,0,1.649,1.649H17.841a1.654,1.654,0,0,0,1.649-1.649V7.649A1.654,1.654,0,0,0,17.841,6Zm0,3.3-6.6,4.122L4.649,9.3V7.649l6.6,4.122,6.6-4.122Z" transform="translate(22.389 149.494)" fill="#114b86"/>
											</g>
										</svg>
									</a>
								</div>
								<?php endif; ?>
							</div>
						</div>
					</div>
				</div>
			</div>
			<div class="full-nav-mobile-resume">
				<div class="content-nav-resume-mobile"  data-margin-top="77" data-sticky-class="sticky">
					<div class="content-nav-resume-mobile-in">
						<div class="container">
							<div class="sticky-nav-resume-mobile relative shadow1">
								<div class="swiper-container" id="nav-resume" style="padding: 0 15px">
									<div class="swiper-wrapper nav-sticky-resume-mobile">
										<div class="swiper-slide ss-resume-single">
											<a href="#resume" class="item-nav-resume nav_link_mobile">Resumen biográfico</a>
										</div>
										<div class="swiper-slide ss-resume-single">
											<a href="#trayectoria" class="item-nav-resume nav_link_mobile">Trayectoria</a>
										</div>
										<div class="swiper-slide ss-resume-single">
											<a href="#comportamiento" class="item-nav-resume nav_link_mobile">Transparencia</a>
										</div>
										<div class="swiper-slide ss-resume-single">
											<a href="#elecciones" class="item-nav-resume nav_link_mobile">Elecciones 2021</a>
										</div>
									</div>
								</div>
								<div class="swiper-button prev-nav-single"></div>
            		<div class="swiper-button next-nav-single"></div>
							</div>
						</div>
					</div>
				</div>
			</div>
			<div class="container">
				<div class="flex space-between content-resume" data-sticky-container>

					<div class="navigation-resume-desktop">
						<div class="nav-sticky-resume-desktop" data-margin-top="150" data-sticky-class="sticky" data-sticky-wrap="true">
								<div class="card" style="margin: 0">
									<a class="nav_link_desktop text-color3 active" href="#resume">Resumen biográfico</a>
									<a class="nav_link_desktop text-color3" href="#trayectoria">Trayectoria</a>
									<a class="nav_link_desktop text-color3" href="#comportamiento">Transparencia</a>
									<a class="nav_link_desktop text-color3" href="#elecciones">Eleccciones 2021</a>
								</div>
								<div class="text-color2 textb-resume text-center">
								Infocongresistas.pe recopila datos recopilados de fuentes públicas: Hojas de vida de declaradas ante el JNE, datos de INFOGOB y ONPE e investigación propia. 
								</div>
						</div>
					</div>

					<?php if (have_posts()) : while (have_posts()) : the_post(); ?>
					<div class="section-resume">
						<div class="">

							<div class="block-resume resume" id="resume" data-index="0">
								<div class="card" style="margin: 0">
									<h3 class="title-card flex align-item-center">Resumen biográfico</h3>
									<?php
										$fecha_nac = explode("-",get_field('fecha_de_nacimiento'));
										$month = getMonth($fecha_nac['1']);
										$edad = calculaedad(get_field('fecha_de_nacimiento'));
									?>
									<div class="text-color6 down-title">Descubre los principales datos de <?php the_title(); ?></div>
									<div class="list-resume">
										<p>Nació en <?php echo get_field('lugar_de_nacimiento'); ?> el <?php echo $fecha_nac['2']; ?> de <?php echo $month; ?> de <?php echo $fecha_nac['0']; ?>. (<?php echo $edad; ?> años)</p>

										<?php
											
											// Experiencia parlamentaria
											$count_exp_parlamentaria = 0;
											$text_exp_parlamentaria = "";
											
											if( have_rows('experiencia_paralamentaria') ):
												while( have_rows('experiencia_paralamentaria') ) : the_row();
													if(is_array(get_sub_field('lista_experencias'))) {
														$count_exp_parlamentaria = count(get_sub_field('lista_experencias'));
													}
												endwhile;
											endif;

											if($count_exp_parlamentaria == 0 || $count_exp_parlamentaria >= 2) {
												$text_exp_parlamentaria = $count_exp_parlamentaria." ocasiones";
											} else {
												$text_exp_parlamentaria = $count_exp_parlamentaria." ocasión";
											}

											// Experiencia cargos públicos
											$count_cargo_eleccion_popular = 0;
											$text_cargo_eleccion_popular = "";
											if( have_rows('experiencia_cargos_de_eleccion_popular') ):
												while( have_rows('experiencia_cargos_de_eleccion_popular') ) : the_row();
													if(is_array(get_sub_field('cargos'))) {
														$count_cargo_eleccion_popular = count(get_sub_field('cargos'));
													}
												endwhile;
											endif;

											if($count_cargo_eleccion_popular == 0) {
												$text_cargo_eleccion_popular = "no tiene";
											} else {
												$text_cargo_eleccion_popular = "tiene";
											}

											// Sentencia civil
											$count_sentencia_civil = 0;
											$text_sentencia_civil = "";
											if( have_rows('sentencias_civiles') ):
												while( have_rows('sentencias_civiles') ) : the_row();
													if(is_array(get_sub_field('lista_de_sentecias'))) {
														$count_sentencia_civil = count(get_sub_field('lista_de_sentecias'));
													}
												endwhile;
											endif;

											if($count_sentencia_civil == 0 || $count_sentencia_civil >= 2) {
												$text_sentencia_civil = $count_sentencia_civil." sentencias civiles";
											} else {
												$text_sentencia_civil = $count_sentencia_civil." sentencia civil";
											}
										?>
										<?php
											$mensaje1 = "";
											if($count_exp_parlamentaria == 0) {
												$mensaje1 = "Es su primera vez en el congreso";
											} elseif($count_exp_parlamentaria == 1) {
												$mensaje1 = "Ha sido congresista en ".$count_exp_parlamentaria." ocasión";
											} else {	// > 1
												$mensaje1 = "Ha sido congresista en ".$count_exp_parlamentaria." ocasiones";
											}
											// echo $count_cargo_eleccion_popular; 
											if($count_cargo_eleccion_popular <= 0) {
												$mensaje1 .= " y en un cargo de elección popular.";
											} else {
												$mensaje1 .= " y tiene experiencia en cargos de elección popular (ver sección <span class='goto pointer nounderline' data-section='#trayectoria'>Trayectoria</span>).";
											}
											

										?>
										<p><?php echo $mensaje1; ?></p>
										<p>Participó en las elecciones 2021 con el número <?php echo get_field('nro_de_lista'); ?> del partido <?php echo$terms[0]->name; ?> e ingresó al congreso con <?php echo get_field('votos'); ?> votos válidos. <?php //echo "ocupando el puesto 20 de los 130 congresistas."; ?></p>
										<?php
											/*
										?>
										<p>Cuenta con <?php echo $text_sentencia_civil; ?>, <?php echo get_field('deuda_sunat'); ?> deudas en la SUNAT, entre otros.</p>
										<?php
											*/
										?>
									</div>
								</div>
							</div>

							<div class="block-resume trayectoria" id="trayectoria"  data-index="1">
								<div class="card">
									<h3 class="title-card flex align-item-center">Trayectoria</h3>
									<div class="text-color6 down-title">Acá podrás conocer la experiencia parlamentaria, política, laboral y académica de <?php the_title(); ?></div>
									<div class="list-experiences">
										<?php
										// EXPERIENCIA PARLAMENTARIA
											$experiencias_parlamentarias = 0;
											if( have_rows('experiencia_paralamentaria') ):
												while( have_rows('experiencia_paralamentaria') ) : the_row();
													if( have_rows('lista_experencias') ):
														while( have_rows('lista_experencias') ) : the_row();
															$experiencias_parlamentarias += 1;
														endwhile;
													endif;
												endwhile;
											endif;
										?>
										<div class="item-exp item-exp-parlamentaria">
											<div class="flex space-between title-col align-item-center" style="<?php if($experiencias_parlamentarias > 0): ?>margin-bottom: 0;<?php endif; ?>">
												<h3 class="text-color5" style="<?php if($experiencias_parlamentarias > 0): ?>width:100%<?php endif;?>">Experiencia parlamentaria</h3>
												<?php if($experiencias_parlamentarias == 0): ?>
												<div class="list-features">
													<div class="type-noregistra">No registra</div>
												</div>
												<?php	endif; ?>
											</div>
											<?php if( have_rows('experiencia_paralamentaria') ): ?>
												<?php while( have_rows('experiencia_paralamentaria') ) : the_row(); ?>
													<?php if( have_rows('lista_experencias') ): ?>
														<div class="timeline relative">
														<?php while( have_rows('lista_experencias') ) : the_row(); ?>
															<div class="item-timeline relative flex space-between">
																<div class="timeline-year"><?php echo get_sub_field('anio_par'); ?></div>
																<div class="timeline-cargo"><?php echo get_sub_field('cargo_par'); ?></div>
															</div>
															<?php endwhile; ?>
														</div>
													<?php endif; ?>
												<?php endwhile; ?>
											<?php endif; ?>
											<?php 
												$tag = get_tag(37);
												$parametro = get_field('parametros_de_la_busqueda', $tag); 
											?>
											<p class="text-color6"><?php echo $total_experiencia_parlamentaria; ?> de los 130 parlamentarios tienen experiencia previa en el Congreso. <a href="<?php echo get_category_link(2).$parametro; //echo get_term_link(37); ?>" class="nounderline text-color6 view-all">Descubre quiénes son</a></p>
										</div>
										
										<?php
										// ELECCION POPULAR
											$cargos_eleccion_popular = 0;
											if( have_rows('experiencia_cargos_de_eleccion_popular') ):
												while( have_rows('experiencia_cargos_de_eleccion_popular') ) : the_row();
													if( have_rows('cargos') ):
														while( have_rows('cargos') ) : the_row();
															$cargos_eleccion_popular += 1;
														endwhile;
													endif;
												endwhile;
											endif;
										?>
										<div class="item-exp item-exp-eleccion-popular">
											<div class="flex space-between title-col align-item-center" style="<?php if($cargos_eleccion_popular > 0): ?>margin-bottom: 0;<?php endif; ?>">
												<h3 class="text-color5" style="<?php if($cargos_eleccion_popular > 0): ?>width:100%<?php endif;?>">Experiencia en cargos de elección popular</h3>
												<?php if($cargos_eleccion_popular == 0): ?>
												<div class="list-features">
													<div class="type-noregistra">No registra</div>
												</div>
												<?php	endif; ?>
											</div>
											<?php if( have_rows('experiencia_cargos_de_eleccion_popular') ): ?>
												<?php	while( have_rows('experiencia_cargos_de_eleccion_popular') ) : the_row(); ?>
													<?php	if( have_rows('cargos') ): ?>
														<div class="timeline relative">
															<?php	while( have_rows('cargos') ) : the_row(); ?>
																<div class="item-timeline relative flex space-between">
																	<div class="timeline-year"><?php echo get_sub_field('anio'); ?></div>
																	<div class="timeline-cargo"><?php echo get_sub_field('cargo'); ?></div>
																</div>
															<?php	endwhile; ?>
														</div>
													<?php	endif; ?>
												<?php	endwhile; ?>
											<?php	endif; ?>
											<?php 
												$tag = get_tag(36);
												$parametro = get_field('parametros_de_la_busqueda', $tag); 
											?>
											<p class="text-color6"><?php echo $total_eleccion_popular; ?> de los 130 congresistas han tenido cargos de elección popular. <a href="<?php echo get_category_link(2).$parametro; //echo get_term_link(36); ?>" class="nounderline text-color6 view-all">Averigua cuáles acá</a></p>
										</div>
										
										<?php
											// CARGOS PARTIDIARIOS
											$cargos_partidiarios = 0;
											if( have_rows('cargos_partidarios') ):
												while( have_rows('cargos_partidarios') ) : the_row();
													if( have_rows('cargos') ):
														while( have_rows('cargos') ) : the_row();
															$cargos_partidiarios += 1;
														endwhile;
													endif;
												endwhile;
											endif;
										?>
										<div class="item-exp item-exp-cargos-partidiarios">
											<div class="flex space-between title-col align-item-center" style="<?php if($cargos_partidiarios > 0): ?>margin-bottom: 0;<?php endif; ?>">
												<h3 class="text-color5" style="<?php if($cargos_partidiarios > 0): ?>width:100%<?php endif;?>">Experiencia en cargos partidiarios</h3>
												<?php if($cargos_partidiarios == 0): ?>
												<div class="list-features">
													<div class="type-noregistra">No registra</div>
												</div>
												<?php	endif; ?>
											</div>
											<?php
												if( have_rows('cargos_partidarios') ):
													while( have_rows('cargos_partidarios') ) : the_row();
														if( have_rows('cargos') ):
											?>
												<div class="timeline relative">
													<?php	while( have_rows('cargos') ) : the_row(); ?>
														<div class="item-timeline relative flex space-between">
															<div class="timeline-year"><?php echo get_sub_field('anio'); ?></div>
															<div class="timeline-cargo"><?php echo get_sub_field('cargo'); ?></div>
														</div>
													<?php	endwhile; ?>
												</div>
											<?php
														endif;
													endwhile;
												endif;
											?>
											<?php 
												$tag = get_tag(39);
												$parametro = get_field('parametros_de_la_busqueda', $tag); 
											?>
											<p class="text-color6"><?php echo $total_cargos_partidiarios; ?> de los 130 congresistas tienen cargos partidarios. <a href="<?php echo get_category_link(2).$parametro; //echo get_term_link(36); ?>" class="nounderline text-color6 view-all">Explora quiénes son</a></p>
										</div>
										
										<?php
											// AFILIACIONES PARTIDIARIAS
											$afiliaciones_partidiarias = 0;
											if( have_rows('historial_de_afiliaciones_anteriores') ):
												while( have_rows('historial_de_afiliaciones_anteriores') ) : the_row();
													if( have_rows('afiliaciones') ):
														while( have_rows('afiliaciones') ) : the_row();
															$afiliaciones_partidiarias += 1;
														endwhile;
													endif;
												endwhile;
											endif;
										?>
										<div class="item-exp item-exp-afiliación-partidiaria">
											<div class="flex space-between title-col align-item-center" style="<?php if($afiliaciones_partidiarias > 0): ?>margin-bottom: 0;<?php endif; ?>">
												<h3 class="text-color5" style="<?php if($afiliaciones_partidiarias > 0): ?>width:100%<?php endif;?>">Historial de afiliaciones partidarias</h3>
												<?php if($afiliaciones_partidiarias == 0): ?>
												<div class="list-features">
													<div class="type-noregistra">No registra</div>
												</div>
												<?php	endif; ?>
											</div>
											<?php
												if( have_rows('historial_de_afiliaciones_anteriores') ):
													while( have_rows('historial_de_afiliaciones_anteriores') ) : the_row();
														if( have_rows('afiliaciones') ):
											?>
												<div class="timeline relative">
													<?php while( have_rows('afiliaciones') ) : the_row();	?>
														<div class="item-timeline relative flex space-between">
															<div class="timeline-year"><?php echo get_sub_field('anio'); ?></div>
															<div class="timeline-cargo"><?php echo get_sub_field('afiliacion'); ?></div>
														</div>
													<?php	endwhile;	?>
												</div>
											<?php
														endif;
													endwhile;
												endif;
											?>
											<p class="text-color6">¿Invitados o militantes? <?php echo $total_afiliaciones_partidiarias; ?> de los 130 congresistas tienen afiliaciones partidarias.</p>
										</div>
												
										<?php
											// EXPERIENCIA LABORAL
											$experiencia_laboral = 0;
											if( have_rows('experiencia_laboral_ultimos_2_anos') ):
												while( have_rows('experiencia_laboral_ultimos_2_anos') ) : the_row();
													if( have_rows('lista_de_experiencias_laborales') ):
														while( have_rows('lista_de_experiencias_laborales') ) : the_row();
															$experiencia_laboral += 1;
														endwhile;
													endif;
												endwhile;
											endif;
										?>
										<div class="item-exp item-exp-experiencia-laboral">
											<div class="flex space-between title-col align-item-center" style="<?php if($experiencia_laboral > 0): ?>margin-bottom: 0;<?php endif; ?>">
												<h3 class="text-color5" style="<?php if($experiencia_laboral > 0): ?>width:100%<?php endif;?>">Experiencia laboral</h3>
												<?php if($experiencia_laboral == 0): ?>
												<div class="list-features">
													<div class="type-noregistra">No registra</div>
												</div>
												<?php	endif; ?>
											</div>
											<?php
												if( have_rows('experiencia_laboral_ultimos_2_anos') ):
													while( have_rows('experiencia_laboral_ultimos_2_anos') ) : the_row();
														if( have_rows('lista_de_experiencias_laborales') ):
											?>
												<div class="timeline relative">
													<?php while( have_rows('lista_de_experiencias_laborales') ) : the_row(); ?>
														<div class="item-timeline relative flex space-between">
															<div class="timeline-year"><?php echo get_sub_field('anio_experiencia_laboral'); ?></div>
															<div class="timeline-cargo"><?php echo get_sub_field('experiencia_laboral'); ?></div>
														</div>
													<?php endwhile; ?>
												</div>
											<?php
														endif;
													endwhile;
												endif;
											?>
											<p class="text-color6">Trabajos en los que se han desempeñado el o la congresistas en los últimos dos años.</p>
										</div>
											
										<?php
											// PROFESIÓN/OCUPACIÓN
											$prof_ocup = get_field("profesion_ocupacion");
										?>
										<div class="item-exp item-exp-profesion-ocupacion">
											<div class="flex space-between title-col align-item-center">
												<h3 class="text-color5" style="width:100%">Profesión/Ocupación</h3>
												<div class="list-features">
													<div class="type-noregistra"><?php echo $prof_ocup; ?></div>
												</div>
											</div>
											<p class="text-color6"><?php //echo $total_prof_ocup_abogado_a; ?>Formación y quehaceres previos de el o la congresista</p>
										</div>

										<?php
											// EDUCACIÓN
											$educacion = get_field("educacion_mayor_nivel");
										?>
										<div class="item-exp item-exp-profesion-ocupacion">
											<div class="flex space-between title-col align-item-center">
												<h3 class="text-color5" style="width:50%">Educación</h3>
												<div class="list-features">
													<div class="type-noregistra"><?php echo $educacion; ?></div>
												</div>
											</div>
											<?php
											// echo $educacion;
												switch($educacion) {
													case "Primaria":
														$total_educ = $total_educ_primaria;
														break;
													case "Postgrado":
														$total_educ = $total_educ_postgrado;
														break;
													case "Secundaria":
														$total_educ = $total_educ_secundaria;
														break;
													case "Superior Universitaria":
														$total_educ = $total_educ_superior_universistaria;
														break;
													case "Superior no Universitaria":
														$total_educ = $total_educ_superior_no_universistaria;
														break;
													case "Técnico Superior":
														$total_educ = $total_educ_tecnico_superior;
														break;
												}
												// echo $total_educ;
												if($total_educ == 1) {
													$educ = $total_educ." congresista";
												} else {
													$educ = $total_educ." congresistas";
												}
											?>
											<p class="text-color6">Conoce acerca de la formación académica de <?php the_title();	?></p>
										</div>

									</div>
								</div>
							</div>

							<div class="block-resume comportamiento" id="comportamiento"  data-index="2">
								<div class="card">
									<h3 class="title-card flex align-item-center">Transparencia</h3>
									<div class="text-color6 down-title">Explora datos acerca del comportamiento ciudadano de <?php the_title(); ?></div>
									<div class="list-experiences">
										<?php $text_default = "No registra"; ?>

										<?php
											// SANCIÓN SERVIR
											// $sancion_servir = 0;
											// if( have_rows('sancion_servir') ):
											// 	while( have_rows('sancion_servir') ) : the_row();
											// 		if( have_rows('lista_de_sanciones') ):
											// 			while( have_rows('lista_de_sanciones') ) : the_row();
											// 				$sancion_servir += 1;
											// 			endwhile;
											// 		endif;
											// 	endwhile;
											// endif;
										?>
										<div class="item-exp item-exp-sentencias-civiles">
											<div class="flex space-between title-col">
												<h3 class="text-color5">Sanción Servir</h3>
												<div class="flex flex-direction-column">
													<div class="list-features">
														<?php
															if( have_rows('sancion_servir') ):
																while( have_rows('sancion_servir') ) : the_row();
														?>
															<?php	if( have_rows('lista_de_sanciones') ): ?>
																<?php while( have_rows('lista_de_sanciones') ) : the_row(); ?>
																	<div class="type-noregistra"><?php echo get_sub_field("sancion_desc"); ?></div>
																<?php endwhile; ?>
															<?php else: ?>
																<div class="type-noregistra"><?php echo $text_default; ?></div>
															<?php endif; ?>
														<?php
																endwhile;
															endif;
														?>
													</div>
												</div>
											</div>
											
											<?php
												/*
											?>
											<p class="text-color6"><?php echo $total_sancion_servir; ?> de los 130 congresistas tienen sentencias civiles.</p>
											<?php
												*/
											?>
											<p class="text-color6">Conoce si tu congresista registra sanciones administrativas disciplinarias, funcionales; así como sanciones penales que lo inhabilitan para desempeñar el cargo.</p>
										</div>

										<?php
											// SENTENCIAS CIVILES
											// $sentencias_civiles = 0;
											// if( have_rows('sentencias_civiles') ):
											// 	while( have_rows('sentencias_civiles') ) : the_row();
											// 		if( have_rows('lista_de_sentecias') ):
											// 			while( have_rows('lista_de_sentecias') ) : the_row();
											// 				$sentencias_civiles += 1;
											// 			endwhile;
											// 		endif;
											// 	endwhile;
											// endif;
										?>
										<div class="item-exp item-exp-sentencias-civiles">
											<div class="flex space-between title-col">
												<h3 class="text-color5">Sentencias civiles</h3>
												<div class="flex flex-direction-column">
													<div class="list-features">
														<?php
															if( have_rows('sentencias_civiles') ):
																while( have_rows('sentencias_civiles') ) : the_row();
														?>
															<?php	if( have_rows('lista_de_sentecias') ): ?>
																<?php while( have_rows('lista_de_sentecias') ) : the_row(); ?>
																	<div class="type-noregistra red"><?php echo get_sub_field("sentencia"); ?></div>
																<?php endwhile; ?>
															<?php else: ?>
																<div class="type-noregistra"><?php echo $text_default; ?></div>
															<?php endif; ?>
														<?php
																endwhile;
															endif;
														?>
													</div>
												</div>
											</div>
											<?php
												/*
											?>
											<p class="text-color6"><?php echo $total_sentencias_civiles; ?> de los 130 congresistas tienen sentencias civiles. <a href="<?php echo get_term_link(34); ?>" class="nounderline text-color6 view-all">Ver todos</a></p>
											<?php
												*/
											?>
											<?php 
												$tag = get_tag(34);
												$parametro = get_field('parametros_de_la_busqueda', $tag); 
											?>
											<p class="text-color6">Descubre si tu congresista cuenta con sentencias civiles y cuáles son. <a href="<?php echo get_category_link(2).$parametro; ?>" class="nounderline text-color6 view-all">Averigua aquí</a></p>
										</div>
										
										<?php
											// SENTENCIAS PENALES
											// $sentencias_penales = 0;
											// if( have_rows('sentencias_penales') ):
											// 	while( have_rows('sentencias_penales') ) : the_row();
											// 		if( have_rows('lista_de_sentecias') ):
											// 			while( have_rows('lista_de_sentecias') ) : the_row();
											// 				$sentencias_penales += 1;
											// 			endwhile;
											// 		endif;
											// 	endwhile;
											// endif;
										?>
										<div class="item-exp item-exp-sentencia-penales">
											<div class="flex space-between title-col">
												<h3 class="text-color5">Sentencias penales</h3>
												<div class="flex flex-direction-column">
													<div class="list-features">
														<?php
															if( have_rows('sentencias_penales') ):
																while( have_rows('sentencias_penales') ) : the_row();
														?>
															<?php	if( have_rows('lista_de_sentecias') ): ?>
																<?php while( have_rows('lista_de_sentecias') ) : the_row(); ?>
																	<div class="type-noregistra red"><?php echo get_sub_field("sentencia"); ?></div>
																<?php endwhile; ?>
															<?php else: ?>
																<div class="type-noregistra"><?php echo $text_default; ?></div>
															<?php endif; ?>
														<?php
																endwhile;
															endif;
														?>
													</div>
												</div>
											</div>
											<?php 
												$tag = get_tag(32);
												$parametro = get_field('parametros_de_la_busqueda', $tag); 
											?>
											<?php
												/*
											?>
											<p class="text-color6"><?php echo $total_sentencias_penales; ?> de los 130 congresistas tienen sentencias penales. <a href="<?php echo get_term_link(32); ?>" class="nounderline text-color6 view-all">Ver todos</a></p>
											<?php
												*/
											?>
											<p class="text-color6">Descubre si tu congresista está dentro de los 5 que cuentan con sentencias penales. <a href="<?php echo get_category_link(2).$parametro; ?>" class="nounderline text-color6 view-all">Averigua aquí</a></p>
										</div>
										<div class="item-exp item-exp-deudas-sunat">
											<div class="flex space-between title-col">
												<h3 class="text-color5">Deudas en SUNAT</h3>
												<div class="flex flex-direction-column">
													<div class="list-features">
														<?php if(intval(get_field("deuda_sunat")) > 0): ?>
															<div class="item-feature amount">S/ <?php echo get_field("deuda_sunat"); ?></div>
														<?php else: ?>
															<div class="type-noregistra">No registra</div>
														<?php endif; ?>
													</div>
												</div>
											</div>
											<?php 
												$tag = get_tag(33);
												$parametro = get_field('parametros_de_la_busqueda', $tag); 
											?>
											<?php
												/*
											?>
											<p class="text-color6"><?php echo $total_deuda_sunat; ?> de los 130 congresistas tienen deudas en SUNAT. <a href="<?php echo get_term_link(33); ?>" class="nounderline text-color6 view-all">Ver todos</a></p>
											<?php
												*/
											?>
											<p class="text-color6">Aquí podrás conocer a los <?php echo $total_deuda_sunat; ?> congresistas que registran deudas con el Estado peruano. <a href="<?php echo get_category_link(2).$parametro; ?>" class="nounderline text-color6 view-all">Explora aquí</a></p>
										</div>
									</div>
								</div>
							</div>

							<div class="block-resume elecciones" id="elecciones"  data-index="3">
								<div class="card">
									<h3 class="title-card flex align-item-center">Datos elecciones 2021</h3>
									<div class="text-color6 down-title">Explora cómo <?php the_title(); ?> llegó al congreso.</div>
									<div class="list-experiences">
										<div class="item-exp">
											<div class="flex space-between title-col">
												<h3 class="text-color5" style="width: 42%">Partido Político</h3>
												<div class="flex flex-direction-column">
													<div class="list-features">
														<?php
															$color_partido = get_field('color_del_partido', $terms[0]);
														?>
														<div class="type-noregistra register" style="color: white; background-color: <?php echo $color_partido; ?>"><?php echo $terms[0]->name; ?></div>
													</div>
												</div>
											</div>
											<p class="text-color6">Vínculos y afiliaciones. Esta es la organización política por la cual <?php	the_title(); ?> postuló al congreso 2021-2026.</p>
										</div>

										<div class="item-exp">
											<div class="flex space-between title-col">
												<h3 class="text-color5">Votos válidos</h3>
												<div class="flex flex-direction-column">
													<div class="list-features">
														<div class="item-feature amount"><?php echo get_field('votos'); ?></div>
													</div>
												</div>
											</div>
											<p class="text-color6">Descubre cuántas personas votaron por tu congresista en la región  <?php echo get_field('region'); ?>.</p>
										</div>

										<div class="item-exp">
											<div class="flex space-between title-col">
												<h3 class="text-color5">Designación Partidaria</h3>
												<div class="flex flex-direction-column">
													<div class="list-features">
														<?php	if(get_field('designado') == "No designado"):	?>
															<div class="type-noregistra red"><?php echo get_field('designado'); ?></div>
														<?php else: ?>
															<div class="type-noregistra" style=""><?php echo get_field('designado'); ?></div>
														<?php endif; ?>
													</div>
												</div>
											</div>

											<p class="text-color6">Designado directamente por la organización política para poder postular. (no pasa por elecciones internas)</p>

										</div>

										<div class="item-exp">
											<div class="flex space-between title-col">
												<h3 class="text-color5">Afiliado</h3>
												<div class="flex flex-direction-column">
													<div class="list-features">
														<?php	if(get_field('afiliado_al_partido_por_el_cual_postulo') == "NO"):	?>
															<div class="type-noregistra red">No afiliado</div>
														<?php else: ?>
															<div class="type-noregistra" style="">Afiliado</div>
														<?php endif; ?>
													</div>
												</div>
											</div>
											<p class="text-color6">Se encuentra inscrito en el partido por el cual postuló según información del registro de organizaciones políticas del JNE. Explora otros congresistas afiliados <a href="<?php echo get_category_link(2)."?afl=afiliado-al-partido"; ?>" class="nounderline text-color6 view-all">aquí</a></p>
											<?php
												/*
											?>
											<?php	if(get_field('afiliado_al_partido_por_el_cual_postulo') == "NO"):	?>
												<p class="text-color6">Afiliado: El o la congresista no se encuentra inscrito en la organización política por la cual postuló</p>
											<?php else: ?>
												<p class="text-color6">Afiliado: El o la congresista se encuentra inscrito en la organización política por la cual postuló</p>
											<?php endif; ?>
											<?php
												*/
											?>
											
										</div>

										<div class="item-exp">
											<div class="flex space-between">
												<h3 class="text-color5">Aportes electorales</h3>
												<div class="flex flex-direction-column title-col">
													<div class="list-features">
														<div class="item-feature amount">S/ <?php echo get_field('aporte_electoral'); ?></div>
													</div>
												</div>
											</div>
											<?php 
												$tag = get_tag(35);
												$parametro = get_field('parametros_de_la_busqueda', $tag); 
											?>
											<p class="text-color6">Sigue el dinero. Conoce si tu congresista ha aportado económicamente a alguna organización política. <a href="<?php echo get_category_link(2).$parametro; ?>" class="nounderline text-color6 view-all">Explora aquí</a></p>
											<?php
												/*
											?>
											<p class="text-color6"><?php echo $total_aporte_electoral; ?> de 130 realizaron aportes electorales a sus organizaciones políticas. <a href="<?php echo get_term_link(35); ?>" class="nounderline text-color6 view-all">Ver todos</a></p>
											<?php
												*/
											?>
										</div>

									</div>
								</div>
							</div>

						</div>
						<?php
							
						?>
						<a href="<?php echo get_category_link(2); ?>" class="shadow1 view-congr hover_yellow">Ver todos los congresistas</a>
						<?php
							
						?>
					</div>
					<?php endwhile; endif; ?>
					<div class="searched-single" >
						<div class="searched-single-sticky"  data-margin-top="150" data-sticky-class="sticky" data-sticky-wrap="true">
							<div class="list-top-congresistas">
								<div class="card" style="margin: 0">
									<h3>Ranking de búsquedas</h3>
									<div>
										<?php
											$args = array(
												'posts_per_page' => 4,
												'meta_key' => 'post_views',
												'orderby' => 'meta_value_num',
												'order' => 'DESC'
											);
											
											$popular_posts = new WP_Query($args);
											if ($popular_posts->have_posts()):
												while ($popular_posts->have_posts()):
													$popular_posts->the_post();

													$term = get_the_terms($post->ID, 'partido-politico');
													$color_partido = get_field('color_del_partido', $term[0]);
													// printobj($term[0]);
										?>
											<a href="<?php the_permalink(); ?>" title="<?php the_title(); ?>" class="flex shadow1 hover_yellow">
												<div class="photo-user relative">
													<?php
														$image = get_the_post_thumbnail_url( $post->ID, 'single-congresista');
													?>
													<div class="photo-user-in">
														<div class="frame-photo">
															<img src="<?php echo $image; ?>" alt="<?php the_title(); ?>" width="35" class="block img-center">
														</div>
													</div>
												</div>
												<div class="">
													<h2><?php the_title(); ?></h2>
													<div class="tag-partido" style="background-color: <?php echo $color_partido; ?>"><?php echo $term[0]->name;  ?></div>
												</div>
											</a>
										<?php
												endwhile;
											endif;
											wp_reset_postdata();
										?>
									</div>
								</div>
							</div>
						</div>
					</div>
				</div>
				<div class="space-padding" style="padding-bottom: 73px"></div>
			</div>
			<?php
				/*
			?>
			<div class="content-rating bg-type4 text-center">
				<div class="container">
					<h4>¿Qué tan útil fue este perfil?</h4>
					<div class="stars-single text-center">
						<?php echo do_shortcode('[bws-rating display="rate"]'); ?>
						<?php //echo do_shortcode('[bws-rating display="stars"]'); ?>
						
						<?php //echo do_shortcode('[bws-rating]'); ?>
						
					</div>
					<div class="use-data">El uso de los datos y cifras de este portal está sujeto a nuestra <a href="<?php echo get_page_link(3); ?>" class="nounderline">Política de Privacidad</a></div>
				</div>
			</div>
			<?php
				*/
			?>

				<?php //wp_link_pages(array('before' => __('Pages: ','html5reset'), 'next_or_number' => 'number')); ?>
				
				<?php //the_tags( __('Tags: ','html5reset'), ', ', ''); ?>
			
				<?php //posted_on(); ?>

			<?php //echo do_shortcode('[ratemypost]'); ?>
			<?php //echo do_shortcode('[bws-rating display="rate"]'); ?>
			
			<?php //edit_post_link(__('Edit this entry','html5reset'),'','.'); ?>

		</article>
	
</div>
<div class="top-site"></div>
<?php get_footer(); ?>