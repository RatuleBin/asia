(function () {
	'use strict';

	function startCarousel(root, options) {
		if (!root) return;
		var existingSwiper = root.swiper;
		if (existingSwiper && typeof existingSwiper.destroy === 'function') {
			existingSwiper.destroy(true, true);
		}
		// A wrapper can be marked initialized even when its captured autoplay settings never start.
		root.classList.remove('swiper-initialized');
		var wrapper = root.querySelector('.swiper-wrapper');
		if (!wrapper) return;

		var slides = Array.prototype.filter.call(wrapper.children, function (node) {
			return node.classList.contains('swiper-slide');
		});
		if (slides.length < 2) return;
		root.classList.add('lakecare-carousel-js');

		var parent = root.closest(options.parentSelector) || root.parentElement;
		var index = 0;
		var timer = null;
		var perView = 1;
		var pagination = options.pagination ? parent.querySelector('.swiper-pagination') : null;
		var dots = [];

		root.style.width = '100%';
		root.style.maxWidth = '100%';
		root.style.height = 'auto';
		root.style.overflowX = 'hidden';
		root.style.overflowY = 'visible';
		wrapper.style.display = 'flex';
		wrapper.style.width = '100%';
		wrapper.style.maxWidth = '100%';
		wrapper.style.flexWrap = 'nowrap';
		wrapper.style.alignItems = 'stretch';
		wrapper.style.transition = 'transform 500ms ease';
		wrapper.style.willChange = 'transform';
		slides.forEach(function (slide) {
			slide.style.flex = '0 0 auto';
			slide.style.boxSizing = 'border-box';
		});

		function visibleSlides() {
			var width = window.innerWidth || document.documentElement.clientWidth;
			if (options.breakpoints) {
				if (width >= 1024) return 3;
				if (width >= 768) return 2;
			}
			return 1;
		}

		function maxIndex() {
			return Math.max(0, slides.length - perView);
		}

		function renderPagination() {
			if (!pagination || dots.length === maxIndex() + 1) return;
			pagination.textContent = '';
			dots = [];
			pagination.setAttribute('role', 'tablist');
			for (var i = 0; i <= maxIndex(); i += 1) {
				(function (position) {
					var dot = document.createElement('button');
					dot.type = 'button';
					dot.className = 'swiper-pagination-bullet';
					dot.setAttribute('aria-label', 'Go to testimonial ' + (position + 1));
					dot.addEventListener('click', function () { goTo(position); });
					pagination.appendChild(dot);
					dots.push(dot);
				})(i);
			}
		}

		function update() {
			perView = visibleSlides();
			if (index > maxIndex()) index = 0;
			var width = root.clientWidth;
			if (!width && root.getBoundingClientRect) width = root.getBoundingClientRect().width;
			if (!width && parent && parent.clientWidth) width = parent.clientWidth;
			if (!width) width = window.innerWidth || document.documentElement.clientWidth || 1;
			width = width / perView;
			slides.forEach(function (slide, position) {
				var isVisible = position >= index && position < index + perView;
				slide.style.width = width + 'px';
				slide.style.height = 'auto';
				slide.style.display = isVisible ? '' : 'none';
				slide.classList.toggle('swiper-slide-active', position === index);
				slide.classList.toggle('swiper-slide-visible', isVisible);
				slide.classList.toggle('swiper-slide-prev', position === index - 1 || (options.loop && index === 0 && position === slides.length - 1));
				slide.classList.toggle('swiper-slide-next', position === index + 1 || (options.loop && index === slides.length - 1 && position === 0));
				slide.setAttribute('aria-hidden', isVisible ? 'false' : 'true');
			});
			wrapper.style.transform = 'none';
			renderPagination();
			if (dots.length) {
				dots.forEach(function (dot, position) {
					dot.setAttribute('aria-current', position === index ? 'true' : 'false');
				});
			}
		}

		function goTo(next) {
			var end = maxIndex();
			index = options.loop ? (next > end ? 0 : (next < 0 ? end : next)) : Math.min(end, Math.max(0, next));
			update();
		}

		function bindButton(selector, direction) {
			var button = parent.querySelector(selector);
			if (!button) return;
			button.addEventListener('click', function (event) {
				event.preventDefault();
				goTo(index + direction);
			});
			button.addEventListener('keydown', function (event) {
				if (event.key === 'Enter' || event.key === ' ') {
					event.preventDefault();
					goTo(index + direction);
				}
			});
		}

		if (options.arrows) {
			bindButton('.elementor-swiper-button-prev', -1);
			bindButton('.elementor-swiper-button-next', 1);
		}

		if (options.autoplay) {
			timer = window.setInterval(function () { goTo(index + 1); }, options.autoplay);
		}

		window.addEventListener('resize', update);
		update();
	}

	function init() {
		var hero = document.querySelector('.elementor-element-4a7c74d .e-n-carousel');
		var testimonials = document.querySelector('.elementor-element-24fd2e8e .ekit-main-swiper');
		startCarousel(hero, { parentSelector: '.elementor-element-4a7c74d', arrows: true, autoplay: 3000, loop: true });
		startCarousel(testimonials, { parentSelector: '.elementor-element-24fd2e8e', pagination: true, autoplay: 2000, loop: true, breakpoints: true });
	}

	function scheduleInit() {
		// Let companion handlers finish setup, then hand off these captured carousels to the local controller.
		window.setTimeout(init, 500);
	}

	if (document.readyState === 'loading') {
		document.addEventListener('DOMContentLoaded', scheduleInit, { once: true });
	} else {
		scheduleInit();
	}
})();
