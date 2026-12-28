<?php

declare(strict_types=1);

/**
 * ETHIOPIA ÉLITE — Search Page
 *
 * Searches published destinations using the query
 * prepared by the public search route.
 */

$searchQuery = isset($searchQuery) && is_string($searchQuery)
    ? trim($searchQuery)
    : '';

$searchResults = isset($searchResults) && is_array($searchResults)
    ? $searchResults
    : [];

$totalResults = count($searchResults);

$safeSearchQuery = htmlspecialchars(
    $searchQuery,
    ENT_QUOTES,
    'UTF-8'
);

?>

<main class="search-page">

    <!-- SEARCH INTRODUCTION -->

    <section class="search-hero">

        <div class="search-hero__background"></div>

        <div class="search-container">

            <div class="search-hero__content">

                <span class="search-eyebrow">
                    THE ART OF DISCOVERY
                </span>

                <h1>
                    Find your
                    <span>extraordinary</span>
                    Ethiopia.
                </h1>

                <p class="search-hero__description">
                    Explore remarkable destinations, ancient heritage,
                    breathtaking landscapes and unforgettable places
                    across Ethiopia.
                </p>

                <form
                    class="search-form"
                    action="/search"
                    method="GET"
                    role="search"
                >

                    <label
                        class="search-form__label"
                        for="destination-search"
                    >
                        What are you looking for?
                    </label>

                    <div class="search-form__field">

                        <span
                            class="search-form__icon"
                            aria-hidden="true"
                        >
                            <svg
                                viewBox="0 0 24 24"
                                fill="none"
                                xmlns="http://www.w3.org/2000/svg"
                            >
                                <circle
                                    cx="10.8"
                                    cy="10.8"
                                    r="6.8"
                                    stroke="currentColor"
                                    stroke-width="1.7"
                                />
                                <path
                                    d="M16 16L21 21"
                                    stroke="currentColor"
                                    stroke-width="1.7"
                                    stroke-linecap="round"
                                />
                            </svg>
                        </span>

                        <input
                            type="search"
                            id="destination-search"
                            name="q"
                            value="<?= $safeSearchQuery ?>"
                            placeholder="Try Lalibela, mountains, culture..."
                            autocomplete="off"
                            aria-label="Search Ethiopian destinations"
                        >

                        <?php if ($searchQuery !== ''): ?>

                            <a
                                href="/search"
                                class="search-form__clear"
                                aria-label="Clear search"
                                title="Clear search"
                            >
                                &times;
                            </a>

                        <?php endif; ?>

                        <button
                            type="submit"
                            class="search-form__button"
                        >
                            Search
                            <span aria-hidden="true">&rarr;</span>
                        </button>

                    </div>

                </form>

                <div class="search-hero__suggestions">

                    <span>Explore:</span>

                    <a href="/search?q=Historical">
                        History
                    </a>

                    <a href="/search?q=Nature">
                        Nature
                    </a>

                    <a href="/search?q=Culture">
                        Culture
                    </a>

                    <a href="/search?q=Wildlife">
                        Wildlife
                    </a>

                </div>

            </div>

        </div>

    </section>


    <!-- SEARCH RESULTS -->

    <section
    class="search-results-section"
    id="search-results"
    >

        <div class="search-container">

            <div class="search-results-heading">

                <div>

                    <span class="search-section-eyebrow">
                        YOUR NEXT DISCOVERY
                    </span>

                    <?php if ($searchQuery !== ''): ?>

                        <h2>
                            Search results
                            <span class="search-results-heading__query">
                                for "<?= $safeSearchQuery ?>"
                            </span>
                        </h2>

                    <?php else: ?>

                        <h2>
                            Where will you
                            <span>discover next?</span>
                        </h2>

                    <?php endif; ?>

                </div>

                <?php if ($searchQuery !== ''): ?>

                    <div class="search-results-count">
                        <strong><?= $totalResults ?></strong>
                        <span>
                            <?= $totalResults === 1 ? 'destination found' : 'destinations found' ?>
                        </span>
                    </div>

                <?php endif; ?>

            </div>


            <?php if ($searchQuery === ''): ?>

                <div class="search-empty-start">

                    <div class="search-empty-start__icon">
                        <svg
                            viewBox="0 0 64 64"
                            fill="none"
                            xmlns="http://www.w3.org/2000/svg"
                        >
                            <circle
                                cx="27"
                                cy="27"
                                r="17"
                                stroke="currentColor"
                                stroke-width="1.5"
                            />
                            <path
                                d="M39 39L53 53"
                                stroke="currentColor"
                                stroke-width="1.5"
                                stroke-linecap="round"
                            />
                            <path
                                d="M27 18V36M18 27H36"
                                stroke="currentColor"
                                stroke-width="1.5"
                                stroke-linecap="round"
                            />
                        </svg>
                    </div>

                    <h3>Your next Ethiopian discovery awaits.</h3>

                    <p>
                        Enter a destination name, category or keyword
                        above to explore places worth discovering.
                    </p>

                    <a href="/discover" class="search-text-link">
                        Explore all destinations
                        <span aria-hidden="true">&rarr;</span>
                    </a>

                </div>


            <?php elseif ($totalResults > 0): ?>

                <div class="search-results-grid">

                    <?php foreach ($searchResults as $slug => $destination): ?>

                        <?php

                        $destinationName = htmlspecialchars(
                            (string) ($destination['name'] ?? 'Untitled destination'),
                            ENT_QUOTES,
                            'UTF-8'
                        );

                        $destinationCategory = htmlspecialchars(
                            (string) ($destination['category'] ?? 'Destination'),
                            ENT_QUOTES,
                            'UTF-8'
                        );

                        $destinationDescription = trim(
                            (string) ($destination['description'] ?? '')
                        );

                        $destinationDescription = preg_replace(
                            '/\s+/',
                            ' ',
                            $destinationDescription
                        ) ?? '';

                        $destinationDescription = mb_strlen(
                            $destinationDescription
                        ) > 145
                            ? mb_substr($destinationDescription, 0, 142) . '...'
                            : $destinationDescription;

                        $safeDestinationDescription = htmlspecialchars(
                            $destinationDescription,
                            ENT_QUOTES,
                            'UTF-8'
                        );
                        $destinationImage = trim(
                            (string) ($destination['image'] ?? '')
                        );

                        if ($destinationImage !== '') {

                            $normalizedImage = str_replace(
                                '\\',
                                '/',
                                $destinationImage
                            );

                            if (
                                str_starts_with($normalizedImage, 'http://') ||
                                str_starts_with($normalizedImage, 'https://') ||
                                str_starts_with($normalizedImage, '/')
                            ) {
                                $destinationImagePath = $normalizedImage;
                            } else {
                                $destinationImagePath =
                                    '/assets/images/' . implode(
                                        '/',
                                        array_map(
                                            'rawurlencode',
                                            explode('/', $normalizedImage)
                                        )
                                    );
                            }

                        } else {
                            $destinationImagePath = '';
                        }

                        $safeDestinationImage = htmlspecialchars(
                            $destinationImagePath,
                            ENT_QUOTES,
                            'UTF-8'
                        );

                        $safeSlug = rawurlencode((string) $slug);

                        ?>

                        <article class="search-card">

                            <a
                                href="/discover/<?= $safeSlug ?>"
                                class="search-card__image-link"
                                aria-label="Discover <?= $destinationName ?>"
                            >

                                <?php if ($destinationImage !== ''): ?>

                                    <img
                                        src="<?= $safeDestinationImage ?>"
                                        alt="<?= $destinationName ?>"
                                        loading="lazy"
                                    >

                                <?php else: ?>

                                    <div class="search-card__image-placeholder">
                                        <span>ETHIOPIA ÉLITE</span>
                                    </div>

                                <?php endif; ?>

                                <span class="search-card__category">
                                    <?= $destinationCategory ?>
                                </span>

                            </a>

                            <div class="search-card__content">

                                <h3>
                                    <a href="/discover/<?= $safeSlug ?>">
                                        <?= $destinationName ?>
                                    </a>
                                </h3>

                                <p>
                                    <?= $safeDestinationDescription !== ''
                                        ? $safeDestinationDescription
                                        : 'Discover the beauty and character of this extraordinary Ethiopian destination.' ?>
                                </p>

                                <a
                                    href="/discover/<?= $safeSlug ?>"
                                    class="search-card__link"
                                >
                                    Explore destination
                                    <span aria-hidden="true">&rarr;</span>
                                </a>

                            </div>

                        </article>

                    <?php endforeach; ?>

                </div>


            <?php else: ?>

                <div class="search-no-results">

                    <div class="search-no-results__icon">
                        <svg
                            viewBox="0 0 64 64"
                            fill="none"
                            xmlns="http://www.w3.org/2000/svg"
                        >
                            <circle
                                cx="27"
                                cy="27"
                                r="17"
                                stroke="currentColor"
                                stroke-width="1.5"
                            />
                            <path
                                d="M39 39L53 53"
                                stroke="currentColor"
                                stroke-width="1.5"
                                stroke-linecap="round"
                            />
                            <path
                                d="M21 21L33 33M33 21L21 33"
                                stroke="currentColor"
                                stroke-width="1.5"
                                stroke-linecap="round"
                            />
                        </svg>
                    </div>

                    <span class="search-section-eyebrow">
                        NO MATCHES FOUND
                    </span>

                    <h3>
                        We couldn't find that destination.
                    </h3>

                    <p>
                        We couldn't find any destinations matching
                        "<?= $safeSearchQuery ?>". Try a different
                        destination name, category or keyword.
                    </p>

                    <a
                        href="/search"
                        class="search-no-results__button"
                    >
                        Start a new search
                    </a>

                </div>

            <?php endif; ?>

        </div>

    </section>


    <!-- DISCOVER MORE -->

    <section class="search-discover-more">

        <div class="search-container">

            <div class="search-discover-more__content">

                <div>
                    <span>BEYOND THE SEARCH</span>

                    <h2>
                        There is more to
                        <em>Ethiopia.</em>
                    </h2>
                </div>

                <a href="/discover">
                    Discover Ethiopia
                    <span aria-hidden="true">&rarr;</span>
                </a>

            </div>

        </div>

    </section>

</main>
<script>
document.addEventListener('DOMContentLoaded', () => {
    const searchQuery = <?= json_encode(
        $searchQuery,
        JSON_HEX_TAG | JSON_HEX_AMP | JSON_HEX_APOS | JSON_HEX_QUOT
    ) ?>;

    if (!searchQuery) {
        return;
    }

    const resultsSection = document.getElementById('search-results');

    if (resultsSection) {
        window.requestAnimationFrame(() => {
            resultsSection.scrollIntoView({
                behavior: 'smooth',
                block: 'start'
            });
        });
    }
});
</script>