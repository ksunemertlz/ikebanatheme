<?php

if(!function_exists('ikebana_setup')) {
    function ikebana_setup() {
        // Добавление поддержки логотипа
        add_theme_support('custom-logo', [
	'height'      => 100,
	'width'       => 100,
	'flex-width'  => false,
	'flex-height' => false,
	'header-text' => '',
	'unlink-homepage-logo' => false, // WP 5.5
    ]);
    // Добавление поддержки тега title
        add_theme_support('title-tag');
        // Добавление поддержки миниатюр записей
        add_theme_support('post-thumbnails');
    }
    add_action('after_setup_theme', 'ikebana_setup');
}

// Подключение скриптов и стилей
add_action( 'wp_enqueue_scripts', 'ikebana_scripts' );

function ikebana_scripts() {
	wp_enqueue_style( 'main', get_stylesheet_uri() );
	wp_enqueue_script( 'script', get_template_directory_uri() . '/js/script.js', array(), '1.0.0', true );
}

add_action('after_setup_theme', function () {
    register_nav_menu('main_menu', 'Главное меню');
});

// Регистрация сразу нескольких областей меню
function ikebana_menus() {
    $locations = array(
        'header' => __('Header Menu', 'ikebana'),
        'ter' => __('ter Menu', 'ikebana')
    );
    register_nav_menus($locations);
}
add_action('init', 'ikebana_menus');
// Регистрация виджетов
function ikebana_widgets_init() {
    register_sidebar( array(
        'name'          => esc_html__('Сайдбар', 'ikebana'),
        'id'            => 'sidebar-blog',
        'before_widget' => '<section class="widget %2$s" id="%1$s">',
        'after_widget'  => '</section>',
        'before_title'  => '<h2 class="widget-title">',
        'after_title'   => '</h2>',
    ) );
    register_sidebar( array(
        'name'          => esc_html__('Сайдбар в подвале', 'ikebana'),
        'id'            => 'sidebar-footer',
        'before_widget' => '<section class="widget %2$s" id="%1$s">',
        'after_widget'  => '</section>',
        'before_title'  => '<h2 class="widget-title">',
        'after_title'   => '</h2>',
    ) );
}
add_action( 'widgets_init', 'ikebana_widgets_init' );
?>

<?php
/**
 * Добавление нового виджета Download_Widget
 */
class Download_Widget extends WP_Widget {

	function __construct() {
		parent::__construct(
			'download_widget',
			'Полезные файлы',
			array(
				'description' => 'Прикреплять файлы',
				'classname'   => 'download_widget',
			)
		);

		if ( is_active_widget( false, false, $this->id_base ) || is_customize_preview() ) {
			add_action( 'wp_enqueue_scripts', array( $this, 'add_download_widget_scripts' ) );
			add_action( 'wp_head', array( $this, 'add_download_widget_style' ) );
		}
	}

	public function widget( $args, $instance ) {

	$title = ! empty( $instance['title'] )
		? apply_filters( 'widget_title', $instance['title'] )
		: '';

	$file = ! empty( $instance['file'] )
		? $instance['file']
		: '';

	echo $args['before_widget'];

	if ( $title ) {
		echo $args['before_title'] . esc_html( $title ) . $args['after_title'];
	}

	if ( $file ) {
		echo '<p><a href="' . esc_url( $file ) . '" download>Резюме</a></p>';
	}

	echo $args['after_widget'];
}


	public function form( $instance ) {
    $title = ! empty( $instance['title'] ) ? $instance['title'] : 'Заголовок по умолчанию';
    $file  = ! empty( $instance['file'] ) ? $instance['file'] : '';
    ?>
    <p>
        <label for="<?php echo esc_attr( $this->get_field_id( 'title' ) ); ?>">
            <?php esc_html_e( 'Title:' ); ?>
        </label>
        <input
            class="widefat"
            id="<?php echo esc_attr( $this->get_field_id( 'title' ) ); ?>"
            name="<?php echo esc_attr( $this->get_field_name( 'title' ) ); ?>"
            type="text"
            value="<?php echo esc_attr( $title ); ?>"
        >
    </p>

    <p>
        <label for="<?php echo esc_attr( $this->get_field_id( 'file' ) ); ?>">
            <?php esc_html_e( 'File URL:' ); ?>
        </label>
        <input
            class="widefat"
            id="<?php echo esc_attr( $this->get_field_id( 'file' ) ); ?>"
            name="<?php echo esc_attr( $this->get_field_name( 'file' ) ); ?>"
            type="text"
            value="<?php echo esc_attr( $file ); ?>"
        >
    </p>
    <?php
}

	public function update( $new_instance, $old_instance ) {
	return array(
		'title' => ! empty( $new_instance['title'] )
			? strip_tags( $new_instance['title'] )
			: '',

		'file'  => ! empty( $new_instance['file'] )
			? esc_url_raw( $new_instance['file'] )
			: '',
	);
}


	public function add_download_widget_scripts() {
		wp_enqueue_script(
			'download_widget_script',
			get_stylesheet_directory_uri() . '/download_widget_script.js',
			array(),
			null,
			true
		);
	}

	public function add_download_widget_style() {
		?>
		<style>
			.download_widget a {
				display: inline;
			}
		</style>
		<?php
	}
}

// регистрация виджета
add_action( 'widgets_init', function () {
	register_widget( 'Download_Widget' );
});
