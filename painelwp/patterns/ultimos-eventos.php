<?php
/**
 * Title: Últimos Eventos
 * Slug: painelwp/ultimos-eventos
 * Categories: painelwp-sections
 * Description: Seção de eventos com destaque para o próximo evento e grid de eventos futuros.
 * Keywords: eventos, agenda, meetup, wordcamp
 * Block Types: core/post-content
 * Post Types: post
 * Viewport Width: 1280
 */
?>
<!-- wp:group {"style":{"spacing":{"blockGap":"var:preset|spacing|50"}},"layout":{"type":"default"},"metadata":{"name":"Últimos Eventos"}} -->
<div class="wp-block-group">

	<!-- wp:group {"layout":{"type":"flex","flexWrap":"nowrap","verticalAlignment":"center"},"style":{"spacing":{"blockGap":"var:preset|spacing|30"}}} -->
	<div class="wp-block-group">
		<!-- wp:paragraph {"style":{"typography":{"fontSize":"1.5rem"}}} -->
		<p style="font-size:1.5rem">&#x1f4c5;</p>
		<!-- /wp:paragraph -->

		<!-- wp:heading {"fontSize":"x-large"} -->
		<h2 class="wp-block-heading has-x-large-font-size"><?php esc_html_e( 'Próximos Eventos', 'painelwp' ); ?></h2>
		<!-- /wp:heading -->
	</div>
	<!-- /wp:group -->

	<!-- wp:group {"className":"bento-grid-hero","layout":{"type":"default"}} -->
	<div class="wp-block-group bento-grid-hero">

		<!-- wp:group {"className":"card-painel","layout":{"type":"default"},"style":{"spacing":{"padding":{"top":"var:preset|spacing|60","bottom":"var:preset|spacing|60","left":"var:preset|spacing|60","right":"var:preset|spacing|60"},"blockGap":"var:preset|spacing|40"}}} -->
		<div class="wp-block-group card-painel" style="padding-top:var(--wp--preset--spacing--60);padding-bottom:var(--wp--preset--spacing--60);padding-left:var(--wp--preset--spacing--60);padding-right:var(--wp--preset--spacing--60)">

			<!-- wp:group {"layout":{"type":"flex","flexWrap":"nowrap","verticalAlignment":"center"},"style":{"spacing":{"blockGap":"var:preset|spacing|30"}}} -->
			<div class="wp-block-group">
				<!-- wp:group {"className":"event-date-badge","layout":{"type":"default"}} -->
				<div class="wp-block-group event-date-badge">
					<!-- wp:paragraph {"style":{"typography":{"fontSize":"1.25rem","fontWeight":"700","lineHeight":"1"}},"textColor":"branco"} -->
					<p class="has-branco-color has-text-color" style="font-size:1.25rem;font-weight:700;line-height:1">07</p>
					<!-- /wp:paragraph -->

					<!-- wp:paragraph {"style":{"typography":{"fontSize":"0.6rem","fontWeight":"700","letterSpacing":"0.1em","textTransform":"uppercase"}},"textColor":"branco"} -->
					<p class="has-branco-color has-text-color" style="font-size:0.6rem;font-weight:700;letter-spacing:0.1em;text-transform:uppercase"><?php esc_html_e( 'FEV', 'painelwp' ); ?></p>
					<!-- /wp:paragraph -->
				</div>
				<!-- /wp:group -->

				<!-- wp:group {"className":"event-type-tag","layout":{"type":"default"}} -->
				<div class="wp-block-group event-type-tag">
					<!-- wp:paragraph {"style":{"typography":{"fontSize":"0.7rem"}}} -->
					<p style="font-size:0.7rem"><?php esc_html_e( 'Presencial', 'painelwp' ); ?></p>
					<!-- /wp:paragraph -->
				</div>
				<!-- /wp:group -->
			</div>
			<!-- /wp:group -->

			<!-- wp:heading {"level":3,"fontSize":"x-large"} -->
			<h3 class="wp-block-heading has-x-large-font-size"><?php esc_html_e( 'WordCamp São Paulo 2026', 'painelwp' ); ?></h3>
			<!-- /wp:heading -->

			<!-- wp:paragraph {"fontSize":"small","textColor":"decorativo"} -->
			<p class="has-decorativo-color has-text-color has-small-font-size"><?php esc_html_e( 'O maior evento da comunidade WordPress no Brasil com palestras, workshops e networking. Dois dias de imersão no ecossistema WordPress.', 'painelwp' ); ?></p>
			<!-- /wp:paragraph -->

			<!-- wp:paragraph {"fontSize":"small","textColor":"decorativo"} -->
			<p class="has-decorativo-color has-text-color has-small-font-size"><?php esc_html_e( 'Centro de Convenções — São Paulo, SP', 'painelwp' ); ?></p>
			<!-- /wp:paragraph -->

			<!-- wp:buttons -->
			<div class="wp-block-buttons">
				<!-- wp:button {"fontSize":"small"} -->
				<div class="wp-block-button has-custom-font-size has-small-font-size"><a class="wp-block-button__link wp-element-button" href="#"><?php esc_html_e( 'Ver detalhes →', 'painelwp' ); ?></a></div>
				<!-- /wp:button -->
			</div>
			<!-- /wp:buttons -->

		</div>
		<!-- /wp:group -->

		<!-- wp:group {"className":"card-painel dark","layout":{"type":"flex","orientation":"vertical","verticalAlignment":"center","justifyContent":"center"},"style":{"spacing":{"padding":{"top":"var:preset|spacing|60","bottom":"var:preset|spacing|60","left":"var:preset|spacing|50","right":"var:preset|spacing|50"}}}} -->
		<div class="wp-block-group card-painel dark" style="padding-top:var(--wp--preset--spacing--60);padding-bottom:var(--wp--preset--spacing--60);padding-left:var(--wp--preset--spacing--50);padding-right:var(--wp--preset--spacing--50)">

			<!-- wp:paragraph {"className":"event-decorative-date","align":"center"} -->
			<p class="event-decorative-date has-text-align-center">07</p>
			<!-- /wp:paragraph -->

			<!-- wp:paragraph {"className":"subtitle-tag","align":"center","style":{"typography":{"fontSize":"0.85rem","letterSpacing":"0.15em","textTransform":"uppercase","fontWeight":"700"}},"textColor":"roxo-destaque"} -->
			<p class="subtitle-tag has-text-align-center has-roxo-destaque-color has-text-color" style="font-size:0.85rem;font-weight:700;letter-spacing:0.15em;text-transform:uppercase"><?php esc_html_e( 'FEV 2026', 'painelwp' ); ?></p>
			<!-- /wp:paragraph -->

			<!-- wp:paragraph {"align":"center","style":{"typography":{"fontSize":"1.5rem"}}} -->
			<p class="has-text-align-center" style="font-size:1.5rem">&#x1f4c5;</p>
			<!-- /wp:paragraph -->

			<!-- wp:paragraph {"align":"center","className":"subtitle-tag","style":{"typography":{"fontSize":"0.7rem"}}} -->
			<p class="subtitle-tag has-text-align-center" style="font-size:0.7rem"><?php esc_html_e( 'Próximo Evento', 'painelwp' ); ?></p>
			<!-- /wp:paragraph -->

		</div>
		<!-- /wp:group -->

	</div>
	<!-- /wp:group -->

	<!-- wp:group {"className":"bento-grid","layout":{"type":"default"}} -->
	<div class="wp-block-group bento-grid">

		<!-- wp:group {"className":"card-painel dark","layout":{"type":"default"},"style":{"spacing":{"padding":{"top":"var:preset|spacing|50","bottom":"var:preset|spacing|50","left":"var:preset|spacing|50","right":"var:preset|spacing|50"},"blockGap":"var:preset|spacing|40"}}} -->
		<div class="wp-block-group card-painel dark" style="padding-top:var(--wp--preset--spacing--50);padding-bottom:var(--wp--preset--spacing--50);padding-left:var(--wp--preset--spacing--50);padding-right:var(--wp--preset--spacing--50)">

			<!-- wp:group {"layout":{"type":"flex","flexWrap":"nowrap","verticalAlignment":"center"},"style":{"spacing":{"blockGap":"var:preset|spacing|30"}}} -->
			<div class="wp-block-group">
				<!-- wp:group {"className":"event-date-badge","layout":{"type":"default"}} -->
				<div class="wp-block-group event-date-badge">
					<!-- wp:paragraph {"style":{"typography":{"fontSize":"1.25rem","fontWeight":"700","lineHeight":"1"}},"textColor":"branco"} -->
					<p class="has-branco-color has-text-color" style="font-size:1.25rem;font-weight:700;line-height:1">12</p>
					<!-- /wp:paragraph -->

					<!-- wp:paragraph {"style":{"typography":{"fontSize":"0.6rem","fontWeight":"700","letterSpacing":"0.1em","textTransform":"uppercase"}},"textColor":"branco"} -->
					<p class="has-branco-color has-text-color" style="font-size:0.6rem;font-weight:700;letter-spacing:0.1em;text-transform:uppercase"><?php esc_html_e( 'FEV', 'painelwp' ); ?></p>
					<!-- /wp:paragraph -->
				</div>
				<!-- /wp:group -->

				<!-- wp:group {"className":"event-type-tag","layout":{"type":"default"}} -->
				<div class="wp-block-group event-type-tag">
					<!-- wp:paragraph {"style":{"typography":{"fontSize":"0.7rem"}}} -->
					<p style="font-size:0.7rem"><?php esc_html_e( 'Online', 'painelwp' ); ?></p>
					<!-- /wp:paragraph -->
				</div>
				<!-- /wp:group -->
			</div>
			<!-- /wp:group -->

			<!-- wp:heading {"level":3,"style":{"typography":{"fontSize":"1.1rem","fontWeight":"600"}}} -->
			<h3 class="wp-block-heading" style="font-size:1.1rem;font-weight:600"><?php esc_html_e( 'Meetup WordPress São Paulo', 'painelwp' ); ?></h3>
			<!-- /wp:heading -->

			<!-- wp:paragraph {"fontSize":"small","textColor":"decorativo"} -->
			<p class="has-decorativo-color has-text-color has-small-font-size"><?php esc_html_e( 'Tema: Criando Block Themes do zero com Full Site Editing.', 'painelwp' ); ?></p>
			<!-- /wp:paragraph -->

			<!-- wp:paragraph {"fontSize":"small","textColor":"decorativo"} -->
			<p class="has-decorativo-color has-text-color has-small-font-size"><?php esc_html_e( 'Online — Google Meet', 'painelwp' ); ?></p>
			<!-- /wp:paragraph -->

		</div>
		<!-- /wp:group -->

		<!-- wp:group {"className":"card-painel dark","layout":{"type":"default"},"style":{"spacing":{"padding":{"top":"var:preset|spacing|50","bottom":"var:preset|spacing|50","left":"var:preset|spacing|50","right":"var:preset|spacing|50"},"blockGap":"var:preset|spacing|40"}}} -->
		<div class="wp-block-group card-painel dark" style="padding-top:var(--wp--preset--spacing--50);padding-bottom:var(--wp--preset--spacing--50);padding-left:var(--wp--preset--spacing--50);padding-right:var(--wp--preset--spacing--50)">

			<!-- wp:group {"layout":{"type":"flex","flexWrap":"nowrap","verticalAlignment":"center"},"style":{"spacing":{"blockGap":"var:preset|spacing|30"}}} -->
			<div class="wp-block-group">
				<!-- wp:group {"className":"event-date-badge","layout":{"type":"default"}} -->
				<div class="wp-block-group event-date-badge">
					<!-- wp:paragraph {"style":{"typography":{"fontSize":"1.25rem","fontWeight":"700","lineHeight":"1"}},"textColor":"branco"} -->
					<p class="has-branco-color has-text-color" style="font-size:1.25rem;font-weight:700;line-height:1">27</p>
					<!-- /wp:paragraph -->

					<!-- wp:paragraph {"style":{"typography":{"fontSize":"0.6rem","fontWeight":"700","letterSpacing":"0.1em","textTransform":"uppercase"}},"textColor":"branco"} -->
					<p class="has-branco-color has-text-color" style="font-size:0.6rem;font-weight:700;letter-spacing:0.1em;text-transform:uppercase"><?php esc_html_e( 'FEV', 'painelwp' ); ?></p>
					<!-- /wp:paragraph -->
				</div>
				<!-- /wp:group -->

				<!-- wp:group {"className":"event-type-tag","layout":{"type":"default"}} -->
				<div class="wp-block-group event-type-tag">
					<!-- wp:paragraph {"style":{"typography":{"fontSize":"0.7rem"}}} -->
					<p style="font-size:0.7rem"><?php esc_html_e( 'Presencial', 'painelwp' ); ?></p>
					<!-- /wp:paragraph -->
				</div>
				<!-- /wp:group -->
			</div>
			<!-- /wp:group -->

			<!-- wp:heading {"level":3,"style":{"typography":{"fontSize":"1.1rem","fontWeight":"600"}}} -->
			<h3 class="wp-block-heading" style="font-size:1.1rem;font-weight:600"><?php esc_html_e( 'Contributor Day Brasil', 'painelwp' ); ?></h3>
			<!-- /wp:heading -->

			<!-- wp:paragraph {"fontSize":"small","textColor":"decorativo"} -->
			<p class="has-decorativo-color has-text-color has-small-font-size"><?php esc_html_e( 'Dia de contribuição para tradução, documentação e código do WordPress.', 'painelwp' ); ?></p>
			<!-- /wp:paragraph -->

			<!-- wp:paragraph {"fontSize":"small","textColor":"decorativo"} -->
			<p class="has-decorativo-color has-text-color has-small-font-size"><?php esc_html_e( 'Hub Tecnológico — Florianópolis, SC', 'painelwp' ); ?></p>
			<!-- /wp:paragraph -->

		</div>
		<!-- /wp:group -->

	</div>
	<!-- /wp:group -->

</div>
<!-- /wp:group -->
