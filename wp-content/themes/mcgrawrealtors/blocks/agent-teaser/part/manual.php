<?php
$bst_at_manual   = $bst_block_fields['bst_at_manual'] ?? null;
$content         = $bst_at_manual['content'] ?? null;
$agents_lists    = $bst_at_manual['agents_lists'] ?? null;
$button          = $bst_at_manual['button'] ?? null;

$agents_lists = is_array( $agents_lists )
	? array_filter(
		$agents_lists,
		function ( $row ) {
			return ! empty( $row['image'] ) || ! empty( $row['name'] );
		}
	)
	: array();

$agents_count   = count( $agents_lists );
$agents_mid     = $agents_count > 1 ? (int) ceil( $agents_count / 2 ) : $agents_count;
$agents_row_one = array_slice( $agents_lists, 0, $agents_mid );
$agents_row_two = array_slice( $agents_lists, $agents_mid );

if ( ! empty( $bst_at_headline_check ) || ! empty( $content ) || ! empty( $agents_lists ) || ! empty( $button ) ) : ?>
	<div class="agent-teaser agent-teaser--manual">
		<?php if ( ! empty( $bst_at_headline_check ) || ! empty( $content ) ) : ?>
			<div class="agent-teaser__top">
				<?php if ( ! empty( $bst_at_headline_check ) ) : ?>
					<?php echo BaseTheme::headline( $bst_at_headline, 'heading-2 mb-0' ); ?>
				<?php endif; ?>

				<?php if ( ! empty( $content ) ) : ?>
					<div class="agent-teaser__description text-lg-regular">
						<?php echo html_entity_decode( $content ); ?>
					</div>
				<?php endif; ?>
			</div>
		<?php endif; ?>
		
		<?php if ( ! empty ($bst_at_headline_check ) || ! empty( $content ) && ! empty( $agents_lists ) ) : ?>
			<div class="gl-s80"></div>
		<?php endif; ?>

		<?php if ( ! empty( $agents_lists ) ) : ?>
			<div class="agent-teaser__cards">
				<?php
				$rows = array(
					array( 'items' => $agents_row_one, 'class' => 'marquee-row--left' ),
					array( 'items' => $agents_row_two, 'class' => 'marquee-row--right' ),
				);

				foreach ( $rows as $row ) : ?>
					<div class="swiper marquee-row <?php echo esc_attr( $row['class'] ); ?>" data-marquee-row>
						<div class="swiper-wrapper" data-marquee-track>
							<?php foreach ( $row['items'] as $agent ) :
								$image = $agent['image'] ?? null;
								$name  = $agent['name'] ?? null;

								if ( ! empty( $image ) || ! empty( $name ) ) : ?>
									<div class="swiper-slide agent-card">
										<div class="agent-card__image">
											<?php
											if ( ! empty( $image ) ) {
												echo wp_get_attachment_image( $image, 'thumb_300', false, array( 'class' => 'agent-card__photo' ) );
											} else {
												echo '<div class="agent-card__placeholder" aria-hidden="true"></div>';
											}
											?>
										</div>
										<?php if ( ! empty( $name ) ) : ?>
											<div class="agent-card__info">
												<div class="agent-card__name label-m-medium">
													<?php echo html_entity_decode( $name ); ?>
												</div>
											</div>
										<?php endif; ?>
									</div>
								<?php endif;
							endforeach; ?>
						</div>
					</div>
				<?php endforeach; ?>
			</div>
		<?php endif; ?>

		<?php if ( ! empty( $button ) ) : ?>
			<div class="gl-s80"></div>
			<div class="agent-teaser__cta">
				<?php echo BaseTheme::button( $button, 'site-btn is-style-site-lime-btn' ); ?>
			</div>
		<?php endif; ?>
	</div>

	<style>
		#<?php echo esc_attr( $bst_block_html_id ); ?>.agent-teaser--manual {
			background: #f4f6f0;
			border-radius: 18px;
			padding: 56px 48px;
			overflow: hidden;
		}

		#<?php echo esc_attr( $bst_block_html_id ); ?> .agent-teaser__top {
			display: grid;
			grid-template-columns: minmax(220px, 320px) 1fr;
			gap: 24px;
			align-items: center;
		}

		#<?php echo esc_attr( $bst_block_html_id ); ?> .agent-teaser__headline {
			color: #1f5b2c;
		}

		#<?php echo esc_attr( $bst_block_html_id ); ?> .agent-teaser__description {
			color: #2f4030;
			line-height: 1.6;
		}

		#<?php echo esc_attr( $bst_block_html_id ); ?> .agent-teaser__cards {
			display: flex;
			flex-direction: column;
			gap: 20px;
			overflow: hidden;
		}

		#<?php echo esc_attr( $bst_block_html_id ); ?> .marquee-row {
			overflow: hidden;
			position: relative;
		}

		#<?php echo esc_attr( $bst_block_html_id ); ?> .marquee-row .swiper-wrapper {
			display: inline-flex;
			gap: 16px;
			will-change: transform;
			animation: marquee-move linear infinite;
			align-items: stretch;
		}

		#<?php echo esc_attr( $bst_block_html_id ); ?> .marquee-row--right .swiper-wrapper {
			animation-direction: reverse;
		}

		#<?php echo esc_attr( $bst_block_html_id ); ?> .agent-card {
			background: #fff;
			border: 2px solid #2f6b3a;
			border-radius: 12px;
			padding: 12px;
			min-width: 164px;
			max-width: 190px;
			text-align: center;
			display: flex;
			flex-direction: column;
			gap: 10px;
			flex: 0 0 auto;
		}

		#<?php echo esc_attr( $bst_block_html_id ); ?> .agent-card__image {
			width: 100%;
			aspect-ratio: 4/3;
			border-radius: 8px;
			overflow: hidden;
			background: #e8edde;
		}

		#<?php echo esc_attr( $bst_block_html_id ); ?> .agent-card__photo {
			width: 100%;
			height: 100%;
			object-fit: cover;
			display: block;
		}

		#<?php echo esc_attr( $bst_block_html_id ); ?> .agent-card__name {
			color: #1f5b2c;
		}

		#<?php echo esc_attr( $bst_block_html_id ); ?> .agent-teaser__cta {
			text-align: center;
		}

		@keyframes marquee-move {
			from { transform: translateX(0); }
			to { transform: translateX(calc(-1 * var(--marquee-distance))); }
		}

		@media (max-width: 767px) {
			#<?php echo esc_attr( $bst_block_html_id ); ?>.agent-teaser--manual {
				padding: 40px 24px;
			}

			#<?php echo esc_attr( $bst_block_html_id ); ?> .agent-teaser__top {
				grid-template-columns: 1fr;
				gap: 12px;
			}

			#<?php echo esc_attr( $bst_block_html_id ); ?> .agent-card {
				min-width: 150px;
			}
		}
	</style>

	<script>
		document.addEventListener('DOMContentLoaded', function () {
			const block = document.getElementById('<?php echo esc_js( $bst_block_html_id ); ?>');
			if (!block) return;

			const speed = 60; // pixels per second

			const recalc = () => {
				block.querySelectorAll('[data-marquee-track]').forEach((track) => {
					const row = track.closest('[data-marquee-row]');
					if (!row) return;

					track.querySelectorAll('[data-clone]').forEach((clone) => clone.remove());

					const trackWidth = track.scrollWidth;
					const rowWidth = row.offsetWidth;

					if (!trackWidth) return;

					let totalWidth = trackWidth;
					const originalChildren = Array.from(track.children).filter((child) => !child.hasAttribute('data-clone'));

					while (totalWidth < rowWidth * 2) {
						originalChildren.forEach((child) => {
							const clone = child.cloneNode(true);
							clone.setAttribute('data-clone', 'true');
							clone.setAttribute('aria-hidden', 'true');
							track.appendChild(clone);
						});
						totalWidth += trackWidth;
					}

					track.style.setProperty('--marquee-distance', trackWidth + 'px');
					track.style.animationDuration = (trackWidth / speed) + 's';
				});
			};

			const images = block.querySelectorAll('img');
			let pending = images.length;

			if (pending) {
				images.forEach((img) => {
					if (img.complete) {
						pending -= 1;
						if (!pending) recalc();
						return;
					}
					img.addEventListener('load', () => {
						pending -= 1;
						if (!pending) recalc();
					}, { once: true });
				});
			} else {
				recalc();
			}

			window.addEventListener('resize', recalc);
		});
	</script>
<?php endif; ?>
