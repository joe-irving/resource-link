<?php
/**
 * @see https://github.com/WordPress/gutenberg/blob/trunk/docs/reference-guides/block-api/block-metadata.md#render
 */

$link_target = "_blank";
 if ( isset( $block->context['postId'] ) ) {	
	$post = get_post($block->context['postId']);
	$metadata = get_metadata('post', $post->ID);

	if ( array_key_exists('resource_page', $metadata) && sizeof($metadata['resource_page']) > 0 && strlen($metadata['resource_page'][0]) > 0 ) {
		$resource_link =  $metadata['resource_page'][0];
		// $resource_link =  'page';
	} elseif ( array_key_exists('resource_file', $metadata) && sizeof($metadata['resource_file']) > 0 && $metadata['resource_file'][0] ) {
		$resource_link = wp_get_attachment_url($metadata['resource_file'][0]);
	} else {
		$link_target = "_self";
		$resource_link = get_permalink($post);
	}
	
 }

?>
<div <?php echo get_block_wrapper_attributes(); ?>>
	<div class="wp-block-create-block-resource-link-icon">
		<a target="<?php echo $link_target ?>" href="<?php echo $resource_link ?>">
			<svg xmlns="http://www.w3.org/2000/svg" viewBox="0 0 640 640">
				<!--!Font Awesome Free v7.0.1 by @fontawesome - https://fontawesome.com License - https://fontawesome.com/license/free Copyright 2025 Fonticons, Inc.-->
				<path d="M480 576L192 576C139 576 96 533 96 480L96 160C96 107 139 64 192 64L496 64C522.5 64 544 85.5 544 112L544 400C544 420.9 530.6 438.7 512 445.3L512 512C529.7 512 544 526.3 544 544C544 561.7 529.7 576 512 576L480 576zM192 448C174.3 448 160 462.3 160 480C160 497.7 174.3 512 192 512L448 512L448 448L192 448zM224 216C224 229.3 234.7 240 248 240L424 240C437.3 240 448 229.3 448 216C448 202.7 437.3 192 424 192L248 192C234.7 192 224 202.7 224 216zM248 288C234.7 288 224 298.7 224 312C224 325.3 234.7 336 248 336L424 336C437.3 336 448 325.3 448 312C448 298.7 437.3 288 424 288L248 288z"/>
			</svg>
		</a>
	</div>
	<div>
		<h3><?php echo $post->post_title; ?></h3>
		<a class="resource-read-more" target="<?php echo $link_target ?>"  href="<?php echo $resource_link ?>">Click to view</a>
	</div>
</div>
