<?php

    // Traduction française du site
    $translations_fr = [
        // Page d'acceuil traduction
        'index' => [
            // Header
            'header' => [
                'h1_title' => 'Boutique pop-up lumineuses',
                'main_nav' => [
                    [
                        'href' => 'index.php', 
                        'title' => 'Accueil'
                    ],
                    [
                        'href' => 'a-propos.php',
                        'title' => 'A propos'
                    ],
                    [
                        'href' => 'contact.php', 
                        'title' => 'Me contacter'
                    ],
                ],
                'categories' => [
                    [
                        'href' => 'collections.php', 
                        'title' => 'Nos collections'
                    ],
                    [
                        'href' => 'vetements.php', 
                        'title' => 'Collection de vêtements'
                    ],
                    [
                        'href' => 'commentaires.php', 
                        'title' => 'Section commentaires'
                    ],
                ],
            ],
            // Main
            'main' => [
                'a_propos_section' => [
                    'title' => 'Slyf vous souhaite une bonne année 2025 !',
                    'text' => 'Nous sommes ravis de vous annoncer la sortie de nos nouvelles collections de vêtements. Une année de plus à vos côtés, et nousespérons qu’elle sera encore plus belle !',
                ],
                'collections_saisonnieres' => [
                    'title' => 'Découvrez toutes nos collections saisonnières !',
                ],
                'carousel_section' => [
                    'title' => 'Collection : Journée ensoleillée',
                    'text' => 'Découvrez une collection rayonnante, idéale pour capturer l\'esprit des journées d\'été. Des pièces légères et confortables,parfaites pour profiter du soleil avec style et élégance.',
                    'btn_text'  => 'Voir la collection',
                ],
                'vedette_section' => [
                    'title' => 'Découvrez nos articles du moment !',
                    'btn' => 'Voir l\'article',
                    'price' => 'Prix',
                    'stock' => 'Stock'
                ],
                'info_section' => [
                    'paiement' => 'Paiement 100% Sécurisé',
                    'livraison' => [
                        'title' => 'Livraison rapide',
                        'details' => 'Emballage soigné et délais respectés',
                    ],
                    'aide' => [
                        'title' => 'Besoin d’aide ?',
                        'numero' => 'Appelez-nous au 05 12 34 86 84',
                    ]
                ],
            ],
            // Footer traduction des colonnes pour boucle
            'footer' => [
                'sections' => [
                    'collections' => [
                        'title' => 'Collections',
                        'list' => [
                            ['href' => 'collections.php', 'name' => 'Nos collections'],
                            ['href' => 'vetements.php', 'name' => 'Collections de vêtements'],
                            ['href' => 'accessoires.php', 'name' => 'Section accessoires'],
                        ],
                    ],
                    'informations' => [
                        'title' => 'Informations',
                        'list' => [
                            ['href' => '#', 'name' => 'Entreprise éco-responsable'],
                            ['href' => '#', 'name' => 'Installation française'],
                            ['href' => '#', 'name' => 'Matériaux propres'],
                        ],
                    ],
                    'a_propos' => [
                        'title' => 'À propos',
                        'list' => [
                            ['href' => 'a-propos.php', 'name' => 'Qui sommes-nous'],
                            ['href' => 'contact.php', 'name' => 'Contactez-nous'],
                            ['href' => 'a-propos.php#cgu', 'name' => 'CGU'],
                        ],
                    ],
                ],
                'extra' => [
                    'social_links' => [
                        ['href' => 'https://www.facebook.com/', 'icon' => 'bi bi-facebook'],
                        ['href' => 'https://www.instagram.com/', 'icon' => 'bi bi-instagram'],
                        ['href' => 'https://x.com/home', 'icon' => 'bi bi-twitter-x'],
                        ['href' => 'https://www.linkedin.com/', 'icon' => 'bi bi-linkedin'],
                    ],
                    'image' => [
                        'src' => './images/logo_made-in-france.png',
                        'alt' => 'hiems-accipiter_logo',
                    ],
                ],
                'down_page' => [
                    'title' => 'Slyf_o. Tout droits réservés',
                    'legal_mention' => 'Mentions légales',
                ],
            ],
        ],


        // A propos traduction
        'apropos' => [
            'main' => [
                'presentation_section' => [
                    'title' => 'Qui sommes-nous ?',
                    'text' => 'Bienvenue chez Slyf, votre destination e-commerce dédiée à la mode et aux tendances de saison. Nous sélectionnons avec soin des pièces uniques pour vous offrir des collections qui allient style, confort et qualité. Que vous recherchiez des vêtements intemporels ou des articles à la pointe des dernières tendances, notre boutique saura répondre à vos attentes.Notre mission ? Proposer une expérience d’achat fluide et agréable, avec des produits conçus pour sublimer votre garde-robe tout en respectant votre budget. Chaque saison, nous renouvelons nos collections pour vous apporter fraîcheur et inspiration, tout en restant fidèles à nos valeurs : qualité, accessibilité et passion pour la mode.Chez Slyf, nous croyons que chaque détail compte. C’est pourquoi nous mettons un point d’honneur à vous offrir un service client réactif et à garantir une livraison rapide. Parce que la mode ne se limite pas aux vêtements, c’est aussi une histoire de confiance et d’expression de soi. Faites partie de notre communauté et découvrez une nouvelle manière de vivre la mode !',
                ],
                // List des CGU
                'cgu' => [
                    'title' => 'Conditions générales d\'utilisation (CGU)',
                    'list' => [
                        [
                            'title' => 'Dispositions générales',
                            'desc' => 'Ce document constitue un exercice pédagogique réalisé dans le cadre d’un cours, et les conditions ci-dessous n’ont aucune valeur légale ou commerciale.'
                        ],
                        [
                            'title' => 'Coordonnées',
                            'desc' => [
                                'Étudiant : Terence Ostermann',
                                'Adresse : Résidence à Strasbourg',
                                'Téléphone : 06 70 40 83 87',
                                'E-mail : terence.ostermann@etu.unistra.fr'
                            ]
                        ],
                        [
                            'title' => 'Validité de l’offre',
                            'desc' => 'Cette simulation est valable uniquement dans le cadre de l’exercice réalisé en classe et n’a pas vocation à être utilisée dans un cadre professionnel.'
                        ],
                        [
                            'title' => 'Mise à jour des informations',
                            'desc' => 'Toute modification apportée aux détails de cet exercice sera communiquée directement par l’étudiant ou l’enseignant encadrant.'
                        ],
                        [
                            'title' => 'Conditions suspensives',
                            'desc' => [
                                'Autorisation pédagogique : Les conditions de cet exercice sont soumises à l’approbation de l’enseignant.',
                                'Recours à des outils tiers : Si l’exercice nécessite des ressources externes (matériel ou logiciels), l’accord préalable de l’établissement est requis.'
                            ]
                        ],
                        [
                            'title' => 'Exécution des travaux',
                            'desc' => 'Les consignes fournies par l’enseignant devront être respectées. Si des contraintes ou obstacles pédagogiques imprévus apparaissent, l’étudiant proposera des ajustements validés par l’enseignant.'
                        ],
                        [
                            'title' => 'Données personnelles',
                            'desc' => 'Les informations recueillies dans le cadre de cet exercice (coordonnées, fichiers) sont strictement utilisées à des fins pédagogiques et ne seront partagées qu’avec l’établissement ou les camarades de classe si nécessaire.'
                        ],
                        [
                            'title' => 'Clause de propriété intellectuelle',
                            'desc' => 'Tous les documents produits dans le cadre de cet exercice sont la propriété exclusive de l’étudiant, sauf indication contraire.'
                        ],
                        [
                            'title' => 'Droits d’accès et de rectification',
                            'desc' => 'Conformément au Règlement Général sur la Protection des Données (RGPD), Terence Ostermann s’engage à ne collecter que les données strictement nécessaires pour cet exercice et à permettre l’accès, la modification ou la suppression de celles-ci sur simple demande.'
                        ],
                        [
                            'title' => 'Utilisation de photographies et supports',
                            'desc' => 'Dans le cadre de l’exercice, l’étudiant autorise l’enseignant et les camarades à consulter les travaux réalisés. Aucune publication en dehors du cadre pédagogique ne pourra être réalisée sans l’accord écrit de l’étudiant.'
                        ],
                    ],
                ],
            ],
        ],
        // Page contact
        'contact' => [
            'main' => [
                // Info de contact
                'info_contact' => [
                    'localisation' => [
                        'title' => 'INFORMATION COMPLEMENTAIRE',
                        'text' => [
                            'adresse' => 'Adresse : France, Strasbourg (67000)',
                            'telephone' => '06 70 40 83 87',
                        ],
                    ],
                    'title_reseaux' => 'SUIVEZ MOI SUR MES RESEAUX !'
                ],
                // Formulaire traduction
                'form' => [
                    'title' => 'Formulaire de contact',
                    'name' => 'Entrez votre nom',
                    'mail' => 'Entrez une adresse mail valide',
                    'message' => 'Entrez votre message',
                    'button' => 'ENVOYER',
                ],
            ],
        ],
        // Page collections saisonnières
        'collections' => [
            'main' => [
                'title' => 'Nos collections',
                'ancre_nav' => [
                    ['href' => 'collection01', 'saison' => 'Collection automne'],
                    ['href' => 'collection02', 'saison' => 'Collection hiver'],
                    ['href' => 'collection03', 'saison' => 'Collection printemps'],
                    ['href' => 'collection04', 'saison' => 'Collection été'],
                    ['href' => 'collection05', 'saison' => 'Collection Journée ensoleillée'],
                ],
                'card' => [
                    'first_title' => 'Articles phares',
                    'second_title' => 'Créateur',
                ],
            ],
        ],
        'vetements' => [
            'main' => [
                'title_shoes' => 'Nos chaussures',
                'title_jackets' => 'Nos manteaux',
                'title_hats' => 'Nos couvre chefs',
                'acheter' => 'Acheter maintenant',
                'stock' => 'Disponible',
                'only' => 'Seulement',
                'article' => 'articles en stock !'
            ],
        ],
        'commentaires' => [
            'main' => [
                'home_title' => 'Section commentaires',
                'title' => 'Lien lié au contenu',
                'ancre_nav' => [
                    ['href' => 'commentaire01', 'text' => 'Premier commentaire'],
                    ['href' => 'commentaire02', 'text' => 'Deuxième commentaire'],
                    ['href' => 'commentaire03', 'text' => 'Troisième commentaire'],
                    ['href' => 'commentaire04', 'text' => 'Quatrième commentaire'],
                    ['href' => 'commentaire05', 'text' => 'Cinquième commentaire'],
                ],
            ],
        ],
    ];