<template>
  <div class="max-w-6xl mx-auto mt-16 px-6">
    <div class="bg-slate-100 rounded-2xl shadow-xl border border-slate-200 p-10">

      <!-- Header -->
      <div class="flex items-center justify-between mb-10">
        <h2 class="text-3xl font-bold text-slate-800">
          Gestión de Cursos
        </h2>
        <div class="h-10 w-10 rounded-xl bg-blue-100 flex items-center justify-center">
          <svg class="w-6 h-6 text-blue-600" fill="none" stroke="currentColor" viewBox="0 0 24 24">
            <path stroke-linecap="round" stroke-linejoin="round" stroke-width="1.5"
              d="M12 6.253v13m0-13C10.832 5.477 9.246 5 7.5 5S4.168 5.477 3 6.253v13C4.168 18.477 5.754 18 7.5 18s3.332.477 4.5 1.253m0-13C13.168 5.477 14.754 5 16.5 5c1.747 0 3.332.477 4.5 1.253v13C19.832 18.477 18.247 18 16.5 18c-1.746 0-3.332.477-4.5 1.253" />
          </svg>
        </div>
      </div>

      <!-- Form -->
      <div class="bg-slate-200/60 p-8 rounded-xl border border-slate-300 mb-10">
        <div class="grid grid-cols-1 md:grid-cols-2 gap-6 mb-6">

          <input v-model="form.name"
            placeholder="Nombre del programa"
            class="w-full bg-white border border-slate-300 text-slate-700 p-4 rounded-xl focus:ring-2 focus:ring-blue-500 focus:border-blue-500 outline-none transition"
          />

          <input v-model="form.description"
            placeholder="Descripción breve"
            class="w-full bg-white border border-slate-300 text-slate-700 p-4 rounded-xl focus:ring-2 focus:ring-blue-500 focus:border-blue-500 outline-none transition"
          />

        </div>

        <button @click="guardar"
          class="w-full bg-blue-600 hover:bg-blue-700 text-white font-semibold py-4 rounded-xl transition shadow-md hover:shadow-lg">
          {{ editando ? 'Actualizar curso' : 'Crear curso' }}
        </button>
      </div>

      <!-- Lista -->
      <div class="grid gap-6">
        <div v-for="c in courses" :key="c.id"
          class="bg-white border border-slate-200 rounded-xl p-6 shadow-sm hover:shadow-md transition flex justify-between items-center">

          <div>
            <h3 class="text-lg font-semibold text-slate-800">{{ c.name }}</h3>
            <p class="text-sm text-slate-500">{{ c.description }}</p>
          </div>

          <div class="flex gap-4 text-sm">
            <button @click="editar(c)"
              class="text-blue-600 hover:text-blue-800 font-medium">
              Editar
            </button>

            <button @click="borrar(c.id)"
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
      courses: [],
      form: { id: null, name: '', description: '' },
      editando: false,
      apiBase: 'http://localhost/api/courses'
    };
  },
  methods: {
    async cargarCursos() {
      const res = await fetch(this.apiBase);
      this.courses = await res.json();
    },
    async guardar() {
    const method = this.editando ? 'PUT' : 'POST';
    const url = this.editando ? `${this.apiBase}/${this.form.id}` : this.apiBase;
    
    const res = await fetch(url, {
        method,
        headers: { 'Content-Type': 'application/json', 'Accept': 'application/json' },
        body: JSON.stringify(this.form)
      });

    if (res.ok) {
        this.resetForm();
        this.cargarCursos();
        
        // LANZA EL EVENTO: Avisamos a toda la aplicación que los cursos han cambiado
        window.dispatchEvent(new CustomEvent('cursos-actualizados'));
    }
},
    editar(curso) {
      this.form = { ...curso };
      this.editando = true;
    },
    async borrar(id) {
      if (confirm('¿Seguro?')) {
        await fetch(`${this.apiBase}/${id}`, { method: 'DELETE' });
        this.cargarCursos();
      }
    },
    resetForm() {
      this.form = { id: null, name: '', description: '' };
      this.editando = false;
    }
  },
  mounted() { this.cargarCursos(); }
};
</script>
