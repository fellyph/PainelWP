<?php
/**
 * Title: Nota do Editor
 * Slug: painelwp/nota-do-editor
 * Categories: painelwp-sections
 * Description: Nota pessoal do editor da newsletter com layout editorial assimétrico e destaque tipográfico.
 * Keywords: editor, nota, destaque
 * Block Types: core/post-content
 * Post Types: post
 * Viewport Width: 1280
 */
?>
<!-- wp:group {"className":"bento-grid-hero","layout":{"type":"default"},"metadata":{"name":"Nota do Editor"}} -->
<div class="wp-block-group bento-grid-hero">

	<!-- wp:group {"className":"card-painel","layout":{"type":"default"},"style":{"spacing":{"padding":{"top":"var:preset|spacing|60","bottom":"var:preset|spacing|60","left":"var:preset|spacing|60","right":"var:preset|spacing|60"},"blockGap":"0"}}} -->
	<div class="wp-block-group card-painel" style="padding-top:var(--wp--preset--spacing--60);padding-bottom:var(--wp--preset--spacing--60);padding-left:var(--wp--preset--spacing--60);padding-right:var(--wp--preset--spacing--60)">

		<!-- wp:paragraph {"className":"editor-note-quote"} -->
		<p class="editor-note-quote">&ldquo;</p>
		<!-- /wp:paragraph -->

		<!-- wp:group {"className":"editor-note-body","layout":{"type":"default"},"style":{"spacing":{"blockGap":"var:preset|spacing|40","margin":{"top":"var:preset|spacing|30"}}}} -->
		<div class="wp-block-group editor-note-body" style="margin-top:var(--wp--preset--spacing--30)">
			<!-- wp:paragraph {"fontSize":"large","style":{"typography":{"lineHeight":"1.5"}}} -->
			<p class="has-large-font-size" style="line-height:1.5"><?php esc_html_e( 'Fiquei muito feliz de ver a lista de três eventos da comunidade nesta edição! A comunidade WordPress no Brasil segue forte e crescendo.', 'painelwp' ); ?></p>
			<!-- /wp:paragraph -->
		</div>
		<!-- /wp:group -->

		<!-- wp:separator {"style":{"spacing":{"margin":{"top":"var:preset|spacing|50","bottom":"var:preset|spacing|50"}}},"backgroundColor":"borda-sutil"} -->
		<hr class="wp-block-separator has-text-color has-borda-sutil-color has-alpha-channel-opacity has-borda-sutil-background-color has-background" style="margin-top:var(--wp--preset--spacing--50);margin-bottom:var(--wp--preset--spacing--50)"/>
		<!-- /wp:separator -->

		<!-- wp:group {"layout":{"type":"flex","flexWrap":"nowrap","verticalAlignment":"center"},"style":{"spacing":{"blockGap":"var:preset|spacing|40"}}} -->
		<div class="wp-block-group">
			<!-- wp:group {"className":"editor-note-avatar","layout":{"type":"default"}} -->
			<div class="wp-block-group editor-note-avatar">
				<!-- wp:paragraph -->
				<p>&#x1f9d9;</p>
				<!-- /wp:paragraph -->
			</div>
			<!-- /wp:group -->

			<!-- wp:group {"layout":{"type":"default"},"style":{"spacing":{"blockGap":"2px"}}} -->
			<div class="wp-block-group">
				<!-- wp:paragraph {"style":{"typography":{"fontWeight":"600","fontSize":"0.95rem"}}} -->
				<p style="font-size:0.95rem;font-weight:600"><?php esc_html_e( 'Daniel Kossmann', 'painelwp' ); ?></p>
				<!-- /wp:paragraph -->

				<!-- wp:paragraph {"style":{"typography":{"fontSize":"0.75rem","textTransform":"uppercase","letterSpacing":"0.1em"}},"textColor":"decorativo"} -->
				<p class="has-decorativo-color has-text-color" style="font-size:0.75rem;text-transform:uppercase;letter-spacing:0.1em"><?php esc_html_e( 'Editor do PainelWP', 'painelwp' ); ?></p>
				<!-- /wp:paragraph -->
			</div>
			<!-- /wp:group -->
		</div>
		<!-- /wp:group -->

	</div>
	<!-- /wp:group -->

	<!-- wp:group {"className":"card-painel dark","layout":{"type":"flex","orientation":"vertical","justifyContent":"center","verticalAlignment":"center"},"style":{"spacing":{"padding":{"top":"var:preset|spacing|60","bottom":"var:preset|spacing|60","left":"var:preset|spacing|50","right":"var:preset|spacing|50"},"blockGap":"var:preset|spacing|30"}}} -->
	<div class="wp-block-group card-painel dark" style="padding-top:var(--wp--preset--spacing--60);padding-bottom:var(--wp--preset--spacing--60);padding-left:var(--wp--preset--spacing--50);padding-right:var(--wp--preset--spacing--50)">

		<!-- wp:paragraph {"className":"subtitle-tag","align":"center"} -->
		<p class="subtitle-tag has-text-align-center"><?php esc_html_e( 'Nota do Editor', 'painelwp' ); ?></p>
		<!-- /wp:paragraph -->

		<!-- wp:paragraph {"align":"center","style":{"typography":{"fontSize":"4rem","lineHeight":"1"}}} -->
		<p class="has-text-align-center" style="font-size:4rem;line-height:1">&#x1f9d9;&#x200d;&#x2642;&#xfe0f;</p>
		<!-- /wp:paragraph -->

		<!-- wp:heading {"textAlign":"center","level":3,"fontSize":"large"} -->
		<h3 class="wp-block-heading has-text-align-center has-large-font-size"><?php esc_html_e( 'Edição Semanal', 'painelwp' ); ?></h3>
		<!-- /wp:heading -->

		<!-- wp:paragraph {"align":"center","style":{"typography":{"fontSize":"0.875rem"}},"textColor":"decorativo"} -->
		<p class="has-text-align-center has-decorativo-color has-text-color" style="font-size:0.875rem"><?php esc_html_e( 'Curadoria do ecossistema WordPress no Brasil', 'painelwp' ); ?></p>
		<!-- /wp:paragraph -->

	</div>
	<!-- /wp:group -->

</div>
<!-- /wp:group -->
