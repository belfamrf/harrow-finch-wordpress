<?php
/**
 * Title: Service cards
 * Slug: harrow-finch/services-list
 * Categories: harrow-finch
 */
?>
<!-- wp:query {"query":{"perPage":12,"postType":"hf_service","order":"asc","orderBy":"date","inherit":false},"className":"cards"} -->
<div class="wp-block-query cards"><!-- wp:post-template {"layout":{"type":"grid","columnCount":2,"minimumColumnWidth":"20rem"}} -->
<!-- wp:post-featured-image /-->
<!-- wp:group {"className":"row","layout":{"type":"default"}} -->
<div class="wp-block-group row"><!-- wp:post-title {"isLink":true} /-->
<!-- wp:paragraph {"metadata":{"bindings":{"content":{"source":"core/post-meta","args":{"key":"hf_price"}}}},"className":"price"} -->
<p class="price"></p>
<!-- /wp:paragraph --></div>
<!-- /wp:group -->
<!-- wp:post-excerpt /-->
<!-- /wp:post-template --></div>
<!-- /wp:query -->
