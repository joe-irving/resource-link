<?php
// This file is generated. Do not modify it manually.
return array(
	'resource-link' => array(
		'$schema' => 'https://schemas.wp.org/trunk/block.json',
		'apiVersion' => 3,
		'name' => 'create-block/resource-link',
		'version' => '0.1.0',
		'title' => 'Resource Link',
		'category' => 'widgets',
		'description' => 'Link to resoure post, URL or uploaded file.',
		'usesContext' => array(
			'postType',
			'postId'
		),
		'example' => array(
			
		),
		'supports' => array(
			'html' => false
		),
		'textdomain' => 'resource-link',
		'editorScript' => 'file:./index.js',
		'style' => 'file:./style-index.css',
		'render' => 'file:./render.php'
	)
);
