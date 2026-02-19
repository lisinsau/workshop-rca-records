<?php
/**
 * View: List View - Single Event Title
 *
 * Override this template in your own theme by creating a file at:
 * [your-theme]/tribe/events/v2/list/event/title.php
 *
 * See more documentation about our views templating system.
 *
 * @link http://evnt.is/1aiy
 *
 * @version 6.15.12
 *
 * @since 5.0.0
 * @since 6.15.12  Updated `h3` element to `h4`
 *
 * @var WP_Post $event The event post object with properties added by the `tribe_get_event` function.
 *
 * @see tribe_get_event() For the format of the event object.
 */
?>
<!-- Suprression des classes par défaut + ajout classe events-title -->
<h2 class="events-title">
	<a
		href="<?php echo esc_url( $event->permalink ); ?>"
		title="<?php echo esc_attr( $event->title ); ?>"
		rel="bookmark"
	>
		<?php
		// phpcs:ignore
		echo $event->title;
		?>
	</a>
</h2>
