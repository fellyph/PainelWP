<?php
/**
 * Title: Edição da Newsletter
 * Slug: painelwp/newsletter-edition
 * Categories: painelwp-sections
 * Description: Layout completo de uma edição da newsletter com todas as seções: nota do editor, novidades, tutoriais, dica de plugin, outros links e vagas.
 * Keywords: newsletter, edição, completo
 * Block Types: core/post-content
 * Post Types: post
 * Viewport Width: 1280
 */
?>
<!-- wp:group {"layout":{"type":"flex","flexWrap":"nowrap","verticalAlignment":"center"},"style":{"spacing":{"blockGap":"var:preset|spacing|30"}}} -->
<div class="wp-block-group">
	<!-- wp:paragraph {"style":{"typography":{"fontSize":"1.5rem"}}} -->
	<p style="font-size:1.5rem">&#x1f9d9;&#x200d;&#x2642;&#xfe0f;</p>
	<!-- /wp:paragraph -->

	<!-- wp:heading {"fontSize":"x-large"} -->
	<h2 class="wp-block-heading has-x-large-font-size"><?php esc_html_e( 'Nota do editor', 'painelwp' ); ?></h2>
	<!-- /wp:heading -->
</div>
<!-- /wp:group -->

<!-- wp:paragraph {"fontSize":"medium"} -->
<p class="has-medium-font-size"><?php esc_html_e( 'Escreva aqui a nota do editor para esta edição.', 'painelwp' ); ?></p>
<!-- /wp:paragraph -->

<!-- wp:separator {"className":"is-style-wide"} -->
<hr class="wp-block-separator has-alpha-channel-opacity is-style-wide"/>
<!-- /wp:separator -->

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

<!-- wp:heading {"level":3,"fontSize":"large"} -->
<h3 class="wp-block-heading has-large-font-size"><a href="#"><?php esc_html_e( 'Título da novidade', 'painelwp' ); ?></a></h3>
<!-- /wp:heading -->

<!-- wp:paragraph --><p><?php esc_html_e( 'Descrição da novidade com detalhes relevantes para a comunidade WordPress.', 'painelwp' ); ?></p><!-- /wp:paragraph -->

<!-- wp:heading {"level":3,"fontSize":"large"} -->
<h3 class="wp-block-heading has-large-font-size"><a href="#"><?php esc_html_e( 'Título da segunda novidade', 'painelwp' ); ?></a></h3>
<!-- /wp:heading -->

<!-- wp:paragraph --><p><?php esc_html_e( 'Descrição da segunda novidade.', 'painelwp' ); ?></p><!-- /wp:paragraph -->

<!-- wp:heading {"level":3,"fontSize":"large"} -->
<h3 class="wp-block-heading has-large-font-size"><a href="#"><?php esc_html_e( 'Título da terceira novidade', 'painelwp' ); ?></a></h3>
<!-- /wp:heading -->

<!-- wp:paragraph --><p><?php esc_html_e( 'Descrição da terceira novidade.', 'painelwp' ); ?></p><!-- /wp:paragraph -->

<!-- wp:separator {"className":"is-style-wide"} -->
<hr class="wp-block-separator has-alpha-channel-opacity is-style-wide"/>
<!-- /wp:separator -->

<!-- wp:group {"layout":{"type":"flex","flexWrap":"nowrap","verticalAlignment":"center"},"style":{"spacing":{"blockGap":"var:preset|spacing|30"}}} -->
<div class="wp-block-group">
	<!-- wp:paragraph {"style":{"typography":{"fontSize":"1.5rem"}}} -->
	<p style="font-size:1.5rem">&#x1f4da;</p>
	<!-- /wp:paragraph -->

	<!-- wp:heading {"fontSize":"x-large"} -->
	<h2 class="wp-block-heading has-x-large-font-size"><?php esc_html_e( 'Tutoriais e Ferramentas', 'painelwp' ); ?></h2>
	<!-- /wp:heading -->
</div>
<!-- /wp:group -->

<!-- wp:heading {"level":3,"fontSize":"large"} -->
<h3 class="wp-block-heading has-large-font-size"><a href="#"><?php esc_html_e( 'Título do tutorial', 'painelwp' ); ?></a></h3>
<!-- /wp:heading -->

<!-- wp:paragraph --><p><?php esc_html_e( 'Descrição do tutorial ou ferramenta em destaque.', 'painelwp' ); ?></p><!-- /wp:paragraph -->

<!-- wp:separator {"className":"is-style-wide"} -->
<hr class="wp-block-separator has-alpha-channel-opacity is-style-wide"/>
<!-- /wp:separator -->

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

<!-- wp:heading {"level":3,"fontSize":"large"} -->
<h3 class="wp-block-heading has-large-font-size"><a href="#"><?php esc_html_e( 'Nome do plugin ou bloco', 'painelwp' ); ?></a></h3>
<!-- /wp:heading -->

<!-- wp:paragraph --><p><?php esc_html_e( 'Descrição do plugin ou bloco recomendado nesta edição.', 'painelwp' ); ?></p><!-- /wp:paragraph -->

<!-- wp:separator {"className":"is-style-wide"} -->
<hr class="wp-block-separator has-alpha-channel-opacity is-style-wide"/>
<!-- /wp:separator -->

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

<!-- wp:heading {"level":3,"fontSize":"large"} -->
<h3 class="wp-block-heading has-large-font-size"><a href="#"><?php esc_html_e( 'Título do link', 'painelwp' ); ?></a></h3>
<!-- /wp:heading -->

<!-- wp:paragraph --><p><?php esc_html_e( 'Descrição do link curado.', 'painelwp' ); ?></p><!-- /wp:paragraph -->

<!-- wp:separator {"className":"is-style-wide"} -->
<hr class="wp-block-separator has-alpha-channel-opacity is-style-wide"/>
<!-- /wp:separator -->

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

<!-- wp:list -->
<ul class="wp-block-list"><!-- wp:list-item -->
<li><strong>07.FEV</strong> — <a href="#"><?php esc_html_e( 'Nome do evento', 'painelwp' ); ?></a> — <?php esc_html_e( 'Cidade (Presencial)', 'painelwp' ); ?></li>
<!-- /wp:list-item -->

<!-- wp:list-item -->
<li><strong>12.FEV</strong> — <a href="#"><?php esc_html_e( 'Nome do evento', 'painelwp' ); ?></a> — <?php esc_html_e( 'Online (Virtual)', 'painelwp' ); ?></li>
<!-- /wp:list-item -->

<!-- wp:list-item -->
<li><strong>27.FEV</strong> — <a href="#"><?php esc_html_e( 'Nome do evento', 'painelwp' ); ?></a> — <?php esc_html_e( 'Cidade (Presencial)', 'painelwp' ); ?></li>
<!-- /wp:list-item --></ul>
<!-- /wp:list -->

<!-- wp:separator {"className":"is-style-wide"} -->
<hr class="wp-block-separator has-alpha-channel-opacity is-style-wide"/>
<!-- /wp:separator -->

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

<!-- wp:list -->
<ul class="wp-block-list"><!-- wp:list-item -->
<li><a href="#"><?php esc_html_e( 'Cargo', 'painelwp' ); ?></a> — <?php esc_html_e( 'Empresa (Remoto)', 'painelwp' ); ?></li>
<!-- /wp:list-item -->

<!-- wp:list-item -->
<li><a href="#"><?php esc_html_e( 'Cargo', 'painelwp' ); ?></a> — <?php esc_html_e( 'Empresa (Remoto)', 'painelwp' ); ?></li>
<!-- /wp:list-item -->

<!-- wp:list-item -->
<li><a href="#"><?php esc_html_e( 'Cargo', 'painelwp' ); ?></a> — <?php esc_html_e( 'Empresa (Remoto)', 'painelwp' ); ?></li>
<!-- /wp:list-item --></ul>
<!-- /wp:list -->
