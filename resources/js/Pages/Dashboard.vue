<script setup>
import AuthenticatedLayout from '@/Layouts/AuthenticatedLayout.vue';
import { Head, Link } from '@inertiajs/vue3';

defineProps({
    projectCount: Number,
    skillCount: Number,
    unreadInquiryCount: Number,
});
</script>

<template>
    <Head title="Dashboard" />

    <AuthenticatedLayout>
        <template #header>
            <h2 class="text-xl font-semibold leading-tight text-gray-800">
                Dashboard
            </h2>
        </template>

        <div class="py-12">
            <div class="mx-auto max-w-7xl sm:px-6 lg:px-8">
                <div class="grid grid-cols-1 md:grid-cols-3 gap-6">
                    <div class="bg-white overflow-hidden shadow-sm sm:rounded-lg p-6 flex flex-col items-center justify-center">
                        <div class="text-gray-500 text-sm font-medium">Total Projects</div>
                        <div class="text-3xl font-bold text-gray-900 mt-2">{{ projectCount }}</div>
                        <Link :href="route('admin.projects.index')" class="mt-4 text-indigo-600 hover:text-indigo-900 text-sm font-medium">Manage Projects &rarr;</Link>
                    </div>
                    
                    <div class="bg-white overflow-hidden shadow-sm sm:rounded-lg p-6 flex flex-col items-center justify-center">
                        <div class="text-gray-500 text-sm font-medium">Total Skills</div>
                        <div class="text-3xl font-bold text-gray-900 mt-2">{{ skillCount }}</div>
                        <Link :href="route('admin.skills.index')" class="mt-4 text-indigo-600 hover:text-indigo-900 text-sm font-medium">Manage Skills &rarr;</Link>
                    </div>

                    <div class="bg-white overflow-hidden shadow-sm sm:rounded-lg p-6 flex flex-col items-center justify-center">
                        <div class="text-gray-500 text-sm font-medium">Unread Inquiries</div>
                        <div class="text-3xl font-bold text-gray-900 mt-2 flex items-center gap-2">
                            <span v-if="unreadInquiryCount > 0" class="w-3 h-3 rounded-full bg-red-500 animate-pulse"></span>
                            {{ unreadInquiryCount }}
                        </div>
                        <Link :href="route('admin.inquiries.index')" class="mt-4 text-indigo-600 hover:text-indigo-900 text-sm font-medium">View Inquiries &rarr;</Link>
                    </div>
                </div>
            </div>
        </div>
    </AuthenticatedLayout>
</template>
