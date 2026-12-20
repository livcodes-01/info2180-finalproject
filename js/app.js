// js/app.js  (Part 5: AJAX navigation)
// Makes every link in the site load WITHOUT refreshing the browser.

const PAGE_SCRIPTS = {
    'js/users.js': 'initUsersPage',
    'js/contacts.js': 'initContactsPage',
    'notes/notes.js': null,
    'js/contact-details.js': 'initContactDetailsPage'
};

const loadedScripts = new Set(
    Array.from(document.querySelectorAll('script[src]'))
        .map(function (script) { return script.getAttribute('src'); })
);

async function navigateTo(url, addToHistory = true) {
    try {
        const response = await fetch(url);

        const type = response.headers.get('Content-Type') || '';
        if (!response.ok || !type.includes('text/html')) {
            window.location.href = url;
            return;
        }

        const html = await response.text();
        const newPage = new DOMParser().parseFromString(html, 'text/html');


        await swapStylesheets(newPage);

        const scripts = Array.from(newPage.body.querySelectorAll('script[src]'))
            .map(function (script) { return script.getAttribute('src'); });
        newPage.body.querySelectorAll('script').forEach(function (script) { script.remove(); });

        document.title = newPage.title;
        document.body.className = newPage.body.className;
        document.body.replaceChildren(...newPage.body.childNodes);
        window.scrollTo(0, 0);

        if (addToHistory) {
            history.pushState(null, '', response.url);
        }

        await startPageScripts(scripts);
    } catch (error) {
        // Something went wrong (e.g. no connection): load the page the normal way.
        window.location.href = url;
    }
}


async function swapStylesheets(newPage) {
    const wanted = Array.from(newPage.head.querySelectorAll('link[rel="stylesheet"]'))
        .map(function (link) { return link.getAttribute('href'); });
    const current = Array.from(document.head.querySelectorAll('link[rel="stylesheet"]'));
    const currentHrefs = current.map(function (link) { return link.getAttribute('href'); });

    const loading = wanted
        .filter(function (href) { return !currentHrefs.includes(href); })
        .map(function (href) {
            return new Promise(function (resolve) {
                const link = document.createElement('link');
                link.rel = 'stylesheet';
                link.href = href;
                link.onload = resolve;
                link.onerror = resolve;
                document.head.appendChild(link);
            });
        });
    await Promise.all(loading);

    current.forEach(function (link) {
        if (!wanted.includes(link.getAttribute('href'))) {
            link.remove();
        }
    });
}

async function startPageScripts(scripts) {
    for (const src of scripts) {
        if (!loadedScripts.has(src)) {
            loadedScripts.add(src);
            await new Promise(function (resolve) {
                const script = document.createElement('script');
                script.src = src;
                script.onload = resolve;
                script.onerror = resolve;
                document.head.appendChild(script);
            });
        }
    }
    for (const src of scripts) {
        const initName = PAGE_SCRIPTS[src];
        if (initName && typeof window[initName] === 'function') {
            window[initName]();
        }
    }
}

document.addEventListener('click', function (event) {
    const link = event.target.closest('a[href]');
    if (!link) return;


    if (event.button !== 0 || event.ctrlKey || event.metaKey || event.shiftKey || event.altKey) return;
    if (link.target || link.hasAttribute('download')) return;
    const url = new URL(link.href, window.location.href);
    if (url.origin !== window.location.origin) return;
    if (link.getAttribute('href').startsWith('#')) return;

    event.preventDefault(); // stop the normal page load
    navigateTo(url.href);
});

// Make the browser's Back and Forward buttons work too.
window.addEventListener('popstate', function () {
    navigateTo(window.location.href, false);
});