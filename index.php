<?php

// Initialise Twig
include('./include/twig.php');
$twig = init_twig();

// Lancement du moteur Twig :

include('./include/data1-fr.php');
include('./include/data2-fr.php');
include('./include/trad-fr.php');


echo $twig->render('base.twig', [
	'titre' => 'Boutique Slyf',
	'lang' => 'fr',
	'collections' => $collections,
	'articles' => $articles,
	'traduction_fr' => $translations_fr,
	'boutton_info' => 'En savoir plus',
]);