<?php
/**
 * Title: Hero Newsletter
 * Slug: painelwp/hero-newsletter
 * Categories: painelwp-hero
 * Description: Hero com CTA de assinatura e última edição em destaque.
 */
?>
<!-- wp:group {"className":"bento-grid-hero","layout":{"type":"default"},"metadata":{"name":"Hero Newsletter"}} -->
<div class="wp-block-group bento-grid-hero">
	<!-- wp:group {"className":"card-painel","layout":{"type":"default"},"style":{"spacing":{"padding":{"top":"var:preset|spacing|70","bottom":"var:preset|spacing|70","left":"var:preset|spacing|70","right":"var:preset|spacing|70"}}}} -->
	<div class="wp-block-group card-painel" style="padding-top:var(--wp--preset--spacing--70);padding-bottom:var(--wp--preset--spacing--70);padding-left:var(--wp--preset--spacing--70);padding-right:var(--wp--preset--spacing--70)">
		<!-- wp:group {"style":{"spacing":{"blockGap":"var:preset|spacing|40"}},"layout":{"type":"default"}} -->
		<div class="wp-block-group">
			<!-- wp:paragraph {"className":"subtitle-tag"} -->
			<p class="subtitle-tag">Newsletter Semanal</p>
			<!-- /wp:paragraph -->

			<!-- wp:heading {"level":1,"fontSize":"xx-large"} -->
			<h1 class="wp-block-heading has-xx-large-font-size">Tudo sobre WordPress, direto no seu e-mail.</h1>
			<!-- /wp:heading -->

			<!-- wp:paragraph {"style":{"elements":{"link":{"color":{"text":"var:preset|color|branco"}}}},"fontSize":"medium"} -->
			<p class="has-medium-font-size has-link-color">Curadoria semanal com novidades, vagas, eventos e os melhores links do ecossistema WordPress no Brasil.</p>
			<!-- /wp:paragraph -->

			<!-- wp:buttons -->
			<div class="wp-block-buttons">
				<!-- wp:button {"fontSize":"medium","style":{"spacing":{"padding":{"top":"var:preset|spacing|40","bottom":"var:preset|spacing|40","left":"var:preset|spacing|60","right":"var:preset|spacing|60"}}}} -->
				<div class="wp-block-button has-custom-font-size has-medium-font-size"><a class="wp-block-button__link wp-element-button" style="padding-top:var(--wp--preset--spacing--40);padding-bottom:var(--wp--preset--spacing--40);padding-left:var(--wp--preset--spacing--60);padding-right:var(--wp--preset--spacing--60)">Assinar Grátis →</a></div>
				<!-- /wp:button -->
			</div>
			<!-- /wp:buttons -->
		</div>
		<!-- /wp:group -->
	</div>
	<!-- /wp:group -->

	<!-- wp:group {"className":"card-painel dark","layout":{"type":"default"},"style":{"spacing":{"padding":{"top":"var:preset|spacing|60","bottom":"var:preset|spacing|60","left":"var:preset|spacing|60","right":"var:preset|spacing|60"}}}} -->
	<div class="wp-block-group card-painel dark" style="padding-top:var(--wp--preset--spacing--60);padding-bottom:var(--wp--preset--spacing--60);padding-left:var(--wp--preset--spacing--60);padding-right:var(--wp--preset--spacing--60)">
		<!-- wp:paragraph {"className":"decorative-number"} -->
		<p class="decorative-number">346</p>
		<!-- /wp:paragraph -->

		<!-- wp:paragraph {"className":"subtitle-tag"} -->
		<p class="subtitle-tag">Última Edição</p>
		<!-- /wp:paragraph -->

		<!-- wp:heading {"level":3,"fontSize":"large"} -->
		<h3 class="wp-block-heading has-large-font-size">WordCamp Floripa, Gutenberg 19.x e as novidades do WP 6.7</h3>
		<!-- /wp:heading -->

		<!-- wp:paragraph {"style":{"typography":{"fontSize":"0.875rem"}},"textColor":"decorativo"} -->
		<p class="has-decorativo-color has-text-color" style="font-size:0.875rem">Publicado há 3 dias</p>
		<!-- /wp:paragraph -->
	</div>
	<!-- /wp:group -->
</div>
<!-- /wp:group -->
