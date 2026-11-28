(() => {
	const reducedMotion = window.matchMedia('(prefers-reduced-motion: reduce)');
	const heroes = Array.from(document.querySelectorAll('.byh-hero'))
		.filter((hero) => hero.querySelector('.byh-video'));

	if (!heroes.length || reducedMotion.matches) {
		return;
	}

	let mounted = false;
	const mount = () => {
		if (mounted || reducedMotion.matches || typeof window.YT?.Player !== 'function') {
			return;
		}
		mounted = true;

		for (const hero of heroes) {
			const template = hero.querySelector('.byh-video');
			const frame = template.content.firstElementChild.cloneNode(true);
			const url = new URL(frame.src);
			url.searchParams.set('origin', window.location.origin);
			frame.src = url.href;
			template.after(frame);

			let stopped = false;
			const stop = () => {
				if (stopped) {
					return;
				}
				stopped = true;
				player.destroy();
			};

			const updateVisibility = (state) => {
				if (stopped) {
					return;
				}
				const playing = state === 1;
				frame.classList.toggle('byh-playing', playing);
			};

			const player = new window.YT.Player(frame, {
				events: {
					onReady({ target }) {
						if (!stopped) {
							target.mute();
							const state = target.getPlayerState();
							updateVisibility(state);
							if (state !== 1) {
								target.playVideo();
							}
						}
					},
					onStateChange: ({ data }) => updateVisibility(data),
					onAutoplayBlocked: stop,
					onError: stop,
				},
			});

			reducedMotion.addEventListener('change', (event) => {
				if (event.matches) {
					stop();
				}
			});
		}
	};

	mount();
	if (mounted) {
		return;
	}

	const apiUrl = 'https://www.youtube.com/iframe_api';
	const hasApiScript = Array.from(document.scripts).some((script) =>
		/^https?:\/\/(?:www\.)?youtube\.com\/(?:iframe_api|player_api)(?:[?#]|$)/.test(script.src)
	);
	if (!hasApiScript) {
		const script = document.createElement('script');
		script.src = apiUrl;
		script.async = true;
		document.head.append(script);
	}

	// Forester and other plugins can register their own YouTube readiness callback.
	const readinessCheck = window.setInterval(() => {
		mount();
		if (mounted || reducedMotion.matches) {
			window.clearInterval(readinessCheck);
		}
	}, 100);
	window.setTimeout(() => window.clearInterval(readinessCheck), 20000);
})();
