<?php
/**
 * Title: Tutoriais e Ferramentas
 * Slug: painelwp/tutoriais
 * Categories: painelwp-sections
 * Description: Seção de tutoriais com visual de palco/cinema, play badge e indicador de duração.
 * Keywords: tutoriais, ferramentas, tutorial, video
 * Block Types: core/post-content
 * Post Types: post
 * Viewport Width: 1280
 */
?>
<!-- wp:group {"style":{"spacing":{"blockGap":"var:preset|spacing|50"}},"layout":{"type":"default"},"metadata":{"name":"Tutoriais e Ferramentas"}} -->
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

	<!-- wp:group {"className":"card-painel dark","layout":{"type":"flex","flexWrap":"nowrap","verticalAlignment":"center"},"style":{"spacing":{"padding":{"top":"var:preset|spacing|60","bottom":"var:preset|spacing|60","left":"var:preset|spacing|60","right":"var:preset|spacing|60"},"blockGap":"var:preset|spacing|60"}}} -->
	<div class="wp-block-group card-painel dark" style="padding-top:var(--wp--preset--spacing--60);padding-bottom:var(--wp--preset--spacing--60);padding-left:var(--wp--preset--spacing--60);padding-right:var(--wp--preset--spacing--60)">

		<!-- wp:group {"className":"play-badge","layout":{"type":"default"}} -->
		<div class="wp-block-group play-badge">
			<!-- wp:paragraph {"style":{"typography":{"fontSize":"1.5rem"}}} -->
			<p style="font-size:1.5rem">&#x25b6;&#xfe0f;</p>
			<!-- /wp:paragraph -->
		</div>
		<!-- /wp:group -->

		<!-- wp:group {"layout":{"type":"default"},"style":{"spacing":{"blockGap":"var:preset|spacing|30"}}} -->
		<div class="wp-block-group">
			<!-- wp:group {"layout":{"type":"flex","flexWrap":"nowrap","verticalAlignment":"center"},"style":{"spacing":{"blockGap":"var:preset|spacing|30"}}} -->
			<div class="wp-block-group">
				<!-- wp:paragraph {"className":"subtitle-tag"} -->
				<p class="subtitle-tag"><?php esc_html_e( 'Vídeo', 'painelwp' ); ?></p>
				<!-- /wp:paragraph -->

				<!-- wp:group {"className":"duration-pill","layout":{"type":"default"}} -->
				<div class="wp-block-group duration-pill">
					<!-- wp:paragraph -->
					<p>&#x1f552; 15 min</p>
					<!-- /wp:paragraph -->
				</div>
				<!-- /wp:group -->
			</div>
			<!-- /wp:group -->

			<!-- wp:heading {"level":3,"fontSize":"large"} -->
			<h3 class="wp-block-heading has-large-font-size"><a href="https://www.youtube.com/watch?v=8selgcsSNMI"><?php esc_html_e( 'Agent Skills do WordPress em Claude Code e Antigravity', 'painelwp' ); ?></a></h3>
			<!-- /wp:heading -->

			<!-- wp:paragraph {"fontSize":"small","textColor":"decorativo"} -->
			<p class="has-decorativo-color has-text-color has-small-font-size"><?php esc_html_e( 'Demonstração de como trabalhar com Agent Skills, incluindo comparativo de resultados entre plataformas e uso da habilidade Playground CLI.', 'painelwp' ); ?></p>
			<!-- /wp:paragraph -->
		</div>
		<!-- /wp:group -->

	</div>
	<!-- /wp:group -->

</div>
<!-- /wp:group -->
