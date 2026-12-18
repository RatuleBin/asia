(function () {
	'use strict';

	function mountHomeHero() {
		var widget = document.querySelector('.elementor-251 .elementor-element-4a7c74d');
		if (!widget || widget.dataset.lakecareSingleHero === 'ready') return;
		var carousel = widget.querySelector('.e-n-carousel');
		var wrapper = carousel && carousel.querySelector('.swiper-wrapper');
		var slides = wrapper ? Array.prototype.slice.call(wrapper.querySelectorAll(':scope > .swiper-slide')) : [];
		if (!wrapper || !slides.length) return;

		widget.dataset.lakecareSingleHero = 'ready';
		var index = 0;
		var interval;

		function showSlide(nextIndex) {
			index = (nextIndex + slides.length) % slides.length;
			wrapper.style.setProperty('display', 'block', 'important');
			wrapper.style.setProperty('width', '100%', 'important');
			wrapper.style.setProperty('transform', 'none', 'important');
			slides.forEach(function (slide, slideIndex) {
				slide.style.setProperty('display', slideIndex === index ? 'block' : 'none', 'important');
				slide.style.setProperty('width', '100%', 'important');
				slide.style.setProperty('transform', 'none', 'important');
				slide.style.setProperty('visibility', 'visible', 'important');
				slide.style.setProperty('opacity', '1', 'important');
			});
		}

		function restart() {
			window.clearInterval(interval);
			interval = window.setInterval(function () { showSlide(index + 1); }, 3000);
		}

		showSlide(0);
		restart();
		var next = widget.querySelector('.elementor-swiper-button-next');
		var previous = widget.querySelector('.elementor-swiper-button-prev');
		if (next) next.addEventListener('click', function () { showSlide(index + 1); restart(); });
		if (previous) previous.addEventListener('click', function () { showSlide(index - 1); restart(); });
	}

	if (document.readyState === 'loading') {
		document.addEventListener('DOMContentLoaded', mountHomeHero, { once: true });
	} else {
		mountHomeHero();
	}
})();
