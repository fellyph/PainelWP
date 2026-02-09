<?php
/**
 * Title: Novidades
 * Slug: painelwp/novidades
 * Categories: painelwp-sections
 * Description: Seção de novidades do ecossistema WordPress com cards linkados.
 * Keywords: novidades, news, wordpress
 * Viewport Width: 1280
 */
?>
<!-- wp:group {"style":{"spacing":{"blockGap":"var:preset|spacing|40"}},"layout":{"type":"default"},"metadata":{"name":"Novidades"}} -->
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

	<!-- wp:group {"className":"card-painel dark","layout":{"type":"default"},"style":{"spacing":{"padding":{"top":"var:preset|spacing|50","bottom":"var:preset|spacing|50","left":"var:preset|spacing|50","right":"var:preset|spacing|50"},"blockGap":"var:preset|spacing|30"}}} -->
	<div class="wp-block-group card-painel dark" style="padding-top:var(--wp--preset--spacing--50);padding-bottom:var(--wp--preset--spacing--50);padding-left:var(--wp--preset--spacing--50);padding-right:var(--wp--preset--spacing--50)">
		<!-- wp:heading {"level":3,"fontSize":"large"} -->
		<h3 class="wp-block-heading has-large-font-size"><a href="https://br.wordpress.org/2026/02/03/wordpress-6-9-1-atualizacao-de-manutencao/"><?php esc_html_e( 'WordPress 6.9.1 disponível', 'painelwp' ); ?></a></h3>
		<!-- /wp:heading -->

		<!-- wp:paragraph {"fontSize":"small","textColor":"decorativo"} -->
		<p class="has-decorativo-color has-text-color has-small-font-size"><?php esc_html_e( 'Esta atualização de manutenção inclui correções para 49 erros, abordando problemas que afetam várias áreas do WordPress, incluindo e-mails e temas clássicos.', 'painelwp' ); ?></p>
		<!-- /wp:paragraph -->
	</div>
	<!-- /wp:group -->

	<!-- wp:group {"className":"card-painel dark","layout":{"type":"default"},"style":{"spacing":{"padding":{"top":"var:preset|spacing|50","bottom":"var:preset|spacing|50","left":"var:preset|spacing|50","right":"var:preset|spacing|50"},"blockGap":"var:preset|spacing|30"}}} -->
	<div class="wp-block-group card-painel dark" style="padding-top:var(--wp--preset--spacing--50);padding-bottom:var(--wp--preset--spacing--50);padding-left:var(--wp--preset--spacing--50);padding-right:var(--wp--preset--spacing--50)">
		<!-- wp:heading {"level":3,"fontSize":"large"} -->
		<h3 class="wp-block-heading has-large-font-size"><a href="https://br.wordpress.org/2026/02/03/nova-agent-skills-para-wordpress/"><?php esc_html_e( 'Nova Agent Skill para WordPress', 'painelwp' ); ?></a></h3>
		<!-- /wp:heading -->

		<!-- wp:paragraph {"fontSize":"small","textColor":"decorativo"} -->
		<p class="has-decorativo-color has-text-color has-small-font-size"><?php esc_html_e( 'Foi lançada uma nova habilidade para agentes de IA projetada para executar o WordPress via Playground CLI. O seu uso reduziu o tempo de "pronto para testar" de cerca de um minuto para alguns segundos.', 'painelwp' ); ?></p>
		<!-- /wp:paragraph -->
	</div>
	<!-- /wp:group -->

	<!-- wp:group {"className":"card-painel dark","layout":{"type":"default"},"style":{"spacing":{"padding":{"top":"var:preset|spacing|50","bottom":"var:preset|spacing|50","left":"var:preset|spacing|50","right":"var:preset|spacing|50"},"blockGap":"var:preset|spacing|30"}}} -->
	<div class="wp-block-group card-painel dark" style="padding-top:var(--wp--preset--spacing--50);padding-bottom:var(--wp--preset--spacing--50);padding-left:var(--wp--preset--spacing--50);padding-right:var(--wp--preset--spacing--50)">
		<!-- wp:heading {"level":3,"fontSize":"large"} -->
		<h3 class="wp-block-heading has-large-font-size"><a href="https://make.wordpress.org/project/2026/01/23/big-picture-goals-for-2026/"><?php esc_html_e( 'Objetivos estratégicos 2026', 'painelwp' ); ?></a></h3>
		<!-- /wp:heading -->

		<!-- wp:paragraph {"fontSize":"small","textColor":"decorativo"} -->
		<p class="has-decorativo-color has-text-color has-small-font-size"><?php esc_html_e( 'Entre os focos estão retorno do ciclo de 3 lançamentos do WordPress por ano, IA integrada em todos os lugares e expansão de eventos comunitários para acolher novos contribuidores.', 'painelwp' ); ?></p>
		<!-- /wp:paragraph -->
	</div>
	<!-- /wp:group -->
</div>
<!-- /wp:group -->
