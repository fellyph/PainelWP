<?php
/**
 * Title: Tutoriais e Ferramentas
 * Slug: painelwp/tutoriais
 * Categories: painelwp-sections
 * Description: Seção de tutoriais e ferramentas com link para vídeo ou artigo.
 * Keywords: tutoriais, ferramentas, tutorial, video
 * Viewport Width: 1280
 */
?>
<!-- wp:group {"style":{"spacing":{"blockGap":"var:preset|spacing|40"}},"layout":{"type":"default"},"metadata":{"name":"Tutoriais e Ferramentas"}} -->
<div class="wp-block-group">
	<!-- wp:group {"layout":{"type":"flex","flexWrap":"nowrap","verticalAlignment":"center"},"style":{"spacing":{"blockGap":"var:preset|spacing|30"}}} -->
	<div class="wp-block-group">
		<!-- wp:paragraph {"style":{"typography":{"fontSize":"1.5rem"}}} -->
		<p style="font-size:1.5rem">&#x1f4da;</p>
		<!-- /wp:paragraph -->

		<!-- wp:heading {"fontSize":"x-large"} -->
		<h2 class="wp-block-heading has-x-large-font-size"><?php esc_html_e( 'Tutoriais e Ferramentas', 'painelwp' ); ?></h2>
		<!-- /wp:heading -->
	</div>
	<!-- /wp:group -->

	<!-- wp:group {"className":"card-painel dark","layout":{"type":"flex","flexWrap":"nowrap","verticalAlignment":"top"},"style":{"spacing":{"padding":{"top":"var:preset|spacing|50","bottom":"var:preset|spacing|50","left":"var:preset|spacing|50","right":"var:preset|spacing|50"},"blockGap":"var:preset|spacing|50"}}} -->
	<div class="wp-block-group card-painel dark" style="padding-top:var(--wp--preset--spacing--50);padding-bottom:var(--wp--preset--spacing--50);padding-left:var(--wp--preset--spacing--50);padding-right:var(--wp--preset--spacing--50)">
		<!-- wp:paragraph {"style":{"typography":{"fontSize":"2rem"}}} -->
		<p style="font-size:2rem">&#x1f3ac;</p>
		<!-- /wp:paragraph -->

		<!-- wp:group {"layout":{"type":"default"},"style":{"spacing":{"blockGap":"var:preset|spacing|20"}}} -->
		<div class="wp-block-group">
			<!-- wp:heading {"level":3,"fontSize":"medium"} -->
			<h3 class="wp-block-heading has-medium-font-size"><a href="https://www.youtube.com/watch?v=8selgcsSNMI"><?php esc_html_e( 'Agent Skills do WordPress em Claude Code e Antigravity', 'painelwp' ); ?></a></h3>
			<!-- /wp:heading -->

			<!-- wp:paragraph {"fontSize":"small","textColor":"decorativo"} -->
			<p class="has-decorativo-color has-text-color has-small-font-size"><?php esc_html_e( 'Vídeo de 15 minutos demonstrando como trabalhar com Agent Skills, incluindo comparativo de resultados entre plataformas e uso da habilidade Playground CLI.', 'painelwp' ); ?></p>
			<!-- /wp:paragraph -->
		</div>
		<!-- /wp:group -->
	</div>
	<!-- /wp:group -->
</div>
<!-- /wp:group -->
