document.addEventListener("DOMContentLoaded", () => {
	// Select all counter elements
	const counters = document.querySelectorAll(".counter-number .count");
	if (!counters.length) return;

	const ANIMATION_DURATION = 2000; // ms

	/**
	 * Extract the numeric data-target safely
	 */
	const getTargetValue = (element) => {
		if (!element) return 0;
		const parent = element.closest(".counter-number");
		if (!parent) return 0;

		const value = Number(parent.getAttribute("data-target"));
		return Number.isFinite(value) && value > 0 ? value : 0;
	};

	/**
	 * Get maximum value among all counter targets (optional usage)
	 */
	const maxTarget = (() => {
		const values = Array.from(counters) .map(getTargetValue) .filter((val) => val > 0);
		return values.length ? Math.max(...values) : 0;
	})();

	if (maxTarget === 0) return;

	/**
	 * Animate a single counter upwards
	 */
	const animateCounter = (counterEl) => {
		const target = getTargetValue(counterEl);
		if (target === 0) return;

		const startTime = performance.now();

		const update = (currentTime) => {
			const elapsed = currentTime - startTime;
			const progress = Math.min(elapsed / ANIMATION_DURATION, 1);

			counterEl.textContent = Math.ceil(progress * target);

			if (progress < 1) {
				requestAnimationFrame(update);
			} else {
				counterEl.textContent = target; // ensure final value
			}
		};

		requestAnimationFrame(update);
	};

	/**
	 * Intersection Observer to trigger animation when in view
	 */
	const observer = new IntersectionObserver(
		(entries, obs) => {
			for (const entry of entries) {
				if (!entry.isIntersecting) continue;

				const counter = entry.target.querySelector(".count");
				if (counter) animateCounter(counter);

				obs.unobserve(entry.target); // only run once
			}
		},
		{
			threshold: 0.1,
		}
	);

	/**
	 * Observe each counter wrapper safely
	 */
	counters.forEach((counter) => {
		const wrapper = counter.closest(".counter-number");
		if (wrapper) observer.observe(wrapper);
	});
});
