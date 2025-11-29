<?php

include('./include/twig.php');
$twig = init_twig();

include('./include/data3-en.php');
include('./include/trad-en.php');

echo $twig->render('commentaires.twig', [
	'titre' => 'Slyf shop Comments section ',
	'lang' => 'en',
	'categorie' => 'Section commentaires',
	'commentaires' => $commentaires,
	'traduction_en' => $translations_en,
]);