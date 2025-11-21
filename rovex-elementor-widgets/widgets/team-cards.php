<?php
if ( ! defined( 'ABSPATH' ) ) {
	exit; // Exit if accessed directly.
}

/**
 * Elementor Team Cards Widget.
 *
 * @since 1.0.0
 */
class Team_Cards_Widget extends \Elementor\Widget_Base {

	public function get_name() {
		return 'team-cards';
	}

	public function get_title() {
		return __( 'Team Cards', 'rovex-elementor-widgets' );
	}

	public function get_icon() {
		return 'eicon-person';
	}

	public function get_categories() {
		return [ 'rovex' ];
	}

	protected function _register_controls() {

		$this->start_controls_section(
			'content_section',
			[
				'label' => __( 'Team Members', 'rovex-elementor-widgets' ),
				'tab' => \Elementor\Controls_Manager::TAB_CONTENT,
			]
		);

		$repeater = new \Elementor\Repeater();

		$repeater->add_control(
			'member_image',
			[
				'label' => __( 'Image', 'rovex-elementor-widgets' ),
				'type' => \Elementor\Controls_Manager::MEDIA,
				'default' => [
					'url' => \Elementor\Utils::get_placeholder_image_src(),
				],
			]
		);

		$repeater->add_control(
			'member_name',
			[
				'label' => __( 'Name', 'rovex-elementor-widgets' ),
				'type' => \Elementor\Controls_Manager::TEXT,
				'default' => __( 'John Doe', 'rovex-elementor-widgets' ),
				'label_block' => true,
			]
		);

		$repeater->add_control(
			'member_title',
			[
				'label' => __( 'Title', 'rovex-elementor-widgets' ),
				'type' => \Elementor\Controls_Manager::TEXT,
				'default' => __( 'CEO & Founder', 'rovex-elementor-widgets' ),
				'label_block' => true,
			]
		);

		$social_repeater = new \Elementor\Repeater();

		$social_repeater->add_control(
			'social_icon',
			[
				'label' => __( 'Icon', 'rovex-elementor-widgets' ),
				'type' => \Elementor\Controls_Manager::ICONS,
				'default' => [
					'value' => 'fab fa-facebook-f',
					'library' => 'brands',
				],
			]
		);

		$social_repeater->add_control(
			'social_link',
			[
				'label' => __( 'Link', 'rovex-elementor-widgets' ),
				'type' => \Elementor\Controls_Manager::URL,
				'placeholder' => __( 'https://your-link.com', 'rovex-elementor-widgets' ),
			]
		);

		$repeater->add_control(
			'social_links',
			[
				'label' => __( 'Social Links', 'rovex-elementor-widgets' ),
				'type' => \Elementor\Controls_Manager::REPEATER,
				'fields' => $social_repeater->get_controls(),
				'title_field' => '<i class="{{ social_icon.value }}"></i>',
			]
		);

		$this->add_control(
			'team_members',
			[
				'label' => __( 'Team Members', 'rovex-elementor-widgets' ),
				'type' => \Elementor\Controls_Manager::REPEATER,
				'fields' => $repeater->get_controls(),
				'default' => [
					[
						'member_name' => __( 'John Doe', 'rovex-elementor-widgets' ),
						'member_title' => __( 'CEO & Founder', 'rovex-elementor-widgets' ),
					],
					[
						'member_name' => __( 'Jane Doe', 'rovex-elementor-widgets' ),
						'member_title' => __( 'Creative Director', 'rovex-elementor-widgets' ),
					],
				],
				'title_field' => '{{{ member_name }}}',
			]
		);

		$this->end_controls_section();

	}

	protected function render() {
		$settings = $this->get_settings_for_display();
		?>
		<div class="team-cards-wrapper">
			<?php foreach ( $settings['team_members'] as $member ) : ?>
				<div class="team-card">
					<div class="team-card-image">
						<?php echo wp_get_attachment_image( $member['member_image']['id'], 'thumbnail' ); ?>
					</div>
					<div class="team-card-content">
						<h3 class="team-card-name"><?php echo esc_html( $member['member_name'] ); ?></h3>
						<p class="team-card-title"><?php echo esc_html( $member['member_title'] ); ?></p>
						<div class="team-card-social">
							<?php foreach ( $member['social_links'] as $link ) : ?>
								<a href="<?php echo esc_url( $link['social_link']['url'] ); ?>" <?php if ( $link['social_link']['is_external'] ) : ?>target="_blank"<?php endif; ?> <?php if ( $link['social_link']['nofollow'] ) : ?>rel="nofollow"<?php endif; ?>>
									<?php \Elementor\Icons_Manager::render_icon( $link['social_icon'], [ 'aria-hidden' => 'true' ] ); ?>
								</a>
							<?php endforeach; ?>
						</div>
					</div>
				</div>
			<?php endforeach; ?>
		</div>
		<?php
	}
}
