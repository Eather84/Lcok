<?php
// Ajouter ces traductions aux existantes
return array_merge(
    include(dirname(__FILE__) . '/fr.php') ?? [],
    [
        'members' => 'Membres',
        'users' => 'Utilisateurs',
        'posts' => 'Publications',
        'search_min_length' => 'Veuillez entrer au moins 2 caractères',
        'no_results_found' => 'Aucun résultat trouvé',
        'found_results' => '%d résultats trouvés',
        'showing_members' => 'Affichage de %d membres',
        'newest' => 'Plus récents',
        'popular' => 'Populaires',
        'active' => 'Actifs',
        'following' => 'Suivi',
        'previous' => 'Précédent',
        'next' => 'Suivant',
    ]
);
?>
