<?php
/**
 * Title: Outros Links Interessantes
 * Slug: painelwp/outros-links
 * Categories: painelwp-sections
 * Description: Lista numerada de links curados com barra de destaque lateral e layout editorial.
 * Keywords: links, curadoria, recursos
 * Block Types: core/post-content
 * Post Types: post
 * Viewport Width: 1280
 */
?>
<!-- wp:group {"style":{"spacing":{"blockGap":"var:preset|spacing|50"}},"layout":{"type":"default"},"metadata":{"name":"Outros Links Interessantes"}} -->
<div class="wp-block-group">

	<!-- wp:group {"layout":{"type":"flex","flexWrap":"nowrap","verticalAlignment":"center"},"style":{"spacing":{"blockGap":"var:preset|spacing|30"}}} -->
	<div class="wp-block-group">
		<!-- wp:paragraph {"style":{"typography":{"fontSize":"1.5rem"}}} -->
		<p style="font-size:1.5rem">&#x1f381;</p>
		<!-- /wp:paragraph -->

		<!-- wp:heading {"fontSize":"x-large"} -->
		<h2 class="wp-block-heading has-x-large-font-size"><?php esc_html_e( 'Outros Links Interessantes', 'painelwp' ); ?></h2>
		<!-- /wp:heading -->
	</div>
	<!-- /wp:group -->

	<!-- wp:group {"className":"card-painel dark link-accent-card","layout":{"type":"flex","flexWrap":"nowrap","verticalAlignment":"center"},"style":{"spacing":{"padding":{"top":"var:preset|spacing|50","bottom":"var:preset|spacing|50","left":"var:preset|spacing|50","right":"var:preset|spacing|50"},"blockGap":"var:preset|spacing|50"}}} -->
	<div class="wp-block-group card-painel dark link-accent-card" style="padding-top:var(--wp--preset--spacing--50);padding-bottom:var(--wp--preset--spacing--50);padding-left:var(--wp--preset--spacing--50);padding-right:var(--wp--preset--spacing--50)">

		<!-- wp:paragraph {"className":"link-number"} -->
		<p class="link-number">01</p>
		<!-- /wp:paragraph -->

		<!-- wp:group {"layout":{"type":"default"},"style":{"spacing":{"blockGap":"var:preset|spacing|20"}}} -->
		<div class="wp-block-group">
			<!-- wp:heading {"level":3,"fontSize":"medium"} -->
			<h3 class="wp-block-heading has-medium-font-size"><a href="https://nickdiego.com/migrating-from-wordpress-to-mdx"><?php esc_html_e( 'Migração do WordPress para MDX', 'painelwp' ); ?></a></h3>
			<!-- /wp:heading -->

			<!-- wp:paragraph {"fontSize":"small","textColor":"decorativo"} -->
			<p class="has-decorativo-color has-text-color has-small-font-size"><?php esc_html_e( 'Notas sobre migrar um blog do WordPress para MDX para melhor integração com IA, incluindo lista de aprendizados sobre este experimento.', 'painelwp' ); ?></p>
			<!-- /wp:paragraph -->
		</div>
		<!-- /wp:group -->

		<!-- wp:paragraph {"style":{"typography":{"fontSize":"1.25rem"}}} -->
		<p style="font-size:1.25rem">&#x2197;&#xfe0f;</p>
		<!-- /wp:paragraph -->
	</div>
	<!-- /wp:group -->

	<!-- wp:group {"className":"card-painel dark link-accent-card","layout":{"type":"flex","flexWrap":"nowrap","verticalAlignment":"center"},"style":{"spacing":{"padding":{"top":"var:preset|spacing|50","bottom":"var:preset|spacing|50","left":"var:preset|spacing|50","right":"var:preset|spacing|50"},"blockGap":"var:preset|spacing|50"}}} -->
	<div class="wp-block-group card-painel dark link-accent-card" style="padding-top:var(--wp--preset--spacing--50);padding-bottom:var(--wp--preset--spacing--50);padding-left:var(--wp--preset--spacing--50);padding-right:var(--wp--preset--spacing--50)">

		<!-- wp:paragraph {"className":"link-number"} -->
		<p class="link-number">02</p>
		<!-- /wp:paragraph -->

		<!-- wp:group {"layout":{"type":"default"},"style":{"spacing":{"blockGap":"var:preset|spacing|20"}}} -->
		<div class="wp-block-group">
			<!-- wp:heading {"level":3,"fontSize":"medium"} -->
			<h3 class="wp-block-heading has-medium-font-size"><a href="https://github.com/ndiego/nickdiego.com"><?php esc_html_e( 'Código-fonte do site no GitHub', 'painelwp' ); ?></a></h3>
			<!-- /wp:heading -->

			<!-- wp:paragraph {"fontSize":"small","textColor":"decorativo"} -->
			<p class="has-decorativo-color has-text-color has-small-font-size"><?php esc_html_e( 'Repositório aberto com código e habilidades para agentes de IA disponíveis para estudo e contribuição.', 'painelwp' ); ?></p>
			<!-- /wp:paragraph -->
		</div>
		<!-- /wp:group -->

		<!-- wp:paragraph {"style":{"typography":{"fontSize":"1.25rem"}}} -->
		<p style="font-size:1.25rem">&#x2197;&#xfe0f;</p>
		<!-- /wp:paragraph -->
	</div>
	<!-- /wp:group -->

</div>
<!-- /wp:group -->
