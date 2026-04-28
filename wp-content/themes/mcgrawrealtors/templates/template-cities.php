<?php
/**
 * Template Name: Cities
 * Template Post Type: page
 */
get_header();

list( $bst_var_post_id, $bst_fields ) = BaseTheme::defaults();

$bst_var_cities_page_title = ! empty( $bst_fields['bst_var_cities_page_title'] ) ? $bst_fields['bst_var_cities_page_title'] : get_the_title( $bst_var_post_id );
$bst_city_posts_per_page = get_option( 'city_posts_per_page' );
$bst_city_posts_per_page = ! empty( $bst_city_posts_per_page ) ? absint( $bst_city_posts_per_page ) : get_option( 'posts_per_page' );

$paged = get_query_var( 'paged' ) ? absint( get_query_var( 'paged' ) ) : 1;

$bst_cities_query = new WP_Query(
	array(
		'post_type'      => 'city',
		'post_status'    => 'publish',
		'posts_per_page' => $bst_city_posts_per_page,
		'orderby'        => 'menu_order',
		'order'          => 'ASC',
		'paged'          => $paged,
	)
);
?>

<section id="hero-section" class="hero-section city-page-hero">
	<div class="cities-hero">
		<div class="wrapper">
			<h1><?php echo html_entity_decode( $bst_var_cities_page_title ); ?></h1>
		</div>
	</div>
</section>

<section class="city-listing-section">
	<div class="wrapper">
		<?php if ( $bst_cities_query->have_posts() ) : ?>
			<div class="city-grid" id="ajax-post-wrapper">
				<?php
				while ( $bst_cities_query->have_posts() ) :
					$bst_cities_query->the_post();
					get_template_part( 'partials/content', 'cities-list' );
				endwhile;
				?>
			</div>

			<?php if ( $bst_cities_query->max_num_pages > 1 ) : ?>
				<div class="gl-s64"></div>

				<div id="ajax-pagination">
					<?php BaseTheme::ajax_pagination( $bst_cities_query->max_num_pages, $paged, 2 ); ?>
				</div>
			<?php endif; ?>
		<?php else : ?>
			<p class="city-grid__empty"><?php esc_html_e( 'No cities found.', 'textdomain' ); ?></p>
		<?php endif; ?>
		<?php wp_reset_postdata(); ?>
	</div>
</section>

<style>
	.city-page-hero,
	.city-listing-section {
		background:
			linear-gradient(180deg, #015b1c 0%, #005015 100%);
	}

	.city-page-hero {
		overflow: hidden;
		padding: 60px 0 28px;
		position: relative;
	}

	.city-page-hero::before,
	.city-page-hero::after {
		content: "";
		inset: 0;
		position: absolute;
	}

	.city-page-hero::before {
		background:
			linear-gradient(90deg, rgba(255, 255, 255, 0.07) 1px, transparent 1px),
			linear-gradient(rgba(255, 255, 255, 0.07) 1px, transparent 1px);
		background-position: center;
		background-size: 120px 120px;
		mask-image: linear-gradient(180deg, rgba(0, 0, 0, 0.75), rgba(0, 0, 0, 0.15));
		opacity: 0.25;
	}

	.city-page-hero::after {
		background:
			radial-gradient(circle at top left, rgba(155, 209, 68, 0.18), transparent 28%),
			radial-gradient(circle at right center, rgba(247, 244, 237, 0.08), transparent 24%);
		pointer-events: none;
	}

	.cities-hero {
		position: relative;
		text-align: center;
		z-index: 1;
	}

	.cities-hero h1 {
		color: #f7f2e8;
		font-size: clamp(2.8rem, 5vw, 5.2rem);
		line-height: 0.95;
		margin: 0 auto;
		max-width: 720px;
	}

	.cities-hero h1 span {
		display: block;
		font-family: "Brush Script MT", "Segoe Script", cursive;
		font-size: 0.9em;
		font-style: italic;
		font-weight: 400;
		letter-spacing: 0.01em;
		line-height: 1;
	}

	.city-listing-section {
		padding: 8px 0 80px;
	}

	.city-grid {
		display: grid;
		gap: 14px;
		grid-template-columns: repeat(4, minmax(0, 1fr));
	}

	.city-card {
		border-radius: 10px;
		overflow: hidden;
		position: relative;
	}

	.city-card__image-wrap {
		aspect-ratio: 0.77;
		background: rgba(247, 244, 237, 0.12);
		display: block;
		position: relative;
	}

	.city-card__image-wrap::after {
		background: linear-gradient(180deg, rgba(0, 0, 0, 0) 42%, rgba(0, 0, 0, 0.72) 100%);
		content: "";
		inset: 0;
		position: absolute;
	}

	.city-card__image,
	.city-card__image--placeholder {
		display: block;
		height: 100%;
		object-fit: cover;
		width: 100%;
	}

	.city-card__image--placeholder {
		background: linear-gradient(135deg, #cfc6b6, #a89b84);
	}

	.city-card__title {
		bottom: 0;
		color: #f7f2e8;
		font-size: 0.8rem;
		font-weight: 700;
		left: 0;
		letter-spacing: 0.16em;
		line-height: 1.2;
		margin: 0;
		padding: 16px 14px 12px;
		position: absolute;
		text-transform: uppercase;
		width: 100%;
		z-index: 1;
	}

	.city-grid__empty {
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
		.city-grid {
			grid-template-columns: repeat(3, minmax(0, 1fr));
		}
	}

	@media (max-width: 767px) {
		.city-page-hero {
			padding-top: 40px;
		}

		.cities-hero h1 {
			max-width: 360px;
		}

		.city-listing-section {
			padding-bottom: 56px;
		}

		.city-grid {
			gap: 12px;
			grid-template-columns: repeat(2, minmax(0, 1fr));
		}

		.city-card__title {
			font-size: 0.72rem;
			letter-spacing: 0.12em;
			padding: 14px 12px 10px;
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

		function loadCities(updateUrl = true) {
			if (isLoading) return;
			isLoading = true;

			const formData = new FormData();
			formData.append("action", "filter_cities");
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
			loadCities(true);
		});

		window.addEventListener("popstate", function () {
			const match = window.location.pathname.match(/\/page\/(\d+)\//);
			currentPage = match ? parseInt(match[1], 10) : 1;
			loadCities(false);
		});
	});
</script>

<?php get_footer(); ?>
