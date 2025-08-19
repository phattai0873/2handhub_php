<?php
function renderPagination($totalItems, $currentPage, $limit, $baseUrl) {
    $totalPages = ceil($totalItems / $limit);
    if ($totalPages <= 1) return;

    echo '<nav aria-label="Page navigation" class="mt-4">';
    echo '<ul class="pagination justify-content-center">';

    $prevPage = max(1, $currentPage - 1);
    $prevDisabled = ($currentPage <= 1) ? 'disabled' : '';
    echo "<li class='page-item $prevDisabled'><a class='page-link' href='{$baseUrl}page={$prevPage}'>Previous</a></li>";

    for ($i = 1; $i <= $totalPages; $i++) {
        $active = ($i == $currentPage) ? 'active' : '';
        echo "<li class='page-item $active'><a class='page-link' href='{$baseUrl}page={$i}'>$i</a></li>";
    }

    $nextPage = min($totalPages, $currentPage + 1);
    $nextDisabled = ($currentPage >= $totalPages) ? 'disabled' : '';
    echo "<li class='page-item $nextDisabled'><a class='page-link' href='{$baseUrl}page={$nextPage}'>Next</a></li>";

    echo '</ul>';
    echo '</nav>';
}
?>
