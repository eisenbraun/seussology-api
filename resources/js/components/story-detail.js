import { api } from '../api.js';

/**
 * Story page: the story, the book that contains it, its characters and its quotes.
 */
export default (id) => ({
    id,
    loading: true,
    notFound: false,
    error: null,
    story: null,
    characters: [],
    quotes: [],

    async init() {
        try {
            [this.story, this.characters, this.quotes] = await Promise.all([
                api(`/stories/${id}`),
                api(`/stories/${id}/characters`),
                api(`/stories/${id}/quotes`),
            ]);
            document.title = `${this.story.title} · Seussology`;
        } catch (error) {
            this.notFound = error.status === 404;
            this.error = error.message;
        } finally {
            this.loading = false;
        }
    },
});
