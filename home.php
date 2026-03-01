<?php get_header(); ?>

<main class="page page-blog">
    <div class="container">

        <h1>Блог</h1>

        <?php if ( have_posts() ) : ?>
            <?php while ( have_posts() ) : the_post(); ?>
                <article>

                    <?php if ( has_post_thumbnail() ) : ?>
                        <?php the_post_thumbnail('thumb'); ?>
                    <?php endif; ?>

                    <span><?php the_time('d.m.Y'); ?></span>
                    <span><?php the_author(); ?></span>

                    <h2>
                        <a href="<?php the_permalink(); ?>">
                            <?php the_title(); ?>
                        </a>
                    </h2>

                    <?php the_excerpt(); ?>

                    <a href="<?php the_permalink(); ?>">Читать далее...</a>

                </article>
            <?php endwhile; ?>
        <?php else : ?>
            Записей нет.
        <?php endif; ?>
        <?php the_posts_pagination(); ?>
    </div>
</main>
<?php get_sidebar(); ?>
<?php get_footer(); ?>
