<?php

include('./include/twig.php');
$twig = init_twig();

include('./include/data2-fr.php');
include('./include/trad-fr.php');

echo $twig->render('vetements.twig', [
	'titre' => 'Boutique Slyf collection de vêtements',
	'lang' => 'fr',
	'categorie' => 'Vêtements',
	'chaussures' => $chaussures,
	'manteaux' => $manteaux,
	'casquettes' => $casquettes,
	'traduction_fr' => $translations_fr,
]);