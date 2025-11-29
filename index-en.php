<?php

// Initialise Twig
include('./include/twig.php');
$twig = init_twig();

// Lancement du moteur Twig :

include('./include/data1-en.php');
include('./include/data2-en.php');
include('./include/trad-en.php');


echo $twig->render('base.twig', [
	'titre' => 'Slyf shop',
	'lang' => 'en',
	'collections' => $collections,
	'articles' => $articles,
	'boutton_info' => 'Learn more',
	'traduction_en' => $translations_en,
]);