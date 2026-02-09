<?php
/**
 * Title: Player de Podcast
 * Slug: painelwp/podcast-player
 * Categories: painelwp-sections
 * Description: Seção com capa do episódio, informações e player de áudio.
 */
?>
<!-- wp:group {"className":"bento-grid-hero","layout":{"type":"default"},"metadata":{"name":"Podcast Player"}} -->
<div class="wp-block-group bento-grid-hero">
	<!-- wp:group {"className":"card-painel","layout":{"type":"default"},"style":{"spacing":{"padding":{"top":"var:preset|spacing|60","bottom":"var:preset|spacing|60","left":"var:preset|spacing|60","right":"var:preset|spacing|60"}}}} -->
	<div class="wp-block-group card-painel" style="padding-top:var(--wp--preset--spacing--60);padding-bottom:var(--wp--preset--spacing--60);padding-left:var(--wp--preset--spacing--60);padding-right:var(--wp--preset--spacing--60)">
		<!-- wp:paragraph {"className":"subtitle-tag"} -->
		<p class="subtitle-tag">Podcast PainelWP</p>
		<!-- /wp:paragraph -->

		<!-- wp:heading {"level":3,"fontSize":"large"} -->
		<h3 class="wp-block-heading has-large-font-size">Ep. 42 — O futuro do Full Site Editing</h3>
		<!-- /wp:heading -->

		<!-- wp:paragraph {"fontSize":"small","textColor":"decorativo"} -->
		<p class="has-decorativo-color has-text-color has-small-font-size">Neste episódio, conversamos sobre o roadmap do Gutenberg, as fases 3 e 4 do projeto, e o que esperar para os próximos anos.</p>
		<!-- /wp:paragraph -->

		<!-- wp:audio -->
		<figure class="wp-block-audio"><audio controls src=""></audio></figure>
		<!-- /wp:audio -->
	</div>
	<!-- /wp:group -->

	<!-- wp:group {"className":"card-painel dark","layout":{"type":"default"},"style":{"spacing":{"padding":{"top":"var:preset|spacing|60","bottom":"var:preset|spacing|60","left":"var:preset|spacing|60","right":"var:preset|spacing|60"},"blockGap":"var:preset|spacing|40"}}} -->
	<div class="wp-block-group card-painel dark" style="padding-top:var(--wp--preset--spacing--60);padding-bottom:var(--wp--preset--spacing--60);padding-left:var(--wp--preset--spacing--60);padding-right:var(--wp--preset--spacing--60)">
		<!-- wp:image {"style":{"border":{"radius":"16px"}}} -->
		<figure class="wp-block-image" style="border-radius:16px"><img src="" alt="Capa do episódio do podcast" style="border-radius:16px"/></figure>
		<!-- /wp:image -->

		<!-- wp:paragraph {"className":"subtitle-tag"} -->
		<p class="subtitle-tag">Duração: 45 min</p>
		<!-- /wp:paragraph -->

		<!-- wp:paragraph {"fontSize":"small"} -->
		<p class="has-small-font-size">Disponível também no Spotify, Apple Podcasts e Google Podcasts.</p>
		<!-- /wp:paragraph -->

		<!-- wp:buttons -->
		<div class="wp-block-buttons">
			<!-- wp:button {"fontSize":"small","className":"is-style-outline"} -->
			<div class="wp-block-button has-custom-font-size is-style-outline has-small-font-size"><a class="wp-block-button__link wp-element-button">Ver todos os episódios →</a></div>
			<!-- /wp:button -->
		</div>
		<!-- /wp:buttons -->
	</div>
	<!-- /wp:group -->
</div>
<!-- /wp:group -->
