<?php
/**
 * Title: Últimas Edições
 * Slug: painelwp/latest-editions
 * Categories: painelwp-sections
 * Description: Lista as 3 últimas edições da newsletter como cards clicáveis.
 */
?>
<!-- wp:group {"style":{"spacing":{"blockGap":"var:preset|spacing|50"}},"layout":{"type":"default"},"metadata":{"name":"Últimas Edições"}} -->
<div class="wp-block-group">
	<!-- wp:heading {"fontSize":"x-large"} -->
	<h2 class="wp-block-heading has-x-large-font-size">Últimas Edições</h2>
	<!-- /wp:heading -->

	<!-- wp:query {"queryId":1,"query":{"perPage":3,"pages":0,"offset":0,"postType":"post","order":"desc","orderBy":"date","inherit":false},"layout":{"type":"default"}} -->
	<div class="wp-block-query">
		<!-- wp:post-template {"layout":{"type":"grid","columnCount":3}} -->
			<!-- wp:group {"className":"card-painel dark card-link","style":{"spacing":{"padding":{"top":"var:preset|spacing|60","bottom":"var:preset|spacing|60","left":"var:preset|spacing|60","right":"var:preset|spacing|60"},"blockGap":"var:preset|spacing|30"}},"layout":{"type":"default"}} -->
			<div class="wp-block-group card-painel dark card-link" style="padding-top:var(--wp--preset--spacing--60);padding-bottom:var(--wp--preset--spacing--60);padding-left:var(--wp--preset--spacing--60);padding-right:var(--wp--preset--spacing--60)">
				<!-- wp:post-date {"className":"subtitle-tag","style":{"typography":{"textTransform":"uppercase","fontSize":"0.75rem","letterSpacing":"0.1em","fontWeight":"700"}},"textColor":"decorativo"} /-->

				<!-- wp:post-title {"level":3,"isLink":true,"fontSize":"large"} /-->

				<!-- wp:post-excerpt {"excerptLength":20,"style":{"typography":{"fontSize":"0.875rem"}},"moreText":""} /-->
			</div>
			<!-- /wp:group -->
		<!-- /wp:post-template -->
	</div>
	<!-- /wp:query -->
</div>
<!-- /wp:group -->
