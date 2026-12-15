import Alpine from 'alpinejs';
import bookBrowser from './components/book-browser.js';
import bookDetail from './components/book-detail.js';
import randomBook from './components/random-book.js';
import storyDetail from './components/story-detail.js';

Alpine.data('randomBook', randomBook);
Alpine.data('bookBrowser', bookBrowser);
Alpine.data('bookDetail', bookDetail);
Alpine.data('storyDetail', storyDetail);

window.Alpine = Alpine;
Alpine.start();
