<?php
/**
 * Title: Destaque do Editor
 * Slug: painelwp/editor-highlight
 * Categories: painelwp-sections
 * Description: Box com foto do editor, mini-bio e introdução da edição.
 */
?>
<!-- wp:group {"className":"bento-grid-hero","layout":{"type":"default"},"metadata":{"name":"Destaque do Editor"}} -->
<div class="wp-block-group bento-grid-hero">
	<!-- wp:group {"className":"card-painel dark","layout":{"type":"default"},"style":{"spacing":{"padding":{"top":"var:preset|spacing|60","bottom":"var:preset|spacing|60","left":"var:preset|spacing|60","right":"var:preset|spacing|60"}}}} -->
	<div class="wp-block-group card-painel dark" style="padding-top:var(--wp--preset--spacing--60);padding-bottom:var(--wp--preset--spacing--60);padding-left:var(--wp--preset--spacing--60);padding-right:var(--wp--preset--spacing--60)">
		<!-- wp:image {"width":"120px","height":"120px","sizeSlug":"thumbnail","style":{"border":{"radius":"50%"}}} -->
		<figure class="wp-block-image size-thumbnail is-resized" style="border-radius:50%"><img src="" alt="Foto do editor" style="border-radius:50%;width:120px;height:120px"/></figure>
		<!-- /wp:image -->

		<!-- wp:heading {"level":3,"fontSize":"large","style":{"spacing":{"margin":{"top":"var:preset|spacing|40"}}}} -->
		<h3 class="wp-block-heading has-large-font-size" style="margin-top:var(--wp--preset--spacing--40)">Daniel Cossolin</h3>
		<!-- /wp:heading -->

		<!-- wp:paragraph {"className":"subtitle-tag"} -->
		<p class="subtitle-tag">Editor do PainelWP</p>
		<!-- /wp:paragraph -->
	</div>
	<!-- /wp:group -->

	<!-- wp:group {"className":"card-painel","layout":{"type":"default"},"style":{"spacing":{"padding":{"top":"var:preset|spacing|60","bottom":"var:preset|spacing|60","left":"var:preset|spacing|60","right":"var:preset|spacing|60"}}}} -->
	<div class="wp-block-group card-painel" style="padding-top:var(--wp--preset--spacing--60);padding-bottom:var(--wp--preset--spacing--60);padding-left:var(--wp--preset--spacing--60);padding-right:var(--wp--preset--spacing--60)">
		<!-- wp:paragraph {"className":"subtitle-tag"} -->
		<p class="subtitle-tag">Nota do Editor</p>
		<!-- /wp:paragraph -->

		<!-- wp:heading {"level":3,"fontSize":"large"} -->
		<h3 class="wp-block-heading has-large-font-size">Olá, comunidade!</h3>
		<!-- /wp:heading -->

		<!-- wp:paragraph {"fontSize":"medium"} -->
		<p class="has-medium-font-size">Mais uma semana cheia de novidades no mundo WordPress. Nesta edição, trago os destaques do WordCamp, vagas imperdíveis e as últimas atualizações do Gutenberg. Boa leitura!</p>
		<!-- /wp:paragraph -->
	</div>
	<!-- /wp:group -->
</div>
<!-- /wp:group -->
