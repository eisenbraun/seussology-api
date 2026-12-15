import { api } from '../api.js';

/**
 * Story page: the story, the book that contains it, and its quotes.
 */
export default (id) => ({
    id,
    loading: true,
    notFound: false,
    error: null,
    story: null,
    quotes: [],

    async init() {
        try {
            [this.story, this.quotes] = await Promise.all([api(`/stories/${id}`), api(`/stories/${id}/quotes`)]);
            document.title = `${this.story.title} · Seussology`;
        } catch (error) {
            this.notFound = error.status === 404;
            this.error = error.message;
        } finally {
            this.loading = false;
        }
    },
});
