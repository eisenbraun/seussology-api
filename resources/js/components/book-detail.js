import { api } from '../api.js';

/**
 * Book page: the book with its stories, characters and quotes.
 */
export default (id) => ({
    id,
    loading: true,
    notFound: false,
    error: null,
    book: null,
    stories: [],
    characters: [],
    quotes: [],

    async init() {
        try {
            [this.book, this.stories, this.characters, this.quotes] = await Promise.all([
                api(`/books/${id}`),
                api(`/books/${id}/stories`),
                api(`/books/${id}/characters`),
                api(`/books/${id}/quotes`),
            ]);
            document.title = `${this.book.title} · Seussology`;
        } catch (error) {
            this.notFound = error.status === 404;
            this.error = error.message;
        } finally {
            this.loading = false;
        }
    },
});
