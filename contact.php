<?php

// Initialise Twig
include('./include/twig.php');
$twig = init_twig();

include('./include/trad-fr.php');

// Affiche la page contact
echo $twig->render('contact.twig', [
	'titre' => 'Boutique Slyf contact',
	'lang' => 'fr',
	'traduction_fr' => $translations_fr,
]);
