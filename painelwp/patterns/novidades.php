<?php
/**
 * Title: Novidades
 * Slug: painelwp/novidades
 * Categories: painelwp-sections
 * Description: Seção de novidades com card hero em destaque e grid de notícias numeradas.
 * Keywords: novidades, news, wordpress
 * Block Types: core/post-content
 * Post Types: post
 * Viewport Width: 1280
 */
?>
<!-- wp:group {"style":{"spacing":{"blockGap":"var:preset|spacing|50"}},"layout":{"type":"default"},"metadata":{"name":"Novidades"}} -->
<div class="wp-block-group">

	<!-- wp:group {"layout":{"type":"flex","flexWrap":"nowrap","verticalAlignment":"center"},"style":{"spacing":{"blockGap":"var:preset|spacing|30"}}} -->
	<div class="wp-block-group">
		<!-- wp:paragraph {"style":{"typography":{"fontSize":"1.5rem"}}} -->
		<p style="font-size:1.5rem">&#x1f4e2;</p>
		<!-- /wp:paragraph -->

		<!-- wp:heading {"fontSize":"x-large"} -->
		<h2 class="wp-block-heading has-x-large-font-size"><?php esc_html_e( 'Novidades', 'painelwp' ); ?></h2>
		<!-- /wp:heading -->
	</div>
	<!-- /wp:group -->

	<!-- wp:group {"className":"card-painel news-hero-card","layout":{"type":"flex","flexWrap":"nowrap","verticalAlignment":"top"},"style":{"spacing":{"padding":{"top":"var:preset|spacing|60","bottom":"var:preset|spacing|60","left":"var:preset|spacing|60","right":"var:preset|spacing|60"},"blockGap":"var:preset|spacing|50"}}} -->
	<div class="wp-block-group card-painel news-hero-card" style="padding-top:var(--wp--preset--spacing--60);padding-bottom:var(--wp--preset--spacing--60);padding-left:var(--wp--preset--spacing--60);padding-right:var(--wp--preset--spacing--60)">
		<!-- wp:paragraph {"className":"news-number"} -->
		<p class="news-number">01</p>
		<!-- /wp:paragraph -->

		<!-- wp:group {"layout":{"type":"default"},"style":{"spacing":{"blockGap":"var:preset|spacing|30"}}} -->
		<div class="wp-block-group">
			<!-- wp:paragraph {"className":"subtitle-tag"} -->
			<p class="subtitle-tag"><?php esc_html_e( 'Destaque', 'painelwp' ); ?></p>
			<!-- /wp:paragraph -->

			<!-- wp:heading {"level":3,"fontSize":"large"} -->
			<h3 class="wp-block-heading has-large-font-size"><a href="https://br.wordpress.org/2026/02/03/wordpress-6-9-1-atualizacao-de-manutencao/"><?php esc_html_e( 'WordPress 6.9.1 disponível', 'painelwp' ); ?></a></h3>
			<!-- /wp:heading -->

			<!-- wp:paragraph {"fontSize":"medium"} -->
			<p class="has-medium-font-size"><?php esc_html_e( 'Esta atualização de manutenção inclui correções para 49 erros, abordando problemas que afetam várias áreas do WordPress, incluindo e-mails e temas clássicos.', 'painelwp' ); ?></p>
			<!-- /wp:paragraph -->
		</div>
		<!-- /wp:group -->
	</div>
	<!-- /wp:group -->

	<!-- wp:group {"className":"news-2col","layout":{"type":"default"}} -->
	<div class="wp-block-group news-2col">

		<!-- wp:group {"className":"card-painel dark","layout":{"type":"flex","flexWrap":"nowrap","verticalAlignment":"top"},"style":{"spacing":{"padding":{"top":"var:preset|spacing|50","bottom":"var:preset|spacing|50","left":"var:preset|spacing|50","right":"var:preset|spacing|50"},"blockGap":"var:preset|spacing|40"}}} -->
		<div class="wp-block-group card-painel dark" style="padding-top:var(--wp--preset--spacing--50);padding-bottom:var(--wp--preset--spacing--50);padding-left:var(--wp--preset--spacing--50);padding-right:var(--wp--preset--spacing--50)">
			<!-- wp:paragraph {"className":"news-number"} -->
			<p class="news-number">02</p>
			<!-- /wp:paragraph -->

			<!-- wp:group {"layout":{"type":"default"},"style":{"spacing":{"blockGap":"var:preset|spacing|20"}}} -->
			<div class="wp-block-group">
				<!-- wp:heading {"level":3,"fontSize":"medium"} -->
				<h3 class="wp-block-heading has-medium-font-size"><a href="https://br.wordpress.org/2026/02/03/nova-agent-skills-para-wordpress/"><?php esc_html_e( 'Nova Agent Skill para WordPress', 'painelwp' ); ?></a></h3>
				<!-- /wp:heading -->

				<!-- wp:paragraph {"fontSize":"small","textColor":"decorativo"} -->
				<p class="has-decorativo-color has-text-color has-small-font-size"><?php esc_html_e( 'Nova habilidade para agentes de IA projetada para executar o WordPress via Playground CLI, reduzindo o tempo de setup para segundos.', 'painelwp' ); ?></p>
				<!-- /wp:paragraph -->
			</div>
			<!-- /wp:group -->
		</div>
		<!-- /wp:group -->

		<!-- wp:group {"className":"card-painel dark","layout":{"type":"flex","flexWrap":"nowrap","verticalAlignment":"top"},"style":{"spacing":{"padding":{"top":"var:preset|spacing|50","bottom":"var:preset|spacing|50","left":"var:preset|spacing|50","right":"var:preset|spacing|50"},"blockGap":"var:preset|spacing|40"}}} -->
		<div class="wp-block-group card-painel dark" style="padding-top:var(--wp--preset--spacing--50);padding-bottom:var(--wp--preset--spacing--50);padding-left:var(--wp--preset--spacing--50);padding-right:var(--wp--preset--spacing--50)">
			<!-- wp:paragraph {"className":"news-number"} -->
			<p class="news-number">03</p>
			<!-- /wp:paragraph -->

			<!-- wp:group {"layout":{"type":"default"},"style":{"spacing":{"blockGap":"var:preset|spacing|20"}}} -->
			<div class="wp-block-group">
				<!-- wp:heading {"level":3,"fontSize":"medium"} -->
				<h3 class="wp-block-heading has-medium-font-size"><a href="https://make.wordpress.org/project/2026/01/23/big-picture-goals-for-2026/"><?php esc_html_e( 'Objetivos estratégicos 2026', 'painelwp' ); ?></a></h3>
				<!-- /wp:heading -->

				<!-- wp:paragraph {"fontSize":"small","textColor":"decorativo"} -->
				<p class="has-decorativo-color has-text-color has-small-font-size"><?php esc_html_e( 'Retorno do ciclo de 3 lançamentos por ano, IA integrada em todos os lugares e expansão de eventos comunitários.', 'painelwp' ); ?></p>
				<!-- /wp:paragraph -->
			</div>
			<!-- /wp:group -->
		</div>
		<!-- /wp:group -->

	</div>
	<!-- /wp:group -->

</div>
<!-- /wp:group -->
