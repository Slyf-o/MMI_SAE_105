<?php

include('./include/twig.php');
$twig = init_twig();

include('./include/data1-en.php');
include('./include/trad-en.php');

echo $twig->render('collections.twig', [
	'titre' => 'Slyf shop collection',
	'lang' => 'en',
	'categorie' => 'Collection',
	'collections' => $collections,
	'traduction_en' => $translations_en,
]);