<template>
  <div class="max-w-6xl mx-auto mt-16 px-6">
    <div class="bg-slate-100 rounded-2xl shadow-xl border border-slate-200 p-10">

      <!-- Header -->
      <div class="flex items-center justify-between mb-10">
        <h2 class="text-3xl font-bold text-slate-800">
          Gestión de Estudiantes
        </h2>
        <div class="h-10 w-10 rounded-xl bg-emerald-100 flex items-center justify-center">
          <svg class="w-6 h-6 text-emerald-600" fill="none" stroke="currentColor" viewBox="0 0 24 24">
            <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2"
              d="M12 14l9-5-9-5-9 5 9 5z" />
          </svg>
        </div>
      </div>

      <!-- Formulario -->
      <div class="bg-slate-200/60 p-8 rounded-xl border border-slate-300 mb-10">
        <div class="grid grid-cols-1 md:grid-cols-2 gap-6 mb-6">

          <input v-model="form.name"
            placeholder="Nombre completo"
            class="w-full bg-white border border-slate-300 text-slate-700 p-4 rounded-xl focus:ring-2 focus:ring-emerald-500 focus:border-emerald-500 outline-none transition"
          />

          <input v-model="form.email"
            placeholder="Email institucional"
            class="w-full bg-white border border-slate-300 text-slate-700 p-4 rounded-xl focus:ring-2 focus:ring-emerald-500 focus:border-emerald-500 outline-none transition"
          />

        </div>

        <div class="flex flex-col md:flex-row gap-6">

          <select v-model="form.course_id"
            class="flex-grow bg-white border border-slate-300 text-slate-700 p-4 rounded-xl focus:ring-2 focus:ring-emerald-500 focus:border-emerald-500 outline-none transition">
            <option value="">Selecciona un curso...</option>
            <option v-for="curso in courses" :key="curso.id" :value="curso.id">
              {{ curso.name }}
            </option>
          </select>

          <button @click="guardar"
            class="bg-emerald-600 hover:bg-emerald-700 text-white font-semibold px-8 py-4 rounded-xl transition shadow-md hover:shadow-lg">
            Guardar
          </button>

        </div>
      </div>

      <!-- Lista -->
      <div class="grid grid-cols-1 md:grid-cols-2 lg:grid-cols-3 gap-6">
        <div v-for="s in students" :key="s.id"
          class="bg-white border border-slate-200 rounded-xl p-6 shadow-sm hover:shadow-md transition">

          <div class="flex items-center justify-between mb-4">
            <div>
              <h3 class="text-lg font-semibold text-slate-800">{{ s.name }}</h3>
              <p class="text-sm text-slate-500">{{ s.email }}</p>
            </div>

            <div class="bg-emerald-100 text-emerald-700 text-xs font-medium px-3 py-1 rounded-full">
              {{ getNombreCurso(s.course_id) }}
            </div>
          </div>

          <div class="flex gap-4 text-sm">
            <button @click="editar(s)"
              class="text-emerald-600 hover:text-emerald-800 font-medium">
              Editar
            </button>

            <button @click="borrar(s.id)"
              class="text-rose-500 hover:text-rose-700 font-medium">
              Eliminar
            </button>
          </div>

        </div>
      </div>

    </div>
  </div>
</template>

<script>
export default {
  data() {
    return {
      students: [],
      courses: [],
      form: { id: null, name: '', email: '', course_id: '' },
      apiStudents: 'http://localhost/api/students',
      apiCourses: 'http://localhost/api/courses'
    };
  },
  methods: {
    async cargarTodo() {
      try {
        const [resS, resC] = await Promise.all([
          fetch(this.apiStudents),
          fetch(this.apiCourses)
        ]);
        this.students = await resS.json();
        this.courses = await resC.json();
      } catch (error) {
        console.error(error);
      }
    },
    getNombreCurso(id) {
      const curso = this.courses.find(c => c.id === id);
      return curso ? curso.name : 'Sin curso';
    },
    async guardar() {
      const metodo = this.form.id ? 'PUT' : 'POST';
      const url = this.form.id
        ? `${this.apiStudents}/${this.form.id}`
        : this.apiStudents;

      await fetch(url, {
        method: metodo,
        headers: {
          'Content-Type': 'application/json',
          'Accept': 'application/json'
        },
        body: JSON.stringify(this.form)
      });

      this.resetForm();
      this.cargarTodo();
    },
    editar(e) { this.form = { ...e }; },
    async borrar(id) {
      if (confirm('¿Baja definitiva?')) {
        await fetch(`${this.apiStudents}/${id}`, { method: 'DELETE' });
        this.cargarTodo();
      }
    },
    resetForm() {
      this.form = { id: null, name: '', email: '', course_id: '' };
    }
  },
  mounted() {
    this.cargarTodo();

    // ESCUCHA EL EVENTO: Cuando detecte 'cursos-actualizados', recarga la lista
    window.addEventListener('cursos-actualizados', () => {
        this.cargarTodo();
    });
}
};
</script>
