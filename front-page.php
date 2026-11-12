 	<?php get_header();
		/**
		 * The template for displaying singular post-types: posts, pages and user-defined custom post types.
		 *
		 * @package 
		 */

		if (! defined('ABSPATH')) {
			exit; // Exit if accessed directly.
		}

		while (have_posts()) :
			the_post();
		?>
 		<style>
 			.border-boletin {
 				padding: 0 40px !important;
 			}

 			@media (max-width: 1399.98px) {
 				.border-boletin {
 					padding: 0 20px !important;
 				}
 			}
 		</style>
 		<section class="section-h"></section>
 		<main>
 			<?php add_revslider('slider-2', 'homepage'); ?>
 			<script>
 				document.addEventListener("DOMContentLoaded", function() {
 					var img = document.querySelector(".optimiz img");
 					if (img) {
 						img.setAttribute("fetchpriority", "high");
 					}
 				});
 			</script>

 			<section class="identidad-palabras">
 				<div class="container">
 					<div class="row ">
 						<div class="col-12 text-center ">
 							<div class="main__title" aria-label="Prepa en Línea-SEP es">
 								Prepa en Línea-SEP es&nbsp;<span class="typewriter nocaret"></span>
 							</div>
 						</div>
 					</div>
 				</div>
 			</section>

 			<section class="hero-container d-none">
 				<!-- <video autoplay muted loop playsinline class="video-bg">
				<source src="<?php // echo get_template_directory_uri(); 
								?>/mp4/bg-video.mp4" type="video/mp4">
				</video> -->
 				<div id="video-placeholder"></div>
 				<script>
 					document.addEventListener("DOMContentLoaded", function() {
 						setTimeout(function() {
 							var placeholder = document.getElementById('video-placeholder');
 							placeholder.innerHTML = '<video autoplay muted loop playsinline class="video-bg"><source src="<?php echo get_template_directory_uri(); ?>/mp4/bg-video.mp4" type="video/mp4"></video>';
 						}, 5000);
 					});
 				</script>
 				<div class="overlay"></div>
 				<div class="content">
 					<h3 class="titulo-boletin-home mb-3" style="text-shadow: 2px 2px 4px #FFFFFF; -webkit-text-stroke: 1px white; font-weight:900">¿Por qué Prepa en Línea-SEP?</h3>
 					<h2 style="text-shadow: 2px 2px 4px #FFFFFF; -webkit-text-stroke: 0.8px white; font-weight:900">Descúbrelo aquí</h2>
 					<a class="btn-p video-play-button" href="https://www.youtube.com/embed/JpsmHruSL48?si=GW_sNASnYs929A-F" data-bs-toggle="modal" data-bs-target="#videofull" data-url="https://www.youtube.com/embed/JpsmHruSL48?si=GW_sNASnYs929A-F" rel="noopener" tabindex="0">
 						<svg width="125" height="125" viewBox="0 0 85 85" fill="none" xmlns="http://www.w3.org/2000/svg">
 							<path d="M33.9868 22.397C35.3783 22.2006 36.4096 22.8881 37.5882 23.4774L68.6258 40.6659C69.1987 41.1079 70.2791 42.2375 70.4101 42.9414C70.8193 45.2659 68.7731 46.0353 67.1361 46.9684L36.4096 62.9619C34.2979 64.206 31.5641 63.1256 31.2694 60.6046L31.0075 26.2603C31.0402 24.4269 32.0879 22.6753 34.0032 22.397H33.9868Z" fill="#5B5A5A" />
 							<path d="M23.1173 30.4838C25.8183 29.9927 27.2752 31.8262 27.488 34.3308L27.4553 52.4851C27.2916 53.9584 26.8824 55.3826 25.4418 56.021C22.8717 57.1833 20.6454 55.4644 20.3998 52.7797L20.4326 33.3486C20.629 31.9571 21.7094 30.7294 23.1173 30.4838Z" fill="#C1D13F" />
 							<path d="M82.7002 42.9248C82.7001 20.9578 64.8919 3.15039 42.9248 3.15039C20.9578 3.15049 3.15049 20.9578 3.15039 42.9248C3.15039 64.8919 20.9578 82.7001 42.9248 82.7002C64.8919 82.7002 82.7002 64.8919 82.7002 42.9248ZM85 42.9248C85 66.1622 66.1622 85 42.9248 85C19.6875 84.9999 0.849609 66.1621 0.849609 42.9248C0.849708 19.6876 19.6876 0.849708 42.9248 0.849609C66.1621 0.849609 84.9999 19.6875 85 42.9248Z" fill="#5B5A5A" />
 						</svg>
 					</a>
 				</div>
 			</section>

 			<section id="prepa-distinta">
 				<div class="container">
 					<div class="row justify-content-center">
 						<div class="col-12 text-center">
 							<h2 class="titulo">Una prepa <span>distinta</span> </h2>
 						</div>
 					</div>

 					<div class="row justify-content-center text-center">
 						<div class="col-12 text-center mb-5">
 							<h2 class="ns mt-5">Nuestros servicios</h2>
 						</div>
 					</div>
 				</div>


 				<div class="container cont mt-5">
 					<div class="row justify-content-center align-items-start">
 						<div class="col-xl-3 col-lg-6">
 							<div class="text-center border-boletin ">
 								<a class="btn btn-icono" href="https://sidat.dgb.sep.gob.mx/" target="_blank">
 									<svg width="139" height="50">
 										<use xlink:href="<?php echo get_template_directory_uri(); ?>/img/servicios.svg#sidat"></use>
 									</svg>
 									<p class="mt-2 parrafo-servicios">Inspira e Integra, apoyo para seguir aprendiendo sin detenerte.</p>
 								</a>
 							</div>
 						</div>
 						<div class="col-xl-3 col-lg-6 mt-5 m-lg-0">
 							<div class="text-center border-boletin ">
 								<a class="btn btn-icono" href="https://prepaenlinea.sep.gob.mx/proyecta360/" target="_blank">
 									<svg width="226" height="29">
 										<use xlink:href="<?php echo get_template_directory_uri(); ?>/img/servicios.svg#proyecta"></use>
 									</svg>
 									<p style="margin-top:28px;" class="parrafo-servicios">Descubre universidades, modalidades y guías para avanzar.</p>
 								</a>
 							</div>
 						</div>
 						<div class="col-xl-3 col-lg-6 mt-xl-0 mt-lg-5 mt-5">
 							<div class="text-center border-boletin ">
 								<a class="btn-icono" href="https://prepaenlinea.sep.gob.mx/readi" target="_blank">
 									<svg width="162" height="50">
 										<use xlink:href="<?php echo get_template_directory_uri(); ?>/img/servicios.svg#readi"></use>
 									</svg>
 									<p class="mt-2 parrafo-servicios">Cursos, talleres y conferencias para fortalecer tu aprendizaje a tu ritmo.</p>
 								</a>
 							</div>
 						</div>
 						<div class="col-xl-3 col-lg-6 mt-xl-0 mt-lg-5 mt-5">
 							<div class="text-center border-boletin ">
 								<a class="btn-icono" href="https://prepaenlinea.sep.gob.mx/difusion-cultural" target="_blank">
 									<svg width="108" height="50" viewBox="0 0 108 50" fill="none" xmlns="http://www.w3.org/2000/svg">
 										<path d="M53.8009 6.60833V19.7083H48.6738V18.4667C48.201 18.9583 47.6368 19.3333 47.0063 19.5833C46.3675 19.8333 45.6955 19.9583 44.982 19.9583C43.3311 19.9583 42.0037 19.45 40.9999 18.4417C39.996 17.425 39.4982 15.9 39.4982 13.8583V6.60833H44.8825V12.9083C44.8825 13.8 45.0235 14.4417 45.3139 14.825C45.5959 15.2083 46.0191 15.4 46.5749 15.4C47.0976 15.4 47.5373 15.1917 47.8857 14.7667C48.2341 14.3417 48.4084 13.675 48.4084 12.7667V6.60833H53.8009ZM57.9988 19.5917C56.9203 19.35 56.0409 19.0417 55.3772 18.6583L56.8539 15.0917C57.4595 15.4583 58.173 15.75 59.0026 15.95C59.8322 16.1583 60.6287 16.2583 61.4085 16.2583C62.0307 16.2583 62.4621 16.2083 62.711 16.1C62.9599 16 63.0844 15.8417 63.0844 15.6333C63.0844 15.425 62.9267 15.2833 62.6198 15.2C62.3128 15.1167 61.8067 15.0417 61.1099 14.9583C60.0479 14.8333 59.1354 14.6667 58.3887 14.4667C57.642 14.2667 56.9866 13.8833 56.4225 13.3083C55.8584 12.7333 55.5763 11.9083 55.5763 10.8417C55.5763 9.99167 55.8335 9.23333 56.3395 8.56667C56.8456 7.9 57.6089 7.35833 58.6127 6.95833C59.6248 6.55833 60.8361 6.35833 62.2464 6.35833C63.2337 6.35833 64.196 6.45 65.1418 6.63333C66.0876 6.81667 66.8923 7.08333 67.5643 7.43333L66.0876 11C64.9427 10.3583 63.69 10.0417 62.3211 10.0417C61.143 10.0417 60.554 10.25 60.554 10.6667C60.554 10.875 60.7116 11.025 61.0269 11.1083C61.3421 11.2 61.8482 11.2833 62.5285 11.3583C63.5904 11.4833 64.4947 11.65 65.2331 11.8583C65.9714 12.0667 66.6268 12.4583 67.191 13.0333C67.7551 13.6083 68.0372 14.4333 68.0372 15.5C68.0372 16.3167 67.78 17.0583 67.2739 17.725C66.7679 18.3917 66.0046 18.9333 64.9842 19.3333C63.9637 19.7333 62.7359 19.9333 61.2924 19.9333C60.1807 19.9333 59.0856 19.8167 57.9988 19.575V19.5917ZM69.6549 6.60833H75.0475V19.7083H69.6549V6.60833ZM80.4234 19.075C79.2702 18.4917 78.366 17.6833 77.7189 16.6583C77.0635 15.625 76.7399 14.4583 76.7399 13.15C76.7399 11.8417 77.0635 10.675 77.7189 9.64167C78.3743 8.60833 79.2702 7.80833 80.4234 7.23333C81.5766 6.65833 82.8791 6.375 84.3226 6.375C85.7662 6.375 87.0936 6.65833 88.2467 7.23333C89.3999 7.80833 90.2959 8.60833 90.943 9.64167C91.5901 10.675 91.9054 11.8417 91.9054 13.15C91.9054 14.4583 91.5818 15.625 90.943 16.6583C90.3042 17.6917 89.3999 18.4917 88.2467 19.075C87.0936 19.6583 85.7828 19.95 84.3226 19.95C82.8625 19.95 81.5766 19.6583 80.4234 19.075ZM85.2269 0.116667H90.354L85.3182 5.175H81.7425L85.2269 0.116667ZM85.8491 15.05C86.2474 14.5917 86.4465 13.9583 86.4465 13.15C86.4465 12.3417 86.2474 11.7083 85.8491 11.2583C85.4509 10.8083 84.9449 10.5917 84.3226 10.5917C83.7004 10.5917 83.1944 10.8167 82.7961 11.2583C82.3979 11.7083 82.1988 12.3333 82.1988 13.15C82.1988 13.9667 82.3979 14.6 82.7961 15.05C83.1944 15.5083 83.7004 15.7333 84.3226 15.7333C84.9449 15.7333 85.4509 15.5083 85.8491 15.05ZM106.532 7.83333C107.511 8.80833 108 10.275 108 12.2417V19.7167H102.607V13.175C102.607 11.675 102.077 10.925 101.006 10.925C100.401 10.925 99.9112 11.1333 99.5379 11.5583C99.1646 11.9833 98.9737 12.65 98.9737 13.5583V19.7167H93.5812V6.60833H98.7083V7.9C99.2143 7.39167 99.8034 7.00833 100.475 6.75C101.139 6.49167 101.869 6.36667 102.649 6.36667C104.258 6.36667 105.544 6.85 106.523 7.825L106.532 7.83333ZM75.089 2.81667C75.089 4.30833 73.886 5.525 72.3927 5.525C70.8994 5.525 69.6964 4.31667 69.6964 2.81667C69.6964 1.31667 70.8994 0.108333 72.3927 0.108333C73.886 0.108333 75.089 1.31667 75.089 2.81667ZM8.19665 0H0V19.7417H8.19665C13.6224 19.7417 18.0277 15.325 18.0277 9.86667C18.0277 4.41667 13.6307 0 8.19665 0ZM12.6351 9.875C12.6351 12.9 10.196 15.35 7.18451 15.35H6.00645V4.4H7.18451C10.196 4.4 12.6351 6.85 12.6351 9.875Z" fill="url(#paint0_linear_3154_26)" />
 										<path d="M4.72884 38.725C3.26871 37.9583 2.12383 36.8833 1.29421 35.5083C0.464587 34.1333 0.0497772 32.5667 0.0497772 30.8167C0.0497772 29.0667 0.464587 27.5 1.29421 26.125C2.12383 24.75 3.26871 23.675 4.72884 22.9083C6.18897 22.1417 7.83162 21.7583 9.65678 21.7583C11.3326 21.7583 12.8259 22.0583 14.145 22.65C15.4558 23.2417 16.5426 24.1 17.3971 25.225L13.7219 28.5167C12.6517 27.1667 11.399 26.4833 9.94715 26.4833C8.72761 26.4833 7.75695 26.875 7.01029 27.6583C6.27193 28.4417 5.8986 29.4917 5.8986 30.8167C5.8986 32.1417 6.27193 33.1917 7.01029 33.975C7.74866 34.7583 8.72761 35.15 9.94715 35.15C11.3907 35.15 12.6517 34.475 13.7219 33.1167L17.3971 36.4083C16.5426 37.5333 15.4558 38.3917 14.145 38.9833C12.8342 39.575 11.3326 39.875 9.65678 39.875C7.83162 39.875 6.18897 39.4917 4.72884 38.725Z" fill="url(#paint1_linear_3154_26)" />
 										<path d="M37.2417 21.1083H42.8167V39.4833H37.2417V21.1083Z" fill="url(#paint2_linear_3154_26)" />
 										<path d="M56.9369 39.0083C56.0989 39.4833 54.9541 39.725 53.5105 39.725C51.619 39.725 50.1672 39.2667 49.1467 38.35C48.1263 37.4333 47.6202 36.0583 47.6202 34.225V30.7583H45.7702V26.675H47.6202V22.8833H53.1953V26.675H55.9579V30.7583H53.1953V34.175C53.1953 34.5917 53.3031 34.9083 53.5188 35.1417C53.7345 35.375 54.0083 35.4917 54.3567 35.4917C54.8296 35.4917 55.2527 35.3667 55.6178 35.1167L56.9452 39L56.9369 39.0083Z" fill="url(#paint3_linear_3154_26)" />
 										<path d="M73.0813 25.9333V39.475H67.78V38.1833C67.2905 38.6917 66.7098 39.075 66.0544 39.3333C65.399 39.5917 64.7021 39.7167 63.9554 39.7167C62.2464 39.7167 60.8776 39.1917 59.8405 38.1417C58.8035 37.0917 58.2891 35.5167 58.2891 33.4V25.925H63.8642V32.4333C63.8642 33.3583 64.0135 34.0167 64.3039 34.4167C64.6026 34.8167 65.034 35.0083 65.6064 35.0083C66.1456 35.0083 66.6019 34.7917 66.9587 34.35C67.3237 33.9167 67.4979 33.225 67.4979 32.2833V25.9167H73.073L73.0813 25.9333Z" fill="url(#paint4_linear_3154_26)" />
 										<path d="M85.2103 25.6833V30.6333C84.7706 30.5667 84.3558 30.5333 83.9742 30.5333C82.0661 30.5333 81.112 31.5083 81.112 33.4583V39.475H75.537V25.9333H80.8382V27.3917C81.8255 26.25 83.2773 25.6833 85.202 25.6833H85.2103Z" fill="url(#paint5_linear_3154_26)" />
 										<path d="M98.1275 27.2833C99.3802 28.35 100.002 29.9833 100.002 32.2V39.4833H94.8256V37.7C94.1868 39.05 92.9092 39.7333 91.0011 39.7333C89.9309 39.7333 89.0266 39.55 88.2799 39.175C87.5333 38.8 86.9691 38.3 86.5792 37.6667C86.1893 37.0333 85.9985 36.3167 85.9985 35.525C85.9985 34.1917 86.5045 33.175 87.525 32.4833C88.5454 31.7917 90.0885 31.4417 92.1626 31.4417H94.4025C94.22 30.3833 93.3738 29.8583 91.8639 29.8583C91.2583 29.8583 90.6361 29.95 90.0138 30.1417C89.3916 30.3333 88.8524 30.5917 88.4127 30.925L86.6373 27.2333C87.4088 26.7583 88.338 26.375 89.4331 26.1083C90.5282 25.8333 91.615 25.7 92.7018 25.7C95.0662 25.7 96.8748 26.2333 98.1275 27.3V27.2833ZM93.7388 36.0333C94.0541 35.8167 94.2781 35.5 94.4274 35.0667V34.125H93.0502C91.9137 34.125 91.3495 34.5083 91.3495 35.2667C91.3495 35.5833 91.4657 35.8417 91.7063 36.05C91.9468 36.2583 92.2704 36.3583 92.6769 36.3583C93.0834 36.3583 93.4236 36.25 93.7388 36.0333Z" fill="url(#paint6_linear_3154_26)" />
 										<path d="M102.641 20.8083H107.983V39.475H102.641V20.8083Z" fill="url(#paint7_linear_3154_26)" />
 										<path d="M107.983 40.825H34.5537V43.125H107.983V40.825Z" fill="url(#paint8_linear_3154_26)" />
 										<path d="M25.4445 2.81667C25.4445 4.30833 24.2415 5.525 22.7482 5.525C21.2549 5.525 20.0519 4.31667 20.0519 2.81667C20.0519 1.31667 21.2549 0.116667 22.7482 0.116667C24.2415 0.116667 25.4445 1.325 25.4445 2.825V2.81667ZM34.3131 5.75833C34.3131 5.24167 34.4044 4.75 34.6367 4.5C34.869 4.25 35.1842 4.125 35.5824 4.125C35.9475 4.125 36.354 4.225 36.802 4.43333L38.0879 0.675C37.7063 0.466667 37.2334 0.308333 36.6609 0.2C36.0885 0.0916666 35.4995 0.0333333 34.8938 0.0333333C33.0521 0.0333333 31.6168 0.533333 30.6047 1.53333C29.5843 2.53333 29.045 4.05 29.045 5.75833V6.675H27.2862V10.5167H29.0782V12.2917H29.0616V42.575C29.0616 43.5167 28.8791 44.2083 28.5224 44.6417C28.1573 45.0833 27.7093 45.3 27.1701 45.3C26.5976 45.3 26.1579 45.1 25.8676 44.7083C25.5689 44.3083 25.4279 43.65 25.4279 42.725V6.65833H19.8528V43.6833C19.8528 45.8 20.3672 47.375 21.4042 48.425C22.4412 49.475 23.8101 50 25.5191 50C26.2575 50 26.9544 49.875 27.6181 49.6167C28.2735 49.3583 28.8542 48.975 29.3437 48.4667V49.7583H34.5786V10.5083H37.1504V6.66667H34.338V5.75L34.3131 5.75833Z" fill="url(#paint9_linear_3154_26)" />
 										<path d="M29.0616 40.825H0.0580734V43.125H29.0616V40.825Z" fill="url(#paint10_linear_3154_26)" />
 										<defs>
 											<linearGradient id="paint0_linear_3154_26" x1="0.0580289" y1="41.9752" x2="29.0616" y2="41.9752" gradientUnits="userSpaceOnUse">
 												<stop offset="0.02" stop-color="#A5C73B" />
 												<stop offset="1" stop-color="#788927" />
 											</linearGradient>
 											<linearGradient id="paint1_linear_3154_26" x1="0.0580289" y1="41.9752" x2="29.0616" y2="41.9752" gradientUnits="userSpaceOnUse">
 												<stop stop-color="#812F86" />
 												<stop offset="1" stop-color="#492152" />
 											</linearGradient>
 											<linearGradient id="paint2_linear_3154_26" x1="0.0580289" y1="41.9752" x2="29.0616" y2="41.9752" gradientUnits="userSpaceOnUse">
 												<stop stop-color="#812F86" />
 												<stop offset="1" stop-color="#492152" />
 											</linearGradient>
 											<linearGradient id="paint3_linear_3154_26" x1="0.0580289" y1="41.9752" x2="29.0616" y2="41.9752" gradientUnits="userSpaceOnUse">
 												<stop stop-color="#812F86" />
 												<stop offset="1" stop-color="#492152" />
 											</linearGradient>
 											<linearGradient id="paint4_linear_3154_26" x1="0.0580289" y1="41.9752" x2="29.0616" y2="41.9752" gradientUnits="userSpaceOnUse">
 												<stop stop-color="#812F86" />
 												<stop offset="1" stop-color="#492152" />
 											</linearGradient>
 											<linearGradient id="paint5_linear_3154_26" x1="0.0580289" y1="41.9752" x2="29.0616" y2="41.9752" gradientUnits="userSpaceOnUse">
 												<stop stop-color="#812F86" />
 												<stop offset="1" stop-color="#492152" />
 											</linearGradient>
 											<linearGradient id="paint6_linear_3154_26" x1="0.0580289" y1="41.9752" x2="29.0616" y2="41.9752" gradientUnits="userSpaceOnUse">
 												<stop stop-color="#812F86" />
 												<stop offset="1" stop-color="#492152" />
 											</linearGradient>
 											<linearGradient id="paint7_linear_3154_26" x1="0.0580289" y1="41.9752" x2="29.0616" y2="41.9752" gradientUnits="userSpaceOnUse">
 												<stop stop-color="#812F86" />
 												<stop offset="1" stop-color="#492152" />
 											</linearGradient>
 											<linearGradient id="paint8_linear_3154_26" x1="0.0580289" y1="41.9752" x2="29.0616" y2="41.9752" gradientUnits="userSpaceOnUse">
 												<stop offset="0.02" stop-color="#A5C73B" />
 												<stop offset="1" stop-color="#788927" />
 											</linearGradient>
 											<linearGradient id="paint9_linear_3154_26" x1="0.0580289" y1="41.9752" x2="29.0616" y2="41.9752" gradientUnits="userSpaceOnUse">
 												<stop stop-color="#E4645E" />
 												<stop offset="1" stop-color="#C04848" />
 											</linearGradient>
 											<linearGradient id="paint10_linear_3154_26" x1="0.0580289" y1="41.9752" x2="29.0616" y2="41.9752" gradientUnits="userSpaceOnUse">
 												<stop offset="0.02" stop-color="#A5C73B" />
 												<stop offset="1" stop-color="#788927" />
 											</linearGradient>
 										</defs>
 									</svg>
 									<p class="mt-2 parrafo-servicios">Vive experiencias culturales con actividades nuevas y creativas.</p>
 								</a>
 							</div>
 						</div>
 					</div>

 					<div class="row justify-content-center align-items-center mt-4 mt-md-4 mt-lg-5 mt-xl-3 mt-xxl-5">
 						<!-- <div class="col-lg-3 text-center">
						<div class="descripcion-servicios ">
							<a class="btn-icono" href="#" target="_blank">
								<svg width="50" height="50">
									<use xlink:href="<?php echo get_template_directory_uri(); ?>/img/servicios.svg#vida-saludable" />
								</svg>
								<div class="titulo-servicios mt-2">
									Vida saludable
								</div>
							</a>
						</div>
					</div> -->
 						<div class="col-lg-3 text-center border-boletin">
 							<div class=" mt-0 mt-lg-4 mt-xl-1 mt-xxl-3">
 								<a class="btn-icono" href="https://prepaenlinea.sep.gob.mx/bolsa-trabajo/" target="_blank">
 									<svg width="105" height="55" viewBox="0 0 170 92" fill="none" xmlns="http://www.w3.org/2000/svg">
 										<path d="M149.48 14.71C150.13 15.08 150.65 15.58 151.06 16.23V9.66H154.71V28.25H151.21V26.34C150.7 27.16 150.11 27.75 149.45 28.12C148.79 28.49 147.98 28.68 147 28.68C145.39 28.68 144.04 28.03 142.94 26.73C141.84 25.43 141.29 23.76 141.29 21.72C141.29 19.37 141.83 17.52 142.91 16.17C143.99 14.82 145.44 14.15 147.25 14.15C148.08 14.15 148.82 14.33 149.47 14.7L149.48 14.71ZM150.37 24.51C150.9 23.75 151.17 22.77 151.17 21.57C151.17 19.89 150.74 18.68 149.89 17.96C149.37 17.52 148.76 17.3 148.07 17.3C147.02 17.3 146.25 17.7 145.75 18.49C145.25 19.28 145.01 20.27 145.01 21.45C145.01 22.72 145.26 23.74 145.76 24.5C146.26 25.26 147.02 25.64 148.04 25.64C149.06 25.64 149.83 25.26 150.36 24.5L150.37 24.51Z" fill="url(#paint0_linear_3154_25)" />
 										<path d="M166.15 14.76C167.11 15.19 167.9 15.87 168.53 16.8C169.09 17.62 169.46 18.57 169.63 19.65C169.73 20.28 169.77 21.19 169.75 22.38H159.72C159.78 23.76 160.26 24.73 161.16 25.28C161.71 25.63 162.37 25.8 163.14 25.8C163.96 25.8 164.63 25.59 165.14 25.17C165.42 24.94 165.67 24.63 165.88 24.22H169.56C169.46 25.04 169.02 25.87 168.23 26.71C167 28.05 165.27 28.72 163.05 28.72C161.22 28.72 159.6 28.15 158.2 27.03C156.8 25.9 156.1 24.06 156.1 21.52C156.1 19.14 156.73 17.31 158 16.03C159.26 14.76 160.9 14.12 162.92 14.12C164.12 14.12 165.2 14.34 166.16 14.76H166.15ZM160.76 17.87C160.25 18.39 159.93 19.1 159.8 20H166C165.93 19.04 165.61 18.32 165.04 17.82C164.47 17.33 163.75 17.08 162.91 17.08C161.99 17.08 161.27 17.34 160.76 17.87Z" fill="url(#paint1_linear_3154_25)" />
 										<path d="M0 53.3H3.84V45.63H10.96V53.3H15.43V58.42H10.96V72.96C10.96 74.09 11.1 74.79 11.39 75.07C11.67 75.35 12.55 75.49 14.01 75.49C14.23 75.49 14.46 75.49 14.7 75.48C14.94 75.47 15.18 75.46 15.42 75.44V80.81L12.01 80.94C8.61 81.06 6.29 80.47 5.04 79.18C4.23 78.35 3.83 77.08 3.83 75.37V58.43H0V53.3Z" fill="url(#paint2_linear_3154_25)" />
 										<path d="M35.32 52.4C35.41 52.4 35.62 52.42 35.94 52.44V59.81C35.49 59.76 35.08 59.73 34.73 59.71C34.38 59.69 34.09 59.69 33.87 59.69C30.98 59.69 29.03 60.63 28.04 62.52C27.48 63.58 27.21 65.21 27.21 67.41V80.56H19.97V53.05H26.83V57.85C27.94 56.02 28.91 54.76 29.73 54.09C31.08 52.96 32.83 52.4 34.98 52.4C35.12 52.4 35.23 52.4 35.32 52.41V52.4Z" fill="url(#paint3_linear_3154_25)" />
 										<path d="M51.05 63.82C52.39 63.65 53.35 63.44 53.92 63.19C54.95 62.75 55.47 62.07 55.47 61.14C55.47 60.01 55.07 59.23 54.28 58.81C53.49 58.38 52.32 58.17 50.79 58.17C49.07 58.17 47.85 58.59 47.13 59.43C46.62 60.05 46.28 60.9 46.11 61.95H39.17C39.32 59.55 40 57.57 41.2 56.02C43.11 53.6 46.39 52.39 51.03 52.39C54.05 52.39 56.74 52.99 59.09 54.18C61.44 55.38 62.61 57.63 62.61 60.94V73.56C62.61 74.44 62.63 75.5 62.66 76.74C62.71 77.68 62.85 78.32 63.09 78.66C63.33 79 63.68 79.27 64.15 79.49V80.55H56.33C56.11 79.99 55.96 79.47 55.88 78.99C55.8 78.51 55.73 77.95 55.68 77.32C54.68 78.4 53.53 79.31 52.23 80.07C50.67 80.96 48.91 81.41 46.95 81.41C44.45 81.41 42.38 80.7 40.74 79.28C39.1 77.86 38.29 75.84 38.29 73.24C38.29 69.86 39.6 67.41 42.23 65.9C43.67 65.08 45.79 64.49 48.59 64.14L51.06 63.84L51.05 63.82ZM55.45 67.17C54.99 67.46 54.52 67.69 54.05 67.86C53.58 68.04 52.94 68.2 52.12 68.35L50.48 68.65C48.95 68.92 47.84 69.25 47.17 69.63C46.04 70.29 45.47 71.3 45.47 72.68C45.47 73.91 45.82 74.8 46.51 75.34C47.2 75.89 48.04 76.16 49.03 76.16C50.6 76.16 52.05 75.71 53.37 74.8C54.69 73.89 55.38 72.23 55.43 69.83V67.15L55.45 67.17Z" fill="url(#paint4_linear_3154_25)" />
 										<path d="M92.39 56.35C94.45 58.96 95.48 62.32 95.48 66.45C95.48 70.58 94.46 74.26 92.44 77.07C90.42 79.88 87.58 81.29 83.94 81.29C81.66 81.29 79.82 80.83 78.43 79.93C77.6 79.39 76.71 78.45 75.74 77.1V80.56H68.65V43.41H75.84V56.63C76.75 55.35 77.76 54.37 78.86 53.7C80.16 52.86 81.82 52.44 83.84 52.44C87.48 52.44 90.33 53.74 92.39 56.35ZM86.38 73.11C87.41 71.61 87.93 69.64 87.93 67.2C87.93 65.25 87.68 63.63 87.17 62.35C86.2 59.93 84.42 58.72 81.83 58.72C79.24 58.72 77.39 59.91 76.41 62.28C75.9 63.54 75.65 65.17 75.65 67.18C75.65 69.54 76.18 71.49 77.23 73.04C78.28 74.59 79.88 75.36 82.04 75.36C83.91 75.36 85.36 74.61 86.39 73.11H86.38Z" fill="url(#paint5_linear_3154_25)" />
 										<path d="M111.37 63.82C112.71 63.65 113.67 63.44 114.24 63.19C115.27 62.75 115.79 62.07 115.79 61.14C115.79 60.01 115.39 59.23 114.6 58.81C113.81 58.38 112.64 58.17 111.11 58.17C109.39 58.17 108.17 58.59 107.45 59.43C106.94 60.05 106.6 60.9 106.43 61.95H99.49C99.64 59.55 100.32 57.57 101.52 56.02C103.43 53.6 106.71 52.39 111.35 52.39C114.37 52.39 117.06 52.99 119.41 54.18C121.76 55.38 122.93 57.63 122.93 60.94V73.56C122.93 74.44 122.95 75.5 122.98 76.74C123.03 77.68 123.17 78.32 123.41 78.66C123.65 79 124 79.27 124.47 79.49V80.55H116.65C116.43 79.99 116.28 79.47 116.2 78.99C116.12 78.51 116.05 77.95 116 77.32C115 78.4 113.85 79.31 112.55 80.07C110.99 80.96 109.23 81.41 107.27 81.41C104.77 81.41 102.7 80.7 101.06 79.28C99.42 77.86 98.61 75.84 98.61 73.24C98.61 69.86 99.92 67.41 102.55 65.9C103.99 65.08 106.11 64.49 108.91 64.14L111.38 63.84L111.37 63.82ZM115.77 67.17C115.31 67.46 114.84 67.69 114.37 67.86C113.9 68.04 113.26 68.2 112.44 68.35L110.8 68.65C109.27 68.92 108.16 69.25 107.49 69.63C106.36 70.29 105.79 71.3 105.79 72.68C105.79 73.91 106.14 74.8 106.83 75.34C107.52 75.89 108.36 76.16 109.35 76.16C110.92 76.16 112.37 75.71 113.69 74.8C115.01 73.89 115.7 72.23 115.75 69.83V67.15L115.77 67.17Z" fill="url(#paint6_linear_3154_25)" />
 										<path d="M126.09 85.83C126.49 85.86 126.78 85.88 126.95 85.89C127.12 85.9 127.27 85.9 127.4 85.9C128.11 85.9 128.64 85.73 129 85.38C129.36 85.03 129.54 84.37 129.54 83.37V53.16H136.73V83.5C136.73 86.27 136.18 88.33 135.09 89.66C134 90.99 131.85 91.65 128.65 91.65C128.43 91.65 128.11 91.65 127.68 91.62C127.25 91.6 126.72 91.59 126.08 91.57V85.82L126.09 85.83ZM136.74 49.76H129.55V43.12H136.74V49.76Z" fill="url(#paint7_linear_3154_25)" />
 										<path d="M166.52 77.19C164.2 80.06 160.67 81.49 155.95 81.49C151.23 81.49 147.7 80.06 145.37 77.19C143.04 74.32 141.89 70.87 141.89 66.84C141.89 62.81 143.05 59.43 145.37 56.53C147.69 53.63 151.22 52.17 155.95 52.17C160.68 52.17 164.2 53.63 166.52 56.53C168.84 59.44 170 62.88 170 66.84C170 70.8 168.84 74.32 166.52 77.19ZM160.76 73.21C161.89 71.71 162.45 69.59 162.45 66.83C162.45 64.07 161.89 61.95 160.76 60.47C159.63 58.99 158.02 58.24 155.91 58.24C153.8 58.24 152.19 58.98 151.05 60.47C149.92 61.96 149.35 64.08 149.35 66.83C149.35 69.58 149.92 71.71 151.05 73.21C152.19 74.7 153.8 75.45 155.91 75.45C158.02 75.45 159.63 74.7 160.76 73.21Z" fill="url(#paint8_linear_3154_25)" />
 										<path d="M27.82 3.96C28.96 5.54 29.53 7.43 29.53 9.64C29.53 11.85 28.96 13.74 27.81 15.12C27.17 15.89 26.22 16.6 24.97 17.24C26.87 17.93 28.3 19.02 29.27 20.52C30.24 22.02 30.72 23.84 30.72 25.97C30.72 28.1 30.17 30.15 29.06 31.9C28.36 33.06 27.48 34.04 26.43 34.83C25.24 35.74 23.84 36.36 22.23 36.7C20.62 37.04 18.86 37.2 16.97 37.2H0.2V0H18.18C22.72 0.07 25.93 1.39 27.82 3.96ZM7.62 6.46V14.66H16.66C18.28 14.66 19.59 14.35 20.59 13.74C21.6 13.13 22.1 12.04 22.1 10.47C22.1 8.74 21.43 7.59 20.1 7.04C18.95 6.65 17.49 6.46 15.7 6.46H7.62ZM7.62 20.82V30.74H16.65C18.26 30.74 19.52 30.52 20.42 30.08C22.05 29.27 22.86 27.72 22.86 25.44C22.86 23.51 22.07 22.18 20.49 21.45C19.61 21.05 18.37 20.84 16.77 20.82H7.62Z" fill="url(#paint9_linear_3154_25)" />
 										<path d="M75.74 37.2H68.55V0H75.74V37.2Z" fill="url(#paint10_linear_3154_25)" />
 										<path d="M88.33 28.42C88.48 29.7 88.81 30.61 89.32 31.15C90.22 32.11 91.87 32.59 94.29 32.59C95.71 32.59 96.84 32.38 97.68 31.96C98.52 31.54 98.94 30.91 98.94 30.07C98.94 29.23 98.6 28.65 97.93 28.23C97.26 27.81 94.75 27.09 90.41 26.06C87.28 25.29 85.08 24.32 83.8 23.16C82.52 22.02 81.88 20.37 81.88 18.21C81.88 15.67 82.88 13.49 84.88 11.66C86.88 9.83 89.69 8.92 93.31 8.92C96.93 8.92 99.55 9.61 101.72 10.98C103.89 12.35 105.13 14.72 105.45 18.08H98.26C98.16 17.16 97.9 16.42 97.48 15.88C96.69 14.9 95.34 14.42 93.43 14.42C91.86 14.42 90.74 14.66 90.08 15.15C89.41 15.64 89.08 16.21 89.08 16.87C89.08 17.69 89.43 18.29 90.14 18.66C90.85 19.05 93.35 19.71 97.65 20.65C100.52 21.32 102.66 22.34 104.09 23.7C105.5 25.08 106.21 26.8 106.21 28.87C106.21 31.6 105.19 33.82 103.16 35.55C101.13 37.27 97.99 38.14 93.74 38.14C89.49 38.14 86.21 37.23 84.14 35.4C82.08 33.57 81.04 31.25 81.04 28.42H88.33Z" fill="url(#paint11_linear_3154_25)" />
 										<path d="M122.39 20.47C123.73 20.3 124.69 20.09 125.26 19.84C126.29 19.4 126.81 18.72 126.81 17.8C126.81 16.67 126.41 15.89 125.62 15.47C124.83 15.04 123.66 14.83 122.13 14.83C120.41 14.83 119.19 15.25 118.47 16.09C117.96 16.71 117.62 17.55 117.45 18.61H110.51C110.66 16.2 111.34 14.23 112.54 12.68C114.45 10.26 117.73 9.05 122.37 9.05C125.4 9.05 128.08 9.65 130.43 10.84C132.78 12.04 133.95 14.29 133.95 17.6V30.22C133.95 31.1 133.97 32.16 134 33.4C134.05 34.34 134.19 34.98 134.43 35.32C134.66 35.66 135.02 35.94 135.49 36.15V37.21H127.67C127.45 36.65 127.3 36.13 127.22 35.65C127.14 35.16 127.07 34.61 127.02 33.98C126.02 35.06 124.87 35.97 123.57 36.73C122.01 37.62 120.25 38.07 118.29 38.07C115.78 38.07 113.72 37.36 112.08 35.94C110.44 34.52 109.63 32.5 109.63 29.9C109.63 26.52 110.94 24.07 113.57 22.56C115.01 21.74 117.13 21.15 119.93 20.79L122.4 20.49L122.39 20.47ZM126.79 23.82C126.33 24.11 125.87 24.34 125.4 24.51C124.93 24.69 124.29 24.85 123.47 25L121.83 25.3C120.29 25.57 119.19 25.9 118.52 26.28C117.39 26.94 116.82 27.95 116.82 29.33C116.82 30.56 117.17 31.45 117.86 31.99C118.55 32.54 119.39 32.81 120.38 32.81C121.95 32.81 123.4 32.36 124.72 31.45C126.04 30.54 126.73 28.89 126.78 26.48V23.8L126.79 23.82Z" fill="url(#paint12_linear_3154_25)" />
 										<path d="M33.77 45.71C34.54 45.27 35.02 44.77 35.18 44.62C36.87 42.94 38.56 41.26 40.24 39.58L41.92 37.9C41.92 37.9 41.98 37.83 42.01 37.8C42.04 37.82 42.08 37.84 42.12 37.86C43.81 38.83 45.62 39.44 47.51 39.68C50.04 40 52.44 39.71 54.66 38.81C56.67 38 58.39 36.87 59.81 35.45C61.43 33.82 62.4 32.09 62.97 30.74C64.32 27.54 64.21 24.64 64.05 23.17C63.98 22.65 63.9 22.13 63.78 21.62C62.61 16.72 59.69 13.21 55.09 11.19C52.53 10.07 49.79 9.73 46.91 10.19C43.78 10.69 41.07 12.05 38.85 14.23C36.45 16.59 34.99 19.42 34.52 22.64C34.05 25.89 34.62 29 36.21 31.9L36.35 32.16L29.52 38.99C28.63 39.88 28.12 40.76 27.92 41.74C27.5 43.76 29.13 45.78 30.69 46.21C31.36 46.39 32.09 46.31 32.09 46.31C32.84 46.22 33.37 45.93 33.76 45.7L33.77 45.71ZM58.75 24.88C58.76 30.18 54.6 34.35 49.27 34.38C46.78 34.32 44.36 33.4 42.56 31.6C40.76 29.79 39.78 27.41 39.79 24.89C39.83 19.63 43.99 15.46 49.28 15.41C54.58 15.46 58.74 19.62 58.76 24.89L58.75 24.88Z" fill="url(#paint13_linear_3154_25)" />
 										<path d="M50.4 18.74C51.61 18.78 52.77 19.02 53.88 19.47C54.65 19.78 55.02 20.59 54.73 21.35C54.45 22.09 53.65 22.48 52.88 22.2C51.85 21.82 50.81 21.59 49.71 21.74C47.53 22.03 45.91 23.13 44.86 25.07C44.76 25.26 44.67 25.45 44.56 25.64C44.15 26.32 43.35 26.56 42.66 26.22C41.97 25.87 41.66 25.08 41.97 24.36C42.46 23.21 43.15 22.19 44.06 21.33C45.36 20.1 46.89 19.31 48.64 18.97C49.21 18.86 49.8 18.83 50.38 18.76L50.4 18.74Z" fill="url(#paint14_linear_3154_25)" />
 										<path d="M169.75 33.01H141.3V36.47H169.75V33.01Z" fill="url(#paint15_linear_3154_25)" />
 										<defs>
 											<linearGradient id="paint0_linear_3154_25" x1="141.3" y1="19.1701" x2="154.71" y2="19.1701" gradientUnits="userSpaceOnUse">
 												<stop stop-color="#E2635E" />
 												<stop offset="1" stop-color="#BE4748" />
 											</linearGradient>
 											<linearGradient id="paint1_linear_3154_25" x1="156.09" y1="21.42" x2="169.75" y2="21.42" gradientUnits="userSpaceOnUse">
 												<stop stop-color="#E2635E" />
 												<stop offset="1" stop-color="#BE4748" />
 											</linearGradient>
 											<linearGradient id="paint2_linear_3154_25" x1="8.91" y1="44.27" x2="7.17" y2="77.33" gradientUnits="userSpaceOnUse">
 												<stop stop-color="#802F84" />
 												<stop offset="1" stop-color="#492052" />
 											</linearGradient>
 											<linearGradient id="paint3_linear_3154_25" x1="28.5397" y1="45.31" x2="26.7997" y2="78.36" gradientUnits="userSpaceOnUse">
 												<stop stop-color="#802F84" />
 												<stop offset="1" stop-color="#492052" />
 											</linearGradient>
 											<linearGradient id="paint4_linear_3154_25" x1="52.81" y1="46.5802" x2="51.07" y2="79.6402" gradientUnits="userSpaceOnUse">
 												<stop stop-color="#802F84" />
 												<stop offset="1" stop-color="#492052" />
 											</linearGradient>
 											<linearGradient id="paint5_linear_3154_25" x1="82.4404" y1="48.1404" x2="80.7004" y2="81.2004" gradientUnits="userSpaceOnUse">
 												<stop stop-color="#802F84" />
 												<stop offset="1" stop-color="#492052" />
 											</linearGradient>
 											<linearGradient id="paint6_linear_3154_25" x1="112.96" y1="49.7502" x2="111.22" y2="82.8102" gradientUnits="userSpaceOnUse">
 												<stop stop-color="#802F84" />
 												<stop offset="1" stop-color="#492052" />
 											</linearGradient>
 											<linearGradient id="paint7_linear_3154_25" x1="133.21" y1="50.8202" x2="131.47" y2="83.8702" gradientUnits="userSpaceOnUse">
 												<stop stop-color="#802F84" />
 												<stop offset="1" stop-color="#492052" />
 											</linearGradient>
 											<linearGradient id="paint8_linear_3154_25" x1="156.72" y1="52.0501" x2="154.98" y2="85.1101" gradientUnits="userSpaceOnUse">
 												<stop stop-color="#802F84" />
 												<stop offset="1" stop-color="#492052" />
 											</linearGradient>
 											<linearGradient id="paint9_linear_3154_25" x1="15.8102" y1="-0.82" x2="14.9402" y2="32.89" gradientUnits="userSpaceOnUse">
 												<stop offset="0.02" stop-color="#A3C53B" />
 												<stop offset="1" stop-color="#788627" />
 											</linearGradient>
 											<linearGradient id="paint10_linear_3154_25" x1="72.5998" y1="0.65" x2="71.7298" y2="34.36" gradientUnits="userSpaceOnUse">
 												<stop offset="0.02" stop-color="#A3C53B" />
 												<stop offset="1" stop-color="#788627" />
 											</linearGradient>
 											<linearGradient id="paint11_linear_3154_25" x1="94.33" y1="1.20984" x2="93.46" y2="34.9198" gradientUnits="userSpaceOnUse">
 												<stop offset="0.02" stop-color="#A3C53B" />
 												<stop offset="1" stop-color="#788627" />
 											</linearGradient>
 											<linearGradient id="paint12_linear_3154_25" x1="123.38" y1="1.95985" x2="122.51" y2="35.6699" gradientUnits="userSpaceOnUse">
 												<stop offset="0.02" stop-color="#A3C53B" />
 												<stop offset="1" stop-color="#788627" />
 											</linearGradient>
 											<linearGradient id="paint13_linear_3154_25" x1="27.8605" y1="28.1602" x2="64.1505" y2="28.1602" gradientUnits="userSpaceOnUse">
 												<stop offset="0.02" stop-color="#A3C53B" />
 												<stop offset="1" stop-color="#788627" />
 											</linearGradient>
 											<linearGradient id="paint14_linear_3154_25" x1="41.8809" y1="22.5502" x2="54.8309" y2="22.5502" gradientUnits="userSpaceOnUse">
 												<stop offset="0.02" stop-color="#A3C53B" />
 												<stop offset="1" stop-color="#788627" />
 											</linearGradient>
 											<linearGradient id="paint15_linear_3154_25" x1="-0.000174193" y1="34.7398" x2="169.75" y2="34.7398" gradientUnits="userSpaceOnUse">
 												<stop stop-color="#E2635E" />
 												<stop offset="1" stop-color="#BE4748" />
 											</linearGradient>
 										</defs>
 									</svg>
 									<p class="mt-2 parrafo-servicios">Explora vacantes, conecta con empresas aliadas y crece profesionalmente.</p>
 								</a>
 							</div>
 						</div>
 					</div>

 					<div class="row justify-content-center mt-lg-5 mt-5 mt-xl-0 mt-xxl-5">
 						<div class="col-lg-4 text-center mt-5 mt-md-5 mt-lg-4 mt-xxl-0">
 							<p class="titulo-servicios-dos">Modelo educativo</p>
 							<p class="parrafo-servicios">
 								No escolarizado <br>
 								Horarios flexibles <br>
 								Centrado en el estudiante <br>
 								Aprendizaje social y significativo
 							</p>
 							<a class="btn-leer-mas mx-auto" href="https://prepaenlinea.sep.gob.mx/modelo-educativo/">
 								Más información
 								<svg xmlns="http://www.w3.org/2000/svg" fill="none" viewBox="0 0 24 24" height="15px" width="15px"
 									class="icon">
 									<path stroke-linejoin="round" stroke-linecap="round" stroke-miterlimit="10" stroke-width="1.5"
 										stroke="#292D32"
 										d="M8.91016 19.9201L15.4302 13.4001C16.2002 12.6301 16.2002 11.3701 15.4302 10.6001L8.91016 4.08008">
 									</path>
 								</svg>
 							</a>
 						</div>
 						<div class="col-lg-4 text-center mt-3 mt-md-3 mt-lg-4 mt-xxl-0">
 							<p class="titulo-servicios-dos">Plan de estudios</p>
 							<p class="parrafo-servicios">
 								2 años 6 meses <br>
 								23 módulos <br>
 								5 áreas disciplinares<br>
 								Formación para el trabajo
 							</p>
 							<a class="btn-leer-mas mx-auto" href="https://prepaenlinea.sep.gob.mx/plan-de-estudios/">
 								Más información
 								<svg xmlns="http://www.w3.org/2000/svg" fill="none" viewBox="0 0 24 24" height="15px" width="15px"
 									class="icon">
 									<path stroke-linejoin="round" stroke-linecap="round" stroke-miterlimit="10" stroke-width="1.5"
 										stroke="#292D32"
 										d="M8.91016 19.9201L15.4302 13.4001C16.2002 12.6301 16.2002 11.3701 15.4302 10.6001L8.91016 4.08008">
 									</path>
 								</svg>
 							</a>
 						</div>
 					</div>

 					<div class="row">
 						<div class="line-boletines-svg d-none d-xl-inline-block" style="top:-55px;">
 							<div class=" text-center " >
<svg class="svg-responsivo-742" viewBox="0 0 1324 742" preserveAspectRatio="none" fill="none" xmlns="http://www.w3.org/2000/svg">
  <!-- Líneas verticales centrales (grosor fijo de 2px) -->
  <line x1="662" y1="0"      x2="662" y2="41.5"   stroke="#D9D9D9" stroke-width="2" vector-effect="non-scaling-stroke" />
  <line x1="662" y1="231.25" x2="662" y2="258.5"  stroke="#D9D9D9" stroke-width="2" vector-effect="non-scaling-stroke" />
  <line x1="662" y1="434.5"  x2="662" y2="456.86" stroke="#D9D9D9" stroke-width="2" vector-effect="non-scaling-stroke" />
  <line x1="662" y1="705.65" x2="662" y2="742"    stroke="#D9D9D9" stroke-width="2" vector-effect="non-scaling-stroke" />

  <!-- Fila superior: 4 cajas (Y: 41.5 a 231.25 -> alto 189.75) -->
  <path d="M 328 41.5 H 30 A 29.5 29.5 0 0 0 0.5 71 V 201.75 A 29.5 29.5 0 0 0 30 231.25 H 328 Z" 
        stroke="#D9D9D9" stroke-width="1" vector-effect="non-scaling-stroke" />
  <rect x="328" y="41.5" width="334" height="189.75" 
        stroke="#D9D9D9" stroke-width="1" vector-effect="non-scaling-stroke" />
  <rect x="662" y="41.5" width="335" height="189.75" 
        stroke="#D9D9D9" stroke-width="1" vector-effect="non-scaling-stroke" />
  <path d="M 997 41.5 H 1294 A 29.5 29.5 0 0 1 1323.5 71 V 201.75 A 29.5 29.5 0 0 1 1294 231.25 H 997 Z" 
        stroke="#D9D9D9" stroke-width="1" vector-effect="non-scaling-stroke" />

  <!-- Caja central (X: 499.5 a 824.5, Y: 258.5 a 434.5 -> alto 176) -->
  <rect x="499.5" y="258.5" width="325" height="176" rx="26.5" 
        stroke="#D9D9D9" stroke-width="1" vector-effect="non-scaling-stroke" />

  <!-- Fila inferior: 2 cajas (Y: 456.86 a 705.65 -> alto 248.79) -->
  <path d="M 662 456.86 H 253.77 A 29.5 29.5 0 0 0 224.27 486.36 V 676.15 A 29.5 29.5 0 0 0 253.77 705.65 H 662 Z" 
        stroke="#D9D9D9" stroke-width="1" vector-effect="non-scaling-stroke" />
  <path d="M 662 456.86 H 1070.23 A 29.5 29.5 0 0 1 1099.73 486.36 V 676.15 A 29.5 29.5 0 0 1 1070.23 705.65 H 662 Z" 
        stroke="#D9D9D9" stroke-width="1" vector-effect="non-scaling-stroke" />
</svg>
								

<!-- <svg  viewBox="0 0 1324 732" fill="none" xmlns="http://www.w3.org/2000/svg">
<path d="M797 414V415H527V414H797ZM824 387V286C824 271.089 811.912 259 797 259H527C512.088 259 500 271.089 500 286V387C500 401.912 512.088 414 527 414V415C511.536 415 499 402.464 499 387V286C499 270.537 511.536 258 527 258H797C812.464 258 825 270.537 825 286V387C825 402.464 812.464 415 797 415V414C811.912 414 824 401.912 824 387Z" fill="#D9D9D9"/>
<path d="M660.932 8.74224e-08L662.932 0V42.8906H660.932V8.74224e-08Z" fill="#D9D9D9"/>
<path d="M660.932 231.75H662.932V258.789H660.932V231.75Z" fill="#D9D9D9"/>
<path d="M0 201.75L0 71.0007C0 54.4321 13.4315 41.0007 30 41.0007H328V231.75H30V230.75H327V42.0007H30C13.9837 42.0007 1 54.9844 1 71.0007V201.75C1 217.766 13.9837 230.75 30 230.75V231.75L29.2256 231.74C13.0149 231.329 0 218.059 0 201.75Z" fill="#D9D9D9"/>
<path d="M662 41.0007V231.75H328V41.0007H662ZM329 230.75H661V42.0007H329V230.75Z" fill="#D9D9D9"/>
<path d="M997 41.0007V231.75H662V41.0007H997ZM663 230.75H996V42.0007H663V230.75Z" fill="#D9D9D9"/>
<path d="M660.932 414.569H662.932V456.363H660.932V414.569Z" fill="#D9D9D9"/>
<path d="M660.932 696.152H662.932V731.42H660.932V696.152Z" fill="#D9D9D9"/>
<path d="M223.775 666.152V486.363C223.775 469.795 237.206 456.363 253.775 456.363H662V696.152H253.775V695.152H661V457.363H253.775C237.758 457.363 224.775 470.347 224.775 486.363V666.152C224.775 682.169 237.759 695.152 253.775 695.152V696.152L253 696.143C237.047 695.738 224.189 682.88 223.784 666.927L223.775 666.152Z" fill="#D9D9D9"/>
<path d="M1099.23 666.152V486.363C1099.23 470.347 1086.24 457.364 1070.23 457.363H663V695.152H1070.23V696.152H662V456.363H1070.23L1071 456.373C1087.21 456.784 1100.23 470.054 1100.23 486.363V666.152L1100.22 666.927C1099.81 682.88 1086.95 695.738 1071 696.143L1070.23 696.152V695.152C1086.24 695.152 1099.23 682.168 1099.23 666.152Z" fill="#D9D9D9"/>
<path d="M1323 201.75V71.0007C1323 54.9844 1310.02 42.0007 1294 42.0007H998V230.75H1294V231.75H997V41.0007H1294L1294.77 41.0104C1310.99 41.4212 1324 54.6911 1324 71.0007V201.75L1323.99 202.524C1323.59 218.478 1310.73 231.336 1294.77 231.74L1294 231.75V230.75C1310.02 230.75 1323 217.766 1323 201.75Z" fill="#D9D9D9"/>
</svg> -->

 								

 								<!-- <svg viewBox="0 0 1324 702" fill="none" xmlns="http://www.w3.org/2000/svg">
							<path d="M660.932 -0.000488194L662.932 -0.000488281V42.8901H660.932V-0.000488194Z" fill="#D9D9D9"/>
							<path d="M660.932 231.749H662.932V248.789H660.932V231.749Z" fill="#D9D9D9"/>
							<path d="M0 201.749V71.0002C0 54.4316 13.4315 41.0002 30 41.0002H328V231.749H30V230.749H327V42.0002H30C13.9837 42.0002 1 54.9839 1 71.0002V201.749C1 217.765 13.9837 230.749 30 230.749V231.749L29.2256 231.739C13.0149 231.329 0 218.059 0 201.749Z" fill="#D9D9D9"/>
							<path d="M662 41.0002V231.749H328V41.0002H662ZM329 230.749H661V42.0002H329V230.749Z" fill="#D9D9D9"/>
							<path d="M997 41.0002V231.749H662V41.0002H997ZM663 230.749H996V42.0002H663V230.749Z" fill="#D9D9D9"/>
							<path d="M336 334.78V279C336 262.431 349.431 249 366 249H662.338V364.78H366V363.78H661.338V250H366C349.984 250 337 262.984 337 279V334.78C337 350.796 349.984 363.78 366 363.78V364.78C349.431 364.78 336 351.349 336 334.78Z" fill="#D9D9D9"/>
							<path d="M987.338 334.569V278.788C987.338 262.772 974.354 249.788 958.338 249.788H663V363.569H958.338V364.569H662V248.788H958.338C974.907 248.788 988.338 262.22 988.338 278.788V334.569C988.338 351.137 974.907 364.569 958.338 364.569V363.569C974.354 363.569 987.338 350.585 987.338 334.569Z" fill="#D9D9D9"/>
							<path d="M660.932 364.569L662.932 364.569V406.363L660.932 406.363V364.569Z" fill="#D9D9D9"/>
							<path d="M660.932 636.152H662.932V701.419H660.932V636.152Z" fill="#D9D9D9"/>
							<path d="M223.775 606.152V436.363C223.775 419.794 237.206 406.363 253.775 406.363H662V636.152H253.775V635.152H661V407.363H253.775C237.758 407.363 224.775 420.347 224.775 436.363V606.152C224.775 622.168 237.759 635.152 253.775 635.152V636.152L253 636.142C237.047 635.738 224.189 622.88 223.784 606.926L223.775 606.152Z" fill="#D9D9D9"/>
							<path d="M1099.23 606.152V436.363C1099.23 420.347 1086.24 407.363 1070.23 407.363H663V635.152H1070.23V636.152H662V406.363H1070.23L1071 406.373C1087.21 406.784 1100.23 420.053 1100.23 436.363V606.152L1100.22 606.926C1099.81 622.879 1086.95 635.738 1071 636.142L1070.23 636.152V635.152C1086.24 635.152 1099.23 622.168 1099.23 606.152Z" fill="#D9D9D9"/>
							<path d="M1323 201.749V71.0002C1323 54.9839 1310.02 42.0002 1294 42.0002H998V230.749H1294V231.749H997V41.0002H1294L1294.77 41.0099C1310.99 41.4207 1324 54.6906 1324 71.0002V201.749L1323.99 202.524C1323.59 218.477 1310.73 231.335 1294.77 231.739L1294 231.749V230.749C1310.02 230.749 1323 217.765 1323 201.749Z" fill="#D9D9D9"/>
							</svg> -->
 							</div>
 						</div>

 						<div class="line-boletines-svg-tb d-none d-lg-block d-xl-none">
 							<div class="text-center">
 								<svg width="935" height="918" viewBox="0 0 935 918" fill="none" xmlns="http://www.w3.org/2000/svg">
 									<path d="M466.932 8.74224e-08L468.932 0V42.8906H466.932V8.74224e-08Z" fill="#D9D9D9" />
 									<path d="M466.932 191.75H468.932V218.789H466.932V191.75Z" fill="#D9D9D9" />
 									<path d="M466.932 369.75H468.932V417H466.932V369.75Z" fill="#D9D9D9" />
 									<path d="M0 161.749L0 71.0003C0 54.4318 13.4315 41.0003 30 41.0003H468V191.749H30V190.749H467V42.0003H30C13.9837 42.0003 1 54.984 1 71.0003V161.749C1 177.766 13.9837 190.749 30 190.749V191.749L29.2256 191.74C13.0149 191.329 0 178.059 0 161.749Z" fill="#D9D9D9" />
 									<path d="M466.932 581.776H468.932V638.363H466.932V581.776Z" fill="#D9D9D9" />
 									<path d="M466.932 862.152H468.932V917.42H466.932V862.152Z" fill="#D9D9D9" />
 									<path d="M136.775 833.152V668.363C136.775 651.795 150.206 638.363 166.775 638.363H468V863.152H166.775V862.152H467V639.363H166.775C150.758 639.363 137.775 652.347 137.775 668.363V833.152C137.775 849.168 150.759 862.152 166.775 862.152V863.152L166 863.142C150.047 862.738 137.189 849.88 136.784 833.927L136.775 833.152Z" fill="#D9D9D9" />
 									<path d="M797.226 833.152V668.363C797.226 652.347 784.242 639.363 768.226 639.363H469V862.152H768.226V863.152H468V638.363H768.226L769 638.373C785.211 638.784 798.226 652.054 798.226 668.363V833.152L798.216 833.927C797.811 849.88 784.953 862.738 769 863.142L768.226 863.152V862.152C784.242 862.152 797.225 849.168 797.226 833.152Z" fill="#D9D9D9" />
 									<path d="M934 161.75V71.0008C934 54.9846 921.016 42.0008 905 42.0008H469V190.75H905V191.75L468 191.749V41.0003L905 41.0008L905.774 41.0106C921.985 41.4213 935 54.6912 935 71.0008V161.75L934.99 162.524C934.586 178.478 921.728 191.336 905.774 191.74L905 191.75V190.75C921.016 190.75 934 177.766 934 161.75Z" fill="#D9D9D9" />
 									<path d="M0 339.749L0 249C0 232.432 13.4315 219 30 219H468V369.749H30V368.749H467V220H30C13.9837 220 1 232.984 1 249V339.749C1 355.766 13.9837 368.749 30 368.749V369.749L29.2256 369.74C13.0149 369.329 0 356.059 0 339.749Z" fill="#D9D9D9" />
 									<path d="M934 339.75V249.001C934 232.985 921.016 220.001 905 220.001H469V368.75H905V369.75L468 369.749V219L905 219.001L905.774 219.011C921.985 219.421 935 232.691 935 249.001V339.75L934.99 340.524C934.586 356.478 921.728 369.336 905.774 369.74L905 369.75V368.75C921.016 368.75 934 355.766 934 339.75Z" fill="#D9D9D9" />
 									<path d="M583 581V582H355V581H583ZM611 553V446C611 430.537 598.464 418 583 418H355C339.536 418 327 430.537 327 446V553C327 568.464 339.536 581 355 581V582C338.984 582 326 569.017 326 553V446C326 430.234 338.581 417.407 354.252 417.01L355 417H583L583.748 417.01C599.419 417.407 612 430.234 612 446V553C612 569.017 599.016 582 583 582V581C598.464 581 611 568.464 611 553Z" fill="#D9D9D9" />
 								</svg>


 								<!-- <svg width="935" height="868" viewBox="0 0 935 868" fill="none" xmlns="http://www.w3.org/2000/svg">
							<path d="M466.932 -0.000488194L468.932 -0.000488281V42.8901H466.932V-0.000488194Z" fill="#D9D9D9"/>
							<path d="M466.932 201.749H468.932V228.788H466.932V201.749Z" fill="#D9D9D9"/>
							<path d="M466.932 389.749H468.932V426.788H466.932V389.749Z" fill="#D9D9D9"/>
							<path d="M0 171.749V70.9998C0 54.4313 13.4315 40.9998 30 40.9998H468V201.749H30V200.749H467V41.9998H30C13.9837 41.9998 1 54.9836 1 70.9998V171.749C1 187.765 13.9837 200.749 30 200.749V201.749L29.2256 201.739C13.0149 201.328 0 188.058 0 171.749Z" fill="#D9D9D9"/>
							<path d="M240.662 512.569V456.788C240.662 440.22 254.094 426.788 270.662 426.788H468V542.569H270.662V541.569H467V427.788H270.662C254.646 427.788 241.662 440.772 241.662 456.788V512.569C241.662 528.585 254.646 541.569 270.662 541.569V542.569C254.094 542.569 240.662 529.137 240.662 512.569Z" fill="#D9D9D9"/>
							<path d="M695.338 512.569V456.788C695.338 440.772 682.354 427.788 666.338 427.788H469V541.569H666.338V542.569H468V426.788H666.338C682.907 426.788 696.338 440.22 696.338 456.788V512.569C696.338 529.137 682.907 542.569 666.338 542.569V541.569C682.354 541.569 695.338 528.585 695.338 512.569Z" fill="#D9D9D9"/>
							<path d="M466.932 541.569H468.932V588.363H466.932V541.569Z" fill="#D9D9D9"/>
							<path d="M466.932 812.152H468.932V867.419H466.932V812.152Z" fill="#D9D9D9"/>
							<path d="M136.775 783.152V618.363C136.775 601.794 150.206 588.363 166.775 588.363H468V813.152H166.775V812.152H467V589.363H166.775C150.758 589.363 137.775 602.346 137.775 618.363V783.152C137.775 799.168 150.759 812.152 166.775 812.152V813.152L166 813.142C150.047 812.738 137.189 799.879 136.784 783.926L136.775 783.152Z" fill="#D9D9D9"/>
							<path d="M797.226 783.152V618.363C797.226 602.346 784.242 589.363 768.226 589.363H469V812.152H768.226V813.152H468V588.363H768.226L769 588.372C785.211 588.783 798.226 602.053 798.226 618.363V783.152L798.216 783.926C797.811 799.879 784.953 812.738 769 813.142L768.226 813.152V812.152C784.242 812.152 797.225 799.168 797.226 783.152Z" fill="#D9D9D9"/>
							<path d="M934 171.749V71.0003C934 54.9841 921.016 42.0003 905 42.0003H469V200.749H905V201.749L468 201.749V40.9998L905 41.0003L905.774 41.0101C921.985 41.4209 935 54.6907 935 71.0003V171.749L934.99 172.524C934.586 188.477 921.728 201.335 905.774 201.74L905 201.749V200.749C921.016 200.749 934 187.766 934 171.749Z" fill="#D9D9D9"/>
							<path d="M0 359.749V259C0 242.431 13.4315 229 30 229H468V389.749H30V388.749H467V230H30C13.9837 230 1 242.984 1 259V359.749C1 375.765 13.9837 388.749 30 388.749V389.749L29.2256 389.739C13.0149 389.328 0 376.058 0 359.749Z" fill="#D9D9D9"/>
							<path d="M934 359.749V259C934 242.984 921.016 230 905 230H469V388.749H905V389.749L468 389.749V229L905 229L905.774 229.01C921.985 229.421 935 242.691 935 259V359.749L934.99 360.524C934.586 376.477 921.728 389.335 905.774 389.74L905 389.749V388.749C921.016 388.749 934 375.766 934 359.749Z" fill="#D9D9D9"/>
							</svg> -->
 							</div>
 						</div>

 						<div class="line-boletines-svg-mb d-block d-md-block d-lg-none" style="top:-75px">
 							<div class="text-center">
 								<svg width="353" height="1389" viewBox="0 0 353 1389" fill="none" xmlns="http://www.w3.org/2000/svg">
 									<path d="M0 988C6.04086e-09 987.741 0.00324488 987.483 0.00976562 987.226C0.420519 971.015 13.6904 958 30 958V959C13.9837 959 1 971.984 1 988V1173H352V988C352 971.984 339.016 959 323 959H30V958H176V902H30C13.6904 902 0.420519 888.985 0.00976562 872.774L0 872V72C3.02309e-08 71.7411 0.00324486 71.4829 0.00976562 71.2256C0.42052 55.015 13.6904 42 30 42V43C13.9837 43 1 55.9837 1 72V211H352V72C352 55.9837 339.016 43 323 43H30V42H176V0H178V42H323L323.774 42.0098C339.985 42.4205 353 55.6904 353 72V872L352.99 872.774C352.586 888.728 339.728 901.586 323.774 901.99L323 902H178V958H323L323.774 958.01C339.985 958.421 353 971.69 353 988V1359L352.99 1359.77C352.586 1375.73 339.728 1388.59 323.774 1388.99L323 1389H30C13.6904 1389 0.420519 1375.99 0.00976562 1359.77L0 1359V988ZM1 1359C1 1375.02 13.9837 1388 30 1388H323C339.016 1388 352 1375.02 352 1359V1174H1V1359ZM1 872C1 888.016 13.9837 901 30 901H323C339.016 901 352 888.016 352 872V716H1V872ZM1 715H352V716H1V715ZM1 715H352V381H1V715ZM1 380H352V212H1V380Z" fill="#D9D9D9" />
 									<path d="M353.006 548L353 549L1 547L1.00568 546L353.006 548Z" fill="#D9D9D9" />
 								</svg>
 							</div>
 						</div>

 					</div>
 				</div>
 			</section>

 			<section id="boletines">
 				<div class="container">
 					<div class="row">
 						<div class="col-12 text-center">
 							<h2 class="titulou">Boletines</h2>
 						</div>
 					</div>
 					<div class="row my-4">
 						<div class="col-12">
 							<?php get_template_part('template-parts/boletines-home'); ?>
 						</div>
 					</div>
 					<div class="row justify-content-center mb-5">
 						<div class="col-lg-4">
 							<p class="my-3 text-center"><a class="btn-dos btn-lg btn w-100" aria-current="page" href="<?php echo SITE_URL ?>/boletines">Ver todos</a>
 							</p>
 						</div>
 					</div>
 				</div>
 			</section>

 			<section class="banner-colavorativos">
 				<div class="container">
 					<div class="row text-center">
 						<div class="col-12">
 							<div class="list">
 								<div class="list-item">
 									<a href="https://prepaenlinea.sep.gob.mx/nos-emociona-presentar-a-las-personas-ganadoras-de-este-ano/" target="_blank">
 										<img src="https://prepaenlinea.sep.gob.mx/wp-content/uploads/2026/10/Resultados_CCL_2026_Banner.webp" loading="lazy" alt="Concurso de calaveras literarias"
 											width="1296" height="279">
 									</a>
 								</div>
 								<div class="list-item">
 									<a href="https://prepaenlinea.sep.gob.mx/wp-content/uploads/2026/10/09C.05_Cartel-ganadores_Voces-que-Inspiran.pdf" target="_blank">
 										<img src="https://prepaenlinea.sep.gob.mx/wp-content/uploads/2026/10/09C.05_Cartel-ganadores_Voces-que-Inspiran_Banner.webp" loading="lazy" alt="Concurso de calaveras literarias"
 											width="1296" height="279">
 									</a>
 								</div>
 								<div class="list-item">
 									<a href="https://bidiban.sep.gob.mx/Home" target="_blank">
 										<img src="https://prepaenlinea.sep.gob.mx/wp-content/uploads/2026/09/Banners_Campana_BIDIBAN_Septiembre-02.webp" loading="lazy" alt="BIDIBAN"
 											width="1296" height="279">
 									</a>
 								</div>
 								<div class="list-item">
 									<a href="https://dgb.sep.gob.mx/storage/recursos/PDF/yJVqptS2Fu-09C.05_Convocatoria_del_Proyecto_Voces_que_Inspiran_Transformacion.pdf" target="_blank">
 										<img src="https://prepaenlinea.sep.gob.mx/wp-content/uploads/2026/09/09C.05_Convocatoria-Voces-que-Inspiran_Banner.webp" loading="lazy" alt="voces que inspirarn"
 											width="1296" height="279">
 									</a>
 								</div>
 								<div class="list-item">
 									<a href="https://www.segundoinformedegobierno.gob.mx/" target="_blank">
 										<img src="https://prepaenlinea.sep.gob.mx/wp-content/uploads/2026/08/Banner-Escritorio_-Segundo-Informe-scaled.webp" loading="lazy" alt="segundo informe de gobierno"
 											width="1296" height="279">
 									</a>
 								</div>

 								<div class=" list-item">
 									<a href="https://abcdelasemociones.sep.gob.mx/" target="_blank">
 										<img src="<?php echo get_template_directory_uri(); ?>/img/banners-h-6.webp" loading="lazy" alt="El ABC de las emociones salud mental para las y los jóvenes"
 											width="1296" height="279">
 									</a>
 								</div>

 								<div class="list-item">
 									<a href="https://prepaenlinea.sep.gob.mx/wp-content/uploads/2025/01/carteles-descrimincacion.pdf" target="_blank">
 										<img src="<?php echo get_template_directory_uri(); ?>/img/banners-h-2.webp" loading="lazy" alt="te descriminaron DENUNCIA"
 											width="1296" height="279">
 									</a>
 								</div>

 								<div class="list-item">
 									<a href="https://prepaenlinea.sep.gob.mx/egresados/certificado-electronico/" target="_blank">
 										<img src="<?php echo get_template_directory_uri(); ?>/img/banners-h-4.webp" loading="lazy" alt="Certificación electrónica"
 											width="1296" height="279">
 									</a>
 								</div>
 								<div class="list-item">
 									<a href="https://prepaenlinea.sep.gob.mx/wp-content/uploads/2025/07/09C.05_Banners_certificado_RVOE_Aviso_VF-1.png" target="_blank">
 										<img src="<?php echo get_template_directory_uri(); ?>/img/banners-h-5.webp" loading="lazy" alt="Estudios oficiales RVOE"
 											width="1296" height="279">
 									</a>
 								</div>
 							</div>

 							<button class=" show-hide-btn">
 								<svg width="40" height="40">
 									<use xlink:href="<?php echo get_template_directory_uri(); ?>/img/sprite.svg#show-hide-btn" />
 								</svg>

 							</button>
 						</div>
 					</div>
 				</div>
 			</section>

 			<section id="branding">
 				<div class="container">
 					<div class="row justify-content-center">
 						<div class="col-12 ">
 							<div class="text-brading">
 								<p class="uno">Lleguemos</p>
 								<p class="dos text-center">a la <span>meta</span></p>
 								<p class="tres text-end">juntos</p>
 							</div>
 						</div>
 					</div>

 					<div class="row justify-content-center">
 						<div class="col-xl-7 col-lg-7 col-md-8 col-10">
 							<div class="carousel-identidad">
 								<div id="carousel-identidad-branding" class="carousel slide " data-bs-interval="10000" data-bs-ride="carousel" data-bs-pause="false">
 									<div class="carousel-inner">
 										<div class="carousel-item active">
 											<img src="<?php echo get_template_directory_uri(); ?>/img/1.png" class="img-fluid" loading="lazy" alt="m1">
 										</div>
 										<div class="carousel-item">
 											<img src="<?php echo get_template_directory_uri(); ?>/img/2.png" class="img-fluid" loading="lazy" alt="m2">
 										</div>
 										<div class="carousel-item">
 											<img src="<?php echo get_template_directory_uri(); ?>/img/3.png" class="img-fluid" loading="lazy" alt="m3">
 										</div>
 										<div class="carousel-item">
 											<img src="<?php echo get_template_directory_uri(); ?>/img/4.png" class="img-fluid" loading="lazy" alt="m4">
 										</div>
 										<div class="carousel-item">
 											<img src="<?php echo get_template_directory_uri(); ?>/img/5.png" class="img-fluid" loading="lazy" alt="m5">
 										</div>
 										<div class="carousel-item">
 											<img src="<?php echo get_template_directory_uri(); ?>/img/6.png" class="img-fluid" loading="lazy" alt="m6">
 										</div>

 									</div>
 								</div>
 							</div>
 						</div>
 					</div>
 				</div>
 			</section>

 		</main>

 		<!-- Modal -->

 		<div class="modal fade" id="videofull" tabindex="-1" aria-labelledby="exampleModalLabel" aria-hidden="true">
 			<div class="modal-dialog modal-dialog-centered modal-xl">
 				<div class="modal-content">
 					<div class="modal-header">
 						<h1 class="modal-title fs-5" id="exampleModalLabel"></h1>
 						<button type="button" class="btn-close" data-bs-dismiss="modal" aria-label="Close">
 							<svg width="30" height="30" viewBox="0 0 30 30" fill="none" xmlns="http://www.w3.org/2000/svg">
 								<path d="M15 0C6.64286 0 0 6.64286 0 15C0 23.3571 6.64286 30 15 30C23.3571 30 30 23.3571 30 15C30 6.64286 23.3571 0 15 0ZM15 27.8571C7.92857 27.8571 2.14286 22.0714 2.14286 15C2.14286 7.92857 7.92857 2.14286 15 2.14286C22.0714 2.14286 27.8571 7.92857 27.8571 15C27.8571 22.0714 22.0714 27.8571 15 27.8571Z" fill="#C1D13F"></path>
 								<path d="M20.7857 22.5L15 16.7143L9.21429 22.5L7.5 20.7857L13.2857 15L7.5 9.21429L9.21429 7.5L15 13.2857L20.7857 7.5L22.5 9.21429L16.7143 15L22.5 20.7857L20.7857 22.5Z" fill="#C1D13F"></path>
 							</svg>
 						</button>
 					</div>
 					<div class="modal-body">
 						<div class="ratio ratio-16x9">
 							<iframe width="100%" height="100%" class="embed-responsive-item" src="" frameborder="0" allow="accelerometer; autoplay; encrypted-media; gyroscope; picture-in-picture" allowfullscreen></iframe>
 						</div>
 					</div>

 				</div>
 			</div>
 		</div>

 		<script>
 			/* banner colavorativos  */
 			const showHideBtn = document.querySelector('.show-hide-btn');
 			const container = document.querySelector('.banner-colavorativos');

 			showHideBtn.addEventListener('click', () => {
 				document.startViewTransition(() => {
 					container.classList.toggle('expanded');
 				});
 			});
 		</script>


 		<script>
 			jQuery('.modal').on('show.bs.modal', function(event) {
 				jQuery(this).find('iframe').attr("src", jQuery(event.relatedTarget).data('url'));
 			});

 			jQuery('.modal').on('hidden.bs.modal', function(e) {
 				jQuery(this).find('iframe').attr("src", "");
 			});
 		</script>

 	<?php
		endwhile;
		get_footer(); ?>