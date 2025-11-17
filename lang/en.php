<?php
// Add these translations to existing ones
return array_merge(
    include(dirname(__FILE__) . '/en.php') ?? [],
    [
        'members' => 'Members',
        'users' => 'Users',
        'posts' => 'Posts',
        'search_min_length' => 'Please enter at least 2 characters',
        'no_results_found' => 'No results found',
        'found_results' => '%d results found',
        'showing_members' => 'Showing %d members',
        'newest' => 'Newest',
        'popular' => 'Popular',
        'active' => 'Active',
        'following' => 'Following',
        'previous' => 'Previous',
        'next' => 'Next',
    ]
);
?>
