@php
    $prerenderTargets = [];
    $currentPath = '/'.ltrim(request()->path(), '/');

    if (Auth::check()) {
        $authRole = Auth::user()?->role;
        if ($authRole === 'provider') {
            $prerenderTargets = [
                route('provider.dogs', [], false),
                route('provider.dashboard', [], false),
                route('provider.applications', [], false),
                route('provider.profile', [], false),
                route('home', [], false),
            ];
        } elseif ($authRole === 'admin') {
            $prerenderTargets = [
                route('admin.dogs', [], false),
                route('admin.users', [], false),
                route('admin.applications', [], false),
                route('admin.logs', [], false),
                route('admin.dashboard', [], false),
            ];
        } else {
            $prerenderTargets = [
                route('client.dogs', [], false),
                route('client.dashboard', [], false),
                route('client.adoption', [], false),
                route('client.map', [], false),
                route('client.profile', [], false),
                route('home', [], false),
            ];
        }
    } else {
        $prerenderTargets = [
            route('home', [], false),
            route('login', [], false),
            route('register', [], false),
        ];
    }

    $prerenderTargets = array_values(array_unique(array_filter(
        $prerenderTargets,
        static fn (string $path): bool => '/'.ltrim($path, '/') !== $currentPath
    )));
@endphp
<script defer src="{{ asset('js/site-translator.js') }}?v={{ @filemtime(public_path('js/site-translator.js')) ?: 1 }}"></script>
<script>
    (function () {
        const priorityUrls = @json($prerenderTargets);
        const supportsSpeculation = typeof HTMLScriptElement !== 'undefined'
            && typeof HTMLScriptElement.supports === 'function'
            && HTMLScriptElement.supports('speculationrules');
        let refreshTimer = null;

        function injectSpeculationRules() {
            if (!supportsSpeculation || document.prerendering) {
                return;
            }
            const existing = document.getElementById('app-speculation-rules');
            if (existing) {
                existing.remove();
            }

            const rules = {
                prerender: [
                    ...(priorityUrls.length > 0 ? [{
                        source: 'list',
                        urls: priorityUrls,
                        eagerness: 'eager'
                    }] : []),
                    {
                        where: {
                            and: [
                                { href_matches: '/*' },
                                { not: { href_matches: '/*logout*' } },
                                { not: { href_matches: '/*/notifications*' } },
                                { not: { href_matches: '/auth/*' } },
                                { not: { selector_matches: '[target=_blank], [download]' } }
                            ]
                        },
                        eagerness: 'moderate'
                    }
                ]
            };

            const script = document.createElement('script');
            script.id = 'app-speculation-rules';
            script.type = 'speculationrules';
            script.textContent = JSON.stringify(rules);
            document.head.appendChild(script);
        }

        window.refreshAppPrerenders = function () {
            if (!supportsSpeculation) {
                return;
            }
            const existing = document.getElementById('app-speculation-rules');
            if (existing) {
                existing.remove();
            }
            clearTimeout(refreshTimer);
            refreshTimer = setTimeout(injectSpeculationRules, 180);
        };

        // Automatically discard & refresh prerendered pages whenever any write request succeeds
        if (typeof window.fetch === 'function' && !window.__appFetchWrapped) {
            window.__appFetchWrapped = true;
            const nativeFetch = window.fetch.bind(window);
            window.fetch = function (input, init) {
                const method = String((init && init.method) || (input && input.method) || 'GET').toUpperCase();
                const promise = nativeFetch(input, init);
                if (method !== 'GET' && method !== 'HEAD') {
                    promise.then(function (res) {
                        if (res && res.ok) {
                            window.refreshAppPrerenders();
                        }
                    }).catch(function () {});
                }
                return promise;
            };
        }

        document.addEventListener('submit', function () {
            const existing = document.getElementById('app-speculation-rules');
            if (existing) {
                existing.remove();
            }
        }, true);

        function schedulePrerender() {
            if (document.prerendering) {
                document.addEventListener('prerenderingchange', function () {
                    setTimeout(injectSpeculationRules, 120);
                }, { once: true });
                return;
            }
            if (document.readyState === 'complete') {
                setTimeout(injectSpeculationRules, 80);
            } else {
                window.addEventListener('load', function () {
                    setTimeout(injectSpeculationRules, 80);
                }, { once: true });
            }
        }

        if (supportsSpeculation) {
            schedulePrerender();
        } else {
            // Fallback for Safari/Firefox: start prefetching on pointerdown/touchstart (zero hover storm)
            const warmed = new Set();
            document.addEventListener('pointerdown', function (e) {
                const anchor = e.target && e.target.closest ? e.target.closest('a[href]') : null;
                if (!anchor || anchor.target === '_blank' || anchor.hasAttribute('download')) {
                    return;
                }
                const href = anchor.getAttribute('href') || '';
                if (!href || href.startsWith('#') || href.startsWith('javascript:')) {
                    return;
                }
                try {
                    const url = new URL(anchor.href, window.location.origin);
                    if (url.origin !== window.location.origin || url.href === window.location.href) {
                        return;
                    }
                    if (warmed.has(url.href) || url.pathname.includes('logout') || url.pathname.includes('notifications')) {
                        return;
                    }
                    warmed.add(url.href);
                    const link = document.createElement('link');
                    link.rel = 'prefetch';
                    link.as = 'document';
                    link.href = url.href;
                    document.head.appendChild(link);
                } catch (_) {}
            }, true);
        }
    })();
</script>
