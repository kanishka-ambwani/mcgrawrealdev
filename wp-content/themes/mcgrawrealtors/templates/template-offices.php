<?php
/**
 * Template Name: Offices
 * Template Post Type: page
 */
get_header();

list( $bst_var_post_id, $bst_fields ) = BaseTheme::defaults();

$bst_var_offices_page_title    = $bst_fields['bst_var_offices_page_title'] ?? get_the_title( $bst_var_post_id );
$bst_var_offices_image_gallery = $bst_fields['bst_var_offices_image_gallery'] ?? array();
$bst_var_offices_button_text    = $bst_fields['bst_var_offices_button_text'] ?? 'See Details';
$bst_office_posts_per_page    = get_option( 'office_posts_per_page', 18 );
$paged                         = get_query_var( 'paged' ) ? absint( get_query_var( 'paged' ) ) : 1;
$bst_offices_query             = new WP_Query(
	array(
		'post_type'      => 'office',
		'posts_per_page' => $bst_office_posts_per_page,
		'paged'          => $paged,
	)
);
?>

<section id="hero-section" class="hero-section office-page-hero">
	<div class="offices-hero">
		<div class="wrapper">
			<h1><?php echo html_entity_decode( $bst_var_offices_page_title ); ?></h1>
		</div>
	</div>
	<?php if ( ! empty( $bst_var_offices_image_gallery ) ) : ?>
		<div class="offices-hero-gallery" aria-hidden="true">
			<?php foreach ( $bst_var_offices_image_gallery as $image ) :
                if ( !empty( $image ) ) : ?>
				<div class="offices-hero-gallery-item">
					<?php echo wp_get_attachment_image( $image, 'thumb_200' ); ?>
				</div>
			<?php endif;
         endforeach; ?>
		</div>
	<?php endif; ?>
</section>

<section class="office-listing-section">
	<div class="wrapper">
		<?php if ( $bst_offices_query->have_posts() ) : ?>
			<div class="office-grid" id="ajax-post-wrapper">
				<?php
				while ( $bst_offices_query->have_posts() ) :
					$bst_offices_query->the_post();
					get_template_part( 'partials/content', 'archive-office', array( 'button_text' => $bst_var_offices_button_text ) );
				endwhile;
				?>
			</div>
            
            <?php if( $bst_offices_query->max_num_pages > 1 ) : ?>
                <div class="gl-s64"></div>
            
                <div id="ajax-pagination">
                    <?php BaseTheme::ajax_pagination( $bst_offices_query->max_num_pages, $paged, 2 ); ?>
                </div>
            <?php endif; ?>
        <?php else :
	        echo '<p class="office-grid__empty">No offices found.</p>'; ?>
		<?php endif; ?>
		<?php wp_reset_postdata(); ?>
	</div>
</section>

<style>
	.office-page-hero,
	.office-listing-section {
		background: #00561d;
	}

	.office-page-hero {
		overflow: hidden;
		padding: 48px 0 24px;
		position: relative;
	}

	.offices-hero {
		position: relative;
		text-align: center;
		z-index: 2;
	}

	.offices-hero h1 {
		color: #f7f2e8;
		font-size: clamp(2.5rem, 4vw, 4.5rem);
		line-height: 1;
		margin: 0;
	}

	.offices-hero-gallery {
		display: grid;
		gap: 18px;
		grid-template-columns: repeat(6, minmax(90px, 1fr));
		margin: 32px auto 0;
		max-width: 1080px;
		padding: 0 24px;
		position: relative;
		z-index: 1;
	}

	.offices-hero-gallery-item {
		aspect-ratio: 1;
		border-radius: 16px;
		overflow: hidden;
	}

	.offices-hero-gallery-item:nth-child(odd) {
		transform: translateY(12px);
	}

	.offices-hero-gallery-item img {
		display: block;
		height: 100%;
		object-fit: cover;
		width: 100%;
	}

	.office-listing-section {
		padding: 20px 0 72px;
	}

	.office-grid {
		display: grid;
		gap: 24px;
		grid-template-columns: repeat(3, minmax(0, 1fr));
	}

	.office-card {
		background: #f7f4ed;
		border: 2px solid #e9e2d5;
		border-radius: 14px;
		box-shadow: 0 20px 40px rgba(0, 0, 0, 0.14);
		overflow: hidden;
	}

	.office-card__image-link {
		display: block;
		padding: 10px 10px 0;
	}

	.office-card__image,
	.office-card__image--placeholder {
		border-radius: 10px;
		display: block;
		height: 220px;
		object-fit: cover;
		width: 100%;
	}

	.office-card__image--placeholder {
		background: linear-gradient(135deg, #d7d0c1, #bfb39c);
	}

	.office-card__content {
		padding: 18px 18px 20px;
	}

	.office-card__title {
		font-size: 1.75rem;
		line-height: 1.1;
		margin: 0 0 14px;
	}

	.office-card__title a {
		color: #00561d;
		text-decoration: none;
	}

	.office-card__meta {
		align-items: flex-start;
		color: #205033;
		display: flex;
		font-size: 1rem;
		gap: 8px;
		line-height: 1.5;
		margin: 0 0 10px;
	}

	.office-card__icon {
		color: #00561d;
		font-size: 1.2rem;
		line-height: 1;
		margin-top: 2px;
	}

	.office-card__actions {
		display: flex;
		flex-wrap: wrap;
		gap: 10px;
		margin-top: 18px;
	}

	.office-card__button {
		border-radius: 4px;
		display: inline-flex;
		font-size: 0.875rem;
		font-weight: 700;
		justify-content: center;
		letter-spacing: 0.08em;
		min-width: 136px;
		padding: 12px 18px;
		text-decoration: none;
		text-transform: uppercase;
	}

	.office-card__button--primary {
		background: #a6d63f;
		color: #14351f;
	}

	.office-card__button--secondary {
		background: #00561d;
		color: #f7f4ed;
	}

	.office-grid__empty {
		color: #f7f2e8;
		font-size: 1.125rem;
		text-align: center;
	}

	#ajax-pagination {
		margin-top: 40px;
	}

	#ajax-pagination .pagination-container {
		display: flex;
		justify-content: center;
	}

	#ajax-pagination .pagination-list {
		align-items: center;
		display: flex;
		gap: 12px;
	}

	#ajax-pagination .pagination {
		align-items: center;
		display: flex;
		flex-wrap: wrap;
		gap: 10px;
		justify-content: center;
	}

	#ajax-pagination .arrow-btn {
		align-items: center;
		background: #f7f4ed;
		border: 1px solid #d8d2c7;
		border-radius: 999px;
		display: inline-flex;
		height: 48px;
		justify-content: center;
		text-decoration: none;
		width: 48px;
	}

	#ajax-pagination .arrow-btn.disabled {
		opacity: 0.45;
		pointer-events: none;
	}

	#ajax-pagination .arrow-img {
		display: block;
		height: 14px;
		width: 14px;
	}

	#ajax-pagination .page-btn,
	#ajax-pagination .dots {
		align-items: center;
		color: #f7f4ed;
		display: inline-flex;
		font-size: 1rem;
		font-weight: 700;
		justify-content: center;
		min-width: 42px;
		text-decoration: none;
	}

	#ajax-pagination .page-btn {
		background: transparent;
		border: 1px solid transparent;
		border-radius: 999px;
		height: 42px;
		padding: 0 14px;
	}

	#ajax-pagination .page-btn.active {
		background: #a6d63f;
		color: #14351f;
	}

	@media (max-width: 991px) {
		.offices-hero-gallery {
			grid-template-columns: repeat(4, minmax(90px, 1fr));
		}

		.office-grid {
			grid-template-columns: repeat(2, minmax(0, 1fr));
		}
	}

	@media (max-width: 767px) {
		.office-page-hero {
			padding-top: 32px;
		}

		.offices-hero-gallery {
			grid-template-columns: repeat(3, minmax(70px, 1fr));
			padding: 0 16px;
		}

		.office-listing-section {
			padding-bottom: 48px;
		}

		.office-grid {
			grid-template-columns: 1fr;
		}

		.office-card__title {
			font-size: 1.5rem;
		}

		.office-card__button {
			width: 100%;
		}

		#ajax-pagination .pagination-list {
			flex-wrap: wrap;
			justify-content: center;
		}
	}
</style>

<script>
	document.addEventListener("DOMContentLoaded", function () {
		const wrapper = document.getElementById("ajax-post-wrapper");
		const paginationWrap = document.getElementById("ajax-pagination");

		if (!wrapper || !paginationWrap || typeof localVars === "undefined") return;

		let currentPage = (function () {
			const match = window.location.pathname.match(/\/page\/(\d+)\//);
			return match ? parseInt(match[1], 10) : 1;
		})();

		let isLoading = false;

		function loadOffices(updateUrl = true) {
			if (isLoading) return;
			isLoading = true;

			const formData = new FormData();
			formData.append("action", "filter_offices");
			formData.append("nonce", localVars.nonce);
			formData.append("page", currentPage);

			wrapper.classList.add("loading");

			fetch(localVars.ajax_url, {
				method: "POST",
				body: formData,
			})
				.then((res) => res.json())
				.then((data) => {
					if (data.success) {
						wrapper.innerHTML = data.data.html;
						paginationWrap.innerHTML = data.data.pagination;

						if (updateUrl) {
							const newUrl = currentPage > 1
								? window.location.origin + window.location.pathname.replace(/\/page\/\d+\//, "/").replace(/\/$/, "") + "/page/" + currentPage + "/"
								: window.location.origin + window.location.pathname.replace(/\/page\/\d+\//, "/");

							history.pushState({}, "", newUrl);
						}
					}
				})
				.finally(() => {
					wrapper.classList.remove("loading");
					isLoading = false;

					window.scrollTo({
						top: wrapper.offsetTop - 120,
						behavior: "smooth",
					});
				});
		}

		document.addEventListener("click", function (e) {
			const link = e.target.closest(".ajax-pagination a[data-page]");
			if (!link || !paginationWrap.contains(link)) return;

			e.preventDefault();
			currentPage = parseInt(link.dataset.page, 10);
			loadOffices(true);
		});

		window.addEventListener("popstate", function () {
			const match = window.location.pathname.match(/\/page\/(\d+)\//);
			currentPage = match ? parseInt(match[1], 10) : 1;
			loadOffices(false);
		});
	});
</script>

<?php get_footer(); ?>
