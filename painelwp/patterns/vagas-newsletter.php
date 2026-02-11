<?php
/**
 * Title: Vagas da Newsletter
 * Slug: painelwp/vagas-newsletter
 * Categories: painelwp-cards
 * Description: Job board com header de contagem, avatares de empresa e layout compacto de vagas.
 * Keywords: vagas, emprego, jobs, remoto
 * Block Types: core/post-content
 * Post Types: post
 * Viewport Width: 1280
 */
?>
<!-- wp:group {"style":{"spacing":{"blockGap":"var:preset|spacing|50"}},"layout":{"type":"default"},"metadata":{"name":"Vagas da Newsletter"}} -->
<div class="wp-block-group">

	<!-- wp:group {"layout":{"type":"flex","flexWrap":"nowrap","verticalAlignment":"center"},"style":{"spacing":{"blockGap":"var:preset|spacing|30"}}} -->
	<div class="wp-block-group">
		<!-- wp:paragraph {"style":{"typography":{"fontSize":"1.5rem"}}} -->
		<p style="font-size:1.5rem">&#x1f4bc;</p>
		<!-- /wp:paragraph -->

		<!-- wp:heading {"fontSize":"x-large"} -->
		<h2 class="wp-block-heading has-x-large-font-size"><?php esc_html_e( 'Vagas', 'painelwp' ); ?></h2>
		<!-- /wp:heading -->
	</div>
	<!-- /wp:group -->

	<!-- wp:group {"className":"card-painel vagas-header-card","layout":{"type":"flex","flexWrap":"nowrap","verticalAlignment":"center","justifyContent":"space-between"},"style":{"spacing":{"padding":{"top":"var:preset|spacing|50","bottom":"var:preset|spacing|50","left":"var:preset|spacing|60","right":"var:preset|spacing|60"}}}} -->
	<div class="wp-block-group card-painel vagas-header-card" style="padding-top:var(--wp--preset--spacing--50);padding-bottom:var(--wp--preset--spacing--50);padding-left:var(--wp--preset--spacing--60);padding-right:var(--wp--preset--spacing--60)">
		<!-- wp:group {"layout":{"type":"flex","flexWrap":"nowrap","verticalAlignment":"center"},"style":{"spacing":{"blockGap":"var:preset|spacing|30"}}} -->
		<div class="wp-block-group">
			<!-- wp:group {"className":"hiring-dot","layout":{"type":"default"}} -->
			<div class="wp-block-group hiring-dot"></div>
			<!-- /wp:group -->

			<!-- wp:paragraph {"style":{"typography":{"fontWeight":"600","fontSize":"0.95rem"}}} -->
			<p style="font-size:0.95rem;font-weight:600"><?php esc_html_e( '5 vagas abertas esta semana', 'painelwp' ); ?></p>
			<!-- /wp:paragraph -->
		</div>
		<!-- /wp:group -->

		<!-- wp:paragraph {"className":"subtitle-tag"} -->
		<p class="subtitle-tag"><?php esc_html_e( 'Todas remotas', 'painelwp' ); ?></p>
		<!-- /wp:paragraph -->
	</div>
	<!-- /wp:group -->

	<!-- wp:group {"className":"bento-grid","layout":{"type":"default"}} -->
	<div class="wp-block-group bento-grid">

		<!-- wp:group {"className":"card-painel dark","layout":{"type":"default"},"style":{"spacing":{"padding":{"top":"var:preset|spacing|50","bottom":"var:preset|spacing|50","left":"var:preset|spacing|50","right":"var:preset|spacing|50"},"blockGap":"var:preset|spacing|40"}}} -->
		<div class="wp-block-group card-painel dark" style="padding-top:var(--wp--preset--spacing--50);padding-bottom:var(--wp--preset--spacing--50);padding-left:var(--wp--preset--spacing--50);padding-right:var(--wp--preset--spacing--50)">
			<!-- wp:group {"layout":{"type":"flex","flexWrap":"nowrap","verticalAlignment":"center"},"style":{"spacing":{"blockGap":"var:preset|spacing|40"}}} -->
			<div class="wp-block-group">
				<!-- wp:group {"className":"company-avatar","layout":{"type":"default"}} -->
				<div class="wp-block-group company-avatar">
					<!-- wp:paragraph -->
					<p>rt</p>
					<!-- /wp:paragraph -->
				</div>
				<!-- /wp:group -->

				<!-- wp:group {"layout":{"type":"default"},"style":{"spacing":{"blockGap":"2px"}}} -->
				<div class="wp-block-group">
					<!-- wp:heading {"level":3,"style":{"typography":{"fontSize":"1.05rem","fontWeight":"600"}}} -->
					<h3 class="wp-block-heading" style="font-size:1.05rem;font-weight:600"><?php esc_html_e( 'Senior QA Engineer', 'painelwp' ); ?></h3>
					<!-- /wp:heading -->

					<!-- wp:paragraph {"fontSize":"small","textColor":"decorativo"} -->
					<p class="has-decorativo-color has-text-color has-small-font-size">rtCamp</p>
					<!-- /wp:paragraph -->
				</div>
				<!-- /wp:group -->
			</div>
			<!-- /wp:group -->

			<!-- wp:buttons -->
			<div class="wp-block-buttons">
				<!-- wp:button {"fontSize":"small","className":"is-style-outline"} -->
				<div class="wp-block-button has-custom-font-size is-style-outline has-small-font-size"><a class="wp-block-button__link wp-element-button" href="https://careers.rtcamp.com/job/senior-qa-engineer/"><?php esc_html_e( 'Candidatar-se →', 'painelwp' ); ?></a></div>
				<!-- /wp:button -->
			</div>
			<!-- /wp:buttons -->
		</div>
		<!-- /wp:group -->

		<!-- wp:group {"className":"card-painel dark","layout":{"type":"default"},"style":{"spacing":{"padding":{"top":"var:preset|spacing|50","bottom":"var:preset|spacing|50","left":"var:preset|spacing|50","right":"var:preset|spacing|50"},"blockGap":"var:preset|spacing|40"}}} -->
		<div class="wp-block-group card-painel dark" style="padding-top:var(--wp--preset--spacing--50);padding-bottom:var(--wp--preset--spacing--50);padding-left:var(--wp--preset--spacing--50);padding-right:var(--wp--preset--spacing--50)">
			<!-- wp:group {"layout":{"type":"flex","flexWrap":"nowrap","verticalAlignment":"center"},"style":{"spacing":{"blockGap":"var:preset|spacing|40"}}} -->
			<div class="wp-block-group">
				<!-- wp:group {"className":"company-avatar","layout":{"type":"default"}} -->
				<div class="wp-block-group company-avatar">
					<!-- wp:paragraph -->
					<p>WM</p>
					<!-- /wp:paragraph -->
				</div>
				<!-- /wp:group -->

				<!-- wp:group {"layout":{"type":"default"},"style":{"spacing":{"blockGap":"2px"}}} -->
				<div class="wp-block-group">
					<!-- wp:heading {"level":3,"style":{"typography":{"fontSize":"1.05rem","fontWeight":"600"}}} -->
					<h3 class="wp-block-heading" style="font-size:1.05rem;font-weight:600"><?php esc_html_e( 'Support Specialist', 'painelwp' ); ?></h3>
					<!-- /wp:heading -->

					<!-- wp:paragraph {"fontSize":"small","textColor":"decorativo"} -->
					<p class="has-decorativo-color has-text-color has-small-font-size">WPMU DEV</p>
					<!-- /wp:paragraph -->
				</div>
				<!-- /wp:group -->
			</div>
			<!-- /wp:group -->

			<!-- wp:buttons -->
			<div class="wp-block-buttons">
				<!-- wp:button {"fontSize":"small","className":"is-style-outline"} -->
				<div class="wp-block-button has-custom-font-size is-style-outline has-small-font-size"><a class="wp-block-button__link wp-element-button" href="https://incsub.com/careers/wordpress-support-specialist-at-wpmu-dev/"><?php esc_html_e( 'Candidatar-se →', 'painelwp' ); ?></a></div>
				<!-- /wp:button -->
			</div>
			<!-- /wp:buttons -->
		</div>
		<!-- /wp:group -->

		<!-- wp:group {"className":"card-painel dark","layout":{"type":"default"},"style":{"spacing":{"padding":{"top":"var:preset|spacing|50","bottom":"var:preset|spacing|50","left":"var:preset|spacing|50","right":"var:preset|spacing|50"},"blockGap":"var:preset|spacing|40"}}} -->
		<div class="wp-block-group card-painel dark" style="padding-top:var(--wp--preset--spacing--50);padding-bottom:var(--wp--preset--spacing--50);padding-left:var(--wp--preset--spacing--50);padding-right:var(--wp--preset--spacing--50)">
			<!-- wp:group {"layout":{"type":"flex","flexWrap":"nowrap","verticalAlignment":"center"},"style":{"spacing":{"blockGap":"var:preset|spacing|40"}}} -->
			<div class="wp-block-group">
				<!-- wp:group {"className":"company-avatar","layout":{"type":"default"}} -->
				<div class="wp-block-group company-avatar">
					<!-- wp:paragraph -->
					<p>A8</p>
					<!-- /wp:paragraph -->
				</div>
				<!-- /wp:group -->

				<!-- wp:group {"layout":{"type":"default"},"style":{"spacing":{"blockGap":"2px"}}} -->
				<div class="wp-block-group">
					<!-- wp:heading {"level":3,"style":{"typography":{"fontSize":"1.05rem","fontWeight":"600"}}} -->
					<h3 class="wp-block-heading" style="font-size:1.05rem;font-weight:600"><?php esc_html_e( 'Experienced Software Engineer', 'painelwp' ); ?></h3>
					<!-- /wp:heading -->

					<!-- wp:paragraph {"fontSize":"small","textColor":"decorativo"} -->
					<p class="has-decorativo-color has-text-color has-small-font-size">Automattic</p>
					<!-- /wp:paragraph -->
				</div>
				<!-- /wp:group -->
			</div>
			<!-- /wp:group -->

			<!-- wp:buttons -->
			<div class="wp-block-buttons">
				<!-- wp:button {"fontSize":"small","className":"is-style-outline"} -->
				<div class="wp-block-button has-custom-font-size is-style-outline has-small-font-size"><a class="wp-block-button__link wp-element-button" href="https://automattic.com/work-with-us/job/experienced-software-engineer/"><?php esc_html_e( 'Candidatar-se →', 'painelwp' ); ?></a></div>
				<!-- /wp:button -->
			</div>
			<!-- /wp:buttons -->
		</div>
		<!-- /wp:group -->

		<!-- wp:group {"className":"card-painel dark","layout":{"type":"default"},"style":{"spacing":{"padding":{"top":"var:preset|spacing|50","bottom":"var:preset|spacing|50","left":"var:preset|spacing|50","right":"var:preset|spacing|50"},"blockGap":"var:preset|spacing|40"}}} -->
		<div class="wp-block-group card-painel dark" style="padding-top:var(--wp--preset--spacing--50);padding-bottom:var(--wp--preset--spacing--50);padding-left:var(--wp--preset--spacing--50);padding-right:var(--wp--preset--spacing--50)">
			<!-- wp:group {"layout":{"type":"flex","flexWrap":"nowrap","verticalAlignment":"center"},"style":{"spacing":{"blockGap":"var:preset|spacing|40"}}} -->
			<div class="wp-block-group">
				<!-- wp:group {"className":"company-avatar","layout":{"type":"default"}} -->
				<div class="wp-block-group company-avatar">
					<!-- wp:paragraph -->
					<p>AM</p>
					<!-- /wp:paragraph -->
				</div>
				<!-- /wp:group -->

				<!-- wp:group {"layout":{"type":"default"},"style":{"spacing":{"blockGap":"2px"}}} -->
				<div class="wp-block-group">
					<!-- wp:heading {"level":3,"style":{"typography":{"fontSize":"1.05rem","fontWeight":"600"}}} -->
					<h3 class="wp-block-heading" style="font-size:1.05rem;font-weight:600"><?php esc_html_e( 'WordPress Developer', 'painelwp' ); ?></h3>
					<!-- /wp:heading -->

					<!-- wp:paragraph {"fontSize":"small","textColor":"decorativo"} -->
					<p class="has-decorativo-color has-text-color has-small-font-size">Awesome Motive</p>
					<!-- /wp:paragraph -->
				</div>
				<!-- /wp:group -->
			</div>
			<!-- /wp:group -->

			<!-- wp:buttons -->
			<div class="wp-block-buttons">
				<!-- wp:button {"fontSize":"small","className":"is-style-outline"} -->
				<div class="wp-block-button has-custom-font-size is-style-outline has-small-font-size"><a class="wp-block-button__link wp-element-button" href="https://apply.workable.com/awesomemotive/j/CFBC1BE44E/"><?php esc_html_e( 'Candidatar-se →', 'painelwp' ); ?></a></div>
				<!-- /wp:button -->
			</div>
			<!-- /wp:buttons -->
		</div>
		<!-- /wp:group -->

		<!-- wp:group {"className":"card-painel dark","layout":{"type":"default"},"style":{"spacing":{"padding":{"top":"var:preset|spacing|50","bottom":"var:preset|spacing|50","left":"var:preset|spacing|50","right":"var:preset|spacing|50"},"blockGap":"var:preset|spacing|40"}}} -->
		<div class="wp-block-group card-painel dark" style="padding-top:var(--wp--preset--spacing--50);padding-bottom:var(--wp--preset--spacing--50);padding-left:var(--wp--preset--spacing--50);padding-right:var(--wp--preset--spacing--50)">
			<!-- wp:group {"layout":{"type":"flex","flexWrap":"nowrap","verticalAlignment":"center"},"style":{"spacing":{"blockGap":"var:preset|spacing|40"}}} -->
			<div class="wp-block-group">
				<!-- wp:group {"className":"company-avatar","layout":{"type":"default"}} -->
				<div class="wp-block-group company-avatar">
					<!-- wp:paragraph -->
					<p>10</p>
					<!-- /wp:paragraph -->
				</div>
				<!-- /wp:group -->

				<!-- wp:group {"layout":{"type":"default"},"style":{"spacing":{"blockGap":"2px"}}} -->
				<div class="wp-block-group">
					<!-- wp:heading {"level":3,"style":{"typography":{"fontSize":"1.05rem","fontWeight":"600"}}} -->
					<h3 class="wp-block-heading" style="font-size:1.05rem;font-weight:600"><?php esc_html_e( 'Senior Front End Engineer', 'painelwp' ); ?></h3>
					<!-- /wp:heading -->

					<!-- wp:paragraph {"fontSize":"small","textColor":"decorativo"} -->
					<p class="has-decorativo-color has-text-color has-small-font-size">Fueled (10up)</p>
					<!-- /wp:paragraph -->
				</div>
				<!-- /wp:group -->
			</div>
			<!-- /wp:group -->

			<!-- wp:buttons -->
			<div class="wp-block-buttons">
				<!-- wp:button {"fontSize":"small","className":"is-style-outline"} -->
				<div class="wp-block-button has-custom-font-size is-style-outline has-small-font-size"><a class="wp-block-button__link wp-element-button" href="https://fueled.com/careers/freelance-contract-senior-front-end-engineer/"><?php esc_html_e( 'Candidatar-se →', 'painelwp' ); ?></a></div>
				<!-- /wp:button -->
			</div>
			<!-- /wp:buttons -->
		</div>
		<!-- /wp:group -->

	</div>
	<!-- /wp:group -->

</div>
<!-- /wp:group -->
