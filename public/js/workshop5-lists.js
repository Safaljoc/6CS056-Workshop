const list = document.querySelector('[data-workshop-list]');
const search = list.querySelector('[data-search]');
const status = list.querySelector('[data-status]');
const tableBody = list.querySelector('tbody');
const rowTemplate = list.querySelector('[data-row]');
const previous = list.querySelector('[data-previous]');
const next = list.querySelector('[data-next]');
const pageLabel = list.querySelector('[data-page-label]');
const collection = list.dataset.workshopList;
const pagination = Boolean(pageLabel);
const feeFormat = new Intl.NumberFormat('en-US', {
    minimumFractionDigits: 2,
    maximumFractionDigits: 2,
});

let timer;
let activeRequest;
let currentPage = 1;
let lastPage = 1;
let appliedSearch = '';

function setPagination(busy) {
    if (!pagination) return;

    previous.disabled = busy || currentPage <= 1;
    next.disabled = busy || currentPage >= lastPage;
}

function renderRows(records) {
    const rows = document.createDocumentFragment();

    for (const record of records) {
        const row = rowTemplate.content.cloneNode(true);
        const values = collection === 'courses' ? {
            ...record,
            duration: `${record.duration} weeks`,
            fee: feeFormat.format(record.fee),
            is_active: record.is_active ? 'Yes' : 'No',
        } : record;
        const id = encodeURIComponent(record.id);

        for (const cell of row.querySelectorAll('[data-field]')) {
            cell.textContent = values[cell.dataset.field];
        }

        for (const link of row.querySelectorAll('a')) {
            link.href = link.getAttribute('href').replace('__record__', id);
        }

        const form = row.querySelector('form');
        form.action = form.getAttribute('action').replace('__record__', id);
        rows.append(row);
    }

    if (records.length === 0) {
        const row = rows.appendChild(document.createElement('tr'));
        const cell = row.insertCell();
        cell.colSpan = Number(list.dataset.columns);
        cell.textContent = `No ${collection} found.`;
    }

    tableBody.replaceChildren(rows);
}

async function loadRows(page = 1) {
    activeRequest?.abort();
    const request = new AbortController();
    activeRequest = request;
    setPagination(true);
    status.textContent = `Loading ${collection}…`;

    const url = new URL(list.dataset.endpoint, window.location.href);
    const term = search.value.trim();
    url.searchParams.set('search', term);
    if (pagination) url.searchParams.set('page', page);

    try {
        const response = await fetch(url, {
            headers: { Accept: 'application/json' },
            signal: request.signal,
        });

        if (!response.ok) throw new Error(`HTTP ${response.status}`);

        const data = await response.json();
        if (activeRequest !== request) return;

        const records = data[collection];
        renderRows(records);

        if (pagination) {
            appliedSearch = term;
            currentPage = data.current_page;
            lastPage = data.last_page;
            pageLabel.textContent = `Page ${currentPage} of ${lastPage}`;
        }

        status.textContent = records.length === 0 ? `No ${collection} found.` : '';
    } catch (error) {
        if (error.name === 'AbortError' || activeRequest !== request) return;

        status.textContent = `Could not load ${collection}. Try again or refresh the page.`;
    } finally {
        if (activeRequest === request) {
            activeRequest = undefined;
            setPagination(search.value.trim() !== appliedSearch);
        }
    }
}

search.addEventListener('input', () => {
    clearTimeout(timer);
    activeRequest?.abort();
    activeRequest = undefined;
    setPagination(true);
    status.textContent = '';
    timer = setTimeout(() => loadRows(1), 300);
});

if (pagination) {
    previous.addEventListener('click', () => loadRows(currentPage - 1));
    next.addEventListener('click', () => loadRows(currentPage + 1));
    loadRows();
}
