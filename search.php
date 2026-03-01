<?php get_header(); ?>

<main class="page page-search">
    <div class="container">

        <h1>
            Результаты поиска:
            <span>
                <?php echo esc_html( get_search_query() ); ?>
            </span>
        </h1>

        <?php if ( have_posts() ) : ?>
            <?php while ( have_posts() ) : the_post(); ?>
                <article class="search-item">

                    <h2>
                        <a href="<?php the_permalink(); ?>">
                            <?php the_title(); ?>
                        </a>
                    </h2>

                    <span class="search-meta">
                        <?php the_time('d.m.Y'); ?>
                    </span>

                    <?php the_excerpt(); ?>

                </article>
            <?php endwhile; ?>

            <?php the_posts_pagination([
                'prev_text' => '← Назад',
                'next_text' => 'Вперёд →',
            ]); ?>

        <?php else : ?>
            <p>Ничего не найдено.</p>
        <?php endif; ?>

    </div>
</main>

<?php get_footer(); ?>


