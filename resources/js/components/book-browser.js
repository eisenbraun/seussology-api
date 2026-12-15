import { api } from '../api.js';

export const SORTS = [
    { value: 'title_sort', label: 'Title (A–Z)' },
    { value: '-title_sort', label: 'Title (Z–A)' },
    { value: 'year_published', label: 'Oldest first' },
    { value: '-year_published', label: 'Newest first' },
];

/**
 * Book browser: a cover grid with title search and sorting, using /books query parameters.
 * The search and sort are kept in the page URL so results can be shared.
 */
export default () => ({
    books: [],
    loading: true,
    error: null,
    title: '',
    sort: 'title_sort',
    sorts: SORTS,
    request: 0,

    init() {
        const params = new URLSearchParams(window.location.search);
        this.title = params.get('title') ?? '';
        this.sort = SORTS.some((s) => s.value === params.get('sort')) ? params.get('sort') : 'title_sort';

        this.$watch('title', () => this.load());
        this.$watch('sort', () => this.load());
        this.load();
    },

    async load() {
        const request = ++this.request;
        this.loading = true;
        this.error = null;
        this.syncUrl();

        try {
            const books = await api('/books', { title: this.title.trim(), sort: this.sort });

            if (request === this.request) {
                this.books = books;
            }
        } catch (error) {
            if (request === this.request) {
                this.error = error.message;
            }
        } finally {
            if (request === this.request) {
                this.loading = false;
            }
        }
    },

    syncUrl() {
        const params = new URLSearchParams();
        if (this.title.trim()) params.set('title', this.title.trim());
        if (this.sort !== 'title_sort') params.set('sort', this.sort);

        const query = params.toString();
        window.history.replaceState(null, '', query ? `?${query}` : window.location.pathname);
    },
});
