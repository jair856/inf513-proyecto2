import { createApp, h } from 'vue';
import { createPinia } from 'pinia';
import { RouterView } from 'vue-router';
import router from './router/index.js';
import ConfirmDialog from './components/ConfirmDialog.vue';
import AvisosHost from './components/AvisosHost.vue';

import 'bootstrap/dist/css/bootstrap.min.css';
import 'bootstrap-icons/font/bootstrap-icons.css';
import '../css/app.css';

const app = createApp({
    render: () => [h(RouterView), h(ConfirmDialog), h(AvisosHost)],
});
app.use(createPinia());
app.use(router);
app.mount('#app');
