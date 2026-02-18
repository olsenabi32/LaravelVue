import './bootstrap';
import { createApp } from 'vue';

// Importa tus componentes reales de la práctica final
import Courses from './components/Courses.vue';
import Students from './components/Students.vue';

const app = createApp({});

// Regístralos con los nombres que usarás en Blade
app.component('courses-component', Courses);
app.component('students-component', Students);

app.mount('#app');