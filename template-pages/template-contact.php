<?php
/**
 * Template Name: Contact
 */

defined( 'ABSPATH' ) || exit;

get_header();

$themegallery_status = isset( $_GET['themegallery_contact'] )
	? sanitize_key( wp_unslash( $_GET['themegallery_contact'] ) )
	: '';

$themegallery_topics = themegallery_mod_list( 'contact_topics' );

$themegallery_entries = themegallery_get_entry_titles( 100 );

while ( have_posts() ) :
	the_post();
	?>

	<section class="border-b border-subtle bg-panel">
		<div class="mx-auto max-w-7xl px-4 py-10">
			<?php themegallery_breadcrumbs(); ?>

			<h1 class="mt-5 text-3xl font-black tracking-tighter text-bright sm:text-5xl">
				<?php the_title(); ?>
			</h1>

			<?php $themegallery_intro = themegallery_excerpt(); ?>
			<?php if ( '' !== trim( $themegallery_intro ) ) : ?>
				<p class="mt-4 max-w-3xl text-sm leading-relaxed text-muted">
					<?php echo esc_html( $themegallery_intro ); ?>
				</p>
			<?php endif; ?>
		</div>
	</section>

	<main id="primary" class="mx-auto max-w-7xl px-4 py-10">
		<div class="grid grid-cols-1 gap-8 lg:grid-cols-12">
			<section id="form" class="lg:col-span-8">
				<div class="rounded-sharp border border-subtle bg-panel p-5 sm:p-6">
					<?php themegallery_section_heading( themegallery_mod( 'contact_form_title' ) ); ?>

					<p class="mt-3 text-[10px] font-bold uppercase tracking-widest text-muted">
						<?php echo esc_html( themegallery_mod( 'contact_form_note' ) ); ?>
					</p>

					<div
						class="mt-5 rounded-sharp border border-pop/40 bg-surface p-4 text-sm leading-relaxed text-accent"
						role="status"
						data-contact-success
						<?php echo 'sent' === $themegallery_status ? '' : 'hidden'; ?>
					>
						<?php echo esc_html( themegallery_mod( 'contact_success' ) ); ?>
					</div>

					<div
						class="mt-5 rounded-sharp border border-warm/40 bg-surface p-4 text-sm leading-relaxed text-warm"
						role="alert"
						data-contact-error
						<?php echo ( 'error' === $themegallery_status || 'nonce' === $themegallery_status ) ? '' : 'hidden'; ?>
					>
						<?php
						if ( 'nonce' === $themegallery_status ) {
							esc_html_e( 'Your session expired. Reload the page and try again.', 'themegallery' );
						} else {
							esc_html_e( 'Some required details are missing. Check the highlighted fields and send again.', 'themegallery' );
						}
						?>
					</div>

					<form
						class="mt-6 space-y-5"
						action="<?php echo esc_url( admin_url( 'admin-post.php' ) ); ?>"
						method="post"
						data-contact-form
					>
						<?php wp_nonce_field( THEMEGALLERY_CONTACT_NONCE_ACTION, 'themegallery_contact_nonce' ); ?>
						<input type="hidden" name="action" value="themegallery_contact" />
						<input type="hidden" name="themegallery_redirect" value="<?php echo esc_url( get_permalink() ); ?>" />

						<div class="grid gap-5 sm:grid-cols-2">
							<div>
								<label class="mb-2 block text-[10px] font-bold uppercase tracking-widest text-accent" for="themegallery-name">
									<?php esc_html_e( 'Your name *', 'themegallery' ); ?>
								</label>
								<input
									id="themegallery-name"
									name="name"
									type="text"
									class="focus:outline-none focus:ring-2 focus:ring-pop w-full rounded-sharp border border-subtle bg-surface px-3 py-2 text-sm text-bright placeholder:text-muted"
									autocomplete="name"
									aria-required="true"
									aria-describedby="themegallery-name-error"
									required
								/>
								<p class="mt-2 text-[10px] font-bold uppercase tracking-widest text-warm" id="themegallery-name-error" data-field-error="name" hidden></p>
							</div>

							<div>
								<label class="mb-2 block text-[10px] font-bold uppercase tracking-widest text-accent" for="themegallery-email">
									<?php esc_html_e( 'Email *', 'themegallery' ); ?>
								</label>
								<input
									id="themegallery-email"
									name="email"
									type="email"
									class="focus:outline-none focus:ring-2 focus:ring-pop w-full rounded-sharp border border-subtle bg-surface px-3 py-2 text-sm text-bright placeholder:text-muted"
									autocomplete="email"
									aria-required="true"
									aria-describedby="themegallery-email-hint themegallery-email-error"
									required
								/>
								<p class="mt-2 text-[10px] font-bold uppercase tracking-widest text-muted" id="themegallery-email-hint">
									<?php esc_html_e( 'We reply here, and nowhere else.', 'themegallery' ); ?>
								</p>
								<p class="mt-2 text-[10px] font-bold uppercase tracking-widest text-warm" id="themegallery-email-error" data-field-error="email" hidden></p>
							</div>
						</div>

						<div class="grid gap-5 sm:grid-cols-2">
							<div>
								<label class="mb-2 block text-[10px] font-bold uppercase tracking-widest text-accent" for="themegallery-topic">
									<?php esc_html_e( 'What is this about? *', 'themegallery' ); ?>
								</label>
								<select
									id="themegallery-topic"
									name="topic"
									class="focus:outline-none focus:ring-2 focus:ring-pop w-full rounded-sharp border border-subtle bg-surface px-3 py-2 text-sm text-bright"
									aria-required="true"
									aria-describedby="themegallery-topic-error"
									required
								>
									<option value=""><?php esc_html_e( 'Choose a topic', 'themegallery' ); ?></option>
									<?php foreach ( $themegallery_topics as $themegallery_topic ) : ?>
										<option value="<?php echo esc_attr( $themegallery_topic ); ?>">
											<?php echo esc_html( $themegallery_topic ); ?>
										</option>
									<?php endforeach; ?>
								</select>
								<p class="mt-2 text-[10px] font-bold uppercase tracking-widest text-warm" id="themegallery-topic-error" data-field-error="topic" hidden></p>
							</div>

							<div>
								<label class="mb-2 block text-[10px] font-bold uppercase tracking-widest text-accent" for="themegallery-theme">
									<?php esc_html_e( 'Which theme?', 'themegallery' ); ?>
								</label>
								<select
									id="themegallery-theme"
									name="theme"
									class="focus:outline-none focus:ring-2 focus:ring-pop w-full rounded-sharp border border-subtle bg-surface px-3 py-2 text-sm text-bright"
								>
									<option value=""><?php esc_html_e( 'Not about a specific theme', 'themegallery' ); ?></option>
									<?php foreach ( $themegallery_entries as $themegallery_entry ) : ?>
										<option value="<?php echo esc_attr( $themegallery_entry ); ?>">
											<?php echo esc_html( $themegallery_entry ); ?>
										</option>
									<?php endforeach; ?>
								</select>
							</div>
						</div>

						<div>
							<label class="mb-2 block text-[10px] font-bold uppercase tracking-widest text-accent" for="themegallery-order">
								<?php esc_html_e( 'Order number', 'themegallery' ); ?>
							</label>
							<input
								id="themegallery-order"
								name="order"
								type="text"
								class="focus:outline-none focus:ring-2 focus:ring-pop w-full rounded-sharp border border-subtle bg-surface px-3 py-2 text-sm text-bright placeholder:text-muted"
								placeholder="TC-000000"
								aria-describedby="themegallery-order-hint"
							/>
							<p class="mt-2 text-[10px] font-bold uppercase tracking-widest text-muted" id="themegallery-order-hint">
								<?php esc_html_e( 'On your receipt. Speeds up support requests; leave blank for anything else.', 'themegallery' ); ?>
							</p>
						</div>

						<div>
							<label class="mb-2 block text-[10px] font-bold uppercase tracking-widest text-accent" for="themegallery-message">
								<?php esc_html_e( 'Message *', 'themegallery' ); ?>
							</label>
							<textarea
								id="themegallery-message"
								name="message"
								class="focus:outline-none focus:ring-2 focus:ring-pop min-h-36 w-full resize-y rounded-sharp border border-subtle bg-surface px-3 py-2 text-sm leading-relaxed text-bright placeholder:text-muted"
								placeholder="<?php esc_attr_e( 'For a bug, tell us the theme version, the browser, and what you expected to happen.', 'themegallery' ); ?>"
								aria-required="true"
								aria-describedby="themegallery-message-error"
								required
							></textarea>
							<p class="mt-2 text-[10px] font-bold uppercase tracking-widest text-warm" id="themegallery-message-error" data-field-error="message" hidden></p>
						</div>

						<div class="hidden" aria-hidden="true">
							<label for="themegallery-website"><?php esc_html_e( 'Leave this field empty', 'themegallery' ); ?></label>
							<input id="themegallery-website" name="website" type="text" tabindex="-1" autocomplete="off" value="" />
						</div>

						<div class="flex flex-wrap items-center gap-4 border-t border-subtle pt-5">
							<button
								type="submit"
								class="inline-flex items-center gap-2 rounded-sharp bg-pop px-4 py-2.5 text-[11px] font-black uppercase tracking-wider text-surface transition-opacity hover:opacity-90 focus-visible:outline focus-visible:outline-2 focus-visible:outline-offset-2 focus-visible:outline-pop"
								data-contact-submit
							>
								<?php themegallery_icon( 'fa-solid fa-paper-plane' ); ?>
								<span data-contact-submit-label><?php esc_html_e( 'Send message', 'themegallery' ); ?></span>
							</button>

							<p class="text-[10px] font-bold uppercase tracking-widest text-muted">
								<?php echo esc_html( themegallery_mod( 'contact_form_reply' ) ); ?>
							</p>
						</div>
					</form>
				</div>
			</section>

			<aside class="lg:col-span-4">
				<div class="sticky top-[60px] space-y-4">
					<?php
					$themegallery_faster = [];

					for ( $themegallery_i = 1; $themegallery_i <= 3; $themegallery_i++ ) {
						$themegallery_term_label = themegallery_mod( 'contact_faster' . $themegallery_i . '_term' );

						if ( '' !== trim( $themegallery_term_label ) ) {
							$themegallery_faster[] = [
								'term' => $themegallery_term_label,
								'desc' => themegallery_mod( 'contact_faster' . $themegallery_i . '_desc' ),
							];
						}
					}
					?>

					<?php if ( $themegallery_faster ) : ?>
						<div class="rounded-sharp border border-subtle bg-panel p-4">
							<h2 class="border-b border-subtle pb-2 text-sm font-black uppercase tracking-tight text-bright">
								<?php echo esc_html( themegallery_mod( 'contact_faster_title' ) ); ?>
							</h2>
							<dl class="mt-4 space-y-4 text-xs">
								<?php foreach ( $themegallery_faster as $themegallery_row ) : ?>
									<div>
										<dt class="text-[10px] font-bold uppercase tracking-widest text-accent">
											<?php echo esc_html( $themegallery_row['term'] ); ?>
										</dt>
										<dd class="mt-1.5 leading-relaxed text-muted">
											<?php echo wp_kses_post( $themegallery_row['desc'] ); ?>
										</dd>
									</div>
								<?php endforeach; ?>
							</dl>
						</div>
					<?php endif; ?>

					<?php
					$themegallery_hours = [];

					for ( $themegallery_i = 1; $themegallery_i <= 4; $themegallery_i++ ) {
						$themegallery_hours_label = themegallery_mod( 'contact_hours' . $themegallery_i . '_label' );

						if ( '' !== trim( $themegallery_hours_label ) ) {
							$themegallery_hours[] = [
								'label' => $themegallery_hours_label,
								'value' => themegallery_mod( 'contact_hours' . $themegallery_i . '_value' ),
								'warm'  => '1' === themegallery_mod( 'contact_hours' . $themegallery_i . '_warm' ),
							];
						}
					}
					?>

					<?php if ( $themegallery_hours ) : ?>
						<div class="rounded-sharp border border-subtle bg-panel p-4">
							<h2 class="border-b border-subtle pb-2 text-sm font-black uppercase tracking-tight text-bright">
								<?php echo esc_html( themegallery_mod( 'contact_hours_title' ) ); ?>
							</h2>
							<table class="mt-3 w-full border-collapse text-xs">
								<tbody>
									<?php foreach ( $themegallery_hours as $themegallery_row ) : ?>
										<tr class="border-b border-subtle last:border-b-0">
											<th scope="row" class="py-2 text-left text-[10px] font-bold uppercase tracking-widest text-muted">
												<?php echo esc_html( $themegallery_row['label'] ); ?>
											</th>
											<td class="py-2 text-right font-black <?php echo $themegallery_row['warm'] ? 'text-warm' : 'text-bright'; ?>">
												<?php echo esc_html( $themegallery_row['value'] ); ?>
											</td>
										</tr>
									<?php endforeach; ?>
								</tbody>
							</table>

							<?php $themegallery_note = themegallery_mod( 'contact_hours_note' ); ?>
							<?php if ( '' !== trim( $themegallery_note ) ) : ?>
								<p class="mt-4 text-[10px] font-bold uppercase tracking-widest text-muted">
									<?php echo esc_html( $themegallery_note ); ?>
								</p>
							<?php endif; ?>
						</div>
					<?php endif; ?>

					<?php $themegallery_custom_text = themegallery_mod( 'contact_custom_text' ); ?>
					<?php if ( '' !== trim( $themegallery_custom_text ) ) : ?>
						<div class="rounded-sharp border border-subtle bg-panel p-4">
							<h2 class="border-b border-subtle pb-2 text-sm font-black uppercase tracking-tight text-bright">
								<?php echo esc_html( themegallery_mod( 'contact_custom_title' ) ); ?>
							</h2>
							<p class="mt-3 text-xs leading-relaxed text-muted">
								<?php echo wp_kses_post( $themegallery_custom_text ); ?>
							</p>
						</div>
					<?php endif; ?>
				</div>
			</aside>
		</div>
	</main>

	<?php
endwhile;

get_footer();
