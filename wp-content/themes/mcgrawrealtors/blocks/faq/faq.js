document.addEventListener('DOMContentLoaded', function () {
		document.querySelectorAll('.faq-block').forEach(function (block) {
			const triggers = block.querySelectorAll('.faq-block__trigger');
			triggers.forEach(function (trigger) {
				trigger.addEventListener('click', function () {
					const isOpen = trigger.getAttribute('aria-expanded') === 'true';

					triggers.forEach(function (btn) {
						btn.setAttribute('aria-expanded', 'false');
						const panel = block.querySelector('#' + btn.getAttribute('aria-controls'));
						if (panel) panel.hidden = true;
						btn.classList.remove('accordion-col');
					});

					if (!isOpen) {
						trigger.setAttribute('aria-expanded', 'true');
						const panel = block.querySelector('#' + trigger.getAttribute('aria-controls'));
						if (panel) panel.hidden = false;
						trigger.classList.add('accordion-col');
					}
				});
			});
		});
	});