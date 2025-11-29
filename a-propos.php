<?php

// Initialise Twig
include('./include/twig.php');
$twig = init_twig();

include('./include/trad-fr.php');

echo $twig->render('a-propos.twig', [
	'titre' => 'Boutique Slyf à propos',
	'lang' => 'fr',
	'traduction_fr' => $translations_fr,
]);