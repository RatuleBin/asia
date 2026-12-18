(function () {
	'use strict';

	function mountHomeHero() {
		var widget = document.querySelector('.elementor-251 .elementor-element-4a7c74d');
		if (!widget) return;
		if (widget.dataset.lakecareSingleHero === 'ready') {
			if (typeof widget.lakecareHeroRefresh === 'function') widget.lakecareHeroRefresh();
			return;
		}
		var carousel = widget.querySelector('.e-n-carousel');
		var wrapper = carousel && carousel.querySelector('.swiper-wrapper');
		var slides = wrapper ? Array.prototype.filter.call(wrapper.children, function (child) {
			return child.classList && child.classList.contains('swiper-slide');
		}) : [];
		if (!wrapper || !slides.length) return;

		widget.dataset.lakecareSingleHero = 'ready';
		var index = 0;
		var interval;
		var duration = 650;
		var expectedTrackTransform = '';

		carousel.style.setProperty('overflow', 'hidden', 'important');
		carousel.style.setProperty('width', '100%', 'important');
		wrapper.style.setProperty('display', 'flex', 'important');
		wrapper.style.setProperty('width', '100%', 'important');
		wrapper.style.setProperty('max-width', '100%', 'important');
		wrapper.style.setProperty('transform', 'translate3d(0, 0, 0)', 'important');
		wrapper.style.setProperty('transition', 'none', 'important');
		wrapper.style.setProperty('will-change', 'transform');

		slides.forEach(function (slide) {
			slide.style.setProperty('display', 'block', 'important');
			slide.style.setProperty('width', '100%', 'important');
			slide.style.setProperty('max-width', '100%', 'important');
			slide.style.setProperty('min-width', '100%', 'important');
			slide.style.setProperty('flex', '0 0 100%', 'important');
			slide.style.setProperty('transform', 'none', 'important');
			slide.style.setProperty('animation', 'none', 'important');
			slide.style.setProperty('visibility', 'visible', 'important');
			slide.style.setProperty('opacity', '1', 'important');
		});

		function showSlide(nextIndex, animate) {
			index = (nextIndex + slides.length) % slides.length;
			wrapper.style.setProperty('transition', animate ? 'transform ' + duration + 'ms cubic-bezier(0.22, 1, 0.36, 1)' : 'none', 'important');
			wrapper.style.setProperty('transform', 'translate3d(-' + (index * 100) + '%, 0, 0)', 'important');
			expectedTrackTransform = wrapper.style.getPropertyValue('transform');
			slides.forEach(function (slide) {
				slide.setAttribute('aria-hidden', 'true');
				slide.inert = true;
			});
			slides[index].removeAttribute('aria-hidden');
			slides[index].inert = false;
		}

		widget.lakecareHeroRefresh = function () { showSlide(index, false); };
		function layoutWasOverridden() {
			return wrapper.style.getPropertyValue('transform') !== expectedTrackTransform ||
				wrapper.style.getPropertyPriority('transform') !== 'important' ||
				wrapper.style.getPropertyValue('display') !== 'flex' ||
				wrapper.style.getPropertyPriority('display') !== 'important' ||
				slides.some(function (slide) {
					return slide.style.getPropertyValue('display') !== 'block' ||
						slide.style.getPropertyPriority('display') !== 'important' ||
						slide.style.getPropertyPriority('flex') !== 'important' ||
						slide.style.getPropertyPriority('width') !== 'important';
				});
		}
		if (window.MutationObserver) {
			var refreshQueued = false;
			var observer = new MutationObserver(function () {
				if (!layoutWasOverridden() || refreshQueued) return;
				refreshQueued = true;
				window.requestAnimationFrame(function () {
					refreshQueued = false;
					showSlide(index, false);
				});
			});
			observer.observe(wrapper, { attributes: true, attributeFilter: ['style'] });
			slides.forEach(function (slide) { observer.observe(slide, { attributes: true, attributeFilter: ['style'] }); });
		}

		function restart() {
			window.clearInterval(interval);
			interval = window.setInterval(function () { showSlide(index + 1, true); }, 3000);
		}

		showSlide(0, false);
		window.requestAnimationFrame(function () {
			window.requestAnimationFrame(function () {
				wrapper.style.setProperty('transition', 'transform ' + duration + 'ms cubic-bezier(0.22, 1, 0.36, 1)', 'important');
			});
		});
		restart();
		/* Elementor/Swiper may initialize after the snapshot markup is ready; reassert our
		   one-slide track after their startup pass so they cannot restore multi-card widths. */
		[150, 600, 1500].forEach(function (delay) {
			window.setTimeout(function () { showSlide(index, false); }, delay);
		});
		var next = widget.querySelector('.elementor-swiper-button-next');
		var previous = widget.querySelector('.elementor-swiper-button-prev');
		if (next) next.addEventListener('click', function () { showSlide(index + 1, true); restart(); });
		if (previous) previous.addEventListener('click', function () { showSlide(index - 1, true); restart(); });
	}

	if (document.readyState === 'loading') {
		document.addEventListener('DOMContentLoaded', mountHomeHero, { once: true });
	} else {
		mountHomeHero();
	}
})();
