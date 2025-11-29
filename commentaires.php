<?php

include('./include/twig.php');
$twig = init_twig();

include('./include/data3-fr.php');
include('./include/trad-fr.php');

echo $twig->render('commentaires.twig', [
	'titre' => 'Boutique Slyf section commentaires',
	'lang' => 'fr',
	'categorie' => 'Section commentaires',
	'commentaires' => $commentaires,
	'traduction_fr' => $translations_fr,
	'aside' => $aside_content
]);