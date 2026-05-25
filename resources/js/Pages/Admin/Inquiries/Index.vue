<script setup>
import AuthenticatedLayout from '@/Layouts/AuthenticatedLayout.vue';
import { Head, router } from '@inertiajs/vue3';

defineProps({
    inquiries: Array,
});

const markAsRead = (inquiry) => {
    router.patch(route('admin.inquiries.markAsRead', inquiry.id), {}, { preserveScroll: true });
};
</script>

<template>
    <Head title="Inquiries" />

    <AuthenticatedLayout>
        <template #header>
            <h2 class="font-semibold text-xl text-gray-800 leading-tight">Inquiries</h2>
        </template>

        <div class="py-12">
            <div class="max-w-7xl mx-auto sm:px-6 lg:px-8">
                <div class="bg-white overflow-hidden shadow-sm sm:rounded-lg border border-gray-200">
                    <div class="overflow-x-auto">
                        <table class="min-w-full divide-y divide-gray-200">
                            <thead class="bg-gray-50">
                                <tr>
                                    <th class="px-6 py-3 text-left text-xs font-medium text-gray-500 uppercase tracking-wider">Sender</th>
                                    <th class="px-6 py-3 text-left text-xs font-medium text-gray-500 uppercase tracking-wider">Message</th>
                                    <th class="px-6 py-3 text-left text-xs font-medium text-gray-500 uppercase tracking-wider">Status</th>
                                    <th class="px-6 py-3 text-left text-xs font-medium text-gray-500 uppercase tracking-wider">Date</th>
                                    <th class="px-6 py-3 text-right text-xs font-medium text-gray-500 uppercase tracking-wider">Actions</th>
                                </tr>
                            </thead>
                            <tbody class="bg-white divide-y divide-gray-200">
                                <tr v-for="inquiry in inquiries" :key="inquiry.id" :class="{'bg-gray-50/50': inquiry.is_read, 'hover:bg-gray-50': true}">
                                    <td class="px-6 py-4 whitespace-nowrap">
                                        <div class="text-sm font-medium" :class="inquiry.is_read ? 'text-gray-600' : 'text-gray-900'">{{ inquiry.sender_name }}</div>
                                        <div class="text-sm text-gray-500">{{ inquiry.sender_email }}</div>
                                    </td>
                                    <td class="px-6 py-4">
                                        <div class="text-sm max-w-xs truncate" :class="inquiry.is_read ? 'text-gray-500' : 'text-gray-900 font-medium'" :title="inquiry.message">
                                            {{ inquiry.message }}
                                        </div>
                                    </td>
                                    <td class="px-6 py-4 whitespace-nowrap">
                                        <span v-if="!inquiry.is_read" class="px-2 inline-flex text-xs leading-5 font-semibold rounded-full bg-red-100 text-red-800">
                                            Unread
                                        </span>
                                        <span v-else class="text-sm text-gray-400 font-medium">Read</span>
                                    </td>
                                    <td class="px-6 py-4 whitespace-nowrap text-sm text-gray-500">
                                        {{ new Date(inquiry.created_at).toLocaleString() }}
                                    </td>
                                    <td class="px-6 py-4 whitespace-nowrap text-right text-sm font-medium">
                                        <button 
                                            v-if="!inquiry.is_read" 
                                            @click="markAsRead(inquiry)"
                                            class="text-indigo-600 hover:text-indigo-900 transition-colors"
                                        >
                                            Mark as Read
                                        </button>
                                    </td>
                                </tr>
                                <tr v-if="!inquiries.length">
                                    <td colspan="5" class="px-6 py-8 text-center text-gray-500 text-sm">No inquiries found.</td>
                                </tr>
                            </tbody>
                        </table>
                    </div>
                </div>
            </div>
        </div>
    </AuthenticatedLayout>
</template>
