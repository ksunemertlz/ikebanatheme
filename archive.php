<?php get_header(); ?>

<div class="hero">
    
</div>
<div class="promo">
    <h2>Безопасность и сервис — наш приоритет</h2>
    <a href="<?php echo home_url('/services'); ?>" class="btn">
        Получить бесплатное предложение
    </a>
</div>

<div class="about">
    <div class="about-text">
        <h2>Удовлетворение гарантировано</h2>
        <p>
            Мы относимся к каждому проекту с полной ответственностью
            и работаем до полного удовлетворения клиента.
        </p>
    </div>

    <ul class="about-list">
        <li>Все специалисты сертифицированы</li>
        <li>Гарантия на все работы</li>
        <li>Более 40 лет опыта</li>
        <li>Коммерческие и учебные проекты</li>
    </ul>
</div>

<div class="services">
    <h2>Наши услуги</h2>

    <?php
    $services = [
        'Верстка сайтов',
        'WordPress-темы',
        'PHP-разработка',
        'Поддержка проектов'
    ];

    foreach ( $services as $service ) : ?>
        <div class="service-item">
            <?php echo esc_html( $service ); ?>
        </div>
    <?php endforeach; ?>
</div>

<?php get_footer(); ?>
