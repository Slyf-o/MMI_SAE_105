<?php

// Initialise Twig
include('./include/twig.php');
$twig = init_twig();

include('./include/trad-en.php');

// Affiche la page contact
echo $twig->render('contact.twig', [
	'titre' => 'Slyf shop contact',
	'lang' => 'en',
	'traduction_en' => $translations_en,
]);
