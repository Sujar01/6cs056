document.querySelectorAll('[data-search-list]').forEach((section) => {
    const students = section.dataset.searchList === 'students';
    const input = section.querySelector('input[type="search"]');
    const results = section.querySelector('[data-results]');
    const template = section.querySelector('template[data-row]');
    const previous = section.querySelector('#student-previous');
    const next = section.querySelector('#student-next');
    const label = section.querySelector('#student-page');
    let currentPage = 1;
    let lastPage = 1;
    let pending;
    let timer;

    function showMessage(message) {
        const row = document.createElement('tr');
        const cell = document.createElement('td');
        cell.colSpan = students ? 5 : 7;
        cell.textContent = message;
        row.append(cell);
        results.replaceChildren(row);
    }

    function renderRows(records) {
        if (!records.length) {
            showMessage(students ? 'No students found.' : 'No courses found.');
            return;
        }
        const rows = records.map((record) => {
            const row = template.content.firstElementChild.cloneNode(true);
            row.querySelectorAll('[data-field]').forEach((cell) => {
                const value = record[cell.dataset.field];
                const format = cell.dataset.format;
                cell.textContent = format === 'weeks' ? value + ' weeks'
                    : format === 'fee' ? Number(value).toFixed(2)
                    : format === 'boolean' ? (value ? 'Yes' : 'No')
                    : value ?? '';
            });
            row.querySelectorAll('[data-link]').forEach((link) => {
                link.href = section.dataset[link.dataset.link].replace('__id__', record.id);
            });
            const form = row.querySelector('form');
            form.action = section.dataset.delete.replace('__id__', record.id);
            return row;
        });
        results.replaceChildren(...rows);
    }

    async function load(page = 1) {
        pending?.abort();
        const controller = new AbortController();
        pending = controller;
        const url = new URL(section.dataset.url);
        url.searchParams.set('search', input.value);
        if (students) url.searchParams.set('page', page);
        try {
            const response = await fetch(url, {
                headers: { Accept: 'application/json' },
                signal: controller.signal,
            });
            if (!response.ok) throw new Error('Request failed');
            const data = await response.json();
            if (controller.signal.aborted) return;
            renderRows(students ? data.students : data);
            if (students) {
                currentPage = data.current_page;
                lastPage = data.last_page;
                previous.disabled = currentPage <= 1;
                next.disabled = currentPage >= lastPage;
                label.textContent = 'Page ' + currentPage;
            }
        } catch (error) {
            if (error.name === 'AbortError') return;
            showMessage(students ? 'Unable to load students.' : 'Unable to load courses.');
            if (students) previous.disabled = next.disabled = true;
        }
    }

    input.addEventListener('input', () => {
        clearTimeout(timer);
        pending?.abort();
        timer = setTimeout(() => load(1), 300);
    });
    if (students) {
        previous.addEventListener('click', () => {
            if (currentPage > 1) load(currentPage - 1);
        });
        next.addEventListener('click', () => {
            if (currentPage < lastPage) load(currentPage + 1);
        });
        load(1);
    }
});
