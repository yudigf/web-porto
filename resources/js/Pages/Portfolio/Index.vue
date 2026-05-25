<template>
  <Head title="Portfolio — Senior Backend Engineer" />

  <div class="relative min-h-screen bg-gray-950 text-gray-300 font-sans antialiased selection:bg-emerald-500/30 selection:text-emerald-200 overflow-x-hidden">

    <!-- Background Blobs -->
    <div class="pointer-events-none fixed inset-0 z-0 overflow-hidden">
      <div class="absolute -top-40 -left-40 h-[600px] w-[600px] rounded-full bg-emerald-500/10 blur-[120px] animate-blob"></div>
      <div class="absolute top-1/3 -right-40 h-[500px] w-[500px] rounded-full bg-cyan-500/8 blur-[100px] animate-blob animation-delay-2000"></div>
      <div class="absolute -bottom-40 left-1/3 h-[500px] w-[500px] rounded-full bg-teal-500/8 blur-[110px] animate-blob animation-delay-4000"></div>
    </div>

    <!-- Grain Overlay -->
    <div class="pointer-events-none fixed inset-0 z-[1] opacity-[0.015]" style="background-image: url('data:image/svg+xml,%3Csvg viewBox=%220 0 256 256%22 xmlns=%22http://www.w3.org/2000/svg%22%3E%3Cfilter id=%22noise%22%3E%3CfeTurbulence type=%22fractalNoise%22 baseFrequency=%220.9%22 numOctaves=%224%22 stitchTiles=%22stitch%22/%3E%3C/filter%3E%3Crect width=%22100%25%22 height=%22100%25%22 filter=%22url(%23noise)%22/%3E%3C/svg%3E');"></div>

    <!-- Navbar -->
    <nav class="sticky top-0 z-50 border-b border-white/5 bg-gray-950/60 backdrop-blur-xl">
      <div class="mx-auto max-w-6xl px-6 lg:px-8">
        <div class="flex h-16 items-center justify-between">
          <a href="#" class="text-lg font-bold tracking-tight bg-gradient-to-r from-emerald-400 to-cyan-400 bg-clip-text text-transparent">
            DevPorto.
          </a>
          <div class="flex items-center gap-1">
            <a v-for="link in navLinks" :key="link.id" :href="'#' + link.id"
              class="px-3 py-2 text-xs font-semibold uppercase tracking-widest text-gray-500 transition-colors hover:text-emerald-400 rounded-md hover:bg-white/5"
            >{{ link.label }}</a>
          </div>
        </div>
      </div>
    </nav>

    <!-- Main Content -->
    <main class="relative z-10">

      <!-- ═══════════════════ HERO ═══════════════════ -->
      <section class="relative mx-auto max-w-6xl px-6 lg:px-8 pt-28 pb-24 md:pt-36 md:pb-32">
        <div class="flex items-center gap-3 mb-8">
          <span class="relative flex h-2.5 w-2.5">
            <span class="absolute inline-flex h-full w-full animate-ping rounded-full bg-emerald-400 opacity-75"></span>
            <span class="relative inline-flex h-2.5 w-2.5 rounded-full bg-emerald-500"></span>
          </span>
          <span class="text-xs font-semibold uppercase tracking-widest text-emerald-400/80">Available for hire</span>
        </div>

        <h1 class="text-5xl sm:text-6xl md:text-7xl lg:text-8xl font-black tracking-tight leading-[0.9] text-white">
          Senior<br/>
          <span class="bg-gradient-to-r from-emerald-400 via-teal-400 to-cyan-400 bg-clip-text text-transparent">Backend</span><br/>
          Engineer<span class="text-emerald-400">.</span>
        </h1>

        <p class="mt-8 max-w-lg text-base md:text-lg leading-relaxed text-gray-400">
          I design and build robust, scalable, and high-performance server-side architectures. 
          Passionate about clean code, RESTful APIs, and cloud-native infrastructure.
        </p>

        <div class="mt-10 flex flex-wrap gap-4">
          <a href="#projects" class="group relative inline-flex items-center gap-2 overflow-hidden rounded-xl bg-gradient-to-r from-emerald-500 to-cyan-500 px-7 py-3.5 text-sm font-semibold text-gray-950 shadow-lg shadow-emerald-500/25 transition-all hover:shadow-emerald-500/40 hover:scale-[1.02] active:scale-[0.98]">
            <span>View Projects</span>
            <svg class="h-4 w-4 transition-transform group-hover:translate-x-0.5" fill="none" viewBox="0 0 24 24" stroke="currentColor"><path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M17 8l4 4m0 0l-4 4m4-4H3"/></svg>
          </a>
          <a href="#contact" class="inline-flex items-center gap-2 rounded-xl border border-white/10 bg-white/5 px-7 py-3.5 text-sm font-semibold text-gray-300 backdrop-blur-sm transition-all hover:bg-white/10 hover:border-white/20 hover:text-white active:scale-[0.98]">
            Get in Touch
          </a>
        </div>
      </section>

      <!-- ═══════════════════ SKILLS ═══════════════════ -->
      <section id="skills" class="relative py-24 scroll-mt-20">
        <div class="absolute inset-0 bg-gradient-to-b from-transparent via-emerald-500/[0.02] to-transparent"></div>
        <div class="relative mx-auto max-w-6xl px-6 lg:px-8">

          <div class="mb-14">
            <span class="text-xs font-bold uppercase tracking-widest text-emerald-400/70">What I work with</span>
            <h2 class="mt-3 text-3xl md:text-4xl font-bold text-white tracking-tight">Technical Arsenal</h2>
          </div>

          <div class="grid grid-cols-1 sm:grid-cols-2 lg:grid-cols-3 gap-6">
            <div 
              v-for="(categorySkills, category) in skills" 
              :key="category" 
              class="group rounded-2xl border border-white/[0.06] bg-white/[0.02] p-6 backdrop-blur-sm transition-all duration-300 hover:border-emerald-500/20 hover:bg-emerald-500/[0.03] hover:shadow-lg hover:shadow-emerald-500/5"
            >
              <div class="mb-5 flex items-center gap-3">
                <div class="flex h-9 w-9 items-center justify-center rounded-lg bg-emerald-500/10 text-emerald-400">
                  <svg v-if="category === 'backend'" class="h-4 w-4" fill="none" viewBox="0 0 24 24" stroke="currentColor"><path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M5 12h14M5 12a2 2 0 01-2-2V6a2 2 0 012-2h14a2 2 0 012 2v4a2 2 0 01-2 2M5 12a2 2 0 00-2 2v4a2 2 0 002 2h14a2 2 0 002-2v-4a2 2 0 00-2-2"/></svg>
                  <svg v-else-if="category === 'frontend'" class="h-4 w-4" fill="none" viewBox="0 0 24 24" stroke="currentColor"><path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M9.75 17L9 20l-1 1h8l-1-1-.75-3M3 13h18M5 17h14a2 2 0 002-2V5a2 2 0 00-2-2H5a2 2 0 00-2 2v10a2 2 0 002 2z"/></svg>
                  <svg v-else class="h-4 w-4" fill="none" viewBox="0 0 24 24" stroke="currentColor"><path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M19.428 15.428a2 2 0 00-1.022-.547l-2.387-.477a6 6 0 00-3.86.517l-.318.158a6 6 0 01-3.86.517L6.05 15.21a2 2 0 00-1.806.547M8 4h8l-1 1v5.172a2 2 0 00.586 1.414l5 5c1.26 1.26.367 3.414-1.415 3.414H4.828c-1.782 0-2.674-2.154-1.414-3.414l5-5A2 2 0 009 10.172V5L8 4z"/></svg>
                </div>
                <h3 class="text-sm font-bold uppercase tracking-wider text-gray-200">{{ category }}</h3>
              </div>
              <div class="flex flex-wrap gap-2">
                <span 
                  v-for="skill in categorySkills" 
                  :key="skill.id"
                  class="inline-flex items-center rounded-full border border-emerald-500/20 bg-emerald-500/10 px-3 py-1.5 text-xs font-medium text-emerald-400 transition-all duration-200 hover:border-emerald-500/40 hover:bg-emerald-500/15 hover:text-emerald-300 cursor-default"
                >
                  {{ skill.name }}
                </span>
              </div>
            </div>
          </div>
        </div>
      </section>

      <!-- ═══════════════════ PROJECTS ═══════════════════ -->
      <section id="projects" class="relative py-24 scroll-mt-20">
        <div class="relative mx-auto max-w-6xl px-6 lg:px-8">

          <div class="mb-14">
            <span class="text-xs font-bold uppercase tracking-widest text-emerald-400/70">Selected work</span>
            <h2 class="mt-3 text-3xl md:text-4xl font-bold text-white tracking-tight">Featured Projects</h2>
          </div>

          <!-- Project Cards -->
          <div v-if="projects.length" class="grid grid-cols-1 md:grid-cols-2 gap-6">
            <div 
              v-for="project in projects" 
              :key="project.id" 
              class="group relative flex flex-col overflow-hidden rounded-2xl border border-white/[0.06] bg-white/[0.02] backdrop-blur-sm transition-all duration-300 hover:-translate-y-1 hover:border-emerald-500/20 hover:shadow-xl hover:shadow-emerald-500/10"
            >
              <!-- Card Content -->
              <div class="flex flex-1 flex-col p-7">
                <div class="mb-auto">
                  <h3 class="text-xl font-bold text-white transition-colors group-hover:text-emerald-400">
                    {{ project.title }}
                  </h3>
                  <p class="mt-3 text-sm leading-relaxed text-gray-400 line-clamp-3">
                    {{ project.summary }}
                  </p>
                </div>
                <div class="mt-6 flex flex-wrap gap-1.5">
                  <span 
                    v-for="skill in project.skills" 
                    :key="skill.id"
                    class="inline-flex items-center rounded-md border border-white/[0.06] bg-white/5 px-2 py-0.5 text-[11px] font-medium text-gray-400"
                  >
                    {{ skill.name }}
                  </span>
                </div>
              </div>
              <!-- Card Footer -->
              <div class="flex items-center gap-4 border-t border-white/[0.06] px-7 py-4">
                <a v-if="project.repo_url" :href="project.repo_url" target="_blank" rel="noopener noreferrer" class="inline-flex items-center gap-1.5 text-xs font-medium text-gray-500 transition-colors hover:text-emerald-400">
                  <svg class="h-3.5 w-3.5" fill="currentColor" viewBox="0 0 24 24"><path d="M12 0c-6.626 0-12 5.373-12 12 0 5.302 3.438 9.8 8.207 11.387.599.111.793-.261.793-.577v-2.234c-3.338.726-4.033-1.416-4.033-1.416-.546-1.387-1.333-1.756-1.333-1.756-1.089-.745.083-.729.083-.729 1.205.084 1.839 1.237 1.839 1.237 1.07 1.834 2.807 1.304 3.492.997.107-.775.418-1.305.762-1.604-2.665-.305-5.467-1.334-5.467-5.931 0-1.311.469-2.381 1.236-3.221-.124-.303-.535-1.524.117-3.176 0 0 1.008-.322 3.301 1.23.957-.266 1.983-.399 3.003-.404 1.02.005 2.047.138 3.006.404 2.291-1.552 3.297-1.23 3.297-1.23.653 1.653.242 2.874.118 3.176.77.84 1.235 1.911 1.235 3.221 0 4.609-2.807 5.624-5.479 5.921.43.372.823 1.102.823 2.222v3.293c0 .319.192.694.801.576 4.765-1.589 8.199-6.086 8.199-11.386 0-6.627-5.373-12-12-12z"/></svg>
                  Source
                </a>
                <a v-if="project.live_url" :href="project.live_url" target="_blank" rel="noopener noreferrer" class="inline-flex items-center gap-1.5 text-xs font-medium text-gray-500 transition-colors hover:text-emerald-400">
                  <svg class="h-3.5 w-3.5" fill="none" viewBox="0 0 24 24" stroke="currentColor"><path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M10 6H6a2 2 0 00-2 2v10a2 2 0 002 2h10a2 2 0 002-2v-4M14 4h6m0 0v6m0-6L10 14"/></svg>
                  Live Demo
                </a>
              </div>
            </div>
          </div>

          <!-- Empty State -->
          <div v-else class="flex flex-col items-center justify-center rounded-2xl border border-dashed border-white/10 bg-white/[0.01] px-8 py-20 text-center backdrop-blur-sm">
            <div class="mb-5 flex h-16 w-16 items-center justify-center rounded-2xl bg-emerald-500/10">
              <svg class="h-7 w-7 text-emerald-400" fill="none" viewBox="0 0 24 24" stroke="currentColor"><path stroke-linecap="round" stroke-linejoin="round" stroke-width="1.5" d="M19.5 14.25v-2.625a3.375 3.375 0 00-3.375-3.375h-1.5A1.125 1.125 0 0113.5 7.125v-1.5a3.375 3.375 0 00-3.375-3.375H8.25m0 12.75h7.5m-7.5 3H12M10.5 2.25H5.625c-.621 0-1.125.504-1.125 1.125v17.25c0 .621.504 1.125 1.125 1.125h12.75c.621 0 1.125-.504 1.125-1.125V11.25a9 9 0 00-9-9z"/></svg>
            </div>
            <h3 class="text-lg font-semibold text-gray-300">Projects are being updated</h3>
            <p class="mt-2 max-w-sm text-sm text-gray-500">I'm currently curating my best work. Check back soon to see what I've been building.</p>
          </div>

        </div>
      </section>

      <!-- ═══════════════════ CONTACT ═══════════════════ -->
      <section id="contact" class="relative py-24 scroll-mt-20">
        <div class="absolute inset-0 bg-gradient-to-t from-transparent via-emerald-500/[0.02] to-transparent"></div>
        <div class="relative mx-auto max-w-2xl px-6 lg:px-8">

          <div class="mb-14 text-center">
            <span class="text-xs font-bold uppercase tracking-widest text-emerald-400/70">Get in touch</span>
            <h2 class="mt-3 text-3xl md:text-4xl font-bold text-white tracking-tight">Let's Build Something</h2>
            <p class="mt-4 text-gray-400">Have a challenging backend problem or a project idea? Drop me a message.</p>
          </div>

          <!-- Glassmorphism Card -->
          <div class="rounded-2xl border border-white/10 bg-white/5 p-8 md:p-10 shadow-2xl shadow-black/20 backdrop-blur-md">

            <!-- Success Message -->
            <div v-if="form.wasSuccessful" class="mb-8 flex items-center gap-3 rounded-xl border border-emerald-500/20 bg-emerald-500/10 px-5 py-4 text-sm text-emerald-400">
              <svg class="h-5 w-5 flex-shrink-0" fill="none" viewBox="0 0 24 24" stroke="currentColor"><path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M9 12l2 2 4-4m6 2a9 9 0 11-18 0 9 9 0 0118 0z"/></svg>
              Message received! I'll get back to you shortly.
            </div>

            <form @submit.prevent="submit" class="space-y-5">
              <div class="grid grid-cols-1 gap-5 sm:grid-cols-2">
                <!-- Name -->
                <div>
                  <label for="name" class="mb-2 block text-xs font-semibold uppercase tracking-wider text-gray-400">Name</label>
                  <input 
                    id="name" 
                    v-model="form.sender_name" 
                    type="text" 
                    placeholder="John Doe"
                    :disabled="form.processing"
                    class="w-full rounded-xl border border-white/10 bg-white/5 px-4 py-3 text-sm text-white placeholder-gray-600 outline-none transition-all duration-200 focus:border-emerald-500/50 focus:bg-white/[0.07] focus:ring-2 focus:ring-emerald-500/20 disabled:opacity-50"
                  >
                  <p v-if="form.errors.sender_name" class="mt-1.5 text-xs text-red-400">{{ form.errors.sender_name }}</p>
                </div>
                <!-- Email -->
                <div>
                  <label for="email" class="mb-2 block text-xs font-semibold uppercase tracking-wider text-gray-400">Email</label>
                  <input 
                    id="email" 
                    v-model="form.sender_email" 
                    type="email" 
                    placeholder="john@example.com"
                    :disabled="form.processing"
                    class="w-full rounded-xl border border-white/10 bg-white/5 px-4 py-3 text-sm text-white placeholder-gray-600 outline-none transition-all duration-200 focus:border-emerald-500/50 focus:bg-white/[0.07] focus:ring-2 focus:ring-emerald-500/20 disabled:opacity-50"
                  >
                  <p v-if="form.errors.sender_email" class="mt-1.5 text-xs text-red-400">{{ form.errors.sender_email }}</p>
                </div>
              </div>
              <!-- Message -->
              <div>
                <label for="message" class="mb-2 block text-xs font-semibold uppercase tracking-wider text-gray-400">Message</label>
                <textarea 
                  id="message" 
                  v-model="form.message" 
                  rows="5" 
                  placeholder="Tell me about your project..."
                  :disabled="form.processing"
                  class="w-full resize-none rounded-xl border border-white/10 bg-white/5 px-4 py-3 text-sm text-white placeholder-gray-600 outline-none transition-all duration-200 focus:border-emerald-500/50 focus:bg-white/[0.07] focus:ring-2 focus:ring-emerald-500/20 disabled:opacity-50"
                ></textarea>
                <p v-if="form.errors.message" class="mt-1.5 text-xs text-red-400">{{ form.errors.message }}</p>
              </div>
              <!-- Submit -->
              <button 
                type="submit" 
                :disabled="form.processing"
                class="group relative w-full overflow-hidden rounded-xl bg-gradient-to-r from-emerald-500 to-cyan-500 px-8 py-4 text-sm font-bold text-gray-950 shadow-lg shadow-emerald-500/25 transition-all duration-300 hover:shadow-emerald-500/40 hover:scale-[1.01] active:scale-[0.99] disabled:opacity-70 disabled:hover:scale-100"
              >
                <span class="absolute inset-0 bg-gradient-to-r from-emerald-400 to-cyan-400 opacity-0 transition-opacity duration-300 group-hover:opacity-100"></span>
                <span class="relative inline-flex items-center justify-center gap-2">
                  <svg v-if="form.processing" class="h-4 w-4 animate-spin" xmlns="http://www.w3.org/2000/svg" fill="none" viewBox="0 0 24 24"><circle class="opacity-25" cx="12" cy="12" r="10" stroke="currentColor" stroke-width="4"/><path class="opacity-75" fill="currentColor" d="M4 12a8 8 0 018-8V0C5.373 0 0 5.373 0 12h4zm2 5.291A7.962 7.962 0 014 12H0c0 3.042 1.135 5.824 3 7.938l3-2.647z"/></svg>
                  {{ form.processing ? 'Sending...' : 'Send Message' }}
                </span>
              </button>
            </form>
          </div>
        </div>
      </section>
    </main>

    <!-- Footer -->
    <footer class="relative z-10 border-t border-white/5 py-8">
      <div class="mx-auto max-w-6xl px-6 lg:px-8 text-center text-xs text-gray-600">
        &copy; {{ new Date().getFullYear() }} DevPorto. Crafted with Laravel, Vue.js &amp; Tailwind CSS.
      </div>
    </footer>
  </div>
</template>

<script setup>
import { Head, useForm } from '@inertiajs/vue3';

const props = defineProps({
    projects: {
        type: Array,
        required: true,
    },
    skills: {
        type: Object,
        required: true,
    },
});

const navLinks = [
    { id: 'skills', label: 'Skills' },
    { id: 'projects', label: 'Projects' },
    { id: 'contact', label: 'Contact' },
];

const form = useForm({
    sender_name: '',
    sender_email: '',
    message: '',
});

const submit = () => {
    form.post('/contact', {
        preserveScroll: true,
        onSuccess: () => form.reset(),
    });
};
</script>

<style scoped>
@keyframes blob {
    0%, 100% { transform: translate(0, 0) scale(1); }
    25% { transform: translate(30px, -50px) scale(1.1); }
    50% { transform: translate(-20px, 20px) scale(0.95); }
    75% { transform: translate(20px, 40px) scale(1.05); }
}
.animate-blob {
    animation: blob 20s ease-in-out infinite;
}
.animation-delay-2000 {
    animation-delay: 7s;
}
.animation-delay-4000 {
    animation-delay: 14s;
}
</style>
