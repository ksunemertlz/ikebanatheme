<?php get_header(); ?>

<main class="page page-single">
    <div class="container content-wrapper">

        <!-- Основной контент -->
        <section class="content">

            <?php if ( have_posts() ) : ?>
                <?php while ( have_posts() ) : the_post(); ?>

                    <article class="single-post">

                        <h1><?php the_title(); ?></h1>

                        <div class="post-meta">
                            <span><?php the_time('d.m.Y'); ?></span>
                            <span><?php the_author(); ?></span>
                        </div>

                        <?php if ( has_post_thumbnail() ) : ?>
                            <div class="post-thumbnail">
                                <?php the_post_thumbnail( 'large' ); ?>
                            </div>
                        <?php endif; ?>

                        <div class="post-content">
                            <?php the_content(); ?>
                            <?php comments_template(); ?>
                        </div>

                    </article>

                <?php endwhile; ?>
            <?php else : ?>
                <p>Запись не найдена</p>
            <?php endif; ?>

        </section>

        <!-- Сайдбар -->
        <aside class="sidebar">
            <?php if ( is_active_sidebar( 'sidebar-blog' ) ) : ?>
                <?php dynamic_sidebar( 'sidebar-blog' ); ?>
            <?php endif; ?>
        </aside>

    </div>
</main>

<?php get_footer(); ?>
