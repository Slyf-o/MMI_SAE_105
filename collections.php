<?php

include('./include/twig.php');
$twig = init_twig();

include('./include/data1-fr.php');
include('./include/trad-fr.php');

echo $twig->render('collections.twig', [
	'titre' => 'Boutique Slyf collection',
	'lang' => 'fr',
	'categorie' => 'Collection',
	'collections' => $collections,
	'traduction_fr' => $translations_fr,
]);