<?php
/**
 * Title: Dica de Plugin
 * Slug: painelwp/dica-plugin
 * Categories: painelwp-sections
 * Description: Destaque de plugin ou tema da semana com descrição e link.
 * Keywords: plugin, dica, destaque, tema
 * Viewport Width: 1280
 */
?>
<!-- wp:group {"style":{"spacing":{"blockGap":"var:preset|spacing|40"}},"layout":{"type":"default"},"metadata":{"name":"Dica de Plugin"}} -->
<div class="wp-block-group">
	<!-- wp:group {"layout":{"type":"flex","flexWrap":"nowrap","verticalAlignment":"center"},"style":{"spacing":{"blockGap":"var:preset|spacing|30"}}} -->
	<div class="wp-block-group">
		<!-- wp:paragraph {"style":{"typography":{"fontSize":"1.5rem"}}} -->
		<p style="font-size:1.5rem">&#x1f48e;</p>
		<!-- /wp:paragraph -->

		<!-- wp:heading {"fontSize":"x-large"} -->
		<h2 class="wp-block-heading has-x-large-font-size"><?php esc_html_e( 'Dica de Blocos e Plugins', 'painelwp' ); ?></h2>
		<!-- /wp:heading -->
	</div>
	<!-- /wp:group -->

	<!-- wp:group {"className":"card-painel","layout":{"type":"default"},"style":{"spacing":{"padding":{"top":"var:preset|spacing|60","bottom":"var:preset|spacing|60","left":"var:preset|spacing|60","right":"var:preset|spacing|60"},"blockGap":"var:preset|spacing|30"}}} -->
	<div class="wp-block-group card-painel" style="padding-top:var(--wp--preset--spacing--60);padding-bottom:var(--wp--preset--spacing--60);padding-left:var(--wp--preset--spacing--60);padding-right:var(--wp--preset--spacing--60)">
		<!-- wp:paragraph {"className":"subtitle-tag"} -->
		<p class="subtitle-tag"><?php esc_html_e( 'Plugin Destaque', 'painelwp' ); ?></p>
		<!-- /wp:paragraph -->

		<!-- wp:heading {"level":3,"fontSize":"large"} -->
		<h3 class="wp-block-heading has-large-font-size"><a href="https://br.wordpress.org/plugins/animate-my-site/"><?php esc_html_e( 'Animate My Site', 'painelwp' ); ?></a></h3>
		<!-- /wp:heading -->

		<!-- wp:paragraph {"fontSize":"medium"} -->
		<p class="has-medium-font-size"><?php esc_html_e( 'Plugin que adiciona efeitos de animação em sites com três estilos (suave, moderno, ousado). Permite configurar elementos alvo e desabilitar efeitos em páginas específicas. Orientado para mínima configuração necessária.', 'painelwp' ); ?></p>
		<!-- /wp:paragraph -->

		<!-- wp:buttons {"style":{"spacing":{"margin":{"top":"var:preset|spacing|40"}}}} -->
		<div class="wp-block-buttons" style="margin-top:var(--wp--preset--spacing--40)">
			<!-- wp:button {"fontSize":"small"} -->
			<div class="wp-block-button has-custom-font-size has-small-font-size"><a class="wp-block-button__link wp-element-button" href="https://br.wordpress.org/plugins/animate-my-site/"><?php esc_html_e( 'Ver no diretório →', 'painelwp' ); ?></a></div>
			<!-- /wp:button -->
		</div>
		<!-- /wp:buttons -->
	</div>
	<!-- /wp:group -->
</div>
<!-- /wp:group -->
