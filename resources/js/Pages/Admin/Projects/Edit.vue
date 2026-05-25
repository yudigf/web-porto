<script setup>
import AuthenticatedLayout from '@/Layouts/AuthenticatedLayout.vue';
import { Head, Link, useForm, router } from '@inertiajs/vue3';

const props = defineProps({
    project: Object,
    skills: Array,
});

const form = useForm({
    title: props.project.title,
    slug: props.project.slug,
    summary: props.project.summary,
    content: props.project.content,
    live_url: props.project.live_url || '',
    repo_url: props.project.repo_url || '',
    is_published: props.project.is_published,
    skills: props.project.skills.map(s => s.id),
});

const generateSlug = () => {
    form.slug = form.title
        .toLowerCase()
        .replace(/[^\w\s-]/g, '')
        .replace(/[\s_]+/g, '-')
        .replace(/^-+|-+$/g, '');
};

const toggleSkill = (id) => {
    const index = form.skills.indexOf(id);
    if (index === -1) {
        form.skills.push(id);
    } else {
        form.skills.splice(index, 1);
    }
};

const submit = () => {
    form.put(route('admin.projects.update', props.project.id));
};

const confirmDelete = () => {
    if (confirm('Are you sure you want to delete this project? This action cannot be undone.')) {
        router.delete(route('admin.projects.destroy', props.project.id));
    }
};
</script>

<template>
    <Head title="Edit Project" />

    <AuthenticatedLayout>
        <template #header>
            <div class="flex items-center justify-between">
                <div class="flex items-center gap-4">
                    <Link :href="route('admin.projects.index')" class="text-gray-400 hover:text-gray-600 transition-colors">
                        <svg class="w-5 h-5" fill="none" viewBox="0 0 24 24" stroke="currentColor"><path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M10 19l-7-7m0 0l7-7m-7 7h18"/></svg>
                    </Link>
                    <h2 class="font-semibold text-xl text-gray-800 leading-tight">Edit Project</h2>
                </div>
                <button @click="confirmDelete" class="px-4 py-2 text-sm font-medium text-red-600 hover:text-red-700 hover:bg-red-50 rounded-lg transition-colors">
                    Delete Project
                </button>
            </div>
        </template>

        <div class="py-12">
            <div class="max-w-4xl mx-auto sm:px-6 lg:px-8">
                <div class="bg-white overflow-hidden shadow-sm sm:rounded-lg">
                    <form @submit.prevent="submit" class="p-6 md:p-8 space-y-6">

                        <!-- Title & Slug -->
                        <div class="grid grid-cols-1 md:grid-cols-2 gap-6">
                            <div>
                                <label for="title" class="block text-sm font-medium text-gray-700 mb-1">Title</label>
                                <input id="title" v-model="form.title" @blur="generateSlug" type="text"
                                    class="w-full border-gray-300 rounded-lg shadow-sm focus:border-indigo-500 focus:ring-indigo-500 text-sm"
                                    placeholder="My Awesome Project">
                                <p v-if="form.errors.title" class="mt-1 text-sm text-red-600">{{ form.errors.title }}</p>
                            </div>
                            <div>
                                <label for="slug" class="block text-sm font-medium text-gray-700 mb-1">Slug</label>
                                <input id="slug" v-model="form.slug" type="text"
                                    class="w-full border-gray-300 rounded-lg shadow-sm focus:border-indigo-500 focus:ring-indigo-500 text-sm font-mono"
                                    placeholder="my-awesome-project">
                                <p v-if="form.errors.slug" class="mt-1 text-sm text-red-600">{{ form.errors.slug }}</p>
                            </div>
                        </div>

                        <!-- Summary -->
                        <div>
                            <label for="summary" class="block text-sm font-medium text-gray-700 mb-1">Summary</label>
                            <input id="summary" v-model="form.summary" type="text"
                                class="w-full border-gray-300 rounded-lg shadow-sm focus:border-indigo-500 focus:ring-indigo-500 text-sm"
                                placeholder="A brief description of the project">
                            <p v-if="form.errors.summary" class="mt-1 text-sm text-red-600">{{ form.errors.summary }}</p>
                        </div>

                        <!-- Content -->
                        <div>
                            <label for="content" class="block text-sm font-medium text-gray-700 mb-1">Content</label>
                            <textarea id="content" v-model="form.content" rows="8"
                                class="w-full border-gray-300 rounded-lg shadow-sm focus:border-indigo-500 focus:ring-indigo-500 text-sm"
                                placeholder="Detailed project description..."></textarea>
                            <p v-if="form.errors.content" class="mt-1 text-sm text-red-600">{{ form.errors.content }}</p>
                        </div>

                        <!-- URLs -->
                        <div class="grid grid-cols-1 md:grid-cols-2 gap-6">
                            <div>
                                <label for="live_url" class="block text-sm font-medium text-gray-700 mb-1">Live URL</label>
                                <input id="live_url" v-model="form.live_url" type="url"
                                    class="w-full border-gray-300 rounded-lg shadow-sm focus:border-indigo-500 focus:ring-indigo-500 text-sm"
                                    placeholder="https://example.com">
                                <p v-if="form.errors.live_url" class="mt-1 text-sm text-red-600">{{ form.errors.live_url }}</p>
                            </div>
                            <div>
                                <label for="repo_url" class="block text-sm font-medium text-gray-700 mb-1">Repository URL</label>
                                <input id="repo_url" v-model="form.repo_url" type="url"
                                    class="w-full border-gray-300 rounded-lg shadow-sm focus:border-indigo-500 focus:ring-indigo-500 text-sm"
                                    placeholder="https://github.com/user/repo">
                                <p v-if="form.errors.repo_url" class="mt-1 text-sm text-red-600">{{ form.errors.repo_url }}</p>
                            </div>
                        </div>

                        <!-- Skills (Checkbox Multi-select) -->
                        <div>
                            <label class="block text-sm font-medium text-gray-700 mb-3">Skills / Technologies</label>
                            <div class="flex flex-wrap gap-2">
                                <button
                                    v-for="skill in skills"
                                    :key="skill.id"
                                    type="button"
                                    @click="toggleSkill(skill.id)"
                                    :class="[
                                        'px-3 py-1.5 rounded-full text-sm font-medium border transition-all duration-150',
                                        form.skills.includes(skill.id)
                                            ? 'bg-indigo-100 text-indigo-700 border-indigo-300 ring-2 ring-indigo-500/20'
                                            : 'bg-gray-50 text-gray-600 border-gray-200 hover:bg-gray-100 hover:border-gray-300'
                                    ]"
                                >
                                    {{ skill.name }}
                                </button>
                            </div>
                            <p v-if="form.errors.skills" class="mt-1 text-sm text-red-600">{{ form.errors.skills }}</p>
                        </div>

                        <!-- Published Toggle -->
                        <div class="flex items-center gap-3 pt-2">
                            <button type="button" @click="form.is_published = !form.is_published"
                                :class="[
                                    'relative inline-flex h-6 w-11 flex-shrink-0 cursor-pointer rounded-full border-2 border-transparent transition-colors duration-200 ease-in-out focus:outline-none focus:ring-2 focus:ring-indigo-500 focus:ring-offset-2',
                                    form.is_published ? 'bg-indigo-600' : 'bg-gray-200'
                                ]"
                            >
                                <span :class="[
                                    'pointer-events-none inline-block h-5 w-5 transform rounded-full bg-white shadow ring-0 transition duration-200 ease-in-out',
                                    form.is_published ? 'translate-x-5' : 'translate-x-0'
                                ]"></span>
                            </button>
                            <label class="text-sm font-medium text-gray-700">Published</label>
                        </div>

                        <!-- Actions -->
                        <div class="flex items-center justify-end gap-3 pt-4 border-t border-gray-100">
                            <Link :href="route('admin.projects.index')" class="px-4 py-2 text-sm font-medium text-gray-700 hover:text-gray-900 transition-colors">Cancel</Link>
                            <button type="submit" :disabled="form.processing"
                                class="px-6 py-2.5 bg-indigo-600 hover:bg-indigo-700 text-white text-sm font-medium rounded-lg shadow-sm transition-colors disabled:opacity-50 disabled:cursor-not-allowed">
                                {{ form.processing ? 'Saving...' : 'Update Project' }}
                            </button>
                        </div>
                    </form>
                </div>
            </div>
        </div>
    </AuthenticatedLayout>
</template>
