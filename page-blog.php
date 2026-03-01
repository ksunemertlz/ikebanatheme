<?php
/*
Template Name: Шаблон страницы Блог
Template Post Type: page
*/
get_header();
?>


<main class="page page-blog">
    <div class="container">

        <h1 class="page-title"><?php the_title(); ?></h1>
        <?php if ( have_posts() ) : while ( have_posts() ) : the_post(); ?>
        <!-- Вывод постов, функции цикла: the_title() и т.д. -->
        <?php endwhile; else: ?>
            Записей нет.
        <?php endif; ?>
    </div>
</main>
<?php get_footer(); ?>