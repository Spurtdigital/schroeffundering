<?php

// De wrapper-span (.wpcf7-form-control-wrap) blijft staan: CF7 zet daar de foutmelding per veld in
add_filter('wpcf7_form_elements', function($content) {
	return str_replace('<br />', '', $content);
});

add_filter('wpcf7_autop_or_not', '__return_false');
