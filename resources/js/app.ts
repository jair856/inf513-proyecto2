import { createApp } from 'vue';
import { createPinia } from 'pinia';
import router from './router/index.js';

import 'bootstrap/dist/css/bootstrap.min.css';
import 'bootstrap-icons/font/bootstrap-icons.css';
import '../css/app.css';

const App = {
    template: '<router-view></router-view>',
};

const app = createApp(App);
app.use(createPinia());
app.use(router);
app.mount('#app');
