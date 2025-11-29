<?php

include('./include/twig.php');
$twig = init_twig();

include('./include/data2-en.php');
include('./include/trad-en.php');

echo $twig->render('vetements.twig', [
	'titre' => 'Slyf shop clothing collection ',
	'lang' => 'en',
	'categorie' => 'Clothing',
	'chaussures' => $chaussures,
	'manteaux' => $manteaux,
	'casquettes' => $casquettes,
	'traduction_en' => $translations_en,
]);