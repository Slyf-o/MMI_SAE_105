<?php

// Initialise Twig
include('./include/twig.php');
$twig = init_twig();

include('./include/trad-en.php');

echo $twig->render('a-propos.twig', [
	'titre' => 'Slyf shop',
	'lang' => 'en',
	'traduction_en' => $translations_en,
]);